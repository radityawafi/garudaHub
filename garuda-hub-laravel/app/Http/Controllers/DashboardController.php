<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.index');
        }

        if ($user->isClient()) {
            $projects = $user->projects()->withCount('bids')->latest('id')->get();

            return view('dashboard.client', compact('projects'));
        }

        $bids = $user->bids()->with('project.client')->latest('id')->get();

        return view('dashboard.developer', compact('bids'));
    }
}