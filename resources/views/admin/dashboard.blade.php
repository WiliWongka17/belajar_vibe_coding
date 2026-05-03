<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Countdown Settings -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border border-gray-100">
                <div class="max-w-xl">
                    <section>
                        <header>
                            <h2 class="text-lg font-medium text-gray-900">
                                {{ __('Countdown Settings') }}
                            </h2>
                            <p class="mt-1 text-sm text-gray-600">
                                {{ __('Set the announcement date and time.') }}
                            </p>
                        </header>

                        <form method="post" action="{{ route('admin.update-countdown') }}" class="mt-6 space-y-6">
                            @csrf
                            <div>
                                <x-input-label for="countdown_date" :value="__('Target Date & Time')" />
                                <x-text-input id="countdown_date" name="countdown_date" type="datetime-local" class="mt-1 block w-full" :value="str_replace(' ', 'T', substr($countdownDate ?? '', 0, 16))" required />
                                <x-input-error class="mt-2" :messages="$errors->get('countdown_date')" />
                            </div>

                            <div class="flex items-center gap-4">
                                <x-primary-button>{{ __('Save') }}</x-primary-button>
                                @if (session('status') === 'countdown-updated')
                                    <p class="text-sm text-emerald-600 font-medium">{{ __('Saved.') }}</p>
                                @endif
                            </div>
                        </form>
                    </section>
                </div>
            </div>

            <!-- CSV Upload -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border border-gray-100">
                <div class="max-w-xl">
                    <section>
                        <header>
                            <h2 class="text-lg font-medium text-gray-900">
                                {{ __('Import Students') }}
                            </h2>
                            <p class="mt-1 text-sm text-gray-600">
                                {{ __('Upload a CSV file containing NIS, Name, and Class.') }}
                            </p>
                        </header>

                        <form method="post" action="{{ route('admin.import-csv') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
                            @csrf
                            <div>
                                <x-input-label for="csv_file" :value="__('CSV File')" />
                                <input id="csv_file" name="csv_file" type="file" class="mt-1 block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none p-2" required />
                                <x-input-error class="mt-2" :messages="$errors->get('csv_file')" />
                            </div>

                            <div class="flex items-center gap-4">
                                <x-primary-button>{{ __('Import') }}</x-primary-button>
                                @if (session('status') === 'csv-imported')
                                    <p class="text-sm text-emerald-600 font-medium">{{ __('Imported.') }}</p>
                                @endif
                            </div>
                        </form>
                    </section>
                </div>
            </div>

            <!-- Student List -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border border-gray-100">
                <section>
                    <header class="mb-6">
                        <h2 class="text-lg font-medium text-gray-900">
                            {{ __('Student List') }}
                        </h2>
                    </header>

                    <div class="overflow-hidden border border-gray-200 rounded-xl">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">NIS</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Class</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($students as $student)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $student->nis }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $student->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $student->class }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500 italic">No data found. Please upload a CSV.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

        </div>
    </div>
</x-app-layout>
