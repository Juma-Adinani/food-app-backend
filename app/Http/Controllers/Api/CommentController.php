<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function addComment(Request $request)
    {
        try {
            $customerId = $request->json('customerId');
            $comment = $request->json('message');

            $feedback = new Comment();
            $feedback->message = $comment;
            $feedback->user_id = $customerId;

            if ($feedback->save()) {
                $response = [
                    'code' => 2001,
                    'status' => 'SUCCESS',
                    'message' => 'Feedback sent successfully!',
                    'results' => $feedback
                ];
            } else {
                $response = [
                    'code' => 2000,
                    'status' => 'SUCCESS',
                    'message' => 'Failed to sent a feedback!',
                    'results' => []
                ];
            }
        } catch (\Exception $e) {
            $response = [
                'code' => 5001,
                'status' => 'ERROR',
                'message' => 'Something Went Wrong!',
                'results' => []
            ];
        }

        return response()->json($response);
    }
}
