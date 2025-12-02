<?php
// app/Http/Controllers/GejalaController.php
namespace App\Http\Controllers;

use App\Models\Gejala;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class GejalaController extends Controller
{
    /**
     * Display a listing of gejala
     */
    public function index(): View
    {
        $gejala = Gejala::orderBy('kode_gejala')->get();
        return view('admin.gejala.index', compact('gejala'));
    }

    /**
     * Show the form for creating a new gejala
     */
    public function create(): View
    {
        return view('admin.gejala.create');
    }

    /**
     * Store a newly created gejala in storage
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'kode_gejala' => 'required|unique:gejala,kode_gejala',
            'nama_gejala' => 'required|string|max:255',
            'deskripsi_gejala' => 'required|string',
        ]);

        Gejala::create($request->all());

        return redirect()->route('gejala.index')
            ->with('success', 'Gejala berhasil ditambahkan.');
    }

    /**
     * Display the specified gejala
     */
    public function show(Gejala $gejala): View
    {
        return view('admin.gejala.show', compact('gejala'));
    }

    /**
     * Show the form for editing the specified gejala
     */
    public function edit(Gejala $gejala): View
    {
        return view('admin.gejala.edit', compact('gejala'));
    }

    /**
     * Update the specified gejala in storage
     */
    public function update(Request $request, Gejala $gejala): RedirectResponse
    {
        $request->validate([
            'kode_gejala' => 'required|unique:gejala,kode_gejala,' . $gejala->id_gejala . ',id_gejala',
            'nama_gejala' => 'required|string|max:255',
            'deskripsi_gejala' => 'required|string',
        ]);

        $gejala->update($request->all());

        return redirect()->route('gejala.index')
            ->with('success', 'Gejala berhasil diperbarui.');
    }

    /**
     * Remove the specified gejala from storage
     */
    public function destroy(Gejala $gejala): RedirectResponse
    {
        $gejala->delete();

        return redirect()->route('gejala.index')
            ->with('success', 'Gejala berhasil dihapus.');
    }
}