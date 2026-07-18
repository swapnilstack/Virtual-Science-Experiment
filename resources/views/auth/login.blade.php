@extends('layouts.app')

@section('content')
    <section class="card panel" style="max-width: 680px; margin: 0 auto;">
        <div class="panel-header">
            <span class="badge">Student login</span>
            <h1>Welcome back.</h1>
            <p class="panel-lead">Log in to access the virtual science experiments and keep all student credentials saved securely in the database.</p>
        </div>

        <form method="POST" action="{{ route('login') }}" style="display:grid;gap:20px;">
            @csrf

            @if ($errors->any())
                <div style="padding: 16px; background: #fee2e2; border-radius: 18px; border: 1px solid #fecaca; color: #b91c1c;">
                    <strong>Login failed.</strong>
                    <ul style="margin: 10px 0 0; padding-left: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <label style="display:grid;gap:8px; font-weight:600; color:#111827;">
                Email address
                <input type="email" name="email" value="{{ old('email') }}" required autofocus style="width:100%;padding:14px 16px;border-radius:16px;border:1px solid #cbd5e1;background:#f8fafc;color:#0f172a;" />
            </label>

            <label style="display:grid;gap:8px; font-weight:600; color:#111827;">
                Password
                <input type="password" name="password" required autocomplete="current-password" style="width:100%;padding:14px 16px;border-radius:16px;border:1px solid #cbd5e1;background:#f8fafc;color:#0f172a;" />
            </label>

            <label style="display:flex;align-items:center;gap:10px;font-weight:500;color:#475569;">
                <input type="checkbox" name="remember" class="" />
                Remember me
            </label>

            <button type="submit" class="button">Log in</button>

            <p class="muted" style="margin: 0;">New student? <a href="{{ route('register') }}" style="color:#4338ca; text-decoration:underline;">Create an account</a>.</p>
        </form>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const saved = localStorage.getItem('rememberedCredentials');
            if (!saved) {
                return;
            }

            try {
                const credentials = JSON.parse(saved);
                if (credentials.email) {
                    const emailInput = document.querySelector('input[name="email"]');
                    emailInput.value = credentials.email;
                }
                if (credentials.password) {
                    const passwordInput = document.querySelector('input[name="password"]');
                    passwordInput.value = credentials.password;
                }
                const rememberCheckbox = document.querySelector('input[name="remember"]');
                if (rememberCheckbox) {
                    rememberCheckbox.checked = true;
                }
            } catch (error) {
                console.warn('Unable to parse remembered credentials:', error);
                localStorage.removeItem('rememberedCredentials');
            }
        });
    </script>
@endsection
