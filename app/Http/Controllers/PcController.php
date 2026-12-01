<?php

namespace App\Http\Controllers;

use App\Models\Pc;
use App\Models\PcCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PcController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pcs = Pc::with('category')
            ->orderBy('kode_pc')
            ->get();

        return view('pcs.index', compact('pcs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = PcCategory::orderBy('tarif_per_jam')->get();

        return view('pcs.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_pc' => 'required|string|max:20|unique:pcs,kode_pc',
            'pc_category_id' => 'required|integer|exists:pc_categories,id',
            'spesifikasi' => 'nullable|string',
            'status' => 'required|in:tersedia,maintenance',
        ]);

        Pc::create($validated);

        return redirect()->route('pcs.index')
            ->with('success', 'Unit PC berhasil ditambahkan.');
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
    public function edit(Pc $pc)
    {
        $categories = PcCategory::orderBy('tarif_per_jam')->get();

        return view('pcs.edit', compact('pc', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pc $pc)
    {
        $rules = [
            'kode_pc' => [
                'required',
                'string',
                'max:20',
                Rule::unique('pcs', 'kode_pc')->ignore($pc->id),
            ],
            'pc_category_id' => 'required|integer|exists:pc_categories,id',
            'spesifikasi' => 'nullable|string',
        ];

        if ($pc->status !== 'digunakan') {
            $rules['status'] = 'required|in:tersedia,maintenance';
        }

        $validated = $request->validate($rules);

        if ($pc->status === 'digunakan') {
            $validated['status'] = 'digunakan';
        }

        $pc->update($validated);

        return redirect()->route('pcs.index')
            ->with('success', 'Data unit PC berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pc $pc)
    {
        if ($pc->status === 'digunakan') {
            return redirect()->route('pcs.index')
                ->with('error', 'Unit PC sedang digunakan dan tidak dapat dihapus.');
        }

        if ($pc->billingSessions()->exists()) {
            return redirect()->route('pcs.index')
                ->with('error', 'Unit PC tidak dapat dihapus karena memiliki riwayat sesi billing.');
        }

        $pc->delete();

        return redirect()->route('pcs.index')
            ->with('success', 'Unit PC berhasil dihapus.');
    }
}
