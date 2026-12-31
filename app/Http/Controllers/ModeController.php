<?php

namespace App\Http\Controllers;

use App\Services\LiteracyProgressService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModeController extends Controller
{
    public function kelas(Request $request, HomeController $homeController, LiteracyProgressService $progressService): View
    {
        return $homeController->renderHome($request, $progressService, 'kelas');
    }

    public function bebas(Request $request, HomeController $homeController, LiteracyProgressService $progressService): View
    {
        return $homeController->renderHome($request, $progressService, 'bebas');
    }
}
