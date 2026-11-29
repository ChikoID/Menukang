<?php

namespace App\Http\Controllers\Tukang;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Portfolio::class);

        $worker = $request->user()->worker()->firstOrFail();

        return view('tukang.portfolios.index', [
            'portfolios' => $worker->portfolios()->latest()->paginate(12),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Portfolio::class);

        return view('tukang.portfolios.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Portfolio::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $photoPath = $request->file('photo')->store('portfolios', 'public');

        if ($photoPath === false) {
            throw new RuntimeException('Foto portofolio gagal disimpan.');
        }

        $worker = $request->user()->worker()->firstOrFail();
        $worker->portfolios()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'photo' => $photoPath,
        ]);

        return redirect()->route('tukang.portfolios.index')->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function show(Portfolio $portfolio): View
    {
        Gate::authorize('view', $portfolio);

        return view('tukang.portfolios.show', [
            'portfolio' => $portfolio,
        ]);
    }

    public function edit(Portfolio $portfolio): View
    {
        Gate::authorize('view', $portfolio);

        return view('tukang.portfolios.edit', [
            'portfolio' => $portfolio,
        ]);
    }

    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        Gate::authorize('update', $portfolio);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $oldPhotoPath = $portfolio->photo;
        $newPhotoPath = null;

        if ($request->hasFile('photo')) {
            $newPhotoPath = $request->file('photo')->store('portfolios', 'public');

            if ($newPhotoPath === false) {
                throw new RuntimeException('Foto portofolio gagal disimpan.');
            }
        }

        $portfolio->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            ...($newPhotoPath !== null ? ['photo' => $newPhotoPath] : []),
        ]);

        if ($newPhotoPath !== null && ! str_starts_with($oldPhotoPath, 'demo/')) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()->route('tukang.portfolios.index')->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        Gate::authorize('delete', $portfolio);

        $photoPath = $portfolio->photo;
        $portfolio->delete();

        if (! str_starts_with($photoPath, 'demo/')) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()->route('tukang.portfolios.index')->with('success', 'Portofolio berhasil dihapus.');
    }
}
