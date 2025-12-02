<?php

namespace App\Http\Controllers;

use App\Models\Penyakit;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PenyakitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $penyakit = Penyakit::latest()->get();
        return view('admin.penyakit.index', compact('penyakit'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.penyakit.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_penyakit' => 'required|string|max:255|unique:penyakit,nama_penyakit',
            'deskripsi' => 'required|string',
            'solusi' => 'required|string',
        ]);

        Penyakit::create($validated);

        return redirect()->route('penyakit.index')
            ->with('success', 'Penyakit berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Penyakit $penyakit): View
    {
        return view('admin.penyakit.show', compact('penyakit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Penyakit $penyakit): View
    {
        return view('admin.penyakit.edit', compact('penyakit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penyakit $penyakit): RedirectResponse
    {
        $validated = $request->validate([
            'nama_penyakit' => 'required|string|max:255|unique:penyakit,nama_penyakit,' . $penyakit->id,
            'deskripsi' => 'required|string',
            'solusi' => 'required|string',
        ]);

        $penyakit->update($validated);

        return redirect()->route('penyakit.index')
            ->with('success', 'Penyakit berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penyakit $penyakit): RedirectResponse
    {
        $penyakit->delete();

        return redirect()->route('penyakit.index')
            ->with('success', 'Penyakit berhasil dihapus.');
    }
}