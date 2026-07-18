@extends('layouts.app')

@section('content')
    <section class="card panel" style="max-width: 680px; margin: 0 auto;">
        <div class="panel-header">
            <span class="badge">Student registration</span>
            <h1>Create your student account.</h1>
            <p class="panel-lead">Register once and sign in to continue exploring the virtual labs anytime.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" style="display:grid;gap:20px;">
            @csrf

            @if ($errors->any())
                <div style="padding: 16px; background: #fee2e2; border-radius: 18px; border: 1px solid #fecaca; color: #b91c1c;">
                    <strong>Registration errors.</strong>
                    <ul style="margin: 10px 0 0; padding-left: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <label style="display:grid;gap:8px; font-weight:600; color:#111827;">
                Full name
                <input type="text" name="name" value="{{ old('name') }}" required autofocus style="width:100%;padding:14px 16px;border-radius:16px;border:1px solid #cbd5e1;background:#f8fafc;color:#0f172a;" />
            </label>

            <label style="display:grid;gap:8px; font-weight:600; color:#111827;">
                Email address
                <input type="email" name="email" value="{{ old('email') }}" required style="width:100%;padding:14px 16px;border-radius:16px;border:1px solid #cbd5e1;background:#f8fafc;color:#0f172a;" />
            </label>

            <label style="display:grid;gap:8px; font-weight:600; color:#111827;">
                Password
                <input type="password" name="password" required autocomplete="new-password" style="width:100%;padding:14px 16px;border-radius:16px;border:1px solid #cbd5e1;background:#f8fafc;color:#0f172a;" />
            </label>

            <label style="display:grid;gap:8px; font-weight:600; color:#111827;">
                Confirm password
                <input type="password" name="password_confirmation" required style="width:100%;padding:14px 16px;border-radius:16px;border:1px solid #cbd5e1;background:#f8fafc;color:#0f172a;" />
            </label>

            <label style="display:flex;align-items:center;gap:10px;font-weight:500;color:#475569;">
                <input type="checkbox" id="remember-registration" />
                Remember me for easy login later
            </label>

            <button type="submit" class="button">Register</button>

            <p class="muted" style="margin: 0;">Already registered? <a href="{{ route('login') }}" style="color:#4338ca; text-decoration:underline;">Sign in</a>.</p>
        </form>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.querySelector('form');
            const rememberCheckbox = document.getElementById('remember-registration');
            const emailInput = document.querySelector('input[name="email"]');
            const passwordInput = document.querySelector('input[name="password"]');

            form.addEventListener('submit', function () {
                if (rememberCheckbox.checked) {
                    const credentials = {
                        email: emailInput.value,
                        password: passwordInput.value,
                    };
                    localStorage.setItem('rememberedCredentials', JSON.stringify(credentials));
                } else {
                    localStorage.removeItem('rememberedCredentials');
                }
            });
        });
    </script>
@endsection
