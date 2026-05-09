<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="p-10 max-w-2xl mx-auto">



    <!-- Header -->
    <h2 class="text-3xl font-bold text-gray-800 mb-6">
        Student Details
    </h2>

        <!-- Profile -->
        <div>
            <p class="text-gray-500 text-sm">Profile</p>

            @if($user->file)
                <img src="{{ asset('storage/' . $user->file) }}"
                    class="w-32 h-32 object-cover rounded-full mt-2">
            @else
                <p class="text-gray-400">No Image</p>
            @endif
        </div>

        <!-- First Name -->
        <div>
            <p class="text-gray-500 text-sm">First Name</p>
            <p class="text-lg font-semibold text-gray-800">
                {{ $user->first_name }}
            </p>
        </div>

        <!-- Last Name -->
        <div>
            <p class="text-gray-500 text-sm">Last Name</p>
            <p class="text-lg font-semibold text-gray-800">
                {{ $user->last_name }}
            </p>
        </div>

        <!-- Email -->
        <div>
            <p class="text-gray-500 text-sm">Email</p>
            <p class="text-lg font-semibold text-gray-800">
                {{ $user->email }}
            </p>
        </div>

        <!-- Buttons -->
        <div class="pt-4 flex gap-3">

            <a href="/users"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg text-center w-full">
                Back
            </a>

            <a href="/users/{{ $user->id }}/edit"
               class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg text-center w-full">
                Edit
            </a>

        </div>

    </div>

</div>

</body>
</html>













<!-- <h2>Student Details</h2>

<p><strong>First Name:</strong> {{ $user->first_name }}</p>
<p><strong>Last Name:</strong> {{ $user->last_name }}</p>
<p><strong>Email:</strong> {{ $user->email }}</p>

<br>

<a href="/users">Back</a> -->
