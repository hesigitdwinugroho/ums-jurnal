<?php
namespace App\Http\Controllers;

use App\Models\Fakultas;
use Illuminate\Http\Request;

class FakultasController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:admin');
    }

    public function index()
    {
        $fakultas = Fakultas::all();
        return view('master.fakultas.index', compact('fakultas'));
    }

    public function create()
    {
        return view('master.fakultas.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        Fakultas::create($request->all());
        return redirect()->route('fakultas.index')->with('success', 'Fakultas berhasil ditambah');
    }

    public function edit(Fakultas $fakultas)
    {
        return view('master.fakultas.edit', compact('fakultas'));
    }

    public function update(Request $request, Fakultas $fakultas)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        $fakultas->update($request->all());
        return redirect()->route('fakultas.index')->with('success', 'Fakultas berhasil diupdate');
    }

    public function destroy(Fakultas $fakultas)
    {
        $fakultas->delete();
        return redirect()->route('fakultas.index')->with('success', 'Fakultas berhasil dihapus');
    }
}
