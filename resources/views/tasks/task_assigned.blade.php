<x-layout>
    <div class="container mt-4">
        <h1 class="mb-4">Assigned Tasks</h1>
        <div class="card">
            <div class="card-header">
                Tasks Assigned to {{ $user->name }}
                <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm float-end">Back to Users</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Due Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tasks as $task)
                            <tr>
                                <td>{{ $task->title }}</td>
                                <td>{{ $task->description }}</td>
                                <td>{{ $task->status }}</td>
                                <td>{{ $task->due_date->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>  
    </div>
    </x-layout>