<form method="POST" action="{{ route('payment.otp.verify') }}">
    @csrf

    <input type="text" name="otp" placeholder="Enter Payment OTP" required>

    <button type="submit">Verify OTP</button>
</form>

<form method="POST" action="{{ route('payment.otp.send') }}">
    @csrf
    <button type="submit">Send OTP</button>
</form>

@if(session('payment_otp_verified'))
    <form method="POST" action="{{ route('pay') }}">
        @csrf

        @if ($errors->any())
            <div style="color:red;">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <select name="plan" required>
            <option value="pro">Pro - $5</option>
            <option value="premium">Premium - $10</option>
        </select>

        <button type="submit">Proceed to Pay</button>
    </form>
@endif

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif
