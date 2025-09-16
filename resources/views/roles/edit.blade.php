<x-layout>
    <div class="container mt-4">
        <h1 class="mb-4">Edit Role</h1>
        <div class="card">
            <div class="card-header">
                Edit Role
                <a href="{{ route('roles.index') }}" class="btn btn-secondary btn-sm float-end">Back to Roles</a>
            </div> 
            <div class="card-body">
                <form action="{{ route('roles.update', $role->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Role Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $role->name) }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Role</button>
                </form>
            </div>
        </div>  
    </div>
    </x-layout>