<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Add Task') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('tasks.store') }}">
                        @csrf

                        <!-- Naziv rada -->
                        <div>
                            <x-input-label for="naziv_rada" :value="__('Task Name')" />
                            <x-text-input id="naziv_rada" class="block mt-1 w-full" type="text" name="naziv_rada"
                                :value="old('naziv_rada')" required autofocus />
                            <x-input-error :messages="$errors->get('naziv_rada')" class="mt-2" />
                        </div>

                        <!-- Naziv rada (Engleski) -->
                        <div class="mt-4">
                            <x-input-label for="naziv_rada_eng" :value="__('Task Name (English)')" />
                            <x-text-input id="naziv_rada_eng" class="block mt-1 w-full" type="text"
                                name="naziv_rada_eng" :value="old('naziv_rada_eng')" required />
                            <x-input-error :messages="$errors->get('naziv_rada_eng')" class="mt-2" />
                        </div>

                        <!-- Zadatak rada -->
                        <div class="mt-4">
                            <x-input-label for="zadatak_rada" :value="__('Task Assignment')" />
                            <textarea id="zadatak_rada" name="zadatak_rada"
                                class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                rows="4" required>{{ old('zadatak_rada') }}</textarea>
                            <x-input-error :messages="$errors->get('zadatak_rada')" class="mt-2" />
                        </div>

                        <!-- Tip studija -->
                        <div class="mt-4">
                            <x-input-label for="tip_studija" :value="__('Study Type')" />
                            <select id="tip_studija" name="tip_studija"
                                class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="stručni">{{ __('Professional') }}</option>
                                <option value="preddiplomski">{{ __('Undergraduate') }}</option>
                                <option value="diplomski">{{ __('Graduate') }}</option>
                            </select>
                            <x-input-error :messages="$errors->get('tip_studija')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ms-4">
                                {{ __('Save') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>