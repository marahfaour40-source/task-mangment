<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @if ($user->isAdmin())
                Admin Dashboard
            @elseif ($user->isManager())
                Manager Dashboard
            @else
                My Dashboard
            @endif
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-lg text-gray-900">Welcome, <strong>{{ $user->name }}</strong></p>
                <p class="text-sm text-gray-500">
                    Role: {{ ucfirst($user->role) }}
                    @if ($user->department) · Department: {{ $user->department->name }} @endif
                </p>
            </div>

            {{-- Summary cards --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <div class="text-sm text-gray-500">
                        {{ $user->isEmployee() ? 'My tasks' : ($user->isManager() ? 'Department tasks' : 'All tasks') }}
                    </div>
                    <div class="text-3xl font-bold text-gray-900">{{ $total }}</div>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <div class="text-sm text-gray-500">Overdue</div>
                    <div class="text-3xl font-bold text-red-600">{{ $overdue }}</div>
                </div>

                @foreach ($extra as $label => $value)
                    <div class="bg-white shadow-sm sm:rounded-lg p-5">
                        <div class="text-sm text-gray-500">{{ $label }}</div>
                        <div class="text-3xl font-bold text-gray-900">{{ $value }}</div>
                    </div>
                @endforeach
            </div>

            {{-- Tasks by status --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-3">Tasks by status</h3>
                @forelse ($byStatus as $status => $count)
                    <div class="flex justify-between border-b py-2 text-sm">
                        <span class="text-gray-700">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                        <span class="font-semibold">{{ $count }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No tasks yet.</p>
                @endforelse
            </div>

            {{-- Recent tasks --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-3">Latest tasks</h3>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500">
                            <th class="py-2">Title</th>
                            <th>Assigned to</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Due</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentTasks as $task)
                            <tr class="border-t">
                                <td class="py-2">{{ $task->title }}</td>
                                <td>{{ $task->assignee?->name }}</td>
                                <td>{{ ucfirst($task->priority) }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $task->status)) }}</td>
                                <td>{{ $task->due_date?->format('Y-m-d') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-3 text-gray-500">No tasks to show.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>