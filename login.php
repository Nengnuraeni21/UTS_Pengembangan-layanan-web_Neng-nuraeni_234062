<?php // app/views/auth/login.php ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? $data['title'] : 'Login - Cake and Coffee' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --brown-dark:  #3e1f00;
            --brown-mid:   #7b3f00;
            --brown-light: #c8a26b;
            --cream:       #fdf6ee;
            --accent:      #e8b86d;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--brown-dark) 0%, #5c2e00 50%, var(--brown-mid) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-wrapper {
            width: 100%;
            max-width: 440px;
            padding: 16px;
        }
        .login-card {
            background: var(--cream);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, var(--brown-dark), var(--brown-mid));
            padding: 36px 32px 28px;
            text-align: center;
        }
        .login-logo {
            font-size: 3.2rem;
            display: block;
            margin-bottom: 8px;
        }
        .login-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.9rem;
            color: var(--accent);
            letter-spacing: 1px;
            margin: 0;
        }
        .login-subtitle {
            color: var(--brown-light);
            font-size: 0.82rem;
            margin-top: 4px;
        }
        .login-body {
            padding: 32px;
        }
        .form-label {
            font-weight: 500;
            font-size: 0.88rem;
            color: var(--brown-dark);
        }
        .form-control {
            border: 1.5px solid #ddd;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 0.93rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus {
            border-color: var(--brown-light);
            box-shadow: 0 0 0 0.2rem rgba(123,63,0,0.15);
        }
        .input-group-text {
            border-radius: 10px 0 0 10px;
            background: #f5ece0;
            border: 1.5px solid #ddd;
            border-right: none;
            color: var(--brown-mid);
        }
        .input-group .form-control {
            border-radius: 0 10px 10px 0;
            border-left: none;
        }
        .input-group .form-control:focus {
            border-left: none;
        }
        .btn-login {
            background: linear-gradient(135deg, var(--brown-dark), var(--brown-mid));
            color: var(--accent);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            transition: opacity 0.2s, transform 0.1s;
            width: 100%;
        }
        .btn-login:hover {
            opacity: 0.9;
            transform: translateY(-1px);
            color: var(--accent);
        }
        .btn-login:active { transform: translateY(0); }
        .login-footer {
            background: #f5ece0;
            padding: 14px 32px;
            text-align: center;
            font-size: 0.78rem;
            color: #888;
        }
        .alert { border-radius: 10px; font-size: 0.88rem; }
        .toggle-password { cursor: pointer; }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">

        <!-- Header -->
        <div class="login-header">
            <span class="login-logo">☕🎂</span>
            <h1 class="login-brand">Cake & Coffee</h1>
            <p class="login-subtitle">Sistem Informasi E-Commerce</p>
        </div>

        <!-- Body -->
        <div class="login-body">
            <h5 class="mb-4 text-center" style="color:var(--brown-dark); font-family:'Playfair Display',serif;">
                Masuk ke Akun Anda
            </h5>

            <!-- Flash Messages -->
            <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2">
                <i class="fas fa-exclamation-circle"></i>
                <?= htmlspecialchars($_SESSION['error']) ?>
            </div>
            <?php unset($_SESSION['error']); endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success d-flex align-items-center gap-2">
                <i class="fas fa-check-circle"></i>
                <?= htmlspecialchars($_SESSION['success']) ?>
            </div>
            <?php unset($_SESSION['success']); endif; ?>

            <!-- Form -->
            <form action="index.php?page=auth&action=doLogin" method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" name="username" class="form-control"
                               placeholder="Masukkan username"
                               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                               autofocus required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" id="passwordInput"
                               class="form-control" placeholder="Masukkan password" required>
                        <span class="input-group-text toggle-password" onclick="togglePassword()"
                              style="border-radius:0 10px 10px 0; border-left:none; cursor:pointer;">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </span>
                    </div>
                </div>
                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </button>
            </form>

            <div class="mt-3 text-center" style="font-size:0.8rem; color:#aaa;">
                Default: <code>admin</code> / <code>admin123</code>
            </div>
        </div>

        <!-- Footer -->
        <div class="login-footer">
            &copy; <?= date('Y') ?> <strong>Cake & Coffee</strong> &mdash; STT Mandala Bandung
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
</body>
</html>
