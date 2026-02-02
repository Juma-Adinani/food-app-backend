<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CustomerFeedbackController extends Controller
{
    public function index()
    {
        $comments = Comment::all();
        return view('pages.admin.feedbacks.index', compact('comments'));
    }
}
