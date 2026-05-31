<?php
namespace App\Http\Controllers;

use App\Models\Kondisi;
use Illuminate\Http\Request;

class KondisiController extends Controller
{
    public function index()
    {
        $kondisis = Kondisi::orderBy('nama')->paginate(10);
        return view('kondisi.index', compact('kondisis'));
    }

    public function create()
    {
        return view('kondisi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:50|unique:kondisis,nama',
        ]);

        Kondisi::create($request->only('nama'));

        return redirect()->route('kondisi.index')
            ->with('success', 'Kondisi berhasil ditambahkan.');
    }

    public function edit(Kondisi $kondisi)
    {
        return view('kondisi.edit', compact('kondisi'));
    }

    public function update(Request $request, Kondisi $kondisi)
    {
        $request->validate([
            'nama' => 'required|max:50|unique:kondisis,nama,' . $kondisi->id,
        ]);

        $kondisi->update($request->only('nama'));

        return redirect()->route('kondisi.index')
            ->with('success', 'Kondisi berhasil diperbarui.');
    }

    public function destroy(Kondisi $kondisi)
    {
        if ($kondisi->inventaris()->count() > 0) {
            return redirect()->route('kondisi.index')
                ->with('error', 'Kondisi tidak bisa dihapus karena masih digunakan.');
        }

        $kondisi->delete();

        return redirect()->route('kondisi.index')
            ->with('success', 'Kondisi berhasil dihapus.');
    }
}