@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-800">Kirim Tiket Baru</h2>
        <p class="text-slate-500">Isi detail di bawah ini agar tim kami dapat membantu Anda lebih cepat.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <form action="{{ route('tickets.store') }}" method="POST" class="p-8">
            @csrf
            
            <div class="mb-6">
                <label for="title" class="block text-sm font-semibold text-slate-700 mb-2">Judul Masalah</label>
                <div class="relative">
                    <input type="text" 
                        name="title" 
                        id="title"
                        placeholder="Contoh: Gagal memuat halaman dashboard" 
                        value="{{ old('title') }}"
                        class="w-full pl-4 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-200 @error('title') border-red-500 @enderror">
                </div>
                @error('title')
                    <p class="text-red-500 text-xs mt-2 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="mb-8">
                <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi Detail</label>
                <textarea 
                    name="description" 
                    id="description"
                    rows="5" 
                    placeholder="Ceritakan kendala Anda secara lengkap di sini..."
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-200 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-2 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="flex items-center justify-end space-x-4 pt-4 border-t border-slate-100">
                <a href="{{ route('tickets.index') }}" class="text-slate-500 hover:text-slate-700 font-medium transition">
                    Batal
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold transition-all duration-300 shadow-lg shadow-blue-200 hover:shadow-blue-300 transform hover:-translate-y-0.5">
                    Kirim Tiket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection