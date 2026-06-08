<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Document;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'documentsCount' => Document::count(),
            'categoriesCount' => Category::count(),
            'usersCount' => User::count(),
            'storageSize' => Document::sum('file_size'),
            'latestDocuments' => Document::with(['category', 'user'])->latest()->take(5)->get(),
        ]);
    }
}
