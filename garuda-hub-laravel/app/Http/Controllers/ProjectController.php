<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);
        $like = '%' . addcslashes($search, '\\%_') . '%';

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
            ->sortBy(fn ($bid) => $bid->id === $project->winner_bid_id ? 0 : 1)
            ->values();

        return view('projects.show', compact('project', 'bids'));
    }

    public function create()
    {
        Gate::authorize('create', Project::class);

        return view('projects.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Project::class);

        $data = $request->validate($this->rules());

        // client_id diisi otomatis dari user yang login, bukan dari form
        $project = $request->user()->projects()->create($data);

        return redirect()->route('projects.show', $project)->with('success', 'Proyek berhasil dipasang.');
    }

    public function edit(Project $project)
    {
        Gate::authorize('update', $project);

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        Gate::authorize('update', $project);

        $project->update($request->validate($this->rules()));

        return redirect()->route('projects.show', $project)->with('success', 'Proyek diperbarui.');
    }

    public function destroy(Request $request, Project $project)
    {
        Gate::authorize('delete', $project);

        DB::transaction(function () use ($project) {
            // Putus referensi pemenang dulu agar penghapusan berantai tidak terhalang foreign key
            $project->update(['winner_bid_id' => null]);
            $project->delete(); // penawaran ikut terhapus lewat cascade
        });

        $to = ($request->user()->isAdmin() && $request->boolean('from_admin'))
            ? route('admin.index')
            : route('home');

        return redirect($to)->with('success', 'Proyek dihapus.');
    }

    private function rules(): array
    {
        return [
            'title'            => ['required', 'string', 'max:200'],
            'description'      => ['required', 'string', 'max:5000'],
            'category'         => ['required', 'string', 'max:50'],
            'budget_min'       => ['required', 'integer', 'min:0', 'max:999999999999'],
            'budget_max'       => ['required', 'integer', 'gte:budget_min', 'max:999999999999'],
            'bidding_deadline' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
        ];
    }
}