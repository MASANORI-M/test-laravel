<?php

namespace App\Http\Controllers;

use App\Services\AnsersService;

class AnsersController extends Controller
{
    public function __construct(
        private AnsersService $service,
    ) {}

    public function index() {
        $ansers = $this->service->getAll();

        return view('ansers', compact('ansers'));
    }
}
