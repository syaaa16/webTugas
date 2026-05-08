<?php
include 'connect.php';
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $alamat   = $_POST['alamat'];

    // Pastikan nama tabel dan kolom di database kamu sudah sesuai (username, email, password, alamat)
    $query = "INSERT INTO users (username, email, password, alamat) VALUES ('$username', '$email', '$password', '$alamat')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Register Berhasil!'); window.location='login.php';</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Finnger</title>
    <style>
        :root {
            font-family: 'Inter', sans-serif;
            background: #eef2ff;
            color: #22304b;
        }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; }
        
        /* Container Utama */
        .auth-card {
            width: min(1120px, 100%);
            display: flex;
            flex-direction: row; /* Normal: Gambar Kiri, Form Kanan */
            border-radius: 32px;
            overflow: hidden;
            background: white;
            box-shadow: 0 32px 80px rgba(48, 63, 159, 0.12);
        }

        .form-panel,
        .image-panel {
            flex: 1;
            min-height: 520px;
            padding: 56px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            opacity: 0;
            transform: translateY(30px);
            transition: transform 0.8s cubic-bezier(0.2, 0.8, 0.2, 1), opacity 0.8s ease;
        }

        .auth-card.visible .form-panel,
        .auth-card.visible .image-panel {
            opacity: 1;
            transform: translateY(0);
        }

        /* Panel Kiri (Gambar/Promo) */
        .image-panel {
            background: linear-gradient(180deg, #7c3aed, #4338ca);
            color: white;
            position: relative;
            overflow: hidden;
        }
        .image-panel::before {
            content: ''; position: absolute; top: -40px; right: -80px; width: 320px; height: 320px;
            background: rgba(255,255,255,0.12); border-radius: 50%;
        }

        .promo-card {
            position: relative; z-index: 1; padding: 28px; border-radius: 32px;
            background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.18);
            text-align: center;
        }
        .promo-card h3 { margin: 0 0 16px; font-size: 1.75rem; }

        /* Ilustrasi Device */
        .hero-device { margin: 28px auto 0; width: 160px; height: 300px; border-radius: 30px; background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.18); display: grid; place-items: center; position: relative; }
        .screen { width: 130px; height: 240px; background: linear-gradient(180deg, rgba(255,255,255,0.15), transparent); border-radius: 20px; display: grid; place-items: center; }
        .fingerprint { width: 50px; height: 70px; border: 3px solid rgba(255,255,255,0.8); border-radius: 50%; }

        /* Panel Kanan (Form) */
        .form-panel { gap: 15px; }
        .logo { color: #6b46ff; font-weight: 700; text-transform: uppercase; font-size: 0.85rem; margin-bottom: 20px; }
        .headline { margin: 0; font-size: 2.5rem; line-height: 1.1; font-weight: 800; }
        .subtitle { color: #5b6b8a; font-size: 0.95rem; margin-bottom: 10px; }

        .auth-form { display: grid; gap: 15px; }
        .auth-form input, .auth-form textarea {
            width: 100%; border: 1px solid #d8dee9; border-radius: 14px; padding: 14px; font-size: 1rem;
        }
        .auth-form input:focus { outline: none; border-color: #8b5cf6; box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1); }
        
        .btn-submit {
            border: none; background: #7c3aed; color: white; padding: 16px; border-radius: 14px;
            font-weight: 600; cursor: pointer; transition: 0.3s;
        }
        .btn-submit:hover { background: #6d28d9; transform: scale(1.02); }

        .login-link { font-size: 0.9rem; color: #5b6b8a; }
        .login-link a { color: #6d28d9; font-weight: 600; text-decoration: none; }

        /* Responsive */
        @media (max-width: 900px) {
            .auth-card { flex-direction: column; }
            .image-panel { min-height: 300px; padding: 30px; }
        }
    </style>
</head>
<body>

    <section class="auth-card" id="authCard">
        <aside class="image-panel">
            <div class="promo-card">
                <h3>Desain Elegan & Cepat</h3>
                <p>Selamat datang di Finnger. Pengalaman register yang mulus dengan keamanan tingkat tinggi.</p>
                <div class="hero-device">
                    <div class="screen">
                        <div class="fingerprint"></div>
                    </div>
                </div>
            </div>
        </aside>

        <article class="form-panel">
            <span class="logo">syaa.co</span>
            <h1 class="headline">Daftar Akun</h1>
            <p class="subtitle">Silahkan isi data diri kamu untuk mulai menggunakan layanan kami.</p>

            <form class="auth-form" method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Alamat Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <textarea name="alamat" placeholder="Alamat Lengkap"></textarea>
                <button class="btn-submit" type="submit" name="register">Buat Akun Sekarang</button>
            </form>

            <p class="login-link">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
        </article>
    </section>

    <script>
        // Animasi muncul halus saat halaman dimuat
        window.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                document.getElementById('authCard').classList.add('visible');
            }, 150);
        });
    </script>
</body>
</html>