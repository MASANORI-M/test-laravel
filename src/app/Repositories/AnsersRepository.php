<?php

namespace App\Repositories;

use App\Models\Anser;
use Illuminate\Database\Eloquent\Collection;

class AnsersRepository
{
    public function getAllLatest(): Collection {
        return Anser::latest()->get();
    }
}
