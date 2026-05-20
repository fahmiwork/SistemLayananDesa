<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequirement;
use Illuminate\Http\Request;

class RequirementController extends Controller
{
    public function index()
    {
        $requirements = ServiceRequirement::all();
        return view('admin.requirements.index', compact('requirements'));
    }

   public function store(Request $request)
{
    // 1. Tampung hasil validasi ke dalam variabel $validated
    $validated = $request->validate([
        'name'               => 'required|string|max:255',
        'allowed_extensions' => 'required|string',
        'max_size_kb'        => 'required|integer|min:512',
    ]);

    // 2. Sekarang variabel $validated sudah berisi data bersih (tanpa bawaan _token)
    ServiceRequirement::create($validated);

    return redirect()->back()->with('success', 'Form File Persyaratan berhasil ditambahkan!');
}
    // FITUR UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'allowed_extensions' => 'required|string',
            'max_size_kb' => 'required|integer|min:512',
        ]);

        $requirement = ServiceRequirement::findOrFail($id);
        $requirement->update($request->all());

        return redirect()->back()->with('success', 'Form File Persyaratan berhasil diperbarui!');
    }

    // FITUR DELETE
    public function destroy($id)
    {
        $requirement = ServiceRequirement::findOrFail($id);
        $requirement->delete();

        return redirect()->back()->with('success', 'Form File Persyaratan berhasil dihapus!');
    }
}