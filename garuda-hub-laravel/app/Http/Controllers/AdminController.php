<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $this->onlyAdmin($request);

        $users = User::orderBy('id')->get();
        $projects = Project::with('client')->latest('id')->get();

        return view('admin.index', compact('users', 'projects'));
    }

    public function updateRole(Request $request, User $user)
    {
        $this->onlyAdmin($request);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat mengubah peran akun sendiri.');
        }

        $data = $request->validate([
            'role' => ['required', Rule::in(['client', 'developer', 'admin'])],
        ]);

        $user->update($data);

        return back()->with('success', 'Peran user diubah.');
    }

    public function destroyUser(Request $request, User $user)
    {
        $this->onlyAdmin($request);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        DB::transaction(function () use ($user) {
            // Putus referensi pemenang yang terkait user ini sebelum penghapusan berantai
            Project::where('client_id', $user->id)
                ->orWhereIn('winner_bid_id', $user->bids()->pluck('id'))
                ->update(['winner_bid_id' => null]);

            $user->delete(); // proyek dan penawarannya ikut terhapus lewat cascade
        });

        return back()->with('success', 'User dihapus.');
    }

    private function onlyAdmin(Request $request): void
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Anda tidak berhak mengakses halaman ini.');
    }
}