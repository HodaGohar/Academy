<?php
namespace App\Services;

use App\Models\Transaction;

class TransactionService
{
    public function createTransaction(array $data)
    {
        $transaction = Transaction::create([
            'user_id' => $data['user_id'],
            'course_id' => $data['course_id'],
            'transaction_id' => $this->generateTransactionId(),
            'amount' => $data['amount'],
            'tax' => $data['tax'] ?? 0,
            'discount' => $data['discount'] ?? 0,
            'credit' => $data['credit'],
            'total_amount' => $data['amount'] - ($data['discount'] ?? 0) + ($data['tax'] ?? 0),
            'payment_gateway' => $data['payment_gateway'],
            'status' => 'pending',
            'metadata' => $data['metadata'] ?? null,
        ]);

        return $transaction;
    }

    protected function generateTransactionId()
    {
        return 'TXN-' . strtoupper(uniqid()) . '-' . time();
    }

    public function completeTransaction($transactionId, $gatewayReference)
    {
        $transaction = Transaction::where('transaction_id', $transactionId)->firstOrFail();

        $transaction->update([
            'status' => 'completed',
            'gateway_reference' => $gatewayReference
        ]);

        // Enroll user in course
        $transaction->user->courses()->attach($transaction->course_id, [
            'transaction_id' => $transaction->id,
            'purchased_at' => now()
        ]);

        return $transaction;
    }
}
