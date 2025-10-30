<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite('resources/css/app.css')
    <title>Perpustakaan - Daftar Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body class="bg-gray-50 min-h-screen">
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
                    <a href="{{ route('peminjaman.index') }}" class="flex items-center px-1 py-1 text-[8px] md:text-lg md:px-2 md:py-2 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition">
                        <i class="bx bx-book-reader mr-2"></i>
                        <span>Buku Saya (<span class="buku-saya-counter">{{ auth()->user()->peminjaman()->where('status_pinjam', 'dipinjam')->count() }}</span>)</span>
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

            <!-- Search and Filter Section -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <form action="{{ route('buku.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="relative">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Cari judul atau kode buku..."
                               class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                        <i class="bx bx-search absolute left-3 top-2.5 text-gray-400"></i>
                    </div>
                    
                    <div>
                        <select name="kategori_id" 
                                class="w-full border border-gray-300 rounded-lg py-2 px-4 focus:ring-primary-500 focus:border-primary-500">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <select name="status" 
                                class="w-full border border-gray-300 rounded-lg py-2 px-4 focus:ring-primary-500 focus:border-primary-500">
                            <option value="">Semua Status</option>
                            <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        </select>
                    </div>

                    <div>
                        <button type="submit" 
                                class="w-full bg-primary-500 text-white py-2 px-4 rounded-lg hover:bg-primary-600 transition">
                            Filter Buku
                        </button>
                    </div>
                </form>
            </div>

            <!-- Books Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse ($bukus as $buku)
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
                        <div class="aspect-w-3 aspect-h-4 bg-gray-200">
                            @if($buku->gambar)
                                <img src="{{ asset('storage/'.$buku->gambar) }}" 
                                     alt="{{ $buku->judul }}" 
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="bx bx-book text-6xl text-gray-400"></i>
                                </div>
                            @endif
                        </div>
                        <div class="p-4">
                            <div class="flex justify-between items-start mb-2">
                                <h2 class="font-semibold text-gray-800 line-clamp-2">{{ $buku->judul }}</h2>
                                <span class="status-badge px-2 py-1 text-xs rounded-full {{ $buku->status == 'tersedia' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($buku->status) }}
                                </span>
                            </div>
                            <div class="space-y-2">
                                <p class="text-sm text-gray-600">
                                    <i class="bx bx-bookmark mr-1"></i>
                                    Kode: {{ $buku->kode_buku }}
                                </p>
                                @if($buku->kategori)
                                    <p class="text-sm text-gray-600">
                                        <i class="bx bx-category mr-1"></i>
                                        {{ $buku->kategori->nama_kategori }}
                                    </p>
                                @endif
                            </div>
                            <div class="mt-4">
                                @if ($buku->status == 'tersedia')
                                    <button type="button" 
                                            onclick="konfirmasiPinjam({{ $buku->id }})"
                                            class="w-full bg-primary-500 text-white py-2 px-4 rounded-lg hover:bg-primary-600 transition flex items-center justify-center"
                                            id="btn-pinjam-{{ $buku->id }}">
                                        <i class="bx bx-book-add mr-2"></i>
                                        <span>Pinjam Buku</span>
                                    </button>
                                @else
                                    <button disabled 
                                            class="w-full bg-gray-100 text-gray-400 py-2 px-4 rounded-lg cursor-not-allowed flex items-center justify-center">
                                        <i class="bx bx-time mr-2"></i>
                                        Sedang Dipinjam
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <i class="bx bx-library text-6xl text-gray-400 mb-4"></i>
                        <p class="text-gray-500">Tidak ada buku yang ditemukan</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <style>
        .primary-500 { color: #3B82F6; }
        .bg-primary-500 { background-color: #3B82F6; }
        .bg-primary-600 { background-color: #2563EB; }
        .hover\:bg-primary-600:hover { background-color: #2563EB; }
        .border-primary-500 { border-color: #3B82F6; }
        .focus\:ring-primary-500:focus { --tw-ring-color: #3B82F6; }
        .focus\:border-primary-500:focus { border-color: #3B82F6; }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Animasi status */
        .status-badge {
            transition: all 0.3s ease-in-out;
        }

        /* Animasi buku */
        @keyframes moveToCart {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(0.8) translateY(-20px);
                opacity: 0.8;
            }
            100% {
                transform: scale(0) translateY(-50px) translateX(50px);
                opacity: 0;
            }
        }

        .book-borrowed {
            animation: moveToCart 0.8s ease-in-out forwards;
        }
    </style>

    <script>
        // Setup axios
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function konfirmasiPinjam(bukuId) {
            Swal.fire({
                title: 'Konfirmasi Peminjaman',
                text: "Apakah kamu yakin ingin meminjam buku ini?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3B82F6',
                cancelButtonColor: '#EF4444',
                confirmButtonText: 'Ya, pinjam!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    pinjamBuku(bukuId);
                }
            });
        }

        async function pinjamBuku(bukuId) {
            const button = document.getElementById(`btn-pinjam-${bukuId}`);
            const buttonText = button.querySelector('span');
            const card = button.closest('.bg-white');
            
            try {
                // Update tombol ke loading state
                button.disabled = true;
                buttonText.innerHTML = '⏳ Memproses...';
                
                // Kirim request ke server
                const response = await axios.post(`/pinjam/${bukuId}`, {});
                
                // Animasi kartu buku
                card.classList.add('book-borrowed');
                
                // Tampilkan notifikasi sukses
                setTimeout(() => {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Buku berhasil dipinjam ✅',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    
                    // Update status buku
                    const statusBadge = card.querySelector('.status-badge');
                    statusBadge.classList.remove('bg-green-100', 'text-green-800');
                    statusBadge.classList.add('bg-red-100', 'text-red-800');
                    statusBadge.textContent = 'Dipinjam';
                    
                    // Update tombol
                    button.outerHTML = `
                        <button disabled class="w-full bg-gray-100 text-gray-400 py-2 px-4 rounded-lg cursor-not-allowed flex items-center justify-center">
                            <i class="bx bx-time mr-2"></i>
                            Sedang Dipinjam
                        </button>
                    `;
                    
                    // Update counter di navbar
                    const counter = document.querySelector('.buku-saya-counter');
                    if (counter) {
                        counter.textContent = parseInt(counter.textContent) + 1;
                    }
                    
                    // Remove animasi setelah selesai
                    card.classList.remove('book-borrowed');
                }, 800);
                
            } catch (error) {
                console.error('Error:', error);
                button.disabled = false;
                buttonText.innerHTML = '<i class="bx bx-book-add mr-2"></i>Pinjam Buku';
                
                Swal.fire({
                    title: 'Error!',
                    text: error.response?.data?.message || 'Terjadi kesalahan saat memproses peminjaman',
                    icon: 'error',
                    confirmButtonColor: '#3B82F6'
                });
            }
        }
    </script>
</body>
</html>
