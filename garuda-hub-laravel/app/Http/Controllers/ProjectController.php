<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);
        $like = '%' . addcslashes($search, '\\%_') . '%'; // wildcard LIKE di-escape, seperti kode lama

        $projects = Project::with('client')
            ->withCount('bids')
            ->when($search !== '', fn ($query) => $query->where(
                fn ($w) => $w->where('title', 'like', $like)->orWhere('category', 'like', $like)
            ))
            ->latest('id')
            ->get();

        return view('projects.index', compact('projects', 'search'));
    }

    public function show(Project $project)
    {
        $project->load('client');

        $bids = $project->bids()->with('developer')
            ->orderBy('price')->orderBy('id')
            ->get()
            ->sortBy(fn ($bid) => $bid->id === $project->winner_bid_id ? 0 : 1) // pemenang di atas
            ->values();

        return view('projects.show', compact('project', 'bids'));
    }
}