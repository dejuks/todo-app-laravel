<x-layout>
    <div class="row mb-4">
                    <div class="col-12">
                        <h2 class="mb-4">Edits</h2>
                    </div>
        <div class="card">
            <div class="card-header">
                Edit  Task
            </div>
            <div class="card-body">
                <form action="{{ route('tasks.update', $tasks->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ $tasks->title }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required>{{ $tasks->description }}</textarea>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="completed" name="completed" {{ $tasks->completed ? 'checked' : '' }}>
                        <label class="form-check-label" for="completed">Completed</label>
                    </div> 
                    <button type="submit" class="btn btn-primary">Update Task</button>
                </form>
            </div>
        </div>
    </div>
    </x-layout>