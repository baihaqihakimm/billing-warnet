<?php

namespace App\Http\Controllers;

use App\Models\PcCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PcCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = PcCategory::withCount('pcs')
            ->orderBy('tarif_per_jam')
            ->get();

        return view('pc-categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pc-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:pc_categories,nama_kategori',
            'tarif_per_jam' => 'required|integer|min:1000',
            'deskripsi' => 'nullable|string',
        ]);

        PcCategory::create($validated);

        return redirect()->route('pc-categories.index')
            ->with('success', 'Kategori PC berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PcCategory $pcCategory)
    {
        return view('pc-categories.edit', compact('pcCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PcCategory $pcCategory)
    {
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('pc_categories', 'nama_kategori')->ignore($pcCategory->id),
            ],
            'tarif_per_jam' => 'required|integer|min:1000',
            'deskripsi' => 'nullable|string',
        ]);

        $pcCategory->update($validated);

        return redirect()->route('pc-categories.index')
            ->with('success', 'Kategori PC berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PcCategory $pcCategory)
    {
        if ($pcCategory->pcs()->exists()) {
            return redirect()->route('pc-categories.index')
                ->with('error', 'Kategori PC tidak dapat dihapus.');
        }

        $pcCategory->delete();

        return redirect()->route('pc-categories.index')
            ->with('success', 'Kategori PC berhasil dihapus.');
    }
}
