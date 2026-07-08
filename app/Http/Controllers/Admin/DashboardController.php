<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'certificatesCount' => Certificate::query()->count(),
            'verifiedCount' => Certificate::query()->where('status', 'verified')->count(),
            'pendingCount' => Certificate::query()->where('status', 'pending')->count(),
            'coursesCount' => Course::query()->count(),
        ]);
    }
}
