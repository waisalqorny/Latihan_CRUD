<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Models\Keahlian; // <-- KITA PAKAI MODEL INI

class CrudController extends Controller
{
    /**
     * Cek login di setiap method.
     */
    private function checkLogin()
    {
        if (!session('user')) {
            return redirect()->route('login');
        }
        return null;
    }

    public function index()
    {
        if ($redirect = $this->checkLogin()) return $redirect;

        // VERSI BARU: Ambil data dari Database, urutkan dari yang terbaru
        $data = Keahlian::latest()->get(); 
        
        return view('crud.index', compact('data'));
    }

    public function create()
    {
        if ($redirect = $this->checkLogin()) return $redirect;
        return view('crud.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkLogin()) return $redirect;

        $request->validate([
            'nama' => 'required|string|max:100',
            'keahlian' => 'required|string|max:100',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $fotoName = null;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            // Kita pakai time() agar nama file unik
            $fotoName = time() . '.' . $file->extension(); 
            $file->move(public_path('uploads'), $fotoName);
        }

        // VERSI BARU: Simpan data ke Database menggunakan Model
        Keahlian::create([
            'nama' => $request->nama,
            'keahlian' => $request->keahlian,
            'foto' => $fotoName
        ]);

        return redirect()->route('crud.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        if ($redirect = $this->checkLogin()) return $redirect;

        // VERSI BARU: Cari data di DB berdasarkan ID.
        // findOrFail() akan otomatis error 404 jika data tidak ada.
        $item = Keahlian::findOrFail($id); 
        
        return view('crud.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->checkLogin()) return $redirect;

        $request->validate([
            'nama' => 'required|string|max:100',
            'keahlian' => 'required|string|max:100',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // VERSI BARU: Cari data yang mau di-update
        $item = Keahlian::findOrFail($id);

        // Update nama dan keahlian
        $item->nama = $request->nama;
        $item->keahlian = $request->keahlian;
        
        if ($request->hasFile('foto')) {
            // Hapus file lama jika ada
            if ($item->foto && File::exists(public_path('uploads/' . $item->foto))) {
                File::delete(public_path('uploads/' . $item->foto));
            }

            // Upload file baru
            $file = $request->file('foto');
            $fotoName = time() . '.' . $file->extension();
            $file->move(public_path('uploads'), $fotoName);
            
            $item->foto = $fotoName; // Update nama file di data
        }
        
        // VERSI BARU: Simpan perubahan ke database
        $item->save(); 

        return redirect()->route('crud.index')->with('success', 'Data berhasil diupdate!');
    }

    public function delete($id)
    {
        if ($redirect = $this->checkLogin()) return $redirect;

        // VERSI BARU: Cari data yang mau dihapus
        $item = Keahlian::findOrFail($id);
        
        // Hapus file foto jika ada
        if (!empty($item->foto) && File::exists(public_path('uploads/' . $item->foto))) {
            File::delete(public_path('uploads/' . $item->foto));
        }

        // VERSI BARU: Hapus data dari database
        $item->delete(); 

        return redirect()->route('crud.index')->with('success', 'Data berhasil dihapus!');
    }
}