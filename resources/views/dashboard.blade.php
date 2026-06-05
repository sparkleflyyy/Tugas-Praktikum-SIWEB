<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col md:flex-row items-center gap-6">
                        <!-- Foto Profil -->
                        <div class="flex-shrink-0">
                            @if(Auth::user()->profile_image)
                                <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" alt="Foto Profil" class="h-24 w-24 rounded-full object-cover border-4 border-indigo-100 shadow-md">
                            @else
                                <div class="h-24 w-24 rounded-full bg-gray-100 border border-gray-300 flex items-center justify-center text-gray-400">
                                    <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <!-- Detail Profil -->
                        <div class="flex-grow text-center md:text-left">
                            <h3 class="text-2xl font-bold text-gray-800">{{ Auth::user()->name }}</h3>
                            <div class="mt-1">
                                <span class="bg-indigo-100 text-indigo-800 text-xs px-2.5 py-0.5 rounded-full uppercase font-semibold">
                                    Role: {{ Auth::user()->role }}
                                </span>
                            </div>
                            <div class="mt-4 space-y-2 text-gray-600 text-sm">
                                <p class="flex items-center justify-center md:justify-start gap-2">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                    Email: {{ Auth::user()->email }}
                                </p>
                                <p class="flex items-center justify-center md:justify-start gap-2">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Username: {{ Auth::user()->username }}
                                </p>
                            </div>
                        </div>

                        <!-- Tombol Edit Profil -->
                        <div class="flex-shrink-0 mt-4 md:mt-0">
                            <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-950 focus:ring focus:ring-indigo-300 disabled:opacity-25 transition">
                                Edit Profil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Link ke Halaman Utama Produk -->
            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-950">
                    <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Halaman Produk (Katalog)
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
