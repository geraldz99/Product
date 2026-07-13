@extends('layouts.app')

@section('title', 'Edit Berita: ' . $berita->title)

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Back to Show Page -->
    <div>
        <a href="{{ route('berita.show', $berita) }}" class="inline-flex items-center text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Batal & Kembali ke Artikel
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 md:p-8">
        <div class="border-b border-slate-100 pb-5 mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Ubah Berita</h1>
            <p class="text-sm text-slate-500 mt-1">Lakukan penyesuaian data pada form berikut, lalu simpan perubahan Anda.</p>
        </div>

        <form action="{{ route('berita.update', $berita) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div class="space-y-1.5">
                <label for="title" class="text-sm font-semibold text-slate-800">Judul Berita</label>
                <input type="text" name="title" id="title" value="{{ old('title', $berita->title) }}" placeholder="Masukkan judul berita yang menarik..." class="block w-full rounded-xl border @error('title') border-rose-300 focus:ring-rose-100 focus:border-rose-500 @else border-slate-200 focus:ring-indigo-100 focus:border-indigo-500 @enderror py-2.5 px-3.5 text-sm text-slate-900 focus:outline-none focus:ring-2 transition-all duration-200">
                @error('title')
                    <p class="text-xs font-medium text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Category -->
                <div class="space-y-1.5">
                    <label for="category" class="text-sm font-semibold text-slate-800">Kategori</label>
                    <select name="category" id="category" class="block w-full rounded-xl border @error('category') border-rose-300 focus:ring-rose-100 focus:border-rose-500 @else border-slate-200 focus:ring-indigo-100 focus:border-indigo-500 @enderror py-2.5 px-3.5 text-sm text-slate-900 focus:outline-none focus:ring-2 transition-all duration-200">
                        <option value="" disabled>Pilih Kategori</option>
                        <option value="Teknologi" {{ old('category', $berita->category) == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                        <option value="Edukasi" {{ old('category', $berita->category) == 'Edukasi' ? 'selected' : '' }}>Edukasi</option>
                        <option value="Kesehatan" {{ old('category', $berita->category) == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                        <option value="Olahraga" {{ old('category', $berita->category) == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                        <option value="Politik" {{ old('category', $berita->category) == 'Politik' ? 'selected' : '' }}>Politik</option>
                        <option value="Gaya Hidup" {{ old('category', $berita->category) == 'Gaya Hidup' ? 'selected' : '' }}>Gaya Hidup</option>
                    </select>
                    @error('category')
                        <p class="text-xs font-medium text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Author -->
                <div class="space-y-1.5">
                    <label for="author" class="text-sm font-semibold text-slate-800">Nama Penulis</label>
                    <input type="text" name="author" id="author" value="{{ old('author', $berita->author) }}" placeholder="Nama lengkap penulis..." class="block w-full rounded-xl border @error('author') border-rose-300 focus:ring-rose-100 focus:border-rose-500 @else border-slate-200 focus:ring-indigo-100 focus:border-indigo-500 @enderror py-2.5 px-3.5 text-sm text-slate-900 focus:outline-none focus:ring-2 transition-all duration-200">
                    @error('author')
                        <p class="text-xs font-medium text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Content -->
            <div class="space-y-1.5">
                <label for="content" class="text-sm font-semibold text-slate-800">Isi Berita</label>
                <textarea name="content" id="content" rows="8" placeholder="Tuliskan isi berita di sini..." class="block w-full rounded-xl border @error('content') border-rose-300 focus:ring-rose-100 focus:border-rose-500 @else border-slate-200 focus:ring-indigo-100 focus:border-indigo-500 @enderror py-2.5 px-3.5 text-sm text-slate-900 focus:outline-none focus:ring-2 transition-all duration-200">{{ old('content', $berita->content) }}</textarea>
                @error('content')
                    <p class="text-xs font-medium text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Image Upload with Preview -->
            <div class="space-y-1.5">
                <label class="text-sm font-semibold text-slate-800">Gambar Cover</label>
                
                <!-- Preview area (Loaded with existing image by default) -->
                <div id="preview-container" class="relative aspect-video w-full rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 mb-3 shadow-inner">
                    <img id="image-preview" src="{{ str_starts_with($berita->image, 'http') ? $berita->image : asset('storage/' . $berita->image) }}" alt="Preview" class="w-full h-full object-cover">
                    <button type="button" onclick="resetImage()" class="absolute top-3 right-3 p-1.5 bg-black/60 hover:bg-black/80 text-white rounded-lg transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Custom upload area -->
                <div id="upload-box" class="hidden justify-center px-6 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-2xl hover:border-indigo-500 transition-colors cursor-pointer group relative">
                    <input type="file" name="image" id="image" accept="image/*" onchange="previewImage(event)" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    <div class="space-y-1 text-center pointer-events-none">
                        <svg class="mx-auto h-12 w-12 text-slate-400 group-hover:text-indigo-500 transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="flex text-sm text-slate-600 justify-center">
                            <span class="font-semibold text-indigo-600 group-hover:text-indigo-700 transition-colors">Upload file gambar baru</span>
                        </div>
                        <p class="text-xs text-slate-400">PNG, JPG, JPEG, atau WEBP (Maksimal 2MB)</p>
                    </div>
                </div>
                <!-- Warning helper text -->
                <p id="image-helper" class="text-xs text-slate-400 mt-1">Biarkan kosong jika tidak ingin mengubah gambar cover saat ini.</p>
                @error('image')
                    <p class="text-xs font-medium text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Status -->
                <div class="space-y-1.5">
                    <label for="status" class="text-sm font-semibold text-slate-800">Status</label>
                    <select name="status" id="status" class="block w-full rounded-xl border @error('status') border-rose-300 focus:ring-rose-100 focus:border-rose-500 @else border-slate-200 focus:ring-indigo-100 focus:border-indigo-500 @enderror py-2.5 px-3.5 text-sm text-slate-900 focus:outline-none focus:ring-2 transition-all duration-200">
                        <option value="published" {{ old('status', $berita->status) == 'published' ? 'selected' : '' }}>Published</option>
                        <option value="draft" {{ old('status', $berita->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                    @error('status')
                        <p class="text-xs font-medium text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tags -->
                <div class="space-y-1.5">
                    <label for="tags" class="text-sm font-semibold text-slate-800">Tags (Pisahkan dengan koma)</label>
                    <input type="text" name="tags" id="tags" value="{{ old('tags', $berita->tags) }}" placeholder="Contoh: laravel, coding, update" class="block w-full rounded-xl border @error('tags') border-rose-300 focus:ring-rose-100 focus:border-rose-500 @else border-slate-200 focus:ring-indigo-100 focus:border-indigo-500 @enderror py-2.5 px-3.5 text-sm text-slate-900 focus:outline-none focus:ring-2 transition-all duration-200">
                    @error('tags')
                        <p class="text-xs font-medium text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit buttons -->
            <div class="flex items-center justify-end space-x-3 pt-6 border-t border-slate-100">
                <a href="{{ route('berita.show', $berita) }}" class="px-5 py-2.5 text-sm font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all shadow-sm">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-md shadow-indigo-100 transition-all duration-200">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        const input = event.target;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(){
                const dataURL = reader.result;
                const output = document.getElementById('image-preview');
                const container = document.getElementById('preview-container');
                const uploadBox = document.getElementById('upload-box');
                const helper = document.getElementById('image-helper');
                
                output.src = dataURL;
                container.classList.remove('hidden');
                uploadBox.classList.add('hidden');
                uploadBox.classList.remove('flex');
                if (helper) helper.classList.add('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function resetImage() {
        const input = document.getElementById('image');
        const output = document.getElementById('image-preview');
        const container = document.getElementById('preview-container');
        const uploadBox = document.getElementById('upload-box');
        const helper = document.getElementById('image-helper');
        
        input.value = "";
        output.src = "#";
        container.classList.add('hidden');
        uploadBox.classList.remove('hidden');
        uploadBox.classList.add('flex');
        if (helper) helper.classList.remove('hidden');
    }
</script>
@endsection
