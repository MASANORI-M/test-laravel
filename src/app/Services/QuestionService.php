<?php

namespace App\Services;

use App\Ai\Agents\AnserAgent;
use App\Repositories\QuestionRepository;
use Throwable;

class QuestionService
{
    public function __construct(
        private QuestionRepository $repository,
    ) {}

    public function store(string $question): void {
        $anser = $this->repository->create($question);

        try {
            $response = AnserAgent::make()->prompt($anser->question);
            $this->repository->save($anser, $response->text);
        } catch (Throwable $e) {
            logger()->error('AnserAgent failed', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);
            $this->repository->failedSave($anser);
        }
    }
}
