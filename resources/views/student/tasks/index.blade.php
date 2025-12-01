<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Available Tasks') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if(session('success'))
                        <div class="mb-4 font-medium text-sm text-green-600">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="mb-4 font-medium text-sm text-red-600">
                            {{ session('error') }}
                        </div>
                    @endif

                    <h3 class="text-lg font-bold mb-4">{{ __('My Applications') }}</h3>
                    @if($appliedTasks->isEmpty())
                        <p class="mb-6">{{ __('You have not applied for any tasks.') }}</p>
                    @else
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 mb-8">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('Priority') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('Task Name') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('Study Type') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody id="applications-list" class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($appliedTasks as $application)
                                <tr data-id="{{ $application->id }}" data-priority="{{ $application->priority }}">
                                    <td class="px-6 py-4 whitespace-nowrap text-center font-bold">{{ $application->priority }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $application->task->naziv_rada }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ ucfirst($application->task->tip_studija) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap flex items-center gap-2">
                                        <div class="flex flex-col">
                                            <button onclick="moveUp({{ $application->id }})" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">▲</button>
                                            <button onclick="moveDown({{ $application->id }})" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">▼</button>
                                        </div>
                                        <form method="POST" action="{{ route('tasks.unapply', $application->task) }}" class="ml-4">
                                            @csrf
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-bold">
                                                {{ __('Remove') }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    <h3 class="text-lg font-bold mb-4">{{ __('Available Tasks') }}</h3>
                    @if($tasks->isEmpty())
                        <p>{{ __('No tasks available.') }}</p>
                    @else
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('Task Name') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('Study Type') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('Teacher') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($tasks as $task)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $task->naziv_rada }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ ucfirst($task->tip_studija) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $task->nastavnik->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if(in_array($task->id, $appliedTaskIds))
                                                <form method="POST" action="{{ route('tasks.unapply', $task) }}">
                                                    @csrf
                                                    <x-secondary-button type="submit" class="text-red-600 hover:text-red-800">
                                                        {{ __('Unapply') }}
                                                    </x-secondary-button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('tasks.apply', $task) }}">
                                                    @csrf
                                                    <x-primary-button>
                                                        {{ __('Apply') }}
                                                    </x-primary-button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function moveUp(id) {
            move(id, -1);
        }

        function moveDown(id) {
            move(id, 1);
        }

        function move(id, direction) {
            const rows = Array.from(document.querySelectorAll('#applications-list tr'));
            const index = rows.findIndex(row => row.dataset.id == id);
            
            if (index < 0) return;
            if (direction === -1 && index === 0) return; // Already at top
            if (direction === 1 && index === rows.length - 1) return; // Already at bottom

            const row = rows[index];
            const targetIndex = index + direction;
            const targetRow = rows[targetIndex];

            // Swap in DOM
            if (direction === -1) {
                row.parentNode.insertBefore(row, targetRow);
            } else {
                row.parentNode.insertBefore(targetRow, row);
            }

            updatePriorities();
        }

        function updatePriorities() {
            const rows = document.querySelectorAll('#applications-list tr');
            const applications = [];

            rows.forEach((row, index) => {
                const priority = index + 1;
                row.querySelector('td:first-child').innerText = priority;
                applications.push({
                    id: row.dataset.id,
                    priority: priority
                });
            });

            fetch('{{ route('student.tasks.update-priorities') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ applications: applications })
            }).then(response => {
                if (response.ok) {
                    // Optional: Show success message
                } else {
                    alert('Failed to update priorities');
                }
            });
        }
    </script>
</x-app-layout>