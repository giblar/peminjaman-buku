@extends('admin.layouts.app')

@section('content')
<div class="container max-w-7xl mx-auto sm:px-6 lg:px-8 py-6">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 bg-white border-b border-gray-200">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-semibold">QR Code - {{ $user->name }}</h2>
                <a href="{{ route('admin.user') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Kembali
                </a>
            </div>
            
            <div class="flex flex-col items-center justify-center space-y-4">
                <div class="border p-4 rounded-lg shadow-md">
                    <img src="data:image/png;base64,{{ $qrCode }}" alt="QR Code" class="w-64 h-64">
                </div>
                <div class="text-center">
                    <p class="text-lg font-semibold">{{ $user->name }}</p>
                    <p class="text-gray-600">{{ $user->email }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection