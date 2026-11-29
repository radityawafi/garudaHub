<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class BidController extends Controller
{
    public function store(Request $request, Project $project)
    {
        Gate::authorize('bid', $project);

        $data = $request->validate([
            'price'         => ['required', 'integer', 'min:1', 'max:999999999999'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'proposal'      => ['required', 'string', 'max:5000'],
        ]);

        try {
            DB::transaction(function () use ($project, $request, $data) {
                // Kunci baris proyek agar status dicek dan penawaran dibuat tanpa celah
                $locked = Project::lockForUpdate()->findOrFail($project->id);
                abort_unless($locked->isOpen(), 403, 'Lelang sudah ditutup; penawaran tidak dapat diajukan.');

                $locked->bids()->create($data + ['developer_id' => $request->user()->id]);
            });
        } catch (UniqueConstraintViolationException) {
            return back()->with('error', 'Anda sudah mengajukan penawaran pada proyek ini.');
        }

        return back()->with('success', 'Penawaran berhasil dikirim.');
    }

    public function pick(Request $request, Project $project)
    {
        Gate::authorize('pickWinner', $project);

        $bidId = $request->validate(['bid_id' => ['required', 'integer']])['bid_id'];

        $error = DB::transaction(function () use ($project, $bidId) {
            $locked = Project::lockForUpdate()->findOrFail($project->id);

            if ($locked->status !== 'open') {
                return 'Pemenang sudah dipilih atau lelang sudah ditutup.';
            }

            $bid = $locked->bids()->find($bidId); // hanya penawaran milik proyek ini
            if (! $bid) {
                return 'Penawaran tidak valid untuk proyek ini.';
            }

            $locked->update(['status' => 'closed', 'winner_bid_id' => $bid->id]);

            return null;
        });

        return back()->with($error ? 'error' : 'success', $error ?? 'Pemenang berhasil dipilih.');
    }
}