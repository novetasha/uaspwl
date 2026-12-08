<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CV. Bangkit Global Construction</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            /* Latar belakang tidak putih bersih (abu-abu kebiruan lembut) */
            background-color: #eef2f5; 
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            width: 100%;
            max-width: 900px;
            display: flex;
            flex-wrap: wrap;
        }
        .login-left {
            background: linear-gradient(135deg, #005a66 0%, #007b8a 100%);
            color: white;
            padding: 40px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            min-width: 300px;
        }
        
        .login-left h2 {
            font-weight: 700;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
            font-size: 1.8rem;
        }

        /* Logo di Tengah */
        .login-left img {
            max-width: 200px;
            width: 100%;
            height: auto;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.4));
        }
        
        .login-right {
            padding: 50px;
            flex: 1;
            min-width: 300px;
        }
        .login-right h3 {
            font-weight: 700;
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        .form-control {
            border-radius: 8px;
            padding: 12px;
            border: 1px solid #ced4da;
            background-color: #f9f9f9;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 138, 0.25);
            border-color: #007b8a;
            background-color: #fff;
        }
        
        .btn-login {
            background: #b02a37; 
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: 0.3s;
            margin-top: 10px;
        }
        .btn-login:hover {
            background: #8c212b;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <div class="login-card">
        <!-- BAGIAN KIRI: Branding & Logo -->
        <div class="login-left">
            <!-- Teks Nama Perusahaan Lengkap -->
            <h2>CV. Bangkit Global Construction</h2>
            
            <hr style="width: 60px; border: 2px solid #b02a37; opacity: 1; margin-top: 15px; margin-bottom: 25px;">
            
            <!-- Logo -->
            <!-- Pastikan file 'LogoBGC.png' ada di folder public/img/ -->
            <img src="{{ asset('img/LogoBGC.png') }}" alt="Logo CV. BGC" onerror="this.style.display='none'">
            
            <!-- Tulisan Sistem Manajemen di Bawah Logo -->
            <p class="mt-4" style="font-size: 1rem; opacity: 0.9;">Sistem Manajemen Proyek Terpadu</p>
        </div>

        <!-- BAGIAN KANAN: Form Login -->
        <div class="login-right">
            <h3>Welcome!</h3>
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="mb-3">
                    <label for="email" class="form-label fw-bold text-secondary">Email Address</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email Anda" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-bold text-secondary">Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Masukkan password" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-login">Masuk ke Sistem</button>
            </form>
            
            <!-- Link Register sudah dihilangkan sesuai kesepakatan (Aplikasi Tertutup) -->
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>