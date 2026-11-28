@extends('layouts.app')

@section('content')
    @php
        $heroImage = match (true) {
            empty($accommodation->image) => asset('assets/images/placeholder.png'),
            file_exists(public_path($accommodation->image)) => asset($accommodation->image),
            file_exists(public_path('storage/' . $accommodation->image)) => asset('storage/' . $accommodation->image),
            default => $accommodation->image,
        };

        $badgeStyles = [
            'Hotel' => ['bg' => 'bg-[#1b3b6f]/70', 'icon' => 'text-cyan-300', 'hero_bg' => 'from-blue-600/70 to-[#1b3b6f]/80'],
            'Resort' => ['bg' => 'bg-[#274838]/70', 'icon' => 'text-emerald-300', 'hero_bg' => 'from-emerald-600/70 to-[#2d4d43]/80'],
            'Villa' => ['bg' => 'bg-[#4a2c5a]/70', 'icon' => 'text-purple-300', 'hero_bg' => 'from-purple-600/70 to-[#4a2c5a]/80'],
            'Hostel' => ['bg' => 'bg-[#5c3a21]/70', 'icon' => 'text-amber-300', 'hero_bg' => 'from-amber-600/70 to-[#5c3a21]/80'],
            'Homestay' => ['bg' => 'bg-[#1f4e5f]/70', 'icon' => 'text-teal-300', 'hero_bg' => 'from-teal-600/70 to-[#1f4e5f]/80'],
            'Apartment' => ['bg' => 'bg-[#2b3a67]/70', 'icon' => 'text-indigo-300', 'hero_bg' => 'from-indigo-600/70 to-[#2b3a67]/80'],
        ];

        $currentStyle = $badgeStyles[$accommodation->type] ?? $badgeStyles['Hotel'];

        $locationText = $accommodation->address ?? $accommodation->place->name ?? '-';
        $mapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($accommodation->name . ' ' . ($accommodation->address ?? $accommodation->place->name ?? ''));
    @endphp

    <div class="relative overflow-hidden w-full bg-transparent text-white font-sans min-h-screen">

        <div class="ambience-glow pointer-events-none absolute inset-0 z-0"></div>

        <section class="relative w-full h-112.5 md:h-137.5 bg-cover bg-center overflow-hidden flex items-end pb-8"
            style="background-image: url('{{ $heroImage }}');">
            <div class="absolute inset-0 bg-linear-to-t from-[#070b19] via-transparent to-black/30"></div>
            <div class="glass-photo absolute inset-0"></div>
        </section>

        <section class="relative z-10 max-w-7xl mx-auto px-8 py-8 space-y-8">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-2 glass-ios rounded-2xl p-6 md:p-8 space-y-4">
                    @if (!empty($accommodation->tagline))
                        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold text-cyan-400">
                            <span>{{ $accommodation->tagline }}</span>
                        </div>
                    @endif

                    <h1 class="text-3xl md:text-5xl font-black tracking-tight text-white uppercase">
                        {{ $accommodation->name }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-4 text-xs">
                        <div
                            class="flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-400 font-semibold backdrop-blur-sm">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="text-white font-bold">Available</span>
                        </div>

                        <span class="text-slate-400 text-sm">Concierge 24/7</span>

                        <div class="h-4 w-px bg-slate-700/60"></div>

                        <div
                            class="flex items-center gap-2 px-4 py-1.5 rounded-full bg-linear-to-r {{ $currentStyle['hero_bg'] }} text-white font-medium shadow-sm backdrop-blur-md">
                            <div class="w-5 h-5 rounded-full bg-black/20 backdrop-blur-sm flex items-center justify-center">
                                <svg class="w-3 h-3 {{ $currentStyle['icon'] }}" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <span class="font-bold">{{ $accommodation->type }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 text-xs text-slate-400 pt-2 border-t border-slate-800">
                        <svg class="w-4 h-4 text-cyan-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>{{ $locationText }}</span>
                    </div>
                </div>

                <div class="glass-ios rounded-2xl p-6 flex flex-col justify-between space-y-4">
                    <div class="space-y-3">
                        <h3 class="text-sm font-semibold text-slate-300">Ready to explore?</h3>
                        <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer"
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
                                <input type="hidden" name="accomodation_id" value="{{ $accommodation->id }}">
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

                <div class="lg:col-span-2 glass-ios rounded-2xl p-6 md:p-8 flex flex-col justify-between space-y-4">
                    <div class="space-y-4">
                        <h3 class="text-lg font-bold text-white">About {{ $accommodation->name }}</h3>
                        <p class="text-xs md:text-sm text-slate-300 leading-relaxed whitespace-pre-line">
                            {{ $accommodation->description ?? 'Deskripsi penginapan belum tersedia.' }}
                        </p>
                    </div>

                    <div class="pt-4 flex flex-wrap items-center justify-between gap-4 border-t border-slate-800 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="text-slate-400">Price:</span>
                            <span class="font-bold text-white">
                                @if (in_array(strtolower(trim((string) $accommodation->price)), ['$', '1', 'budget', '$ • budget']))
                                    $ • Budget
                                @elseif (in_array(strtolower(trim((string) $accommodation->price)), ['$$', '2', 'moderate', '$$ • moderate']))
                                    $$ • Moderate
                                @elseif (in_array(strtolower(trim((string) $accommodation->price)), ['$$$', '3', 'premium', '$$$ • premium']))
                                    $$$ • Premium
                                @elseif (in_array(strtolower(trim((string) $accommodation->price)), ['$$$$', '4', 'luxury', '$$$$ • luxury']))
                                    $$$$ • Luxury
                                @else
                                    {{ $accommodation->price ?? '-' }}
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                <div class="glass-ios rounded-2xl p-6 space-y-4">
                    <h3 class="text-base font-bold text-white">Contact Information</h3>
                    <div class="space-y-3">

                        <a href="{{ !empty($accommodation->email) ? 'mailto:' . $accommodation->email : '#' }}"
                            class="flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-white/5 hover:bg-white/10 transition-colors backdrop-blur-sm border border-white/10 text-sm text-slate-200">
                            <svg class="w-5 h-5 text-cyan-400 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <div class="min-w-0">
                                <p class="text-[10px] uppercase tracking-wider text-slate-400">Email</p>
                                <p class="font-medium truncate">{{ $accommodation->email ?? '-' }}</p>
                            </div>
                        </a>

                        <a href="{{ !empty($accommodation->phone_number) ? 'tel:' . $accommodation->phone_number : '#' }}"
                            class="flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-white/5 hover:bg-white/10 transition-colors backdrop-blur-sm border border-white/10 text-sm text-slate-200">
                            <svg class="w-5 h-5 text-cyan-400 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <div class="min-w-0">
                                <p class="text-[10px] uppercase tracking-wider text-slate-400">Phone Number</p>
                                <p class="font-medium truncate">{{ $accommodation->phone_number ?? '-' }}</p>
                            </div>
                        </a>

                        @if ($accommodation->place)
                            <a href="{{ route('accommodations.index', ['place_id' => $accommodation->place_id]) }}"
                                class="flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-white/5 hover:bg-white/10 transition-colors backdrop-blur-sm border border-white/10 text-sm text-slate-200">
                                <svg class="w-5 h-5 text-cyan-400 shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <div class="min-w-0">
                                    <p class="text-[10px] uppercase tracking-wider text-slate-400">Destination</p>
                                    <p class="font-medium truncate">{{ $accommodation->place->name }}</p>
                                </div>
                            </a>
                        @endif

                    </div>
                </div>

            </div>

            @if (isset($user) && $user->role === 'admin')
                <div class="my-8 flex flex-wrap items-center justify-start gap-4">
                    <a href="{{ route('accommodations.edit', $accommodation->id) }}"
                        class="btn-shimmer inline-flex items-center justify-center px-10 py-3 rounded-full bg-amber-600/80 hover:bg-amber-600 text-white text-sm font-medium tracking-wider uppercase transition-all duration-200 border-t border-amber-400/50 shadow-sm active:scale-95">
                        EDIT
                    </a>

                    <form action="{{ route('accommodations.destroy', $accommodation->id) }}" method="POST" class="inline"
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

            <div class="pt-8 space-y-6">
                <div class="space-y-1">
                    <span class="text-[11px] uppercase tracking-wider font-semibold text-cyan-400">Explore More
                        Wonders</span>
                    <h2 class="text-2xl font-black uppercase tracking-tight text-white">YOU MAY ALSO LIKE</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @forelse ($relatedAccommodations as $stay)
                        @php
                            $stayImage = match (true) {
                                empty($stay->image) => asset('assets/images/placeholder.png'),
                                file_exists(public_path($stay->image)) => asset($stay->image),
                                file_exists(public_path('storage/' . $stay->image)) => asset('storage/' . $stay->image),
                                default => $stay->image,
                            };
                            $stayStyle = $badgeStyles[$stay->type] ?? $badgeStyles['Hotel'];
                        @endphp

                        <a href="{{ route('accommodations.show', $stay->id) }}"
                            class="group relative h-64 rounded-2xl overflow-hidden border border-white/10 flex shadow-xl transition-all duration-300 hover:-translate-y-1 hover:border-cyan-400/50">
                            <div class="w-1/2 relative overflow-hidden">
                                <img src="{{ $stayImage }}"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                    alt="{{ $stay->name }}">
                                <div class="glass-photo absolute inset-0"></div>
                            </div>
                            <div
                                class="w-1/2 bg-[#0099d8]/75 backdrop-blur-md p-4 flex flex-col justify-between text-white relative">
                                <button type="button" onclick="event.preventDefault(); event.stopPropagation();"
                                    class="absolute top-3 right-3 text-white/80 hover:text-white z-10">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                    </svg>
                                </button>
                                <div class="pr-5">
                                    <h3
                                        class="text-base font-bold leading-tight line-clamp-2 group-hover:text-cyan-100 transition-colors">
                                        {{ $stay->name }}
                                    </h3>
                                    <p class="text-[10px] text-white/80 mt-0.5 truncate">
                                        {{ $stay->place->name ?? $stay->address ?? '-' }}
                                    </p>
                                </div>
                                <div class="space-y-3">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full {{ $stayStyle['bg'] }} text-[10px] font-semibold backdrop-blur-sm">
                                        <svg class="w-3 h-3 {{ $stayStyle['icon'] }}" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                        {{ $stay->type }}
                                    </span>
                                    <div
                                        class="w-full py-2 rounded-lg bg-black/20 group-hover:bg-black/40 text-[10px] font-semibold text-center block transition-all">
                                        View Stay ➔
                                    </div>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div
                            class="col-span-full text-center py-10 rounded-2xl border border-white/10 bg-white/5 text-slate-300 text-sm">
                            Belum ada rekomendasi penginapan lainnya.
                        </div>
                    @endforelse
                </div>
            </div>

        </section>

    </div>
@endsection