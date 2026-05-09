<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="p-10 max-w-2xl mx-auto">

    <!-- Header -->
    <h2 class="text-3xl font-bold text-gray-800 mb-6">
        Edit User
    </h2>

    <!-- Form Card -->
    <div class="bg-white shadow-md rounded-lg p-6">

        <form method="POST" action="{{ route('users.update', $user->id) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- First Name -->
            <div>
                <label class="block text-gray-700 mb-1">First Name</label>
                <input
                    type="text"
                    name="first_name"
                    value="{{ old('first_name', $user->first_name) }}"
                    required
                    class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                >
            </div>

            <!-- Last Name -->
            <div>
                <label class="block text-gray-700 mb-1">Last Name</label>
                <input
                    type="text"
                    name="last_name"
                    value="{{ old('last_name', $user->last_name) }}"
                    required
                    class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                >
            </div>

            <!-- Email -->
            <div>
                <label class="block text-gray-700 mb-1">Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                    class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                >
            </div>

            <!-- Password -->
            <div>
                <label class="block text-gray-700 mb-1">New Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Leave blank if not changing"
                    class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                >
            </div>

            <!-- File Upload -->
            <div>
                <label class="block text-gray-700 mb-1">Upload File</label>
                <input
                type="file"
                name="file"
                class="w-full border border-gray-300 p-3 rounded bg-white"
                >
            </div>

            <!-- Buttons -->
            <div class="flex gap-3">
                <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg w-full">
                    Update User
                </button>

                <a href="/users"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg text-center w-full">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>






















<!-- <h2>Edit User</h2>

<form method="POST" action="{{ route('users.update', $user->id) }}">
    @csrf
    @method('PUT')

    <input
        type="text"
        name="first_name"
        value="{{ old('first_name', $user->first_name) }}"
        placeholder="First Name"
        required
    >
    <br><br>

    <input
        type="text"
        name="last_name"
        value="{{ old('last_name', $user->last_name) }}"
        placeholder="Last Name"
        required
    >
    <br><br>

    <input
        type="email"
        name="email"
        value="{{ old('email', $user->email) }}"
        placeholder="Email"
        required
    >
    <br><br>

    <input
        type="password"
        name="password"
        placeholder="New Password (leave blank if not changing)"
    >
    <br><br>

    <button type="submit">Update User</button>
</form> -->
