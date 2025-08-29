<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Task Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @auth
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <p class="text-green-700">
                        Welcome back, <strong>{{ Auth::user()->name }}</strong>!
                    </p>
                </div>
            @endauth

            <div class="bg-white shadow-md rounded-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">{{ $task->title }}</h1>
                    <div class="flex items-center space-x-3">
                        <span class="px-3 py-1 text-sm font-semibold rounded-full 
                            {{ $task->status === 'done' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ ucfirst($task->status) }}
                        </span>
                        <form method="POST" action="{{ route('tasks.update', $task) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="title" value="{{ $task->title }}" />
                            <input type="hidden" name="description" value="{{ $task->description }}" />
                            <input type="hidden" name="status" value="{{ $task->status === 'done' ? 'pending' : 'done' }}" />
                            <button type="submit" class="text-xs px-2 py-1 rounded-md border {{ $task->status === 'done' ? 'border-yellow-400 text-yellow-700 hover:bg-yellow-50' : 'border-green-400 text-green-700 hover:bg-green-50' }}">
                                Mark {{ $task->status === 'done' ? 'Pending' : 'Done' }}
                            </button>
                        </form>
                    </div>
                </div>

                @if($task->description)
                    <div class="mb-6">
                        <h3 class="text-sm font-medium text-gray-700 mb-2">Description</h3>
                        <div class="p-4 bg-gray-50 rounded-md">
                            <p class="text-gray-800 whitespace-pre-wrap">{{ $task->description }}</p>
                        </div>
                    </div>
                @endif

                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-2">Task Details</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">Created:</span>
                            <span class="text-gray-800">{{ $task->created_at->format('M d, Y \a\t H:i') }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Last Updated:</span>
                            <span class="text-gray-800">{{ $task->updated_at->format('M d, Y \a\t H:i') }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex space-x-3">
                    <a href="{{ route('tasks.edit', $task) }}" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                        Edit Task
                    </a>
                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Are you sure you want to delete this task?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors">
                            Delete
                        </button>
                    </form>
                    <a href="{{ route('tasks.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors">
                        Back to Tasks
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
