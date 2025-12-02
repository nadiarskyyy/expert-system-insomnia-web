<?php

namespace App\Http\Controllers;

use App\Models\Rule;
use App\Models\Penyakit;
use App\Models\Gejala;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RuleController extends Controller
{
    public function index(): View
    {
        $rules = Rule::with(['penyakit', 'gejala'])->get();
        return view('admin.rules.index', compact('rules'));
    }

    public function create(): View
    {
        $penyakit = Penyakit::all();
        $gejala = Gejala::all();
        return view('admin.rules.create', compact('penyakit', 'gejala'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'id_penyakit' => 'required|exists:penyakit,id_penyakit',
            'id_gejala' => 'required|exists:gejala,id_gejala',
            'bobot' => 'required|numeric|min:0|max:1',
        ]);

        $existingRule = Rule::where('id_penyakit', $request->id_penyakit)
            ->where('id_gejala', $request->id_gejala)
            ->first();

        if ($existingRule) {
            return redirect()->back()
                ->with('error', 'Rule untuk penyakit dan gejala ini sudah ada.')
                ->withInput();
        }

        Rule::create($request->all());

        return redirect()->route('rules.index')
            ->with('success', 'Rule berhasil ditambahkan.');
    }

    public function show(Rule $rule): View
    {
        $rule->load(['penyakit', 'gejala']);
        return view('admin.rules.show', compact('rule'));
    }

    public function edit(Rule $rule): View
    {
        $penyakit = Penyakit::all();
        $gejala = Gejala::all();
        return view('admin.rules.edit', compact('rule', 'penyakit', 'gejala'));
    }

    public function update(Request $request, Rule $rule): RedirectResponse
    {
        $request->validate([
            'id_penyakit' => 'required|exists:penyakit,id_penyakit',
            'id_gejala' => 'required|exists:gejala,id_gejala',
            'bobot' => 'required|numeric|min:0|max:1',
        ]);

        $rule->update($request->all());

        return redirect()->route('rules.index')
            ->with('success', 'Rule berhasil diperbarui.');
    }

    public function destroy(Rule $rule): RedirectResponse
    {
        $rule->delete();
        return redirect()->route('rules.index')
            ->with('success', 'Rule berhasil dihapus.');
    }
}