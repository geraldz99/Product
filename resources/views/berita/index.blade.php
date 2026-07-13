@extends('layouts.app')

@section('title', 'Daftar Berita')

@section('content')
<div class="space-y-8">
    <!-- Hero / Header Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Eksplorasi Berita Terkini
            </h1>
            <p class="mt-2 text-slate-500 max-w-xl">
                Temukan berita terbaru, artikel mendalam, dan tulisan berkualitas dari tim jurnalis terbaik kami.
            </p>
        </div>
        <div class="flex items-center">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-700/10">
                Total: {{ $berita->total() }} Berita
            </span>
        </div>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
        <form action="{{ route('berita.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div class="md:col-span-2 relative">
                <label for="search" class="sr-only">Cari Berita</label>
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                    </svg>
                </div>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari judul atau isi berita..." class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-100 transition-all duration-200">
            </div>

            <!-- Category Filter -->
            <div>
                <label for="category" class="sr-only">Kategori</label>
                <select name="category" id="category" onchange="this.form.submit()" class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-sm text-slate-900 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-100 transition-all duration-200">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter -->
            <div class="flex space-x-2">
                <label for="status" class="sr-only">Status</label>
                <select name="status" id="status" onchange="this.form.submit()" class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-sm text-slate-900 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-100 transition-all duration-200">
                    <option value="">Semua Status</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>

                <!-- Reset Button if any filter active -->
                @if(request('search') || request('category') || request('status'))
                    <a href="{{ route('berita.index') }}" class="inline-flex items-center justify-center p-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl transition-colors" title="Reset Filters">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- News Grid -->
    @if($berita->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($berita as $item)
                <article class="flex flex-col bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300 group">
                    <!-- Thumbnail Image -->
                    <div class="relative aspect-video w-full overflow-hidden bg-slate-100">
                        <img src="{{ str_starts_with($item->image, 'http') ? $item->image : asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                        
                        <!-- Category Badge -->
                        <span class="absolute top-4 left-4 inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-white/95 backdrop-blur-sm text-slate-800 shadow-sm border border-slate-200/40">
                            {{ $item->category }}
                        </span>

                        <!-- Status Badge -->
                        <span class="absolute top-4 right-4 inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold {{ $item->status == 'published' ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-white' }} shadow-sm">
                            {{ ucfirst($item->status) }}
                        </span>
                    </div>

                    <!-- Card Body -->
                    <div class="flex flex-col flex-1 p-5">
                        <!-- Date & Author -->
                        <div class="flex items-center text-xs text-slate-500 space-x-2">
                            <span>{{ $item->created_at->format('d M Y') }}</span>
                            <span>•</span>
                            <span class="font-medium text-slate-700 truncate max-w-[120px]">{{ $item->author }}</span>
                        </div>

                        <!-- Title -->
                        <h3 class="mt-3 text-lg font-bold text-slate-900 group-hover:text-indigo-600 transition-colors leading-snug">
                            <a href="{{ route('berita.show', $item) }}">
                                {{ $item->title }}
                            </a>
                        </h3>

                        <!-- Content Excerpt -->
                        <p class="mt-2 text-slate-600 text-sm line-clamp-3 leading-relaxed">
                            {{ strip_tags($item->content) }}
                        </p>

                        <!-- Actions footer -->
                        <div class="mt-auto pt-5 border-t border-slate-100 flex items-center justify-between">
                            <a href="{{ route('berita.show', $item) }}" class="inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-700 group-hover:translate-x-0.5 transition-all">
                                Baca Selengkapnya
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>

                            <!-- Edit/Delete Action Buttons -->
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('berita.edit', $item) }}" class="p-1.5 hover:bg-slate-100 rounded-lg text-slate-500 hover:text-indigo-600 transition-colors" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>

                                <form action="{{ route('berita.destroy', $item) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 hover:bg-slate-100 rounded-lg text-slate-500 hover:text-rose-600 transition-colors" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-10">
            {{ $berita->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center bg-white rounded-2xl border border-slate-200/80 py-16 px-4 shadow-sm">
            <div class="mx-auto w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center text-slate-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15m0 0l6.75 6.75M4.5 12l6.75-6.75" />
                </svg>
            </div>
            <h3 class="mt-4 text-lg font-bold text-slate-900">Belum ada berita</h3>
            <p class="mt-2 text-sm text-slate-500 max-w-sm mx-auto">
                Silakan tulis berita baru terlebih dahulu dengan menekan tombol "Tulis Berita" di atas.
            </p>
            <div class="mt-6">
                <a href="{{ route('berita.create') }}" class="inline-flex items-center px-4 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition-all shadow-sm">
                    Tulis Berita Pertama
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
