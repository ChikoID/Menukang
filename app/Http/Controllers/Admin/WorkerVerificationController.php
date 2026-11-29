<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Worker;
use Illuminate\Http\RedirectResponse;

class WorkerVerificationController extends Controller
{
    public function verify(Worker $worker): RedirectResponse
    {
        $worker->verified_at = now();
        $worker->save();

        return back()->with('success', 'Tukang berhasil disetujui.');
    }
}
