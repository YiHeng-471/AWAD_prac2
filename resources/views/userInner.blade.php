<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
    
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Users</h1>
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Operations</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <a href="/deleteUser/{{ $user->id }}">Delete</a>
                    </td>
                    <td>
                        <a href="/updateUser/{{ $user->id }}">Update</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <style>
        .w-5 {
            display: none;
        }
    </style>

    <div>
        {{ $users->links() }}
    </div>
</body>