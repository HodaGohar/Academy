<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\ContentMCQ;
use App\Models\ContentOpenQuestion;
use App\Models\ContentPDF;
use App\Models\ContentVideo;
use App\Models\ContentYoutube;
use App\Models\Lesson;
use App\Models\LessonContent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Str;

class LessonService
{


    public function createBranch($lesson,$data){
        try {
            return $lesson->branches()->create([
                'name' => $data['name']
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to create branch: ' . $e->getMessage());
            throw $e;
        }
    }
    public function updateBranch(Branch $branch, array $data)
    {
        try {

            $branch->update(['name'=>$data['name']]);

            return $branch->fresh();

        } catch (\Exception $e) {
            \Log::error('Failed to update branch: ' . $e->getMessage(), [
                'branch_id' => $branch->id,
                'data' => $data
            ]);
            throw $e;
        }
    }
    public function createLessonContent(Lesson $lesson, array $contents, Request $request): Lesson
    {
        try {
            DB::beginTransaction();

            foreach ($contents as $index => $contentData) {
                $file = null;
                if ($contentData['type'] === 'pdf') {
                    $file = $request->file("content.$index.pdf");
                } elseif ($contentData['type'] === 'video') {
                    $file = $request->file("content.$index.video");
                }

                $this->processContentBasedOnType($lesson, $contentData, $file);
            }

            DB::commit();
            return $lesson;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to create lesson content: " . $e->getMessage());
            throw $e;
        }
    }

    public function updateLessonContent(Lesson $lesson, array $contents,Request $request): Lesson
    {
        try {
            DB::beginTransaction();

            foreach ($contents as $index => $contentData) {
                $file = null;
                if ($contentData['type'] === 'pdf' && $request->hasFile("content.$index.pdf")) {
                    $file = $request->file("content.$index.pdf");
                } elseif ($contentData['type'] === 'video' && $request->hasFile("content.$index.video")) {
                    $file = $request->file("content.$index.video");
                }

                $this->processUpdateContentBasedOnType($lesson, $contentData, $file);
            }

            DB::commit();
            return $lesson;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to create lesson content: " . $e->getMessage());
            throw $e;
        }
    }



    protected function processContentBasedOnType($lesson,$contentData,$file)
    {

        switch ($contentData['type']) {
            case 'video':
                return $this->handleVideoContent($lesson,$contentData,$file);
            case 'youtube':
                return $this->handleYoutubeContent($lesson,$contentData);
            case 'pdf':
                return $this->handlePdfContent($lesson,$contentData,$file);
            case 'mcq':
                return $this->handleMCQContent($lesson,$contentData);
            case 'open_question':
                return $this->handleOpenQuestionContent($lesson,$contentData);
            default:
                return null;
        }
    }

    protected function processUpdateContentBasedOnType($lesson,$contentData,$file)
    {

        switch ($contentData['type']) {
            case 'video':
                return $this->handleUpdateVideoContent($lesson,$contentData,$file);
            case 'youtube':
                return $this->handleUpdateYoutubeContent($lesson,$contentData);
            case 'pdf':
                return $this->handleUpdatePdfContent($lesson,$contentData,$file);
            case 'mcq':
                return $this->handleUpdateMCQContent($lesson,$contentData);
            case 'open_question':
                return $this->handleUpdateOpenQuestionContent($lesson,$contentData);
            default:
                return null;
        }
    }


    protected function handleUpdateVideoContent($lesson, $content,$videoFile)
    {
        try {
            $contentVideo = ContentVideo::find($content['id'] ?? null);
            if($contentVideo){
                $video_name = $content['video'];
                if ($videoFile) {
                    $video_name = pathinfo($videoFile->getClientOriginalName())['filename'].'_'. Str::random(6);
                    saveRequestFile($videoFile, "$video_name", "content_video");
                    deleteOldFile("content_video/",$contentVideo->video);
                    $contentVideo->video = $video_name;
                }

                $contentVideo->name = $content['name'];
                $contentVideo->branch_id = $content['branch_id'] ?? null;
                $contentVideo->save();

            }else{
                // this will create new content
                $contentVideo = $this->handleVideoContent($lesson,$content,$videoFile);
            }

            return $contentVideo;
        } catch (\Exception $e) {
            throw $e;
        }
    }
    protected function handleUpdateYoutubeContent($lesson, $content)
    {
        try {
            $contentYoutube = ContentYoutube::find($content['id'] ?? null);
            if ($contentYoutube) {
                $contentYoutube->name = $content['name'];
                $contentYoutube->youtube_link = $content['youtube_link'];
                $contentYoutube->branch_id = $content['branch_id'] ?? null;
            }else {
                $contentYoutube = $this->handleYoutubeContent($lesson,$content);
            }

            return $contentYoutube;
        } catch (\Exception $e) {
            throw response()->json(['success'=>false,'message'=>'check the youtube content','error'=>$e->getMessage(),],500);
        }

    }

    protected function handleUpdatePdfContent($lesson, $content,$pdfFile = null)
    {
        try {
            $contentPDF = ContentPDF::find($content['id'] ?? null);

            if ($contentPDF) {
                if($pdfFile){
                    $pdf = Str::random(6);
                    saveRequestFile($pdfFile, "$pdf", "content_pdf");
                    deleteOldFile("content_pdf/",$contentPDF->pdf);
                    $contentPDF->pdf = $pdf;
                }
                $contentPDF->name = $content['name'];
                $contentPDF->branch_id =  $content['branch_id'] ?? null;
                $contentPDF->save();

            } else {
                $contentPDF = $this->handlePdfContent($lesson,$content,$pdfFile);
            }

            return $contentPDF;
        } catch (\Exception $e) {
            throw $e;
        }
    }
    protected function handleUpdateMCQContent($lesson,$content){
        try {
            $contentMCQ = ContentMCQ::find($content['id'] ?? null);
            $options = isset($content['options']) ? array_map(function ($value, $index) {
                            return ['id' => $index + 1, 'value' => $value];
                        },
                $content['options'], array_keys($content['options'])) : null;
            if ($contentMCQ) {
                $contentMCQ->question = $content['question'];
                $contentMCQ->options = $options;
                $contentMCQ->branch_id = $content['branch_id'] ?? null;
            } else {
                $contentMCQ = $this->handleMCQContent($lesson,$content);
            }

            return $contentMCQ;
        } catch (\Exception $e) {
            throw $e;
        }

    }

    protected function handleUpdateOpenQuestionContent($lesson,$content){
        try {
            $contentOpenQuestion = ContentOpenQuestion::find($content['id'] ?? null);
            if ($contentOpenQuestion) {
                $contentOpenQuestion->question = $content['question'];
                $contentOpenQuestion->correct_answer = $content['correct_answer'];
                $contentOpenQuestion->branch_id =  $content['branch_id'] ?? null;
                $contentOpenQuestion->save();
            } else {
                $contentOpenQuestion = $this->handleOpenQuestionContent($lesson,$content);
            }
            return $contentOpenQuestion;
        } catch (\Exception $e) {
            throw $e;
        }
    }

    protected function handleVideoContent($lesson, $content,$videoFile)
    {
        try {
            if (!$videoFile) {
                throw new \Exception('video file is required');
            }

            $video_name = pathinfo($videoFile->getClientOriginalName())['filename'].'_'. Str::random(6);
            saveRequestFile($videoFile, "$video_name", "content_video");

            $content = $lesson->videos()->create([
                'name'=>$content['name'],
                'video' => $video_name,
                'branch_id' => $content['branch_id'] ?? null
            ]);
            return $content;
        } catch (\Exception $e) {
            throw $e;
        }
    }


    protected function handleYoutubeContent($lesson, $content)
    {
        try {
            $content = $lesson->youtubes()->create([
                'name'=>$content['name'],
                'youtube_link' => $content['youtube_link'],
                'branch_id' => $content['branch_id'] ?? null
            ]);
            return $content;
        } catch (\Exception $e) {
            throw response()->json(['success'=>false,'message'=>'check the youtube content','error'=>$e->getMessage(),],500);
        }

    }

    protected function handlePdfContent($lesson, $content,$pdfFile = null)
    {
        try {
            if (!$pdfFile) {
                throw new \Exception('PDF file is required');
            }

            $pdf = Str::random(6);
            saveRequestFile($pdfFile, "$pdf", "content_pdf");
            $data['pdf'] = $pdf;
            $content = $lesson->PDFs()->create([
                'name'=>$content['name'],
                'pdf' => $pdf,
                'branch_id' => $content['branch_id'] ?? null
            ]);
            return $content;
        } catch (\Exception $e) {
            throw $e;
        }
    }


    protected function handleMCQContent($lesson,$content){
        try {
            $options = isset($content['options']) ? array_map(function ($value, $index) {
                return ['id' => $index + 1, 'value' => $value];
            },
                $content['options'], array_keys($content['options'])) : null;
            $content = $lesson->MCQs()->create([
                'question'=>$content['question'],
                'options' => $options,
                'branch_id' => $content['branch_id'] ?? null
            ]);
            return $content;
        } catch (\Exception $e) {
            throw $e;
        }

    }

    protected function handleOpenQuestionContent($lesson,$content){
        try {

            $content = $lesson->OpenQuestions()->create([
                'question'=>$content['question'],
                'correct_answer' => $content['correct_answer'],
                'branch_id' => $content['branch_id'] ?? null
            ]);
            return $content;
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function deleteContent($type, $id)
    {
        switch ($type) {
            case 'video':
                return $this->deleteVideoContent($id);
            case 'youtube':
                return $this->deleteYoutubeContent($id);
            case 'pdf':
                return $this->deletePdfContent($id);
            case 'mcq':
                return $this->deleteMCQContent($id);
            case 'open_question':
                return $this->deleteOpenQuestionContent($id);
            default:
                return null;
        }
    }

    protected function deleteVideoContent($id)
    {
        try {
            $contentVideo = ContentVideo::findOrFail($id);
            deleteOldFile("content_video/", $contentVideo->video);
            $contentVideo->delete();
            return 'Content video deleted successfully';
        } catch (ModelNotFoundException $e) {
            Log::error("Content Video not found: " . $e->getMessage());
            throw new \Exception("Content Video not found");
        } catch (\Exception $e) {
            Log::error("Failed to delete video content: " . $e->getMessage());
            throw $e;
        }
    }
    protected function deleteYoutubeContent($id)
    {
        try {
            $contentYoutube = ContentYoutube::findOrFail($id);
            $contentYoutube->delete();
            return 'Content youtube deleted successfully';
        } catch (ModelNotFoundException $e) {
            Log::error("Content Youtube not found: " . $e->getMessage());
            throw new \Exception("Content Youtube not found");
        } catch (\Exception $e) {
            Log::error("Failed to delete youtube content: " . $e->getMessage());
            throw $e;
        }
    }
    protected function deletePdfContent($id)
    {
        try {
            $contentPDF = ContentPDF::findOrFail($id);
            deleteOldFile("content_pdf/", $contentPDF->pdf);
            $contentPDF->delete();
            return 'Content PDF deleted successfully';
        } catch (ModelNotFoundException $e) {
            Log::error("Content PDF not found: " . $e->getMessage());
            throw new \Exception("Content PDF not found");
        } catch (\Exception $e) {
            Log::error("Failed to delete pdf content: " . $e->getMessage());
            throw $e;
        }
    }

    protected function deleteMCQContent($id)
    {
        try {
            $contentMCQ = ContentMCQ::findOrFail($id);
            $contentMCQ->delete();
            return 'Content MCQ deleted successfully';
        } catch (ModelNotFoundException $e) {
            Log::error("Content MCQ not found: " . $e->getMessage());
            throw new \Exception("Content MCQ not found");
        } catch (\Exception $e) {
            Log::error("Failed to delete mcq content: " . $e->getMessage());
            throw $e;
        }
    }
    protected function deleteOpenQuestionContent($id)
    {
        try {
            $contentOpenQuestion = ContentOpenQuestion::findOrFail($id);
            $contentOpenQuestion->delete();
            return 'Content open question deleted successfully';
        } catch (ModelNotFoundException $e) {
            Log::error("Content Open Question not found: " . $e->getMessage());
            throw new \Exception("Content Open Question not found");
        } catch (\Exception $e) {
            Log::error("Failed to delete open question content: " . $e->getMessage());
            throw $e;
        }
    }

}
