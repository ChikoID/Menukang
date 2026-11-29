<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePriceReferenceRequest;
use App\Http\Requests\Admin\UpdatePriceReferenceRequest;
use App\Models\PriceReference;
use App\Models\WorkerType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PriceReferenceController extends Controller
{
    /**
     * List price references, optionally filtered by `search` (job name) and `worker_type_id`.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $workerTypeId = $request->integer('worker_type_id');

        $priceReferences = PriceReference::query()
            ->with('workerType:id,name')
            ->when($search !== '', fn (Builder $query) => $query->where('name', 'like', "%{$search}%"))
            ->when($workerTypeId > 0, fn (Builder $query) => $query->where('worker_type_id', $workerTypeId))
            ->orderBy('worker_type_id')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.price-references.index', [
            'priceReferences' => $priceReferences,
            'workerTypes' => $this->workerTypeOptions(),
            'search' => $search,
            'workerTypeId' => $workerTypeId,
        ]);
    }

    public function create(): View
    {
        return view('admin.price-references.create', [
            'workerTypes' => $this->workerTypeOptions(),
        ]);
    }

    public function store(StorePriceReferenceRequest $request): RedirectResponse
    {
        PriceReference::create($request->validated());

        return redirect()->route('admin.price-references.index')->with('success', 'Acuan harga berhasil ditambahkan.');
    }

    public function show(PriceReference $priceReference): View
    {
        return view('admin.price-references.show', [
            'priceReference' => $priceReference->load('workerType:id,name'),
        ]);
    }

    public function edit(PriceReference $priceReference): View
    {
        return view('admin.price-references.edit', [
            'priceReference' => $priceReference,
            'workerTypes' => $this->workerTypeOptions(),
        ]);
    }

    public function update(UpdatePriceReferenceRequest $request, PriceReference $priceReference): RedirectResponse
    {
        $priceReference->update($request->validated());

        return redirect()->route('admin.price-references.index')->with('success', 'Acuan harga berhasil diperbarui.');
    }

    public function destroy(PriceReference $priceReference): RedirectResponse
    {
        $priceReference->delete();

        return redirect()->route('admin.price-references.index')->with('success', 'Acuan harga berhasil dihapus.');
    }

    /**
     * @return Collection<int, WorkerType>
     */
    private function workerTypeOptions(): Collection
    {
        return WorkerType::query()->orderBy('name')->get(['id', 'name']);
    }
}
