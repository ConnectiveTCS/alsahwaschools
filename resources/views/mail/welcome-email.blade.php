<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f9f9f9;
        color: #333;
        padding: 20px;
    }

    .container {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        padding: 20px;
        max-width: 600px;
        margin-top: 30rem;
        margin: auto;
    }

    h1 {
        color: #2c3e50;
    }

    p {
        line-height: 1.6;
    }

    .button {
        display: inline-block;
        padding: 10px 20px;
        margin-top: 10px;
        margin-bottom: 20px;
        background-color: #3490dc;
        color: #fff;
        text-decoration: none;
        border-radius: 4px;
    }

    .button:hover {
        background-color: #2779bd;
    }

    .login-details {
        background-color: #f1f1f1;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 10px;
        margin-top: 10px;
    }
</style>

<div class="container">
    <h1>Welcome to Al Sahwa Comms, {{ $user->name }}!</h1>
    <p>
        We're excited to have you on board. Here are your login details:
    </p>
    <div class="login-details">
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Password:</strong> {{ $password }}</p>
    </div>
    <p>
        Please log in and change your password as soon as possible for security reasons.
    </p>
    <a href="{{ route('login', ['email' => $user->email, 'password' => $password]) }}" class="button">Log In to Your Account</a>
    <p>
        If you have any questions or need assistance, feel free to reach out to our support team.
    </p>
    <p>
        Best regards,<br>
        The Team
    </p>
</div>
