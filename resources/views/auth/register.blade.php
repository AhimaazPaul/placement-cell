<x-guest-layout>

<div class="card">

    <div class="title">
        <h2>Student Registration</h2>
        <p>Create your placement account</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label>Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" required>

        <input type="hidden" name="role" value="student">

        <button class="btn">
            Register
        </button>

    </form>

    <div class="link">
        <a href="{{ route('login') }}" style="color:gray;">
            Already have an account? Login
        </a>
    </div>

</div>

</x-guest-layout>