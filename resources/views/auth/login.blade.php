<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>Login - Admin Perpustakaan</title>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <style>
        #reader {
            width: 100%;
        }
        #reader video {
            width: 100% !important;
            border-radius: 0.75rem;
        }
    </style>
</head>
<body class="bg-[#ecf5fd] min-h-screen flex items-center justify-center">
    <div class="bg-[#f5fbff] px-8 py-6 rounded-xl border-2 shadow-md w-full max-w-[22rem]">
        <div class="">
            <h1 class="text-xs font-bold text-gray-600 my-4">Scan Barcode ID anda</h1>
            <div class="border-2 rounded-xl overflow-hidden">
                <div id="reader-container" class="hidden">
                    <div id="reader"></div>
                </div>
                <div id="scanner-placeholder" class="flex flex-col items-center justify-center min-h-[200px] cursor-pointer" onclick="startScanner()">
                    <img src="{{ asset('image/qr.svg') }}" alt="barcode" class="w-12 mb-2">
                    <h1 class="text-[#175eee] font-bold text-sm">Klik untuk scan barcode</h1>
                    <p class="text-gray-600 text-xs">atau gunakan login manual</p>
                </div>
            </div>
        </div>

        <form method="POST" action="/login" id="loginForm">
            @csrf
            <div class="mb-4">
                <div class="relative">
                    <input type="email" name="email" id="email" required 
                           class="w-full px-3 py-2 pl-10 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500 my-4 placeholder:text-gray-400 placeholder:text-xs" 
                           placeholder="Ketik email manual">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-semibold mb-2" for="password">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Masukkan PIN (4 digit)
                    </div>
                </label>
                <input type="password" name="password" id="password" required 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500"
>
            </div>
            <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg focus:outline-none focus:shadow-outline transition duration-200 flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                </svg>
                Login
            </button>
            @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-xl mt-4 mb-4 text-center">
                {{ $errors->first() }}
            </div>
        @endif
        </form>
    </div>

    <script>
        let html5QrcodeScanner = null;

        function startScanner() {
            const scannerPlaceholder = document.getElementById('scanner-placeholder');
            const readerContainer = document.getElementById('reader-container');
            
            scannerPlaceholder.classList.add('hidden');
            readerContainer.classList.remove('hidden');

            html5QrcodeScanner = new Html5Qrcode("reader");
            const config = {
                fps: 10,
                qrbox: { width: 250, height: 250 },
                aspectRatio: 1.0
            };

            html5QrcodeScanner.start(
                { facingMode: "environment" },
                config,
                onScanSuccess
            ).catch((err) => {
                console.error(err);
                // Jika kamera gagal diakses, tampilkan pesan error
                alert('Tidak dapat mengakses kamera. Silakan gunakan login manual.');
                stopScanner();
            });
        }

        function stopScanner() {
            if (html5QrcodeScanner) {
                html5QrcodeScanner.stop().then(() => {
                    const scannerPlaceholder = document.getElementById('scanner-placeholder');
                    const readerContainer = document.getElementById('reader-container');
                    
                    scannerPlaceholder.classList.remove('hidden');
                    readerContainer.classList.add('hidden');
                });
            }
        }

        function onScanSuccess(decodedText) {
            // Stop scanner setelah berhasil scan
            stopScanner();
            
            // Set email dari QR code ke input
            document.getElementById('email').value = decodedText;
            
            // Fokus ke input password
            document.getElementById('password').focus();
        }
    </script>
</body>
</html>
