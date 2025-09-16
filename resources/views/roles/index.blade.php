<x-layout>
    <div class="container mt-4">
        <h1 class="mb-4">Roles</h1>
        <div class="card">
            <div class="card-header">   
                Role List
                <a href="{{ route('roles.create') }}" class="btn btn-primary btn-sm float-end">Add New Role</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $role)
                            <tr>
                                <td>{{ $role->name }}</td>
                                <td>{{ $role->created_at->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('roles.show', $role->id) }}" class="btn btn-sm btn-info">Show</a> 
                                    <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-sm btn-secondary">Edit</a>
                                    <form action="{{ route('roles.destroy', $role->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                            </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div> 
        </div>
    </div> 
    


    </x-layout>