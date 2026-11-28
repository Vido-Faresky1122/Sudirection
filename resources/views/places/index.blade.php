@extends('layouts.app')

@section('content')
  <div class="relative overflow-hidden w-full bg-[#ecf9ff] text-slate-800 font-sans">

    <div class="ambience-glow pointer-events-none absolute inset-0 z-0"></div>

    <section class="relative w-full min-h-137.5 md:min-h-162.5 bg-cover bg-center flex items-center overflow-hidden"
      style="background-image: url('{{ asset('assets/images/esb-ny-amrik.png') }}');">

      <div class="absolute inset-0 bg-linear-to-r from-slate-900/80 via-slate-900/40 to-transparent"></div>
      <div class="glass-photo absolute inset-0"></div>

      <div class="relative z-10 max-w-7xl mx-auto px-8 w-full py-20 flex justify-between items-center">
        <div class="max-w-2xl text-white space-y-6">

          <div
            class="inline-flex items-center space-x-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs font-semibold uppercase tracking-wider">
            <svg class="w-3.5 h-3.5 text-cyan-400" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                clip-rule="evenodd" />
            </svg>
            <span>Places</span>
          </div>

          <h1 class="text-4xl md:text-6xl font-black tracking-tight leading-tight">
            Discover <span class="text-[#00c0ff]">Your Next</span> Adventure
          </h1>

          <p class="text-sm md:text-base text-white/80 max-w-lg leading-relaxed">
            Explore iconic landmarks, breathtaking natural wonders, and unforgettable attractions from around the world.
          </p>

          <div class="pt-2">
            <div
              class="inline-flex items-center space-x-3 px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs font-semibold text-white cursor-pointer btn-shimmer">
              <span>Search</span>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
              </svg>
            </div>
          </div>

        </div>

        <div class="hidden lg:block relative z-10 select-none">
          <span
            class="text-7xl font-black tracking-widest text-transparent uppercase opacity-30 [text-stroke:2px_white] [writing-mode:vertical-lr]">
            SUDIRECTION
          </span>
        </div>
      </div>

      <div class="absolute bottom-0 inset-x-0 h-40 bg-linear-to-t from-[#ecf9ff] via-[#ecf9ff]/70 to-transparent"></div>
    </section>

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
    @endphp

    {{-- SECTION 1: FILTER BY COUNTRY (GRID 2x2) --}}
    <section class="max-w-7xl mx-auto px-8 py-10 relative z-10">
      <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
          <h2 class="text-3xl font-extrabold text-[#00c0ff] tracking-tight">
            Explore by country
          </h2>
          <p class="text-xs text-slate-500 font-medium">
            Select a country to filter places below
          </p>
        </div>

        @if ($selectedCountry)
          <a href="{{ $baseUrl }}"
            class="text-xs font-semibold text-cyan-500 hover:text-cyan-400 underline underline-offset-4">
            Reset filter ({{ $selectedCountry->name }})
          </a>
        @endif
      </div>

      <div id="countries-grid" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse ($countries as $country)
          @php
            $isActive = $countryId && (string) $countryId === (string) $country->id;
            $filterUrl = $isActive ? $baseUrl : $baseUrl . '?country_id=' . $country->id . '#places-section';
          @endphp

          <a href="{{ $filterUrl }}"
            class="group relative h-64 rounded-2xl overflow-hidden shadow-lg bg-cover bg-center transition-all duration-300 hover:-translate-y-1 block {{ $isActive ? 'ring-2 ring-cyan-400' : '' }}">
            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105"
              style="background-image: url('{{ $resolveImg($country->image) }}');"></div>
            <div class="absolute inset-0 bg-linear-to-t from-[#0088cc]/90 via-black/20 to-transparent"></div>
            <div class="glass-photo absolute inset-0"></div>

            <button type="button" class="absolute top-4 right-4 text-white/80 hover:text-white transition-colors z-10"
              onclick="event.preventDefault(); event.stopPropagation();">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
              </svg>
            </button>

            <div class="absolute bottom-4 inset-x-5 text-white flex justify-between items-end">
              <div class="space-y-1">
                <span class="text-[11px] uppercase tracking-wider font-semibold opacity-90 flex items-center gap-1">
                  <svg class="w-3 h-3 text-cyan-300" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9z" />
                  </svg>
                  {{ $country->places_count }} {{ \Illuminate\Support\Str::plural('Place', $country->places_count) }}
                </span>
                <h3 class="text-2xl font-bold uppercase tracking-tight">{{ $country->name }}</h3>
                <p class="text-xs opacity-80 max-w-xs line-clamp-1">{{ $country->tagline }}</p>
              </div>

              <div
                class="w-8 h-8 rounded-full {{ $isActive ? 'bg-white text-cyan-600' : 'bg-white/20 text-white' }} backdrop-blur-md flex items-center justify-center group-hover:bg-white group-hover:text-cyan-600 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
              </div>
            </div>
          </a>
        @empty
          <div class="col-span-1 md:col-span-2 text-center py-12 text-slate-400 text-sm">
            Belum ada data negara.
          </div>
        @endforelse
      </div>

      @if ($countries->hasMorePages())
        <div id="load-more-countries-wrapper" class="mt-10 flex justify-center">
          <button type="button" id="load-more-countries" data-url="{{ $baseUrl }}"
            data-next-page="{{ $countries->currentPage() + 1 }}" data-country-id="{{ $countryId }}"
            class="btn-shimmer px-8 py-3 rounded-full bg-[#39d0ff]/80 backdrop-blur-md border border-cyan-300/30 text-white font-bold text-xs uppercase tracking-wider shadow-lg shadow-cyan-500/20">
            Discover more countries
          </button>
        </div>
      @endif
    </section>

    {{-- SECTION 2: DAFTAR PLACES (GRID 4 KOLOM + REDIRECT KE SHOW) --}}
    <section id="places-section" class="max-w-7xl mx-auto px-8 pb-10 relative z-10">
      <div class="mb-8 space-y-1">
        <h2 class="text-3xl font-extrabold text-[#00c0ff] tracking-tight">
          Find your perfect place
        </h2>
        <p class="text-xs text-slate-500 font-medium">
          @if ($selectedCountry)
            Showing places in <span class="text-cyan-500 font-semibold">{{ $selectedCountry->name }}</span>
          @else
            Explore all curated destinations
          @endif
        </p>
      </div>

      <div id="places-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse ($places as $place)
          <a href="{{ route('places.show', $place->id) }}"
            class="group relative h-72 rounded-2xl overflow-hidden shadow-md bg-linear-to-br from-[#0f172a] to-[#1e293b] text-white flex flex-col justify-between p-5 border border-slate-700/50 hover:border-cyan-500/50 hover:scale-[1.02] transition-all duration-300">

            @if ($place->image)
              <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105"
                style="background-image: url('{{ $resolveImg($place->image) }}');"></div>
              <div class="absolute inset-0 bg-linear-to-t from-[#0f172a]/95 via-[#0f172a]/60 to-[#0f172a]/30"></div>
            @endif

            <button type="button" class="relative z-10 self-end text-slate-300 hover:text-white transition-colors"
              onclick="event.preventDefault(); event.stopPropagation();">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
              </svg>
            </button>

            <div class="relative z-10 space-y-1.5">
              <span class="text-[10px] uppercase font-bold tracking-wider text-cyan-400 flex items-center gap-1">
                <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9z" />
                </svg>
                <span class="truncate">{{ $place->country->name ?? '-' }}</span>
              </span>

              <h4 class="text-lg font-extrabold line-clamp-1">{{ $place->name }}</h4>

              @if ($place->tagline)
                <p class="text-[11px] font-medium text-cyan-200/90 line-clamp-1">
                  {{ $place->tagline }}
                </p>
              @endif

              <p class="text-xs text-slate-300 line-clamp-2 pt-1 leading-relaxed">
                {{ $place->description }}
              </p>
            </div>
          </a>
        @empty
          <div class="col-span-full text-center py-12 text-slate-400 text-sm">
            Belum ada data destinasi untuk filter ini.
          </div>
        @endforelse
      </div>

      @if ($places->hasMorePages())
        <div id="load-more-places-wrapper" class="mt-12 flex justify-center">
          <button type="button" id="load-more-places" data-url="{{ $baseUrl }}"
            data-next-page="{{ $places->currentPage() + 1 }}" data-country-id="{{ $countryId }}"
            class="btn-shimmer px-8 py-3 rounded-full bg-[#39d0ff]/80 backdrop-blur-md border border-cyan-300/30 text-white font-bold text-xs uppercase tracking-wider shadow-lg shadow-cyan-500/20">
            View more places
          </button>
        </div>
      @endif

      @if (isset($user) && $user->role === 'admin')
        <div class="mt-6 w-full">
          <a href="{{ route('places.create') }}"
            class="btn-shimmer flex items-center justify-center w-full py-3.5 px-6 rounded-full bg-linear-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white text-sm font-semibold tracking-wider uppercase transition-all duration-200 border-t border-cyan-300/50 shadow-lg shadow-cyan-500/20 active:scale-[0.99]">
            + CREATE NEW PLACE
          </a>
        </div>
      @endif
    </section>

    <section class="relative w-full h-87.5 md:h-112.5 bg-cover bg-center overflow-hidden flex items-end"
      style="background-image: url('{{ asset('assets/images/totr-ny-amrik.png') }}');">
      <div class="absolute top-0 inset-x-0 h-40 bg-linear-to-b from-[#ecf9ff] via-[#ecf9ff]/70 to-transparent"></div>
    </section>

  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const escapeHtml = (str) => {
        const div = document.createElement('div');
        div.textContent = str ?? '';
        return div.innerHTML.replace(/"/g, '"');
      };

      // 1. AJAX Load More Countries (Filter)
      const loadMoreCountriesBtn = document.getElementById('load-more-countries');
      const loadMoreCountriesWrapper = document.getElementById('load-more-countries-wrapper');
      const countriesGrid = document.getElementById('countries-grid');

      if (loadMoreCountriesBtn && countriesGrid) {
        loadMoreCountriesBtn.addEventListener('click', async () => {
          const url = loadMoreCountriesBtn.dataset.url;
          const nextPage = loadMoreCountriesBtn.dataset.nextPage;
          const activeCountryId = loadMoreCountriesBtn.dataset.countryId;

          loadMoreCountriesBtn.disabled = true;
          loadMoreCountriesBtn.textContent = 'Loading...';

          try {
            const params = new URLSearchParams({
              section: 'countries',
              countries_page: nextPage,
            });
            if (activeCountryId) params.append('country_id', activeCountryId);

            const response = await fetch(`${url}?${params.toString()}`, {
              headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
              },
            });

            if (!response.ok) throw new Error(`HTTP ${response.status}: Gagal memuat data negara`);

            const result = await response.json();

            (result.data || []).forEach((country) => {
              const ringClass = country.is_active ? 'ring-2 ring-cyan-400' : '';
              const arrowClass = country.is_active
                ? 'bg-white text-cyan-600'
                : 'bg-white/20 text-white';
              const placeLabel = Number(country.places_count) === 1 ? 'Place' : 'Places';
              const targetUrl = country.is_active
                ? country.filter_url
                : `${country.filter_url}#places-section`;

              const cardHtml = `
                <a href="${escapeHtml(targetUrl)}"
                  class="group relative h-64 rounded-2xl overflow-hidden shadow-lg bg-cover bg-center transition-all duration-300 hover:-translate-y-1 block ${ringClass}">
                  <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105"
                    style="background-image: url('${escapeHtml(country.image_url)}');"></div>
                  <div class="absolute inset-0 bg-linear-to-t from-[#0088cc]/90 via-black/20 to-transparent"></div>
                  <div class="glass-photo absolute inset-0"></div>

                  <button type="button" class="absolute top-4 right-4 text-white/80 hover:text-white transition-colors z-10"
                    onclick="event.preventDefault(); event.stopPropagation();">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                    </svg>
                  </button>

                  <div class="absolute bottom-4 inset-x-5 text-white flex justify-between items-end">
                    <div class="space-y-1">
                      <span class="text-[11px] uppercase tracking-wider font-semibold opacity-90 flex items-center gap-1">
                        <svg class="w-3 h-3 text-cyan-300" fill="currentColor" viewBox="0 0 20 20">
                          <path d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9z" />
                        </svg>
                        ${country.places_count} ${placeLabel}
                      </span>
                      <h3 class="text-2xl font-bold uppercase tracking-tight">${escapeHtml(country.name)}</h3>
                      <p class="text-xs opacity-80 max-w-xs line-clamp-1">${escapeHtml(country.tagline)}</p>
                    </div>

                    <div
                      class="w-8 h-8 rounded-full ${arrowClass} backdrop-blur-md flex items-center justify-center group-hover:bg-white group-hover:text-cyan-600 transition-all">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                      </svg>
                    </div>
                  </div>
                </a>
              `;

              countriesGrid.insertAdjacentHTML('beforeend', cardHtml);
            });

            if (result.has_more) {
              loadMoreCountriesBtn.dataset.nextPage = result.next_page;
              loadMoreCountriesBtn.disabled = false;
              loadMoreCountriesBtn.textContent = 'Discover more countries';
            } else {
              loadMoreCountriesWrapper?.remove();
            }
          } catch (error) {
            console.error(error);
            loadMoreCountriesBtn.disabled = false;
            loadMoreCountriesBtn.textContent = 'Discover more countries';
          }
        });
      }

      // 2. AJAX Load More Places (Hasil Filter + Redirect ke Show)
      const loadMorePlacesBtn = document.getElementById('load-more-places');
      const loadMorePlacesWrapper = document.getElementById('load-more-places-wrapper');
      const placesGrid = document.getElementById('places-grid');

      if (loadMorePlacesBtn && placesGrid) {
        loadMorePlacesBtn.addEventListener('click', async () => {
          const url = loadMorePlacesBtn.dataset.url;
          const nextPage = loadMorePlacesBtn.dataset.nextPage;
          const countryId = loadMorePlacesBtn.dataset.countryId;

          loadMorePlacesBtn.disabled = true;
          loadMorePlacesBtn.textContent = 'Loading...';

          try {
            const params = new URLSearchParams({
              section: 'places',
              places_page: nextPage,
            });
            if (countryId) params.append('country_id', countryId);

            const response = await fetch(`${url}?${params.toString()}`, {
              headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
              },
            });

            if (!response.ok) throw new Error(`HTTP ${response.status}: Gagal memuat data destinasi`);

            const result = await response.json();

            (result.data || []).forEach((place) => {
              const bgLayer = place.image_url
                ? `
                  <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105"
                    style="background-image: url('${escapeHtml(place.image_url)}');"></div>
                  <div class="absolute inset-0 bg-linear-to-t from-[#0f172a]/95 via-[#0f172a]/60 to-[#0f172a]/30"></div>
                `
                : '';

              const taglineHtml = place.tagline
                ? `<p class="text-[11px] font-medium text-cyan-200/90 line-clamp-1">${escapeHtml(place.tagline)}</p>`
                : '';

              const cardHtml = `
                <a href="${escapeHtml(place.show_url)}"
                  class="group relative h-72 rounded-2xl overflow-hidden shadow-md bg-linear-to-br from-[#0f172a] to-[#1e293b] text-white flex flex-col justify-between p-5 border border-slate-700/50 hover:border-cyan-500/50 hover:scale-[1.02] transition-all duration-300">
                  ${bgLayer}

                  <button type="button" class="relative z-10 self-end text-slate-300 hover:text-white transition-colors"
                    onclick="event.preventDefault(); event.stopPropagation();">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                    </svg>
                  </button>

                  <div class="relative z-10 space-y-1.5">
                    <span class="text-[10px] uppercase font-bold tracking-wider text-cyan-400 flex items-center gap-1">
                      <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9z" />
                      </svg>
                      <span class="truncate">${escapeHtml(place.country_name)}</span>
                    </span>

                    <h4 class="text-lg font-extrabold line-clamp-1">${escapeHtml(place.name)}</h4>

                    ${taglineHtml}

                    <p class="text-xs text-slate-300 line-clamp-2 pt-1 leading-relaxed">
                      ${escapeHtml(place.description)}
                    </p>
                  </div>
                </a>
              `;

              placesGrid.insertAdjacentHTML('beforeend', cardHtml);
            });

            if (result.has_more) {
              loadMorePlacesBtn.dataset.nextPage = result.next_page;
              loadMorePlacesBtn.disabled = false;
              loadMorePlacesBtn.textContent = 'View more places';
            } else {
              loadMorePlacesWrapper?.remove();
            }
          } catch (error) {
            console.error(error);
            loadMorePlacesBtn.disabled = false;
            loadMorePlacesBtn.textContent = 'View more places';
          }
        });
      }
    });
  </script>

@endsection