<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\Buku;
use App\Models\User;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\Kategori;

class AdminController extends Controller
{
    /**
     * Check if user is admin
     */
    private function checkAdmin()
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            abort(403, 'Unauthorized');
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->checkAdmin();
        
        // Basic stats
        $countBuku = Buku::count();
        $countUser = User::count();
        $countPeminjaman = Peminjaman::count();

        // Get peminjaman data per month for the last 6 months
        $peminjamanData = Peminjaman::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereRaw('created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $monthLabels = [];
        $peminjamanCounts = [];
        
        // Format data for chart
        foreach ($peminjamanData as $data) {
            $monthLabels[] = date('M', mktime(0, 0, 0, $data->month, 1));
            $peminjamanCounts[] = $data->count;
        }

        // Get book distribution by kategori
        $kategoriData = Buku::selectRaw('kategoris.nama_kategori as kategori, COUNT(*) as count')
            ->join('kategoris', 'bukus.kategori_id', '=', 'kategoris.id')
            ->groupBy('kategoris.id', 'kategoris.nama_kategori')
            ->get();

        $kategoriLabels = $kategoriData->pluck('kategori')->toArray();
        $kategoriCounts = $kategoriData->pluck('count')->toArray();

        return view('admin.index', compact(
            'countBuku', 
            'countUser', 
            'countPeminjaman',
            'monthLabels',
            'peminjamanCounts',
            'kategoriLabels',
            'kategoriCounts'
        ));
    }

    public function manageBuku()
    {
        $this->checkAdmin();
        $bukus = Buku::all();
        return view('admin.buku.index', compact('bukus'));
    }
  

    public function createBuku()
    {
        $this->checkAdmin();
        $kategoris = Kategori::all();
        return view('admin.buku.create', compact('kategoris'));
    }

    public function storeBuku(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'kode_buku' => 'required|unique:bukus,kode_buku',
            'judul' => 'required',
            'status' => 'required|in:tersedia,dipinjam',
        ]);

        Buku::create($request->all());
        return redirect()->route('admin.buku')->with('success', 'Buku berhasil ditambahkan');
    }

    public function editBuku($id)
    {
        $this->checkAdmin();
        $buku = Buku::findOrFail($id);
        $kategoris = Kategori::all();
        return view('admin.buku.edit', compact('buku', 'kategoris'));
    }

    public function updateBuku(Request $request, $id)
    {
        $this->checkAdmin();
        $request->validate([
            'kode_buku' => 'required|unique:bukus,kode_buku,' . $id,
            'judul' => 'required',
            'status' => 'required|in:tersedia,dipinjam',
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($request->all());
        return redirect()->route('admin.buku')->with('success', 'Buku berhasil diupdate');
    }

    public function deleteBuku($id)
    {
        $this->checkAdmin();
        $buku = Buku::findOrFail($id);
        $buku->delete();
        return redirect()->route('admin.buku')->with('success', 'Buku berhasil dihapus');
    }

    public function manageUser()
    {
        $this->checkAdmin();
        $users = User::all();
        return view('admin.user.index', compact('users'));
    }

    public function createUser()
    {
        $this->checkAdmin();
        return view('admin.user.create');
    }

    public function storeUser(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Pastikan nilai is_admin diproses dengan benar
        $is_admin = $request->has('is_admin') ? (int)$request->is_admin : 0;

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => $is_admin,
        ];

        if ($request->hasFile('profile_photo')) {
            $profilePhoto = $request->file('profile_photo');
            $filename = time() . '.' . $profilePhoto->getClientOriginalExtension();
            $path = $profilePhoto->storeAs('profile-photos', $filename, 'public');
            $userData['profile_photo'] = $path;
        }

        User::create($userData);
        return redirect()->route('admin.user')->with('success', 'User berhasil ditambahkan');
    }

    public function editUser($id)
    {
        $this->checkAdmin();
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $this->checkAdmin();
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'is_admin' => $request->is_admin ?? 0,
        ];

        if ($request->filled('password')) {
            $userData['password'] = bcrypt($request->password);
        }

        if ($request->hasFile('profile_photo')) {
            // Hapus foto lama jika ada
            if ($user->profile_photo) {
                \Storage::disk('public')->delete($user->profile_photo);
            }
            
            $profilePhoto = $request->file('profile_photo');
            $filename = time() . '.' . $profilePhoto->getClientOriginalExtension();
            $path = $profilePhoto->storeAs('profile-photos', $filename, 'public');
            $userData['profile_photo'] = $path;
        }

        $user->update($userData);
        return redirect()->route('admin.user')->with('success', 'User berhasil diupdate');
    }

    public function deleteUser($id)
    {
        $this->checkAdmin();
        $user = User::findOrFail($id);
        
        // Hapus foto profil jika ada
        if ($user->profile_photo) {
            \Storage::disk('public')->delete($user->profile_photo);
        }
        
        $user->delete();
        return redirect()->route('admin.user')->with('success', 'User berhasil dihapus');
    }
}
