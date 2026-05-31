<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['question', 'answer', 'status'])]
class Anser extends Model
{
    protected function casts(): array
    {
        return [
            'status' => 'integer',
        ];
    }
}
