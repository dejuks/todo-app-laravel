<x-layout>
    <div class="container mt-4">
        <h1 class="mb-4">Tasks</h1>
        <div class="card">
            <div class="card-header">
            SHOW Task
            </div>
            <div class="card-body">
                <h5 class="card-title">{{ $tasks->title }}</h5>
                <p class="card-text">{{ $tasks->description }}</p>
                <p class="card-text">Status: 
                    @if($tasks->completed)
                        <span class="badge bg-success">Completed</span>
                    @else
                        <span class="badge bg-warning text-dark">Pending</span>
                    @endif
                </p>
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Back to Tasks</a>
            </div>
        </div>
    </div>
    </x-layout>