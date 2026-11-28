@extends('layouts.app')

@section('content')
    @php
        $resolveImg = function (?string $image) {
            if (empty($image)) {
                return asset('assets/images/placeholder.png');
            }
            if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
                return $image;
            }
            if (file_exists(public_path($image))) {
                return asset($image);
            }
            if (file_exists(public_path('storage/' . $image))) {
                return asset('storage/' . $image);
            }
            return asset($image);
        };

        $countryName = $place->country->name ?? '-';
        $mapsQuery = urlencode(trim($place->name . ' ' . ($place->country->name ?? '')));
    @endphp

    <div class="relative overflow-hidden w-full bg-transparent text-white font-sans min-h-screen">

        <div class="ambience-glow pointer-events-none absolute inset-0 z-0"></div>

        <section class="relative w-full h-112.5 md:h-137.5 bg-cover bg-center overflow-hidden flex items-end pb-8"
            style="background-image: url('{{ $resolveImg($place->image) }}');">

            <div class="absolute inset-0 bg-linear-to-t from-[#070b19] via-transparent to-black/30"></div>
            <div class="glass-photo absolute inset-0"></div>
        </section>

        <section class="relative z-10 max-w-7xl mx-auto px-8 py-8 space-y-8">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-2 glass-ios rounded-2xl p-6 md:p-8 space-y-4">
                    @if ($place->tagline)
                        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold text-cyan-400">
                            <span>{{ $place->tagline }}</span>
                        </div>
                    @endif

                    <h1 class="text-3xl md:text-5xl font-black tracking-tight text-white uppercase">
                        {{ $place->name }}
                    </h1>

                    <div class="flex items-center gap-2 text-xs text-slate-400 pt-2 border-t border-slate-800">
                        <svg class="w-4 h-4 text-cyan-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>{{ $place->name }}{{ $place->country ? ', ' . $place->country->name : '' }}</span>
                    </div>
                </div>

                <div class="glass-ios rounded-2xl p-6 flex flex-col justify-between space-y-4">
                    <div class="space-y-3">
                        <h3 class="text-sm font-semibold text-slate-300">Ready to explore?</h3>
                        <a href="https://www.google.com/maps/search/?api=1&query={{ $mapsQuery }}" target="_blank"
                            rel="noopener noreferrer"
                            class="w-full py-3 px-4 rounded-xl bg-linear-to-r from-cyan-500 to-blue-600 btn-shimmer text-white font-bold text-xs flex items-center justify-center gap-2 shadow-lg shadow-cyan-500/20 text-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                            Get Direction
                        </a>
                        @auth
                            <form action="{{ route('favorites.toggle') }}" method="POST" class="w-full">
                                @csrf
                                <input type="hidden" name="place_id" value="{{ $place->id }}">
                                <button type="submit"
                                    class="w-full py-3 px-4 rounded-xl backdrop-blur-md btn-shimmer border text-xs font-semibold flex items-center justify-center gap-2 transition-all cursor-pointer {{ !empty($isFavorited) ? 'bg-sky-500/20 hover:bg-sky-500/30 border-sky-400/50 text-sky-300' : 'bg-white/5 hover:bg-white/10 border-white/15 text-white' }}">
                                    <svg class="w-4 h-4" fill="{{ !empty($isFavorited) ? 'currentColor' : 'none' }}"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                    </svg>
                                    {{ !empty($isFavorited) ? 'Saved to Favorites' : 'Save to Favorites' }}
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"
                                class="w-full py-3 px-4 rounded-xl bg-white/5 backdrop-blur-md hover:bg-white/10 btn-shimmer border border-white/15 text-xs font-semibold flex items-center justify-center gap-2 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                </svg>
                                Save to Favorites
                            </a>
                        @endauth
                    </div>
                    <p class="text-[11px] text-slate-500 text-center">Plan, map and explore with Sudirection Assistant.</p>
                </div>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-3 glass-ios rounded-2xl p-6 md:p-8 space-y-4">
                    <h3 class="text-lg font-bold text-white">About {{ $place->name }}</h3>
                    <p class="text-xs md:text-sm text-slate-300 leading-relaxed whitespace-pre-line">
                        {{ $place->description ?: 'Belum ada deskripsi untuk destinasi ini.' }}
                    </p>
                    <div class="pt-4 flex flex-wrap items-center justify-between gap-4 border-t border-slate-800 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="text-slate-400">Country:</span>
                            <span
                                class="px-3 py-1 rounded-full bg-cyan-500/10 text-cyan-400 border border-cyan-500/20 font-medium">
                                {{ $countryName }}
                            </span>
                        </div>

                        @if ($place->tagline)
                            <div class="flex items-center gap-2">
                                <span class="text-slate-400">Tagline:</span>
                                <span class="font-semibold text-white">{{ $place->tagline }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                @if (isset($user) && $user->role === 'admin')
                    <div class="lg:col-span-3 my-2 flex flex-wrap items-center justify-start gap-4">
                        <a href="{{ \Illuminate\Support\Facades\Route::has('places.edit') ? route('places.edit', $place->id) : '#' }}"
                            class="btn-shimmer inline-flex items-center justify-center px-10 py-3 rounded-full bg-amber-600/80 hover:bg-amber-600 text-white text-sm font-medium tracking-wider uppercase transition-all duration-200 border-t border-amber-400/50 shadow-sm active:scale-95">
                            EDIT
                        </a>

                        <form
                            action="{{ \Illuminate\Support\Facades\Route::has('places.destroy') ? route('places.destroy', $place->id) : '#' }}"
                            method="POST" class="inline"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="btn-shimmer inline-flex items-center justify-center px-10 py-3 rounded-full bg-[#8B1E2B] hover:bg-[#a12332] text-white text-sm font-medium tracking-wider uppercase transition-all duration-200 border-t border-rose-400/40 shadow-sm active:scale-95">
                                DELETE
                            </button>
                        </form>
                    </div>
                @endif

            </div>

            @if (isset($relatedPlaces) && $relatedPlaces->isNotEmpty())
                <div class="pt-8 space-y-6">
                    <div class="space-y-1">
                        <span class="text-[11px] uppercase tracking-wider font-semibold text-cyan-400">
                            Explore More Wonders
                        </span>
                        <h2 class="text-2xl font-black uppercase tracking-tight text-white">YOU MAY ALSO LIKE</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach ($relatedPlaces as $related)
                            <a href="{{ route('places.show', $related->id) }}"
                                class="group relative h-64 rounded-2xl overflow-hidden shadow-lg bg-cover bg-center transition-all duration-300 hover:-translate-y-1 block">
                                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105"
                                    style="background-image: url('{{ $resolveImg($related->image) }}');"></div>
                                <div class="absolute inset-0 bg-linear-to-t from-[#0088cc]/90 via-black/20 to-transparent"></div>
                                <div class="glass-photo absolute inset-0"></div>

                                <button type="button"
                                    class="absolute top-4 right-4 text-white/80 hover:text-white transition-colors z-10"
                                    onclick="event.preventDefault(); event.stopPropagation();">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                    </svg>
                                </button>

                                <div class="absolute bottom-4 inset-x-5 text-white flex justify-between items-end">
                                    <div class="space-y-1">
                                        <span
                                            class="text-[11px] uppercase tracking-wider font-semibold opacity-90 flex items-center gap-1">
                                            <svg class="w-3 h-3 text-cyan-300" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9z" />
                                            </svg>
                                            {{ $related->country->name ?? '-' }}
                                        </span>
                                        <h3 class="text-2xl font-bold uppercase tracking-tight">{{ $related->name }}</h3>
                                        @if ($related->tagline)
                                            <p class="text-xs opacity-80 max-w-xs line-clamp-1">{{ $related->tagline }}</p>
                                        @endif
                                    </div>

                                    <div
                                        class="glass-avatar w-8 h-8 rounded-full flex items-center justify-center text-white group-hover:bg-white group-hover:text-cyan-600 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        </section>

    </div>
@endsection