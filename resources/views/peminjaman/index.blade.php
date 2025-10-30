<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite('resources/css/app.css')
    <title>Buku yang Dipinjam</title>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-white shadow-sm border-b border-gray-100 fixed w-full z-10">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('buku.index') }}" class="flex items-center">
                        <i class="bx bxs-book text-primary-500 text-2xl mr-2"></i>
                        <span class="text-xl font-semibold text-gray-800">Perpustakaan Digital</span>
                    </a>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('buku.index') }}" class="flex items-center px-4 py-2 text-gray-600 hover:text-primary-500 transition">
                        <i class="bx bx-library mr-2"></i>
                        <span>Daftar Buku</span>
                    </a>
                    <div class="flex items-center gap-2 text-gray-600">
                        <img src="{{ auth()->user()->profile_photo ? asset('storage/' . auth()->user()->profile_photo) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}" 
                             class="w-8 h-8 rounded-full" alt="Profile">
                        <span>{{ auth()->user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-red-500">
                            <i class="bx bx-log-out text-xl"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="pt-20 pb-8">
        <div class="container mx-auto px-4">
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                    <p class="font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                    <p class="font-medium">{{ session('error') }}</p>
                </div>
            @endif

            <!-- Stats Section -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-center space-x-4 p-4 bg-blue-50 rounded-lg">
                        <div class="flex-shrink-0">
                            <i class="bx bx-book text-3xl text-primary-500"></i>
                        </div>
                        <div>
                            <p class="text-gray-500">Buku Dipinjam</p>
                            <p class="text-2xl font-semibold text-gray-800">{{ $peminjamans->count() }}/2</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4 p-4 bg-green-50 rounded-lg">
                        <div class="flex-shrink-0">
                            <i class="bx bx-time text-3xl text-green-500"></i>
                        </div>
                        <div>
                            <p class="text-gray-500">Sisa Kuota Peminjaman</p>
                            <p class="text-2xl font-semibold text-gray-800">{{ 2 - $peminjamans->count() }} Buku</p>
                        </div>
                    </div>
                </div>
            </div>

            @if($peminjamans->count() == 0)
                <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                    <div class="mb-6">
                        <i class="bx bx-book-open text-6xl text-gray-300"></i>
                    </div>
                    <h3 class="text-xl font-medium text-gray-700 mb-2">Belum Ada Buku yang Dipinjam</h3>
                    <p class="text-gray-500 mb-6">Anda belum meminjam buku apapun saat ini.</p>
                    <a href="{{ route('buku.index') }}" 
                       class="inline-flex items-center px-6 py-3 bg-primary-500 text-white font-medium rounded-lg hover:bg-primary-600 transition">
                        <i class="bx bx-book-add mr-2"></i>
                        Pinjam Buku Sekarang
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($peminjamans as $peminjaman)
                        <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
                            <div class="aspect-w-3 aspect-h-4 bg-gray-200">
                                @if($peminjaman->buku->gambar)
                                    <img src="{{ asset('storage/'.$peminjaman->buku->gambar) }}" 
                                         alt="{{ $peminjaman->buku->judul }}" 
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <i class="bx bx-book text-6xl text-gray-400"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-4">
                                    <h2 class="font-semibold text-gray-800 line-clamp-2">{{ $peminjaman->buku->judul }}</h2>
                                    @if($peminjaman->buku->kategori)
                                        <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">
                                            {{ $peminjaman->buku->kategori->nama_kategori }}
                                        </span>
                                    @endif
                                </div>
                                <div class="space-y-2 mb-4">
                                    <p class="text-sm text-gray-600 flex items-center">
                                        <i class="bx bx-bookmark mr-2"></i>
                                        Kode: {{ $peminjaman->buku->kode_buku }}
                                    </p>
                                    <p class="text-sm text-gray-600 flex items-center">
                                        <i class="bx bx-calendar mr-2"></i>
                                        Dipinjam: {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}
                                    </p>
                                </div>
                                <button onclick="konfirmasiKembalikan({{ $peminjaman->id }})" 
                                        class="w-full bg-green-500 text-white py-2 px-4 rounded-lg hover:bg-green-600 transition flex items-center justify-center"
                                        id="btn-kembalikan-{{ $peminjaman->id }}">
                                    <i class="bx bx-check-circle mr-2"></i>
                                    <span>Kembalikan Buku</span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <style>
        .primary-500 { color: #3B82F6; }
        .bg-primary-500 { background-color: #3B82F6; }
        .bg-primary-600 { background-color: #2563EB; }
        .hover\:bg-primary-600:hover { background-color: #2563EB; }
        .border-primary-500 { border-color: #3B82F6; }
        .text-primary-500 { color: #3B82F6; }
        .hover\:text-primary-500:hover { color: #3B82F6; }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        @keyframes returnBook {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(0.8) translateY(-20px);
                opacity: 0.8;
            }
            100% {
                transform: scale(0);
                opacity: 0;
            }
        }
        .book-returned {
            animation: returnBook 0.5s ease-in-out forwards;
        }
    </style>

    <script>
        // Setup axios
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function konfirmasiKembalikan(peminjamanId) {
            Swal.fire({
                title: 'Konfirmasi Pengembalian',
                text: "Apakah kamu yakin ingin mengembalikan buku ini?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#22C55E',
                cancelButtonColor: '#EF4444',
                confirmButtonText: 'Ya, kembalikan!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    kembalikanBuku(peminjamanId);
                }
            });
        }

        async function kembalikanBuku(peminjamanId) {
            const button = document.getElementById(`btn-kembalikan-${peminjamanId}`);
            const buttonText = button.querySelector('span');
            const card = button.closest('.bg-white');
            
            try {
                // Update tombol ke loading state
                button.disabled = true;
                buttonText.innerHTML = '⏳ Memproses...';
                
                // Kirim request ke server
                const response = await axios.post(`/peminjaman/${peminjamanId}/kembalikan`);
                
                // Animasi kartu buku
                card.classList.add('book-returned');
                
                // Tampilkan notifikasi sukses
                setTimeout(() => {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Buku berhasil dikembalikan ✅',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        // Reload halaman setelah animasi selesai
                        window.location.reload();
                    });
                }, 500);
                
            } catch (error) {
                console.error('Error:', error);
                button.disabled = false;
                buttonText.innerHTML = '<i class="bx bx-check-circle mr-2"></i>Kembalikan Buku';
                
                Swal.fire({
                    title: 'Error!',
                    text: error.response?.data?.message || 'Terjadi kesalahan saat mengembalikan buku',
                    icon: 'error',
                    confirmButtonColor: '#3B82F6'
                });
            }
        }
    </script>
</body>
</html>
