<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    // Halaman utama pelanggan (welcome.blade.php) dengan Filter Pencarian & Pagination
    public function katalogPelanggan(Request $request)
    {
        $query = Menu::where('is_available', true);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $menus = $query->latest()->paginate(6)->withQueryString();

        return view('welcome', compact('menus'));
    }

    // Menampilkan daftar menu di dashboard admin
    public function index()
    {
        $menus = Menu::all();
        return view('admin.menu.index', compact('menus'));
    }

    // Menampilkan form tambah menu
    public function create()
    {
        return view('admin.menu.create');
    }

    // Menyimpan data menu baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_available' => 'nullable|boolean',
        ]);

        $validated['is_available'] = $request->boolean('is_available');

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->encodeGambar($request->file('gambar'));
        }

        Menu::create($validated);

        return redirect()
            ->route('menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    // Menampilkan form edit menu
    public function edit(Menu $menu)
    {
        return view('admin.menu.edit', compact('menu'));
    }

    // Memperbarui data menu di database
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_available' => 'nullable|boolean',
        ]);

        $validated['is_available'] = $request->boolean('is_available');

        if ($request->hasFile('gambar')) {
            $gambarLama = $menu->gambar;

            $validated['gambar'] = $this->encodeGambar($request->file('gambar'));

            if ($gambarLama && !str_starts_with($gambarLama, 'data:image')) {
                Storage::disk('public')->delete($gambarLama);
            }
        }

        $menu->update($validated);

        return redirect()
            ->route('menu.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    // Menghapus menu dari database
    public function destroy(Menu $menu)
    {
        $gambar = $menu->gambar;

        $menu->delete();

        if ($gambar && !str_starts_with($gambar, 'data:image')) {
            Storage::disk('public')->delete($gambar);
        }

        return redirect()
            ->route('menu.index')
            ->with('success', 'Menu berhasil dihapus.');
    }

    // Ubah file gambar menjadi Data URI Base64 agar permanen di MySQL
    private function encodeGambar(UploadedFile $file): string
    {
        $mime = $file->getMimeType() ?: 'image/jpeg';
        $base64 = base64_encode(file_get_contents($file->getRealPath()));

        return "data:{$mime};base64,{$base64}";
    }
}
