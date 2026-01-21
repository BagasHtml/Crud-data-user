<?php

namespace App\Http\Controllers;

use App\Models\Data;
use Illuminate\Http\Request;

class dataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Data::all();
        return view("data", compact("data"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'umur' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required'
        ]);

        Data::create($request->all());

        return redirect()->route("halaman")->with("success", 'data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('data');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Data::findOrFail($id);
        return view("edit", compact("data"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            "nama" => "required",
            "umur" => "required",
            "alamat" => "required",
            "no_telp" => "required"
        ]);

        $data = Data::findOrFail($id);
        $data->update([
            "nama" => $request->nama,
            "umur" => $request->umur,
            "alamat" => $request->alamat,
            "notelp" => $request->no_telp
        ]);

        return redirect()->route("halaman")->with('success', 'data berhasil di update!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Data::findOrFail($id);
        $data->delete();
        return redirect()->back()->with("success", "Data berhasil dihapus");
    }
}
