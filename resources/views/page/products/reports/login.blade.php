<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Stockify</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
        }

        .login-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            padding: 2rem;
            width: 100%;
            max-width: 400px;
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-title {
            font-weight: 600;
            color: #333;
        }

        .btn-login {
            background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-login:hover {
            opacity: 0.9;
            transform: scale(1.02);
        }

        .logo {
            width: 80px;
            margin-bottom: 10px;
        }

        .form-select, .form-control {
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="login-card text-center">
        <img src="https://cdn-icons-png.flaticon.com/512/2910/2910768.png" alt="Logo" class="logo">
        <h4 class="login-title mb-4">Login ke Stockify</h4>

        @if($errors->any())
            <div class="alert alert-danger py-2">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-3 text-start">
    <label for="role" class="form-label">Role</label>
    <select name="role" class="form-select" required>
        <option value="">-- Pilih Role --</option>
        <option value="Admin" {{ old('role') == 'Admin' ? 'selected' : '' }}>Admin</option>
        <option value="Pengelola Gudang" {{ old('role') == 'Pengelola Gudang' ? 'selected' : '' }}>Pengelola Gudang</option>
        <option value="Supply" {{ old('role') == 'Supply' ? 'selected' : '' }}>Supply</option>
    </select>
</div>

            <div class="mb-3 text-start">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email anda" required value="{{ old('email') }}">
            </div>

            <div class="mb-4 text-start">
                <label for="password" class="form-label">Kata Sandi</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
            </div>

            <button type="submit" class="btn btn-login w-100 py-2">Masuk</button>
        </form>
    </div>
</body>
</html>
