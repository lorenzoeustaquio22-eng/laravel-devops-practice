<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify OTP</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md">

        <!-- Card -->
        <div class="bg-white shadow-md rounded-lg p-8">

            <!-- Title -->
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">
                Verify OTP
            </h2>

            <!-- Instruction -->
            <p class="text-gray-600 text-center mb-6">
                Enter the OTP sent to your email.
            </p>

            <!-- Error Message -->
            @if(session('error'))
                <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Verify OTP Form -->
            <form method="POST" action="{{ route('otp.verify') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-gray-700 mb-1">OTP Code</label>
                    <input
                        type="text"
                        name="otp"
                        placeholder="Enter OTP"
                        class="w-full border border-gray-300 p-3 rounded text-center tracking-widest text-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                        required
                    >
                </div>

                <button type="submit"
                        class="w-full bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-lg shadow">
                    Verify OTP
                </button>

            </form>

            <!-- Resend OTP -->
            <form method="POST" action="{{ route('resend.otp') }}" class="mt-4 text-center">
                @csrf
                <button type="submit"
                        class="text-blue-500 hover:underline text-sm">
                    Resend OTP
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







<!-- <form method="POST" action="{{ route('otp.verify') }}">
    @csrf

    @if(session('error'))
        <div>{{ session('error') }}</div>
    @endif

    <input type="text" name="otp" placeholder="Enter OTP" required>
    <button type="submit">Verify OTP</button>
</form>

<form method="POST" action="{{ route('send.otp') }}">
    @csrf
    <button type="submit">Resend OTP</button>
</form> -->
