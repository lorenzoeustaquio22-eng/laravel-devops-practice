<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md">

        <!-- Card -->
        <div class="bg-white shadow-md rounded-lg p-8">

            <!-- Title -->
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">
                Login
            </h2>

            <!-- Error Message -->
            @if(session('error'))
                <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="/login" class="space-y-4">
                @csrf

                <!-- Email -->
                <div>
                    <label class="block text-gray-700 mb-1">Email</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email"
                        class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                        required
                    >
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-gray-700 mb-1">Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                        class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                    >
                </div>

                <!-- forgot Password -->
                 <a href="/forgot-password"
                    class="text-blue-400">
                    Forgot Password</a>

                <!-- Button -->
                <button type="submit"
                        class="w-full bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-lg shadow">
                    Login
                </button>

            </form>

        </div>

    </div>

</body>
</html>
