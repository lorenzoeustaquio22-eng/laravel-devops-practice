<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md">

        <!-- Card -->
        <div class="bg-white shadow-md rounded-lg p-8">

            <!-- Title -->
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">
                Reset Password
            </h2>

            <!-- Instruction -->
            <p class="text-gray-600 text-center mb-6">
                Enter your new password below.
            </p>

            <!-- Error Message -->
            @if($errors->any())
                <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('reset.password') }}" class="space-y-4">
                @csrf

                <!-- New Password -->
                <div>
                    <label class="block text-gray-700 mb-1">New Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Enter new password"
                        class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                        required
                    >
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-gray-700 mb-1">Confirm Password</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="Confirm password"
                        class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                        required
                    >
                </div>

                <!-- Button -->
                <button type="submit"
                        class="w-full bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-lg shadow">
                    Reset Password
                </button>

            </form>

            <!-- Back to Login -->
            <p class="text-center mt-4 text-sm text-gray-600">
                Back to
                <a href="/login" class="text-blue-500 hover:underline">Login</a>
            </p>

        </div>

    </div>

</body>
</html>

<!-- <form method="POST" action="{{ route('reset.password') }}">
    @csrf
    <input type="password" name="password" placeholder="New Password" required>
    <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
    <button type="submit">Reset Password</button>
</form> -->
