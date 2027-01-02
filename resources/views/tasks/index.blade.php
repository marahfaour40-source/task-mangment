<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tasks</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500">
                            <th class="py-2">Title</th>
                            <th>Department</th>
                            <th>Assigned to</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tasks as $task)
                            <tr class="border-t">
                                <td class="py-2">{{ $task->title }}</td>
                                <td>{{ $task->department?->name }}</td>
                                <td>{{ $task->assignee?->name }}</td>
                                <td>{{ ucfirst($task->priority) }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $task->status)) }}</td>
                                <td><a class="text-indigo-600" href="{{ route('tasks.show', $task) }}">View</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-3 text-gray-500">No tasks to show.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <p class="mt-4 text-sm text-gray-500">Showing {{ $tasks->count() }} task(s)</p>
            </div>
        </div>
    </div>
</x-app-layout>