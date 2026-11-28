@extends('layouts.app')

@section('content')
    <div class="relative overflow-hidden min-h-screen bg-transparent text-white p-8 md:p-12 font-sans">

        <div class="ambience-glow pointer-events-none absolute inset-0 z-0"></div>

        <form action="{{ route('accommodations.update', $accommodation->id) }}" method="POST" enctype="multipart/form-data"
            class="relative z-10 max-w-7xl mx-auto space-y-12">
            @csrf
            @method('PUT')

            <div>
                <div
                    class="relative w-full rounded-2xl bg-white/5 overflow-hidden min-h-90 flex flex-col items-center justify-center border border-white/10 shadow-2xl backdrop-blur-2xl backdrop-saturate-150">

                    <input type="file" id="image" name="image" accept="image/*" class="hidden" />
                    <img id="image-preview"
                        src="{{ $accommodation->image ? asset('storage/' . $accommodation->image) : '' }}"
                        alt="Preview"
                        class="{{ $accommodation->image ? '' : 'hidden' }} absolute inset-0 w-full h-full object-cover z-0" />

                    <div id="image-placeholder"
                        class="{{ $accommodation->image ? 'hidden' : 'flex' }} flex-col items-center justify-center space-y-4 text-center z-10 p-6">
                        <div class="w-14 h-14 rounded-full bg-white/10 flex items-center justify-center backdrop-blur-md">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>

                        <button type="button" onclick="document.getElementById('image').click()"
                            class="btn-shimmer px-6 py-2.5 glass-btn text-white rounded-full font-bold text-xs transition-all shadow-md">
                            Upload Main Image
                        </button>

                        <span class="text-[11px] text-gray-400 tracking-wide">
                            Recommended size: 1920x1080px
                        </span>
                    </div>

                    <div class="absolute bottom-6 inset-x-6 flex items-center justify-between z-10">
                        <button type="button" onclick="document.getElementById('image').click()"
                            class="btn-shimmer w-14 h-14 rounded-xl bg-white/10 border border-white/10 flex items-center justify-center text-white hover:bg-white/20 transition-all backdrop-blur-md">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                        </button>

                        <button type="button" onclick="document.getElementById('image').click()"
                            class="btn-shimmer px-6 py-2 bg-white/20 border border-white/10 rounded-full text-xs font-semibold text-white hover:bg-white/30 transition-all backdrop-blur-md">
                            Change
                        </button>
                    </div>
                </div>
                @error('image')
                    <p class="text-red-500 pt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight mb-8">
                    Edit Accommodation
                </h1>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12">

                    <div class="space-y-6">

                        <div class="space-y-2">
                            <label class="block text-[11px] font-bold tracking-wider uppercase text-gray-400">
                                Accommodation Name
                            </label>
                            <input type="text" placeholder="e.g. Sunset Villa Santorini" name="name" id="name"
                                value="{{ old('name', $accommodation->name) }}"
                                class="w-full px-4 py-3.5 glass-input rounded-xl text-sm placeholder-gray-500 focus:outline-none focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/50 transition-all" />
                            @error('name')
                                <p class="text-red-500 pt-2">{{ $message }}</p>
                            @enderror
                            <input type="text" placeholder="Tagline" name="tagline" id="tagline"
                                value="{{ old('tagline', $accommodation->tagline) }}"
                                class="w-full px-4 py-3.5 glass-input rounded-xl text-sm placeholder-gray-500 focus:outline-none focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/50 transition-all" />
                            @error('tagline')
                                <p class="text-red-500 pt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[11px] font-bold tracking-wider uppercase text-gray-400">
                                Accommodation Type
                            </label>
                            <div>
                                <div class="relative">
                                    <select name="type" id="type"
                                        class="w-full px-4 py-3.5 glass-input rounded-xl text-sm text-gray-300 focus:outline-none focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/50 transition-all appearance-none cursor-pointer">
                                        <option value="" disabled
                                            {{ old('type', $accommodation->type) ? '' : 'selected' }}
                                            class="text-gray-500">
                                            Select accommodation type...
                                        </option>
                                        <option value="Hotel"
                                            {{ old('type', $accommodation->type) == 'Hotel' ? 'selected' : '' }}
                                            class="bg-slate-800 text-white">Hotel</option>
                                        <option value="Resort"
                                            {{ old('type', $accommodation->type) == 'Resort' ? 'selected' : '' }}
                                            class="bg-slate-800 text-white">Resort</option>
                                        <option value="Villas"
                                            {{ old('type', $accommodation->type) == 'Villas' ? 'selected' : '' }}
                                            class="bg-slate-800 text-white">Villas</option>
                                        <option value="Apartment"
                                            {{ old('type', $accommodation->type) == 'Apartment' ? 'selected' : '' }}
                                            class="bg-slate-800 text-white">Apartment</option>
                                    </select>
                                    <svg class="w-4 h-4 text-gray-400 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                                @error('type')
                                    <p class="text-red-500 pt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[11px] font-bold tracking-wider uppercase text-gray-400">
                                Location
                            </label>
                            <div>
                                <div class="relative">
                                    <select name="place_id" id="place_id"
                                        class="w-full pl-4 pr-10 py-3.5 glass-input rounded-xl text-sm text-gray-300 focus:outline-none focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/50 transition-all appearance-none cursor-pointer">
                                        <option value="" disabled
                                            {{ old('place_id', $accommodation->place_id) ? '' : 'selected' }}
                                            class="bg-slate-800 text-gray-400">
                                            Select Place
                                        </option>
                                        @foreach ($places as $place)
                                            <option value="{{ $place->id }}"
                                                {{ old('place_id', $accommodation->place_id) == $place->id ? 'selected' : '' }}
                                                class="bg-slate-800 text-white">
                                                {{ $place->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-4 h-4 text-gray-400 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                @error('place_id')
                                    <p class="text-red-500 pt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[11px] font-bold tracking-wider uppercase text-gray-400">
                                Price Per Night (USD)
                            </label>
                            <div>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-400">$</span>
                                    <input type="text" placeholder="0.00" name="price" id="price"
                                        value="{{ old('price', $accommodation->price) }}"
                                        class="w-full pl-8 pr-4 py-3.5 glass-input rounded-xl text-sm placeholder-gray-500 focus:outline-none focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/50 transition-all" />
                                </div>
                                @error('price')
                                    <p class="text-red-500 pt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="space-y-4 pt-2">
                            <label class="block text-[11px] font-bold tracking-wider uppercase text-gray-400">
                                Contact Information
                            </label>
                            <input type="email" placeholder="Email address" name="email" id="email"
                                value="{{ old('email', $accommodation->email) }}"
                                class="w-full px-4 py-3.5 glass-input rounded-xl text-sm placeholder-gray-500 focus:outline-none focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/50 transition-all" />
                            @error('email')
                                <p class="text-red-500 pt-2">{{ $message }}</p>
                            @enderror
                            <input type="tel" placeholder="Phone number" name="phone_number" id="phone_number"
                                value="{{ old('phone_number', $accommodation->phone_number) }}"
                                class="w-full px-4 py-3.5 glass-input rounded-xl text-sm placeholder-gray-500 focus:outline-none focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/50 transition-all" />
                            @error('phone_number')
                                <p class="text-red-500 pt-2">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="space-y-6 flex flex-col justify-between">

                        <div class="space-y-2 flex-1 flex flex-col">
                            <label class="block text-[11px] font-bold tracking-wider uppercase text-gray-400">
                                Description
                            </label>
                            <textarea rows="9" placeholder="Tell travelers about your unique place..." name="description"
                                id="description"
                                class="w-full p-4 glass-input rounded-xl text-sm placeholder-gray-500 focus:outline-none focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/50 transition-all resize-none flex-1">{{ old('description', $accommodation->description) }}</textarea>
                            @error('description')
                                <p class="text-red-500 pt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-4 pt-2">
                            <label class="block text-[11px] font-bold tracking-wider uppercase text-gray-400">
                                Amenities
                            </label>

                            <div class="grid grid-cols-2 gap-4 text-xs font-medium text-gray-300">
                                <div class="space-y-3">
                                    <label class="flex items-center space-x-3 cursor-pointer select-none">
                                        <input type="checkbox"
                                            class="w-4 h-4 rounded border-gray-700 bg-slate-800 text-cyan-500 focus:ring-0 focus:ring-offset-0" />
                                        <span>Infinity Pool</span>
                                    </label>
                                    <label class="flex items-center space-x-3 cursor-pointer select-none">
                                        <input type="checkbox"
                                            class="w-4 h-4 rounded border-gray-700 bg-slate-800 text-cyan-500 focus:ring-0 focus:ring-offset-0" />
                                        <span>Sea View</span>
                                    </label>
                                    <label class="flex items-center space-x-3 cursor-pointer select-none">
                                        <input type="checkbox"
                                            class="w-4 h-4 rounded border-gray-700 bg-slate-800 text-cyan-500 focus:ring-0 focus:ring-offset-0" />
                                        <span>Private Kitchen</span>
                                    </label>
                                </div>

                                <div class="space-y-3">
                                    <label class="flex items-center space-x-3 cursor-pointer select-none">
                                        <input type="checkbox"
                                            class="w-4 h-4 rounded border-gray-700 bg-slate-800 text-cyan-500 focus:ring-0 focus:ring-offset-0" />
                                        <span>Free Wi-Fi</span>
                                    </label>
                                    <label class="flex items-center space-x-3 cursor-pointer select-none">
                                        <input type="checkbox"
                                            class="w-4 h-4 rounded border-gray-700 bg-slate-800 text-cyan-500 focus:ring-0 focus:ring-offset-0" />
                                        <span>Air Conditioning</span>
                                    </label>
                                    <label class="flex items-center space-x-3 cursor-pointer select-none">
                                        <input type="checkbox"
                                            class="w-4 h-4 rounded border-gray-700 bg-slate-800 text-cyan-500 focus:ring-0 focus:ring-offset-0" />
                                        <span>Parking Space</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="lg:col-span-2 flex justify-end">
                        <button type="submit"
                            class="btn-shimmer px-15 py-4 bg-cyan-500/85 text-md text-white rounded-full font-bold border border-cyan-400/30 backdrop-blur-md shadow-lg shadow-cyan-500/25">
                            Update Accommodation
                        </button>
                    </div>
                </div>
            </div>

        </form>

    </div>

    <script>
        document.getElementById('image')?.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;
            const preview = document.getElementById('image-preview');
            const placeholder = document.getElementById('image-placeholder');
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
            placeholder?.classList.add('hidden');
            placeholder?.classList.remove('flex');
        });
    </script>
@endsection