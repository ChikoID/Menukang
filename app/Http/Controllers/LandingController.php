<?php

namespace App\Http\Controllers;

use App\Models\Worker;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $featuredWorkers = Worker::query()
            ->active()
            ->with([
                'user:id,name,photo',
                'workerType:id,name',
                'districts:id,name',
                'latestPortfolio:id,worker_id,title,photo',
            ])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderByDesc('verified_at')
            ->orderByDesc('experience_years')
            ->limit(3)
            ->get();

        return view('landing.index', compact('featuredWorkers'));
    }
}
