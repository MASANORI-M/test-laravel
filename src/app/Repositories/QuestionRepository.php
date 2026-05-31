<?php

namespace App\Repositories;

use App\Models\Anser;

class QuestionRepository
{
    public function create(string $question): Anser {
        return Anser::create([
            'question' => $question,
            'status'   => 0,
        ]);
    }

    public function save(Anser $anser, string $answer): void {
        $anser->update([
            'answer' => $answer,
            'status' => 1,
        ]);
    }

    public function failedSave(Anser $anser): void {
        $anser->update(['status' => 2]);
    }
}
