<x-layout>
    <div class="container mt-4">
        <h1 class="mb-4">show user</h1>
        <div class="card">
            <div class="card-header">
                show user
            </div>
            <div class="card-body">
                <h5 class="card-title">{{ $users->name }}</h5>
                <p class="card-text">{{ $users->email }}</p>
                <p class="card-text">Created At: {{ $users->created_at->format('M d, Y') }}</p>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Back to Users</a>
            </div>
        </div>
    </div>
    </x-layout>