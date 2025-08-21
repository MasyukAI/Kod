<x-filament-panels::page>
    <div class="space-y-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-4">
                🎯 Picky Components Demo
            </h2>
            <p class="text-gray-600 dark:text-gray-400 mb-6">
                Welcome to the Picky components demo! This showcases the beautiful radio and checkbox components 
                with enhanced features like searchability, bulk operations, custom colors, descriptions, and extras.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="bg-blue-50 dark:bg-blue-950/20 p-4 rounded-lg border border-blue-200 dark:border-blue-800">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                        <h3 class="font-semibold text-blue-900 dark:text-blue-100">Radio Components</h3>
                    </div>
                    <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">Single selection with style</p>
                </div>
                <div class="bg-green-50 dark:bg-green-950/20 p-4 rounded-lg border border-green-200 dark:border-green-800">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                        <h3 class="font-semibold text-green-900 dark:text-green-100">Checkbox Components</h3>
                    </div>
                    <p class="text-sm text-green-700 dark:text-green-300 mt-1">Multiple selection made easy</p>
                </div>
                <div class="bg-purple-50 dark:bg-purple-950/20 p-4 rounded-lg border border-purple-200 dark:border-purple-800">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-purple-500 rounded-full"></div>
                        <h3 class="font-semibold text-purple-900 dark:text-purple-100">Searchable</h3>
                    </div>
                    <p class="text-sm text-purple-700 dark:text-purple-300 mt-1">Filter through large option sets</p>
                </div>
                <div class="bg-orange-50 dark:bg-orange-950/20 p-4 rounded-lg border border-orange-200 dark:border-orange-800">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                        <h3 class="font-semibold text-orange-900 dark:text-orange-100">Bulk Operations</h3>
                    </div>
                    <p class="text-sm text-orange-700 dark:text-orange-300 mt-1">Select/deselect all at once</p>
                </div>
            </div>

            <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4">
                <h4 class="font-medium text-gray-900 dark:text-gray-100 mb-2">✨ Features Available:</h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-sm text-gray-600 dark:text-gray-400">
                    <div>• Searchable options</div>
                    <div>• Custom descriptions</div>
                    <div>• Extra information</div>
                    <div>• Bulk toggle (checkboxes)</div>
                    <div>• Custom colors</div>
                    <div>• Dark theme support</div>
                    <div>• Responsive design</div>
                    <div>• PHP Enum support</div>
                </div>
            </div>
        </div>

        <form wire:submit="create">
            {{ $this->form }}
            
            <button type="submit">
                Submit
            </button>
        </form>
        
        <x-filament-actions::modals />
    </div>
</x-filament-panels::page>
