<!-- <h2>Student List</h2>

<a href="/students/create">Add Student</a>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10">
    <tr>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Email</th>
        <th>File</th>
        <th>Actions</th>
    </tr>

    @foreach($students as $student)
    <tr>
        <td>{{ $student->first_name }}</td>
        <td>{{ $student->last_name }}</td>
        <td>{{ $student->email }}</td>

        <td>
            @if($student->file)
                <img src="{{ asset('storage/uploads/' . $student->file) }}" width="80">
            @else
                No file
            @endif
        </td>

        <td>
            <a href="/students/{{ $student->id }}/edit">Edit</a>

            <form action="/students/{{ $student->id }}" method="post" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

<form action="/logout" method="post">
    @csrf
    <button>Logout</button>
</form> -->
