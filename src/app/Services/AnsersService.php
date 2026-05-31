<?php

namespace App\Services;

use App\Repositories\AnsersRepository;
use Illuminate\Database\Eloquent\Collection;

class AnsersService
{
    public function __construct(
        private AnsersRepository $repository,
    ) {}

    public function getAll(): Collection {
        return $this->repository->getAllLatest();
    }
}
