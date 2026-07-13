@extends('layouts.app')

@section('title', $berita->title)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Back Navigation & Edit/Delete actions -->
    <div class="flex items-center justify-between">
        <a href="{{ route('berita.index') }}" class="inline-flex items-center text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar
        </a>

        <!-- Controls -->
        <div class="flex items-center space-x-3">
            <a href="{{ route('berita.edit', $berita) }}" class="inline-flex items-center px-3.5 py-2 text-sm font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5 mr-1.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit Berita
            </a>

            <form action="{{ route('berita.destroy', $berita) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-3.5 py-2 text-sm font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-xl border border-rose-200 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Hapus
                </button>
            </form>
        </div>
    </div>

    <!-- Article Card -->
    <article class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden p-6 md:p-10 space-y-6">
        <!-- Header Info -->
        <div class="space-y-4">
            <!-- Badges Category & Status -->
            <div class="flex items-center space-x-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-800 border border-slate-200/40">
                    {{ $berita->category }}
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $berita->status == 'published' ? 'bg-emerald-500/10 text-emerald-700' : 'bg-amber-500/10 text-amber-700' }}">
                    {{ ucfirst($berita->status) }}
                </span>
            </div>

            <!-- Title -->
            <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 leading-tight">
                {{ $berita->title }}
            </h1>

            <!-- Meta Data (Author & Date) -->
            <div class="flex items-center space-x-3 pt-2 text-sm text-slate-500">
                <div class="w-9 h-9 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center font-bold text-indigo-600">
                    {{ strtoupper(substr($berita->author, 0, 1)) }}
                </div>
                <div>
                    <p class="font-semibold text-slate-800 leading-none">{{ $berita->author }}</p>
                    <p class="text-xs text-slate-400 mt-1">Diterbitkan pada {{ $berita->created_at->format('d F Y, H:i') }} WIB</p>
                </div>
            </div>
        </div>

        <!-- Cover Image -->
        <div class="relative rounded-2xl overflow-hidden aspect-[21/9] bg-slate-100 shadow-inner">
            <img src="{{ str_starts_with($berita->image, 'http') ? $berita->image : asset('storage/' . $berita->image) }}" alt="{{ $berita->title }}" class="w-full h-full object-cover">
        </div>

        <!-- Article Content -->
        <div class="text-slate-700 text-base md:text-lg leading-relaxed whitespace-pre-line space-y-4 pt-4 border-t border-slate-100">
            {{ $berita->content }}
        </div>

        <!-- Tags -->
        @if($berita->tags)
            <div class="pt-6 border-t border-slate-100 flex flex-wrap gap-2">
                <span class="text-sm font-medium text-slate-500 self-center mr-1">Tags:</span>
                @foreach(explode(',', $berita->tags) as $tag)
                    @if(trim($tag) !== '')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-600 cursor-default transition-colors">
                            #{{ trim($tag) }}
                        </span>
                    @endif
                @endforeach
            </div>
        @endif
    </article>
</div>
@endsection
