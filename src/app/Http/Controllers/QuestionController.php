<?php

namespace App\Http\Controllers;

use App\Services\QuestionService;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function __construct(
        private QuestionService $service,
    ) {}

    public function index() {
        return view('question');
    }

    public function store(Request $request) {
        $request->validate([
            'question' => 'required|string|max:1000',
        ]);

        $this->service->store($request->input('question'));

        return redirect('/ansers');
    }
}
