<aside class="w-64 bg-secondary dark:bg-gray-800 shadow-md hidden md:block">
    <div class="h-full flex flex-col p-4">
        <div class="mb-6 px-2">
            <h2 class="text-xl font-bold text-indigo-300 dark:text-indigo-400">Talent Mapping</h2>
            <p class="text-xs text-slate-400 mt-0.5">Sistem Pakar Pemetaan Bakat</p>
        </div>

        <nav class="flex-1 space-y-2">
            <div class="h-full px-1 py-2 overflow-y-auto bg-secondary dark:bg-gray-800">
                <ul class="space-y-2 font-medium">

                    {{-- 1. Dashboard Perkenalan --}}
                    <li>
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center p-2.5 rounded-lg transition duration-75 group {{ request()->routeIs('dashboard*') ? 'bg-slate-800 text-white' : 'text-slate-100 hover:bg-slate-800 dark:text-white dark:hover:bg-gray-700' }}">
                            <svg class="w-5 h-5 text-slate-200 transition duration-75 group-hover:text-white"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                viewBox="0 0 22 21">
                                <path d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z" />
                                <path d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z" />
                            </svg>
                            <span class="ms-3">Dashboard</span>
                        </a>
                    </li>

                    {{-- 2. Asesmen Bakat --}}
                    @php
                        $isAsesmenActive = request()->routeIs('talent.search', 'talent.development', 'talent.portofolio');
                    @endphp
                    <li>
                        <button type="button"
                            class="flex items-center w-full p-2.5 text-base rounded-lg transition duration-75 group {{ $isAsesmenActive ? 'bg-slate-800 text-white' : 'text-slate-100 hover:bg-slate-800 dark:text-white dark:hover:bg-gray-700' }}"
                            aria-controls="asesmen-dropdown" data-collapse-toggle="asesmen-dropdown">
                            <svg class="shrink-0 w-5 h-5 text-slate-200 transition duration-75 group-hover:text-white"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 5V4a1 1 0 0 0-1-1H8.914a1 1 0 0 0-.707.293L4.293 7.207A1 1 0 0 0 4 7.914V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-5M9 3v4a1 1 0 0 1-1 1H4m11.383.772 2.745 2.746m1.215-3.906a2.089 2.089 0 0 1 0 2.953l-6.65 6.646L9 17.95l.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z" />
                            </svg>
                            <span class="flex-1 ms-3 text-left whitespace-nowrap">Asesmen Bakat</span>
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4" />
                            </svg>
                        </button>

                        <ul id="asesmen-dropdown" class="{{ $isAsesmenActive ? '' : 'hidden' }} py-2 space-y-1">
                            <li>
                                <a href="{{ route('talent.search') }}"
                                    class="flex items-center w-full p-2 text-sm rounded-lg pl-11 transition duration-75 {{ request()->routeIs('talent.search') ? 'bg-slate-700 text-indigo-300 font-semibold' : 'text-slate-200 hover:bg-slate-800' }}">
                                    Penelusuran Bakat
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('talent.development') }}"
                                    class="flex items-center w-full p-2 text-sm rounded-lg pl-11 transition duration-75 {{ request()->routeIs('talent.development') ? 'bg-slate-700 text-indigo-300 font-semibold' : 'text-slate-200 hover:bg-slate-800' }}">
                                    Pengembangan Bakat
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('talent.portofolio') }}"
                                    class="flex items-center w-full p-2 text-sm rounded-lg pl-11 transition duration-75 {{ request()->routeIs('talent.portofolio') ? 'bg-slate-700 text-indigo-300 font-semibold' : 'text-slate-200 hover:bg-slate-800' }}">
                                    Portofolio
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- 3. Hasil Rekomendasi UKM --}}
                    <li>
                        <a href="{{ route('talent.hasil') }}"
                            class="flex items-center p-2.5 rounded-lg transition duration-75 group {{ request()->routeIs('talent.hasil', 'talent.pengembangan.hasil', 'talent.portofolio.hasil') ? 'bg-slate-800 text-white' : 'text-slate-100 hover:bg-slate-800 dark:text-white dark:hover:bg-gray-700' }}">
                            <svg class="w-5 h-5 text-slate-200 transition duration-75 group-hover:text-white"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11.083 5.104c.35-.8 1.485-.8 1.834 0l1.752 4.022a1 1 0 0 0 .84.597l4.463.342c.9.069 1.255 1.2.556 1.771l-3.33 2.723a1 1 0 0 0-.337 1.016l1.03 4.119c.214.858-.71 1.552-1.474 1.106l-3.913-2.281a1 1 0 0 0-1.008 0L7.583 20.8c-.764.446-1.688-.248-1.474-1.106l1.03-4.119A1 1 0 0 0 6.8 14.56l-3.33-2.723c-.698-.571-.342-1.702.557-1.771l4.462-.342a1 1 0 0 0 .84-.597l1.753-4.022Z" />
                            </svg>
                            <span class="ms-3">Hasil Rekomendasi</span>
                        </a>
                    </li>

                    {{-- Daftar UKM --}}
                    <li>
                        <a href="{{ route('ukm.index') }}"
                            class="flex items-center p-2.5 rounded-lg transition duration-75 group {{ request()->routeIs('ukm.*') ? 'bg-slate-800 text-white' : 'text-slate-100 hover:bg-slate-800 dark:text-white dark:hover:bg-gray-700' }}">
                            <svg class="w-5 h-5 text-slate-200 transition duration-75 group-hover:text-white"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 0 0-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 0 1 5.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 0 1 9.288 0M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM7 10a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z" />
                            </svg>
                            <span class="ms-3">Daftar UKM</span>
                        </a>
                    </li>

                    {{-- 4. Refleksi Diri --}}
                    <li>
                        <a href="{{ route('talent.refleksi') }}"
                            class="flex items-center p-2.5 rounded-lg transition duration-75 group {{ request()->routeIs('talent.refleksi*') ? 'bg-slate-800 text-white' : 'text-slate-100 hover:bg-slate-800 dark:text-white dark:hover:bg-gray-700' }}">
                            <svg class="w-5 h-5 text-slate-200 transition duration-75 group-hover:text-white"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.03v13m0-13c-2.819-.831-4.715-1.076-8.029-1.023A.99.99 0 0 0 3 6v11c0 .563.466 1.014 1.03 1.007 3.122-.043 5.018.212 7.97 1.023m0-13c2.819-.831 4.715-1.076 8.029-1.023A.99.99 0 0 1 21 6v11c0 .563-.466 1.014-1.03 1.007-3.122-.043-5.018.212-7.97 1.023" />
                            </svg>
                            <span class="ms-3">Refleksi Diri</span>
                        </a>
                    </li>

                    {{-- 5. History Pengisian --}}
                    <li>
                        <a href="{{ route('talent.history') }}"
                            class="flex items-center p-2.5 rounded-lg transition duration-75 group {{ request()->routeIs('talent.history*') ? 'bg-slate-800 text-white' : 'text-slate-100 hover:bg-slate-800 dark:text-white dark:hover:bg-gray-700' }}">
                            <svg class="w-5 h-5 text-slate-200 transition duration-75 group-hover:text-white"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <span class="ms-3">History Pengisian</span>
                        </a>
                    </li>

                </ul>
            </div>
        </nav>
    </div>
</aside>

{{-- Mobile Drawer Sidebar --}}
<div id="sidebar"
    class="fixed inset-y-0 left-0 z-40 w-64 p-4 overflow-y-auto transition-transform -translate-x-full bg-secondary dark:bg-gray-800"
    tabindex="-1" aria-labelledby="drawer-label">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 id="drawer-label" class="text-xl font-bold text-indigo-300 dark:text-indigo-400">
                Talent Mapping
            </h2>
            <p class="text-xs text-slate-400">Pemetaan Bakat Mahasiswa</p>
        </div>
        <button type="button" data-drawer-hide="sidebar" aria-controls="sidebar"
            class="text-indigo-300 bg-transparent hover:bg-slate-800 hover:text-white rounded-lg text-sm w-8 h-8 flex items-center justify-center">
            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
            </svg>
            <span class="sr-only">Close menu</span>
        </button>
    </div>

    <nav class="flex-1 space-y-2">
        <ul class="space-y-2 font-medium">
            <li>
                <a href="{{ route('dashboard') }}"
                    class="flex items-center p-2.5 rounded-lg {{ request()->routeIs('dashboard*') ? 'bg-slate-800 text-white' : 'text-slate-100 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 text-slate-200" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 21">
                        <path d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z" />
                        <path d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z" />
                    </svg>
                    <span class="ms-3">Dashboard</span>
                </a>
            </li>

            <li>
                <button type="button"
                    class="flex items-center w-full p-2.5 text-base rounded-lg {{ $isAsesmenActive ? 'bg-slate-800 text-white' : 'text-slate-100 hover:bg-slate-800' }}"
                    aria-controls="asesmen-dropdown-mobile" data-collapse-toggle="asesmen-dropdown-mobile">
                    <svg class="w-5 h-5 text-slate-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18 5V4a1 1 0 0 0-1-1H8.914a1 1 0 0 0-.707.293L4.293 7.207A1 1 0 0 0 4 7.914V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-5M9 3v4a1 1 0 0 1-1 1H4m11.383.772 2.745 2.746m1.215-3.906a2.089 2.089 0 0 1 0 2.953l-6.65 6.646L9 17.95l.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z" />
                    </svg>
                    <span class="flex-1 ms-3 text-left">Asesmen Bakat</span>
                    <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4" />
                    </svg>
                </button>

                <ul id="asesmen-dropdown-mobile" class="{{ $isAsesmenActive ? '' : 'hidden' }} py-2 space-y-1">
                    <li>
                        <a href="{{ route('talent.search') }}"
                            class="block px-4 py-2 pl-11 text-sm rounded-md {{ request()->routeIs('talent.search') ? 'bg-slate-700 text-indigo-300 font-semibold' : 'text-slate-200 hover:bg-slate-700' }}">
                            Penelusuran Bakat
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('talent.development') }}"
                            class="block px-4 py-2 pl-11 text-sm rounded-md {{ request()->routeIs('talent.development') ? 'bg-slate-700 text-indigo-300 font-semibold' : 'text-slate-200 hover:bg-slate-700' }}">
                            Pengembangan Bakat
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('talent.portofolio') }}"
                            class="block px-4 py-2 pl-11 text-sm rounded-md {{ request()->routeIs('talent.portofolio') ? 'bg-slate-700 text-indigo-300 font-semibold' : 'text-slate-200 hover:bg-slate-700' }}">
                            Portofolio
                        </a>
                    </li>
                </ul>
            </li>

            <li>
                <a href="{{ route('talent.hasil') }}"
                    class="flex items-center p-2.5 rounded-lg {{ request()->routeIs('talent.hasil', 'talent.pengembangan.hasil', 'talent.portofolio.hasil') ? 'bg-slate-800 text-white' : 'text-slate-100 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 text-slate-200 transition duration-75 group-hover:text-white"
                        aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11.083 5.104c.35-.8 1.485-.8 1.834 0l1.752 4.022a1 1 0 0 0 .84.597l4.463.342c.9.069 1.255 1.2.556 1.771l-3.33 2.723a1 1 0 0 0-.337 1.016l1.03 4.119c.214.858-.71 1.552-1.474 1.106l-3.913-2.281a1 1 0 0 0-1.008 0L7.583 20.8c-.764.446-1.688-.248-1.474-1.106l1.03-4.119A1 1 0 0 0 6.8 14.56l-3.33-2.723c-.698-.571-.342-1.702.557-1.771l4.462-.342a1 1 0 0 0 .84-.597l1.753-4.022Z" />
                    </svg>
                    <span class="ms-3">Hasil Rekomendasi</span>
                </a>
            </li>

            <li>
                <a href="{{ route('ukm.index') }}"
                    class="flex items-center p-2.5 rounded-lg {{ request()->routeIs('ukm.*') ? 'bg-slate-800 text-white' : 'text-slate-100 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 text-slate-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 0 0-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 0 1 5.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 0 1 9.288 0M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM7 10a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z" />
                    </svg>
                    <span class="ms-3">Daftar UKM</span>
                </a>
            </li>

            <li>
                <a href="{{ route('talent.refleksi') }}"
                    class="flex items-center p-2.5 rounded-lg {{ request()->routeIs('talent.refleksi*') ? 'bg-slate-800 text-white' : 'text-slate-100 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 text-slate-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.03v13m0-13c-2.819-.831-4.715-1.076-8.029-1.023A.99.99 0 0 0 3 6v11c0 .563.466 1.014 1.03 1.007 3.122-.043 5.018.212 7.97 1.023m0-13c2.819-.831 4.715-1.076 8.029-1.023A.99.99 0 0 1 21 6v11c0 .563-.466 1.014-1.03 1.007-3.122-.043-5.018.212-7.97 1.023" />
                    </svg>
                    <span class="ms-3">Refleksi Diri</span>
                </a>
            </li>

            <li>
                <a href="{{ route('talent.history') }}"
                    class="flex items-center p-2.5 rounded-lg {{ request()->routeIs('talent.history*') ? 'bg-slate-800 text-white' : 'text-slate-100 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 text-slate-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span class="ms-3">History Pengisian</span>
                </a>
            </li>
        </ul>
    </nav>
</div>