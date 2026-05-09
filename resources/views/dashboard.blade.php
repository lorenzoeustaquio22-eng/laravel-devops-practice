<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white flex flex-col p-6">
        <h1 class="text-2xl font-bold mb-10">My System</h1>

        <a href="/dashboard" class="mb-4 hover:text-gray-300">🏠 Dashboard</a>
        <a href="/users" class="mb-4 hover:text-gray-300">👨‍🎓 Users</a>

        <form method="POST" action="/logout" class="mt-auto">
            @csrf
            <button class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded">
                Logout
            </button>
        </form>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-10">

        <h2 class="text-3xl font-bold mb-6">
            Dashboard
        </h2>

        <div class="bg-white p-6 rounded-lg shadow-md w-full md:w-1/2">
            <p class="text-gray-600">Welcome</p>
            <h3 class="text-xl font-semibold text-gray-800">
                {{ auth()->user()->first_name }}
            </h3>

            <a href="/users"
               class="inline-block mt-4 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                Go to Users
            </a>
        </div>

    </main>

</div>

</body>
</html>


















<!-- <h2>Dashboard</h2>

<p>Welcome {{ auth()->user()->first_name }}</p>
<a href="/students">Go to Students</a>
<form method="POST" action="/logout">
    @csrf
    <button>Logout</button>
</form> -->
