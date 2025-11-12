@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        font-family: 'Poppins', sans-serif;
        min-height: 100vh;
        color: #fff;
    }

    .login-wrapper {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-card {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 2.5rem;
        width: 380px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.4);
        transition: all 0.3s ease;
        animation: fadeInUp 0.8s ease;
    }

    .login-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.5);
    }

    .login-title {
        text-align: center;
        font-size: 1.8rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        color: #ffffff;
    }

    .form-label {
        font-weight: 500;
        color: #dfe6f1;
    }

    .form-control {
        background: rgba(255, 255, 255, 0.15);
        border: none;
        border-radius: 12px;
        color: #fff;
        padding: 0.75rem 1rem;
    }

    .form-control::placeholder {
        color: #cfd8dc;
    }

    .btn-login {
        background: linear-gradient(135deg, #4facfe, #00f2fe);
        border: none;
        border-radius: 12px;
        color: #fff;
        font-weight: 600;
        padding: 0.7rem;
        transition: all 0.3s ease;
    }

    .btn-login:hover {
        background: linear-gradient(135deg, #3b8dfc, #00d8f6);
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(79, 172, 254, 0.5);
    }

    .footer-text {
        margin-top: 1rem;
        text-align: center;
        font-size: 0.85rem;
        color: #d3d3d3;
    }

    .footer-text a {
        color: #4facfe;
        text-decoration: none;
        font-weight: 600;
    }

    @keyframes fadeInUp {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="login-wrapper">
    <div class="login-card">
        <h4 class="login-title">Selamat Datang</h4>

        @if($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.custom') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email kamu" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <div class="mb-3">
                <label for="role" class="form-label">Pilih Role</label>
                <select name="role" class="form-control" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin">Admin</option>
                    <option value="user">Pengguna</option>
                </select>
            </div>

            <button type="submit" class="btn btn-login w-100">Masuk</button>
        </form>

        <div class="footer-text">
            <span>© 2025 CRUDCB</span>
        </div>
    </div>
</div>
@endsection
