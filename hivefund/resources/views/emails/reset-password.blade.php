<h3>Hello {{ $account->name }}</h3>

<p>You requested a password reset for HiveFund.</p>

<p>Click the link below:</p>

<a href="{{ url('/reset-password/'.$token) }}">
    Reset Password
</a>

<p>If you didn't ask for this, ignore this email.</p>