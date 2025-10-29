<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Users Export</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        a { color: blue; text-decoration: none; }
    </style>
</head>
<body>
    <h2>Users List</h2>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Profile Picture</th>
                <th>Resume (PDF)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $index => $user)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>
                        @if($user->profile_pic)
                            <img src="{{ public_path('storage/' . $user->profile_pic) }}" width="50" height="50">
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                        @if($user->resume)
                            <a href="{{ asset('storage/' . $user->resume) }}" target="_blank">View Resume</a>
                        @else
                            N/A
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
