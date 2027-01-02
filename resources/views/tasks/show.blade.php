<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $task->title }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-2 text-sm">
                <p><strong>Description:</strong> {{ $task->description }}</p>
                <p><strong>Department:</strong> {{ $task->department?->name }}</p>
                <p><strong>Assigned to:</strong> {{ $task->assignee?->name }}</p>
                <p><strong>Created by:</strong> {{ $task->creator?->name }}</p>
                <p><strong>Priority:</strong> {{ ucfirst($task->priority) }}</p>
                <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $task->status)) }}</p>
                <p><strong>Due:</strong> {{ $task->due_date?->format('Y-m-d') }}</p>
                <a class="text-indigo-600" href="{{ route('tasks.index') }}">Back to tasks</a>
            </div>
        </div>
    </div>
</x-app-layout>