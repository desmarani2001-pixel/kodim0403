<?php
session_start();
include "../config/koneksi.php";

if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);

    $cek = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
    if(mysqli_num_rows($cek) > 0){
        $data = mysqli_fetch_assoc($cek);
        $_SESSION['admin'] = $username;
        $_SESSION['admin_id'] = $data['id'];
        $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
        
        // Update last login
        mysqli_query($conn, "UPDATE admin SET last_login=NOW() WHERE id='$data[id]'");
        
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <div class="logo-container">
    <!-- Logo GARUDA -->
    
</div>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Kodim 0403/OKU</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0b2b1e 0%, #1f4a2c 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* WARNA KORPORAT TNI */
        :root {
            --tni-green: #006747;
            --tni-red: #b22234;
            --tni-gold: #ffd700;
            --tni-dark: #1a2b3c;
        }

        /* Background Pattern */
        body::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 800px;
            height: 800px;
            background: rgba(255,215,0,0.03);
            border-radius: 50%;
            animation: float 20s infinite;
        }

        body::after {
            content: '⚔️';
            position: absolute;
            bottom: 50px;
            left: 50px;
            font-size: 150px;
            opacity: 0.05;
            transform: rotate(-15deg);
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
            100% { transform: translate(0, 0) rotate(360deg); }
        }

        /* Login Card */
        .login-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 40px;
            padding: 3rem;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.3);
            position: relative;
            z-index: 10;
            border: 1px solid rgba(255,215,0,0.2);
            animation: slideUp 0.8s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Logo */
        .login-logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-logo img {
            height: 80px;
            width: auto;
            margin-bottom: 1rem;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .brand-text {
            font-weight: 800;
            font-size: 2rem;
            color: var(--tni-green);
            line-height: 1.2;
        }

        .brand-sub {
            font-size: 0.8rem;
            letter-spacing: 3px;
            color: var(--tni-red);
            font-weight: 600;
            text-transform: uppercase;
        }

        /* Title */
        .login-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--tni-dark);
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .login-subtitle {
            text-align: center;
            color: #6c757d;
            margin-bottom: 2rem;
            font-size: 0.95rem;
        }

        /* Form */
        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-label {
            font-weight: 600;
            color: var(--tni-dark);
            margin-bottom: 0.5rem;
            display: block;
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--tni-green);
            font-size: 1.1rem;
            z-index: 10;
        }

        .form-control {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 2px solid #e9ecef;
            border-radius: 50px;
            font-size: 1rem;
            transition: all 0.3s;
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--tni-green);
            box-shadow: 0 0 0 4px rgba(0,103,71,0.1);
        }

        .form-control::placeholder {
            color: #adb5bd;
            font-size: 0.95rem;
        }

        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            cursor: pointer;
            transition: all 0.3s;
            z-index: 10;
        }

        .password-toggle:hover {
            color: var(--tni-green);
        }

        /* Options */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #6c757d;
            font-size: 0.9rem;
            cursor: pointer;
        }

        .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--tni-green);
            cursor: pointer;
        }

        .forgot-password {
            color: var(--tni-red);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s;
        }

        .forgot-password:hover {
            color: var(--tni-dark);
            text-decoration: underline;
        }

        /* Button */
        .btn-login {
            background: linear-gradient(135deg, var(--tni-green), #008755);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,103,71,0.3);
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transform: translate(-50%, -50%);
            transition: width 0.5s, height 0.5s;
        }

        .btn-login:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #008755, var(--tni-green));
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,103,71,0.4);
        }

        .btn-login i {
            margin-right: 10px;
            transition: transform 0.3s;
        }

        .btn-login:hover i {
            transform: translateX(5px);
        }

        /* Alert */
        .alert {
            background: rgba(178,34,52,0.1);
            border: 2px solid var(--tni-red);
            border-radius: 50px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--tni-red);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: shake 0.5s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        .alert i {
            font-size: 1.2rem;
        }

        /* Info Box */
        .info-box {
            background: rgba(0,103,71,0.05);
            border: 1px solid rgba(0,103,71,0.2);
            border-radius: 30px;
            padding: 1.5rem;
            margin-top: 2rem;
            text-align: center;
        }

        .info-box p {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .info-box .demo-credentials {
            font-family: monospace;
            background: rgba(0,103,71,0.1);
            padding: 0.5rem 1rem;
            border-radius: 30px;
            display: inline-block;
            color: var(--tni-green);
            font-weight: 600;
            margin-top: 0.5rem;
        }

        /* Footer */
        .login-footer {
            margin-top: 2rem;
            text-align: center;
            color: rgba(255,255,255,0.8);
            font-size: 0.9rem;
        }

        .login-footer a {
            color: var(--tni-gold);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        /* Loading Spinner */
        .spinner {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.8);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .spinner.show {
            display: flex;
        }

        .spinner-inner {
            width: 60px;
            height: 60px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid var(--tni-red);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 576px) {
            .login-card {
                margin: 1rem;
                padding: 2rem;
            }

            .brand-text {
                font-size: 1.6rem;
            }

            .login-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

<!-- Loading Spinner -->
<div class="spinner" id="spinner">
    <div class="spinner-inner"></div>
</div>

<!-- Login Card -->
<div class="login-card">
    <!-- Logo -->
    <div class="login-logo">
        <div class="brand-text">KODIM 0403/OKU</div>
        <div class="brand-sub">ADMIN PORTAL</div>
    </div>

    <!-- Title -->
    <h1 class="login-title">Selamat Datang</h1>
    <p class="login-subtitle">Silakan login untuk mengakses dashboard admin</p>

    <!-- Error Alert -->
    <?php if(isset($error)): ?>
        <div class="alert">
            <i class="fas fa-exclamation-circle"></i>
            <?= $error; ?>
        </div>
    <?php endif; ?>

    <!-- Login Form -->
    <form method="POST" id="loginForm">
        <!-- Username Field -->
        <div class="form-group">
            <label class="form-label">Username</label>
            <div class="input-group">
                <i class="fas fa-user input-icon"></i>
                <input type="text" 
                       class="form-control" 
                       name="username" 
                       placeholder="Masukkan username" 
                       required 
                       autocomplete="off"
                       value="<?= isset($_COOKIE['remember_username']) ? $_COOKIE['remember_username'] : ''; ?>">
            </div>
        </div>

        <!-- Password Field -->
        <div class="form-group">
            <label class="form-label">Password</label>
            <div class="input-group">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" 
                       class="form-control" 
                       name="password" 
                       id="password" 
                       placeholder="Masukkan password" 
                       required>
                <i class="fas fa-eye password-toggle" id="togglePassword" onclick="togglePassword()"></i>
            </div>
        </div>

        <!-- Options -->
        <div class="form-options">
            <label class="remember-me">
                <input type="checkbox" name="remember" <?= isset($_COOKIE['remember_username']) ? 'checked' : ''; ?>>
                <span>Ingat saya</span>
            </label>
            <a href="forgot-password.php" class="forgot-password">
                <i class="fas fa-key me-1"></i>Lupa Password?
            </a>
        </div>

        <!-- Login Button -->
        <button type="submit" name="login" class="btn-login" onclick="showSpinner()">
            <i class="fas fa-sign-in-alt"></i>
            Login
        </button>
    </form>

    

<!-- Footer -->
<div class="login-footer">
    <p>© <?= date('Y'); ?> KODIM 0403/OKU. All rights reserved.<br>
    <a href="../index.php"><i class="fas fa-home me-1"></i>Kembali ke Beranda</a></p>
</div>

<!-- JavaScript -->
<script>
    // Toggle Password Visibility
    function togglePassword() {
        const password = document.getElementById('password');
        const toggle = document.getElementById('togglePassword');
        
        if (password.type === 'password') {
            password.type = 'text';
            toggle.classList.remove('fa-eye');
            toggle.classList.add('fa-eye-slash');
        } else {
            password.type = 'password';
            toggle.classList.remove('fa-eye-slash');
            toggle.classList.add('fa-eye');
        }
    }

    // Show Spinner on Form Submit
    function showSpinner() {
        document.getElementById('spinner').classList.add('show');
    }

    // Hide Spinner when page loads
    window.addEventListener('load', function() {
        document.getElementById('spinner').classList.remove('show');
    });

    // Form Validation
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const username = document.querySelector('input[name="username"]').value;
        const password = document.querySelector('input[name="password"]').value;
        
        if (!username || !password) {
            e.preventDefault();
            alert('Username dan Password harus diisi!');
        }
    });

    // Auto-focus username field
    document.querySelector('input[name="username"]').focus();

    // Enter key submission
    document.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            document.querySelector('button[name="login"]').click();
        }
    });

    // Remember Me functionality
    const rememberCheckbox = document.querySelector('input[name="remember"]');
    const usernameInput = document.querySelector('input[name="username"]');
    
    if (rememberCheckbox.checked) {
        // Jika remember di-check, simpan cookie selama 30 hari
        document.cookie = `remember_username=${usernameInput.value}; max-age=2592000; path=/`;
    }
</script>

<!-- Bootstrap JS (optional, for additional features) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>