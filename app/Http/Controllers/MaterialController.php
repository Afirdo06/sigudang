<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['q' => ['nullable', 'string', 'max:100']]);

        $materials = Material::query()
            ->when($request->input('q'), function ($query, $term) {
                $query->where(fn ($q) => $q
                    ->where('code', 'like', "%{$term}%")
                    ->orWhere('name', 'like', "%{$term}%"));
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('materials.index', [
            'materials' => $materials,
            'trashedCount' => Material::onlyTrashed()->count(),
        ]);
    }

    public function create()
    {
        return view('materials.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $material = Material::create($data);
        ActivityLog::record('tambah-bahan', "Menambah bahan {$material->code} - {$material->name}");

        return redirect()->route('materials.index')->with('status', 'Bahan berhasil ditambahkan.');
    }

    public function edit(Material $material)
    {
        return view('materials.edit', compact('material'));
    }

    public function update(Request $request, Material $material)
    {
        $data = $this->validated($request, $material);

        $material->update($data);
        ActivityLog::record('ubah-bahan', "Mengubah bahan {$material->code} - {$material->name}");

        return redirect()->route('materials.index')->with('status', 'Bahan berhasil diperbarui.');
    }

    public function destroy(Material $material)
    {
        $material->delete();
        ActivityLog::record('hapus-bahan', "Menghapus bahan {$material->code} - {$material->name}");

        return redirect()->route('materials.index')->with('status', 'Bahan dipindahkan ke daftar terhapus.');
    }

    public function trashed()
    {
        $materials = Material::onlyTrashed()->orderByDesc('deleted_at')->paginate(20);

        return view('materials.trashed', compact('materials'));
    }

    public function restore(int $id)
    {
        $material = Material::onlyTrashed()->findOrFail($id);
        $material->restore();
        ActivityLog::record('pulihkan-bahan', "Memulihkan bahan {$material->code} - {$material->name}");

        return back()->with('status', 'Bahan berhasil dipulihkan.');
    }

    private function validated(Request $request, ?Material $material = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('materials', 'code')->ignore($material?->id)],
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:20'],
            'min_stock' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999999'],
        ]);
    }
}
