<?php
session_start();
include 'connect.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        
        // Catat Log Realtime
        $email = $user['email'];
        $alamat = $user['alamat'];
        mysqli_query($conn, "INSERT INTO login_logs (username, email, alamat) VALUES ('$username', '$email', '$alamat')");
        
        header("Location: dashboard.php");
        exit;
    } else {
        echo "<script>alert('Username/Password Salah!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        :root {
            color-scheme: light;
            font-family: 'Inter', sans-serif;
            background: #eef2ff;
            color: #22304b;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
        }
        .auth-card {
            width: min(1120px, 100%);
            display: flex;
            border-radius: 32px;
            overflow: hidden;
            background: white;
            box-shadow: 0 32px 80px rgba(48, 63, 159, 0.15);
            transform: translateY(20px);
            opacity: 0;
            transition: transform 0.8s ease, opacity 0.8s ease;
        }
        .auth-card.visible {
            transform: translateY(0);
            opacity: 1;
        }
        .form-panel,
        .image-panel {
            flex: 1;
            min-height: 520px;
            padding: 56px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .form-panel {
            gap: 20px;
        }
        .logo {
            color: #6b46ff;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-size: 0.85rem;
            margin-bottom: 32px;
        }
        .headline {
            margin: 0;
            font-size: clamp(2rem, 4vw, 3.25rem);
            line-height: 1.05;
        }
        .subtitle {
            margin: 16px 0 0;
            max-width: 420px;
            color: #5b6b8a;
            font-size: 1rem;
            line-height: 1.8;
        }
        .auth-form {
            display: grid;
            gap: 18px;
            margin-top: 24px;
        }
        .auth-form input {
            width: 100%;
            border: 1px solid #d8dee9;
            border-radius: 16px;
            padding: 16px 18px;
            font-size: 1rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .auth-form input:focus {
            outline: none;
            border-color: #8b5cf6;
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.12);
        }
        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .actions label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95rem;
            color: #5b6b8a;
            cursor: pointer;
        }
        .actions a {
            color: #5b6b8a;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .actions a:hover {
            color: #6b46ff;
        }
        .btn-submit {
            border: none;
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            color: white;
            padding: 16px 24px;
            border-radius: 16px;
            font-size: 1rem;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 30px rgba(124, 58, 237, 0.24);
        }
        .register-link {
            margin-top: 18px;
            color: #5b6b8a;
            font-size: 0.95rem;
        }
        .register-link a {
            color: #6d28d9;
            font-weight: 600;
            text-decoration: none;
        }
        .image-panel {
            background: linear-gradient(180deg, #7c3aed, #4338ca);
            color: white;
            position: relative;
            padding: 48px;
            justify-content: center;
            overflow: hidden;
        }
        .image-panel::before {
            content: '';
            position: absolute;
            top: -40px;
            right: -80px;
            width: 320px;
            height: 320px;
            background: rgba(255,255,255,0.12);
            border-radius: 50%;
        }
        .image-panel::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -60px;
            width: 220px;
            height: 220px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
        }
        .promo-card {
            position: relative;
            z-index: 1;
            padding: 28px;
            border-radius: 32px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.18);
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.12);
            text-align: center;
        }
        .promo-card h3 {
            margin: 0 0 16px;
            font-size: 1.75rem;
            line-height: 1.1;
        }
        .promo-card p {
            margin: 0;
            color: rgba(255,255,255,0.82);
            line-height: 1.75;
        }
        .hero-device {
            margin: 28px auto 0;
            width: 180px;
            height: 360px;
            border-radius: 42px;
            background: rgba(255,255,255,0.16);
            border: 1px solid rgba(255,255,255,0.18);
            display: grid;
            place-items: center;
            position: relative;
            overflow: hidden;
        }
        .hero-device::before {
            content: '';
            position: absolute;
            top: 16px;
            left: 50%;
            transform: translateX(-50%);
            width: 64px;
            height: 6px;
            background: rgba(255,255,255,0.4);
            border-radius: 999px;
        }
        .screen {
            width: 140px;
            height: 280px;
            background: radial-gradient(circle at top, rgba(255,255,255,0.38), transparent 55%),
                        linear-gradient(180deg, rgba(255,255,255,0.12), rgba(255,255,255,0.03));
            border-radius: 34px;
            display: grid;
            place-items: center;
        }
        .fingerprint {
            width: 72px;
            height: 96px;
            border: 3px solid rgba(255,255,255,0.85);
            border-radius: 50% / 40%;
            position: relative;
        }
        .fingerprint::before,
        .fingerprint::after {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            border: 2px solid rgba(255,255,255,0.85);
            border-radius: 999px;
        }
        .fingerprint::before {
            width: 46px;
            height: 46px;
            top: 14px;
        }
        .fingerprint::after {
            width: 58px;
            height: 58px;
            bottom: 10px;
        }
        @media (max-width: 900px) {
            .auth-card {
                flex-direction: column;
                min-height: auto;
            }
            .image-panel,
            .form-panel {
                padding: 32px 24px;
            }
            .image-panel {
                order: -1;
            }
        }
        @media (max-width: 620px) {
            .form-panel,
            .image-panel {
                min-height: auto;
                padding: 28px 18px;
            }
            .headline {
                font-size: 2.2rem;
            }
        }
        /* 1. Animasi Muncul Halus (Fade In Up) */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* 2. Efek Mengambang untuk Device (Floating) */
@keyframes floating {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-15px); }
    100% { transform: translateY(0px); }
}

/* 3. Efek Cahaya pada Fingerprint (Pulse) */
@keyframes pulse {
    0% { transform: scale(1); opacity: 0.85; }
    50% { transform: scale(1.05); opacity: 1; box-shadow: 0 0 15px rgba(255,255,255,0.4); }
    100% { transform: scale(1); opacity: 0.85; }
}

/* Terapkan Animasi pada Card */
.auth-card {
    opacity: 0; /* Default sembunyi */
}

.auth-card.visible {
    animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
}

/* Animasi Staggered (Muncul bergantian) */
.auth-card.visible .logo { animation: fadeInUp 0.8s 0.2s both; }
.auth-card.visible .headline { animation: fadeInUp 0.8s 0.3s both; }
.auth-card.visible .subtitle { animation: fadeInUp 0.8s 0.4s both; }
.auth-card.visible .auth-form { animation: fadeInUp 0.8s 0.5s both; }

/* Terapkan Floating pada Hero Device */
.hero-device {
    animation: floating 3s ease-in-out infinite;
}

/* Terapkan Pulse pada Fingerprint */
.fingerprint {
    animation: pulse 2s infinite ease-in-out;
}

/* Animasi Fokus pada Input */
.auth-form input {
    transition: all 0.3s ease;
}

.auth-form input:focus {
    transform: scale(1.02); /* Sedikit membesar saat diketik */
}

/* Efek Glow pada Button */
.btn-submit {
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-submit::after {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: rgba(255,255,255,0.1);
    transform: rotate(45deg);
    transition: 0.5s;
    opacity: 0;
}

.btn-submit:hover::after {
    opacity: 1;
    left: 100%; /* Efek kilatan cahaya saat hover */
}
    </style>
</head>
<body>
    <section class="auth-card" id="authCard">
        <article class="form-panel">
            <span class="logo">syaa.co</span>
            <h1 class="headline">Haii, selamat datang!</h1>
            <p class="subtitle">Hey, welcome back to your special place. Masuk dengan cepat dan aman untuk melihat dashboard realtime kamu.</p>

            <form class="auth-form" method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                
                <button class="btn-submit" type="submit" name="login">Sign In</button>
            </form>

            <p class="register-link">Don't have an account? <a href="register.php">Sign Up</a></p>
        </article>

        <aside class="image-panel">
            <div class="promo-card">
                <h3>Secure access, fast login</h3>
                <p>Masuk dengan perlindungan modern, sensasi UI yang bersih, dan visual yang membuat pengalaman autentikasi lebih menyenangkan.</p>
                <div class="hero-device">
                    <div class="screen">
                        <div class="fingerprint"></div>
                    </div>
                </div>
            </div>
        </aside>
    </section>

    <script>
        window.addEventListener('DOMContentLoaded', function() {
            document.getElementById('authCard').classList.add('visible');
        });
    </script>
</body>
</html>