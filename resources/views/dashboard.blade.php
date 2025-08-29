<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-gray-500 text-sm">Total Tasks</div>
                        <div class="text-2xl font-bold text-gray-900">{{ $totalTasks ?? 0 }}</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-gray-500 text-sm">Done</div>
                        <div class="text-2xl font-bold text-green-700">{{ $doneTasks ?? 0 }}</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-gray-500 text-sm">Pending</div>
                        <div class="text-2xl font-bold text-yellow-700">{{ $pendingTasks ?? 0 }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Tasks</h3>
                        <a href="{{ route('tasks.index') }}" class="text-blue-600 hover:text-blue-800">View all</a>
                    </div>
                    @if(!empty($recentTasks) && $recentTasks->count())
                        <ul class="divide-y divide-gray-200">
                            @foreach($recentTasks as $task)
                                <li class="py-3 flex items-center justify-between">
                                    <div>
                                        <div class="font-medium text-gray-900">{{ $task->title }}</div>
                                        <div class="text-sm text-gray-500">{{ $task->created_at->format('M d, Y H:i') }}</div>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $task->status === 'done' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                            {{ ucfirst($task->status) }}
                                        </span>
                                        <a href="{{ route('tasks.show', $task) }}" class="text-blue-600 hover:text-blue-800">View</a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500">No recent tasks yet. <a href="{{ route('tasks.create') }}" class="text-blue-600 hover:text-blue-800">Create one</a>.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
