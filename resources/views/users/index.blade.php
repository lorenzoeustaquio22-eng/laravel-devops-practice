<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="p-10">

     <div class="flex items-center gap-3">

        <!-- Add Student Button -->
        <a href="/users/create"
           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow">
            + Add Student
        </a>

        <!-- Logout Button -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow">
                Logout
            </button>
        </form>

    </div>

</div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table Card -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">

        <table class="w-full text-left">

            <!-- Table Head -->
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="p-4">File</th>
                    <th class="p-4">First Name</th>
                    <th class="p-4">Last Name</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>

            <!-- Table Body -->
            <tbody>
                @foreach($users as $user)
                <tr class="border-b hover:bg-gray-50">

                    <!-- FILE COLUMN -->
                    <td class="p-4">
                        @if($user->file)
                            <img src="{{ asset('storage/' . $user->file) }}"
                                class="w-12 h-12 object-cover rounded">
                        @else
                            No File
                        @endif
                    </td>

                    <td class="p-4">{{ $user->first_name }}</td>
                    <td class="p-4">{{ $user->last_name }}</td>
                    <td class="p-4">{{ $user->email }}</td>

                    <td class="p-4 flex gap-2">

                        <!-- View -->
                        <a href="/users/{{ $user->id }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded text-sm">
                            View
                        </a>

                        <!-- Edit -->
                        <a href="/users/{{ $user->id }}/edit"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                            Edit
                        </a>

                        <!-- Delete -->
                        <form action="/users/{{ $user->id }}" method="POST"
                              onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                Delete
                            </button>
                        </form>

                        <!-- payment -->
                        <!-- <form action="{{ route('pay') }}" method="post">
                            @csrf
                            <button>Pay Now</button>
                        </form> -->
                        <form action="{{ route('pay') }}" method="POST">
                            @csrf
                            <!-- <select name="plan">
                                <option value="pro">Pro - $5</option>
                                <option value="premium">Premium - $10</option>
                            </select> -->
                            <button type="submit">Pay</button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

</div>

</body>
</html>







<!-- <h2>Student List</h2>

<a href="/users/create">Add Student</a>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10">
<tr>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Email</th>
    <th>Actions</th>
</tr>

@foreach($users as $user)
<tr>
    <td>{{ $user->first_name }}</td>
    <td>{{ $user->last_name }}</td>
    <td>{{ $user->email }}</td>
    <td>
        <a href="/users/{{ $user->id }}">View</a>
        <a href="/users/{{ $user->id }}/edit">Edit</a>

        <form action="/users/{{ $user->id }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
        </form>
    </td>
</tr>
@endforeach
</table> -->
