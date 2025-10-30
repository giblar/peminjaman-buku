@extends('admin.layouts.app')

@section('title', 'Tambah User')

@section('content')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.querySelector('input[name="password"]');
    const confirmInput = document.querySelector('input[name="password_confirmation"]');
    
    // Feedback untuk password
    const passwordFeedback = document.createElement('p');
    passwordFeedback.className = 'text-xs mt-1';
    passwordInput.parentNode.appendChild(passwordFeedback);
    
    // Feedback untuk konfirmasi password
    const confirmFeedback = document.createElement('p');
    confirmFeedback.className = 'text-xs mt-1';
    confirmInput.parentNode.appendChild(confirmFeedback);
    
    // Validasi panjang password dengan delay
    let passwordTimeout;
    passwordInput.addEventListener('input', function() {
        clearTimeout(passwordTimeout);
        passwordTimeout = setTimeout(function() {
            if(passwordInput.value === '') {
                passwordFeedback.textContent = '';
                passwordInput.classList.remove('border-red-500');
            } else if(passwordInput.value.length < 8) {
                passwordFeedback.textContent = 'Password minimal 8 karakter!';
                passwordFeedback.className = 'text-xs mt-1 text-red-600';
                passwordInput.classList.add('border-red-500');
            } else {
                passwordFeedback.textContent = 'Password valid!';
                passwordFeedback.className = 'text-xs mt-1 text-green-600';
                passwordInput.classList.remove('border-red-500');
            }
        }, 500); // Delay 500ms
    });
    
    // Validasi kecocokan password dengan delay
    let confirmTimeout;
    confirmInput.addEventListener('input', function() {
        clearTimeout(confirmTimeout);
        confirmTimeout = setTimeout(function() {
            if(confirmInput.value === '') {
                confirmFeedback.textContent = '';
                confirmInput.classList.remove('border-red-500');
            } else if(passwordInput.value === confirmInput.value) {
                confirmFeedback.textContent = 'Password cocok!';
                confirmFeedback.className = 'text-xs mt-1 text-green-600';
                confirmInput.classList.remove('border-red-500');
            } else {
                confirmFeedback.textContent = 'Password tidak cocok!';
                confirmFeedback.className = 'text-xs mt-1 text-red-600';
                confirmInput.classList.add('border-red-500');
            }
        }, 500); // Delay 500ms
    });
});
</script>
<div class="container mx-auto px-4 py-10 max-w-2xl">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-semibold text-gray-800">👤 Tambah User Baru</h1>
        <p class="text-sm text-gray-500 mt-1">Tambahkan pengguna baru ke dalam sistem perpustakaan.</p>
    </div>

    {{-- Card form --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-8">
        <form method="POST" action="{{ route('admin.user.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- Input: Nama --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                <input 
                    type="text" 
                    name="name" 
                    value="{{ old('name') }}" 
                    required
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all"
                >
            </div>

            {{-- Input: Email --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all"
                >
            </div>

            {{-- Input: Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <input 
                    type="password" 
                    name="password" 
                    required
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all"
                >
            </div>

            {{-- Input: Konfirmasi Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
                <input 
                    type="password" 
                    name="password_confirmation" 
                    required
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all"
                >
            </div>

            {{-- Input: Foto Profil --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto Profil</label>
                <input 
                    type="file" 
                    name="profile_photo" 
                    accept="image/*"
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all"
                >
                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF (Maks. 2MB)</p>
            </div>

            {{-- Select: Role --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                <select 
                    name="is_admin" 
                    required
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 bg-white focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all"
                >
                    <option value="0" {{ old('is_admin') == '0' ? 'selected' : '' }}>User</option>
                    <option value="1" {{ old('is_admin') == '1' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('admin.user') }}" 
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
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
