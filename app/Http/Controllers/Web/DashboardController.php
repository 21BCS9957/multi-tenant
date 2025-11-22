<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $tenant = app('tenant');
        $user = auth()->user();
        
        $projects = Project::with(['creator'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('dashboard', [
            'tenant' => $tenant,
            'user' => $user,
            'projects' => $projects,
        ]);
    }
}
