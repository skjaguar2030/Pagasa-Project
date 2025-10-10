<div class="sticky top-0 z-50">
    <nav class="bg-white border-b border-gray-300" x-data="{ mobileOpen: false, showNotification: false }">
        <div class="px-4 md:px-10 2xl:px-64">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <span class="text-3xl font-bold text-sky-500">Pagasa</span>
                    </div>
                </div>

                <div class="hidden md:block">
                    <div class="flex justify-center gap-2">

                        <a href="{{route('home')}}" 
                            wire:navigate 
                            class="px-4 py-2 rounded-lg text-md font-medium transition-all duration-200 flex gap-1 bg-transparent hover:bg-sky-500 text-gray-600 hover:text-white">
                            <div class="pt-[3px]">
                                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                </svg>
                            </div>
                            <span>Home</span>
                        </a>

                        <a href="{{route('about')}}" 
                            wire:navigate  
                            class="px-4 py-2 rounded-lg text-md font-medium transition-all duration-200 flex gap-1 bg-transparent hover:bg-sky-500 text-gray-600 hover:text-white">
                            <div class="pt-[3px]">
                                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <span>About</span>
                        </a>

                        <div x-data="{ openServices: false }" class="relative">
                            <button @click="openServices = !openServices"
                                class="px-4 py-1 rounded-lg text-md font-medium transition-all duration-200 flex gap-1 bg-transparent hover:bg-sky-500 text-gray-600 hover:text-white items-center">
                                <div class="pt-[4px]">
                                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <span class="pt-1">Services</span>
                                <svg class="size-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="openServices"
                                @click.away="openServices = false"
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="absolute left-0 mt-2 w-40 bg-white border border-gray-200 rounded-lg shadow-lg z-50"
                                style="display: none;">
                                <a href="{{ route('employer-page') }}"
                                    wire:navigate
                                    class="block px-4 py-2 text-gray-700 hover:bg-blue-100 rounded-t-lg transition">
                                    Employer
                                </a>
                                <a href="{{ route('individual-page') }}"
                                    wire:navigate
                                    class="block px-4 py-2 text-gray-700 hover:bg-blue-100 rounded-b-lg transition">
                                    Individual
                                </a>
                            </div>
                        </div>
                        
                        <div x-show="tooltip" 
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 transform scale-95"
                                x-transition:enter-end="opacity-100 transform scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100 transform scale-100"
                                x-transition:leave-end="opacity-0 transform scale-95"
                                class="absolute top-full mt-2 px-2 py-1 text-xs text-white bg-gray-800 rounded shadow-lg whitespace-nowrap"
                                style="display: none;">
                            Navigate to
                        </div>
                    </div>
                </div>

                <!-- Right side items -->
                <div class="hidden md:flex items-center space-x-4">
                    <div class="hidden md:flex items-center space-x-4">
                        <a href="{{ route('contact') }}" class="px-3 py-2 border-2 border-sky-500 text-white font-bold rounded-lg bg-gradient-to-r from-sky-500 to-blue-700 shadow-sm hover:bg-none hover:text-sky-500 duration-200 hover:border-sky-600 hover:bg-sky-50 transition-all duration-200 flex gap-2">
                            <div class="pt-[3px]">
                                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <span>
                                CONTACT US
                            </span>
                        </a>
                    </div>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button @click="mobileOpen = !mobileOpen" 
                            class="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                x-show="!mobileOpen" d="M4 6h16M4 12h16M4 18h16"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                x-show="mobileOpen" d="M6 18L18 6M6 6l12 12" style="display: none;"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Navigation Menu -->
        <div x-show="mobileOpen" 
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 transform -translate-y-2"
            x-transition:enter-end="opacity-100 transform translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 transform translate-y-0"
            x-transition:leave-end="opacity-0 transform -translate-y-2"
            class="md:hidden bg-white border-t border-gray-200"
            style="display: none;">
            <div class="p-3 space-y-2">
                <a href="{{route('home')}}" 
                    wire:navigate 
                    class="px-4 py-2 rounded-lg text-md font-medium transition-all duration-200 flex gap-1 bg-transparent hover:bg-blue-100 text-gray-600">
                    <div class="pt-[3px]">
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </div>
                    <span>Home</span>
                </a>
                <a href="{{route('about')}}" 
                    wire:navigate  
                    class="px-4 py-2 rounded-lg text-md font-medium transition-all duration-200 flex gap-1 bg-transparent hover:bg-blue-100 text-gray-600">
                    <div class="pt-[3px]">
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <span>About</span>
                </a>
                <div x-data="{ openServices: false }" class="relative">
                    <button @click="openServices = !openServices"
                        class="px-4 py-2 rounded-lg text-md font-medium transition-all duration-200 flex gap-1 bg-transparent hover:bg-blue-100 text-gray-600 items-center">
                        <div class="pt-[3px]">
                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <span>Services</span>
                        <svg class="size-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="openServices"
                        @click.away="openServices = false"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute left-0 mt-2 w-40 bg-white border border-gray-200 rounded-lg shadow-lg z-50"
                        style="display: none;">
                        <a href="{{ route('employer-page') }}"
                            wire:navigate
                            class="block px-4 py-2 text-gray-700 hover:bg-blue-100 rounded-t-lg transition">
                            Employer
                        </a>
                        <a href="{{ route('individual-page') }}"
                            wire:navigate
                            class="block px-4 py-2 text-gray-700 hover:bg-blue-100 rounded-b-lg transition">
                            Individual
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Notification Toast -->
        <div x-show="showNotification" 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform translate-x-full"
            x-transition:enter-end="opacity-100 transform translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 transform translate-x-0"
            x-transition:leave-end="opacity-0 transform translate-x-full"
            x-init="$watch('showNotification', value => { if(value) setTimeout(() => showNotification = false, 3000) })"
            class="fixed top-20 right-4 bg-white rounded-lg shadow-lg border border-gray-200 p-4 max-w-sm z-50"
            style="display: none;">
            <div class="flex items-start space-x-3">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="size-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-900">Navigation Updated</p>
                    <p class="text-sm text-gray-500">Active item changed to: <span class="font-semibold">00000</span></p>
                </div>
                <button @click="showNotification = false" class="flex-shrink-0 text-gray-400 hover:text-gray-600">
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Wire listener for navigation changes -->
    <script>
        document.addEventListener('livewire:load', function () {
            Livewire.on('navItemChanged', item => {
                // You can add custom JavaScript here when navigation changes
                console.log('Navigation changed to:', item);
            });
        });
    </script>
</div>
