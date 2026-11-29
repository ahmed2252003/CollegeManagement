<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()
            ->student()
            ->with(['department', 'courses'])
            ->firstOrFail();

        return view('portal.dashboard', compact('student'));
    }
}
