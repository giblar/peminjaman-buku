@extends('admin.layouts.app')

@section('title', 'Edit Buku')

@section('content')
<div class="container mx-auto px-4 py-10 max-w-2xl">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-semibold text-gray-800">✏️ Edit Buku</h1>
        <p class="text-sm text-gray-500 mt-1">Perbarui informasi buku yang ada di database.</p>
    </div>

    {{-- Card form --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-8">
        <form method="POST" action="{{ route('admin.buku.update', $buku->id) }}" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Input: Kode Buku --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kode Buku</label>
                <input 
                    type="text" 
                    name="kode_buku" 
                    value="{{ old('kode_buku', $buku->kode_buku) }}" 
                    required
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all"
                >
            </div>

            {{-- Input: Judul --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Judul</label>
                <input 
                    type="text" 
                    name="judul" 
                    value="{{ old('judul', $buku->judul) }}" 
                    required
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all"
                >
            </div>

            {{-- Select: Kategori --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                <div class="flex gap-2">
                    <select 
                        name="kategori_id" 
                        id="kategoriSelect"
                        class="flex-1 px-4 py-2.5 rounded-lg border border-gray-300 bg-white focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all"
                    >
                        <option value="">Pilih Kategori</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id', $buku->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    <button 
                        type="button" 
                        id="addKategoriBtn"
                        class="px-4 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-all flex items-center gap-2"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        +
                    </button>
                </div>
            </div>

            {{-- Select: Status --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select 
                    name="status" 
                    required
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 bg-white focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all"
                >
                    <option value="tersedia" {{ $buku->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="dipinjam" {{ $buku->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                </select>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('admin.buku') }}" 
                   class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-lg text-sm font-medium transition-all border border-gray-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 19l-7-7 7-7" />
                    </svg>
                    Batal
                </a>
                <button 
                    type="submit" 
                    class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium shadow-sm transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 13l4 4L19 7" />
                    </svg>
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Tambah Kategori --}}
<div id="kategoriModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 w-full max-w-md mx-4">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Tambah Kategori Baru</h3>
        <form id="kategoriForm">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kategori</label>
                    <input 
                        type="text" 
                        name="nama_kategori" 
                        id="namaKategori"
                        required
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi (Opsional)</label>
                    <textarea 
                        name="deskripsi" 
                        id="deskripsiKategori"
                        rows="3"
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all"
                    ></textarea>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button 
                    type="button" 
                    id="cancelKategoriBtn"
                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-all"
                >
                    Batal
                </button>
                <button 
                    type="submit" 
                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-all"
                >
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const addKategoriBtn = document.getElementById('addKategoriBtn');
    const kategoriModal = document.getElementById('kategoriModal');
    const cancelKategoriBtn = document.getElementById('cancelKategoriBtn');
    const kategoriForm = document.getElementById('kategoriForm');
    const kategoriSelect = document.getElementById('kategoriSelect');

    // Open modal
    addKategoriBtn.addEventListener('click', function() {
        kategoriModal.classList.remove('hidden');
        kategoriModal.classList.add('flex');
    });

    // Close modal
    cancelKategoriBtn.addEventListener('click', function() {
        kategoriModal.classList.add('hidden');
        kategoriModal.classList.remove('flex');
        kategoriForm.reset();
    });

    // Close modal when clicking outside
    kategoriModal.addEventListener('click', function(e) {
        if (e.target === kategoriModal) {
            kategoriModal.classList.add('hidden');
            kategoriModal.classList.remove('flex');
            kategoriForm.reset();
        }
    });

    // Submit kategori form
    kategoriForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('{{ route("admin.kategori.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Add new option to select
                const newOption = document.createElement('option');
                newOption.value = data.kategori.id;
                newOption.textContent = data.kategori.nama_kategori;
                newOption.selected = true;
                kategoriSelect.appendChild(newOption);
                
                // Close modal
                kategoriModal.classList.add('hidden');
                kategoriModal.classList.remove('flex');
                kategoriForm.reset();
                
                // Show success message
                alert('Kategori berhasil ditambahkan!');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menambah kategori');
        });
    });
});
</script>
@endsection
