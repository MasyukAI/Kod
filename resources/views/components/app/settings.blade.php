<div 
    x-data="settingsMenu" 
    class="relative inline-flex items-center mx-2"
    @mouseenter="showMenu" 
    @mouseleave="startCloseTimer"
>
    <!-- Settings Gear Icon -->
    <button
        type="button"
        class="settings-button hover:text-neutral-700 dark:hover:text-gray-300 transition-transform duration-300 ease-in-out hover:rotate-45"
        aria-label="Settings"
    >
        <svg class="lg:h-5 lg:w-5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
        </svg>
    </button>

    <!-- Settings Menu - shown on hover -->
    <div 
        x-show="isOpen" 
        x-cloak 
        @mouseenter="keepMenuOpen" 
        @mouseleave="startCloseTimer"
        class="absolute bottom-8 right-0 mb-2 origin-bottom-right z-50 min-w-[220px]"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
    >
        <!-- Settings Card -->
        <div class="rounded-md shadow-lg ring-1 ring-black ring-opacity-5 backdrop-blur-md bg-white/90 dark:bg-black/90 p-4 border dark:border-gray-800 overflow-hidden">
            <div class="text-center mb-3 pb-2 border-b dark:border-gray-700">
                <h3 class="text-sm font-medium text-gray-900 dark:text-white">Appearance</h3>
            </div>
            
            <div class="space-y-3">
                <!-- Dark Mode Toggle -->
                <div class="flex items-center justify-between group">
                    <div class="flex items-center">
                        <svg class="h-4 w-4 mr-2 text-gray-600 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  x-bind:d="!isDarkMode 
                                    ? 'M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z'
                                    : 'M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z'">
                            </path>
                        </svg>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">
                            <span x-text="!isDarkMode ? 'Light Mode' : 'Dark Mode'"></span>
                        </label>
                    </div>
                    <button 
                        @click="toggleDarkMode" 
                        class="relative inline-flex h-5 w-9 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors ease-in-out duration-200 focus:outline-none"
                        :class="isDarkMode ? 'bg-green-600 group-hover:bg-green-700' : 'bg-gray-200 dark:bg-gray-700 group-hover:bg-gray-300 dark:group-hover:bg-gray-600'"
                    >
                        <span class="sr-only">Toggle Dark Mode</span>
                        <span 
                            class="pointer-events-none relative inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                            :class="isDarkMode ? 'translate-x-4' : 'translate-x-0'"
                        ></span>
                    </button>
                </div>
                
                <!-- Matrix Animation Toggle -->
                <div class="flex items-center justify-between group">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="h-4 w-4 mr-2 text-gray-600 dark:text-gray-300">
                            <style>
                                @keyframes fall {
                                    0% { transform: translateY(-50%); opacity: 0.1; }
                                    50% { opacity: 1; }
                                    100% { transform: translateY(150%); opacity: 0.1; }
                                }
                                .matrix-char {
                                    font-family: 'Courier New', monospace;
                                    font-size: 5px; /* Slightly larger for visibility */
                                    fill: currentColor; /* text-gray-600 (black) in light mode, dark:text-gray-300 (white-ish) in dark mode */
                                    animation: fall 1.2s linear infinite;
                                    text-anchor: middle;
                                }
                                .char1 { animation-delay: 0s; }
                                .char2 { animation-delay: 0.3s; }
                                .char3 { animation-delay: 0.6s; }
                                .char4 { animation-delay: 0.9s; }
                            </style>
                            <rect width="24" height="24" fill="none"/>
                            <text x="6" y="0" class="matrix-char char1">カ</text>
                            <text x="12" y="0" class="matrix-char char2">タ</text>
                            <text x="18" y="0" class="matrix-char char3">0</text>
                            <text x="24" y="0" class="matrix-char char4">ナ</text>
                        </svg>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">
                            Kod Effect
                        </label>
                    </div>
                    <button 
                        @click="toggleMatrix" 
                        class="relative inline-flex h-5 w-9 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors ease-in-out duration-200 focus:outline-none"
                        :class="isMatrixEnabled ? 'bg-green-600 group-hover:bg-green-700' : 'bg-gray-200 dark:bg-gray-700 group-hover:bg-gray-300 dark:group-hover:bg-gray-600'"
                    >
                        <span class="sr-only">Toggle Matrix Effect</span>
                        <span 
                            class="pointer-events-none relative inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                            :class="isMatrixEnabled ? 'translate-x-4' : 'translate-x-0'"
                        ></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
[x-cloak] { display: none !important; }
</style>