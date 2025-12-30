<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Transaction;
use App\Services\FawryService;
use App\Services\TransactionService;
use Auth;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PurchaseController extends Controller
{
    protected $fawryService ,$transactionService;

    public function __construct(FawryService $fawryService,TransactionService $transactionService)
    {
        $this->fawryService = $fawryService;
        $this->transactionService = $transactionService;

    }

    public function BuyCourse(Course $course) {
        //check if the user has mony
        DB::beginTransaction();
        try {
            if ($course->students()->where('user_id', Auth::id())->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already purchased this course'
                ], 400);
            }
            $data['user_id'] = Auth::id();
            $data['course_id'] = $course->id;
            $data['amount'] = $course->price;
            $data['payment_gateway'] = Transaction::FAWRY;
            $data['credit'] = true;
            $transaction = $this->transactionService->createTransaction($data);
            $course->students()->syncWithoutDetaching([Auth::id()]);

            DB::commit();
            return response()->json(['success'=>true,'transaction'=>$transaction]);
        } catch (\Exception $e) {
            DB::rollBack();
            return $e->getMessage();
        }
    }
    public function initiateFawryPayment(Request $request, Course $course)
    {
        $user = auth()->user();
        $merchantRefNum = Str::uuid()->toString();

        $paymentData = [
            'customer_profile_id' => $user->id,
            'customer_mobile' => $request->phone, // validate this
            'customer_email' => $user->email,
            'payment_method' => 'PAYATFAWRY', // or 'CARD' for card payments
            'amount' => $course->price,
            'description' => "Payment for course: {$course->title}",
            'items' => [
                [
                    'itemId' => $course->id,
                    'description' => $course->title,
                    'price' => $course->price,
                    'quantity' => 1,
                ]
            ],
        ];

        try {
            $response = $this->fawryService->initiatePayment($paymentData);

            if ($response['statusCode'] == 200) {
                // Save to purchases table
                $purchase = $user->purchases()->create([
                    'course_id' => $course->id,
                    'amount' => $course->price,
                    'payment_method' => 'fawry',
                    'transaction_id' => $merchantRefNum,
                    'status' => 'pending',
                    'fawry_reference' => $response['referenceNumber'] ?? null,
                ]);

                // Redirect to Fawry payment page
                return redirect($response['paymentGatewayUrl']);
            } else {
                return back()->with('error', 'Payment initiation failed: ' . $response['statusDescription']);
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function fawryCallback(Request $request)
    {
        $merchantRefNum = $request->merchantRefNum;
        $fawryRefNumber = $request->fawryRefNumber;
        $paymentStatus = $request->paymentStatus;

        // Verify payment with Fawry
        $verification = $this->fawryService->verifyPayment($merchantRefNum, $fawryRefNumber);

        if ($verification['statusCode'] == 200 && $verification['paymentStatus'] == 'PAID') {
            // Update purchase record
            $purchase = Purchase::where('transaction_id', $merchantRefNum)->first();
            if ($purchase) {
                $purchase->update([
                    'status' => 'completed',
                    'fawry_reference' => $fawryRefNumber,
                ]);

                // Grant course access to user
                // Send confirmation email

                return redirect()->route('purchase.success');
            }
        }

        return redirect()->route('purchase.failure');
    }
}
