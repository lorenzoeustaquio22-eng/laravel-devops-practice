<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="p-10 max-w-2xl mx-auto">

    <!-- Header -->
    <h2 class="text-3xl font-bold text-gray-800 mb-6">
        Add Student
    </h2>

    <!-- Form Card -->
    <div class="bg-white shadow-md rounded-lg p-6">

        <form method="POST" action="/users" class="space-y-4">
            @csrf

            <!-- First Name -->
            <div>
                <label class="block text-gray-700 mb-1">First Name</label>
                <input
                    name="first_name"
                    placeholder="First Name"
                    class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                >
            </div>

            <!-- Last Name -->
            <div>
                <label class="block text-gray-700 mb-1">Last Name</label>
                <input
                    name="last_name"
                    placeholder="Last Name"
                    class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                >
            </div>

            <!-- Email -->
            <div>
                <label class="block text-gray-700 mb-1">Email</label>
                <input
                    type="email"
                    name="email"
                    placeholder="Email"
                    class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                >
            </div>

            <!-- Password -->
            <div>
                <label class="block text-gray-700 mb-1">Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Password"
                    class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                >
            </div>

            <!-- Button -->
            <button type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg w-full">
                Save Student
            </button>

        </form>

    </div>

</div>

</body>
</html>














<!-- <h2>Add Student</h2>

<form method="POST" action="/users">
    @csrf

    <input name="first_name" placeholder="First Name"><br><br>
    <input name="last_name" placeholder="Last Name"><br><br>
    <input name="email" placeholder="Email"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>
    <button type="submit">Save</button>
</form> -->
