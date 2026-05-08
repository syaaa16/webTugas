<?php
session_start();
// Proteksi halaman: kalau belum login, tendang ke login.php
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'connect.php';

// Ambil total user terdaftar dari database
$total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$total_data = mysqli_fetch_assoc($total_query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Finnger</title>
    <style>
        /* --- CORE STYLE --- */
        :root {
            font-family: 'Inter', sans-serif;
            color: #1f2937;
            background: #eef2ff;
        }
        * { box-sizing: border-box; }
        body { 
            margin: 0; 
            min-height: 100vh; 
            background: #eef2ff; 
            overflow-x: hidden; 
        }
        a { color: inherit; text-decoration: none; }

        /* --- ANIMATION LOGIC --- */
        @keyframes revealUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- NAVBAR --- */
        .navbar {
            display: flex; 
            align-items: center; 
            justify-content: space-between;
            padding: 20px 32px; 
            background: white;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
            position: sticky; 
            top: 0; 
            z-index: 20;
            animation: revealUp 0.6s ease;
        }

        .brand { 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            font-size: 1.1rem; 
            font-weight: 700; 
            color: #4f46e5; 
        }
        .brand::before {
            content: ''; 
            width: 10px; 
            height: 10px; 
            border-radius: 50%;
            background: #6366f1; 
            box-shadow: 0 0 0 6px rgba(99,102,241,0.15);
        }

        .button-logout {
            background: #eef2ff; 
            color: #4338ca; 
            padding: 12px 18px;
            border-radius: 14px; 
            font-weight: 600; 
            border: 1px solid rgba(67,56,202,0.18);
            transition: all 0.3s ease;
        }
        .button-logout:hover { 
            transform: scale(1.05); 
            background: #ef4444; 
            color: white; 
            box-shadow: 0 10px 20px rgba(239, 68, 68, 0.2);
        }

        /* --- LAYOUT CONTENT --- */
        .content { 
            width: min(1180px, 100%); 
            margin: 0 auto; 
            padding: 28px 32px 48px; 
        }

        /* --- HERO SECTION --- */
        .hero { 
            display: grid; 
            grid-template-columns: 1.5fr 1fr; 
            gap: 28px; 
            align-items: center; 
            margin-bottom: 28px; 
            animation: revealUp 0.8s 0.1s both;
        }
        .hero h1 { 
            margin: 0; 
            font-size: clamp(2.2rem, 4vw, 3.8rem); 
            line-height: 1.02; 
            letter-spacing: -0.04em; 
        }
        .hero p {
            color: #4b5563;
            line-height: 1.8;
            margin-top: 15px;
        }

        /* --- GRID CARDS --- */
        .summary-grid { 
            display: grid; 
            grid-template-columns: repeat(3, minmax(0, 1fr)); 
            gap: 20px; 
            margin-bottom: 24px; 
        }
        
        .card { 
            background: white; 
            border-radius: 28px; 
            padding: 28px; 
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.06);
            border: 1px solid rgba(148, 163, 184, 0.12);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover { transform: translateY(-10px); box-shadow: 0 25px 50px rgba(15, 23, 42, 0.1); }
        .card h2 { margin: 0 0 14px; font-size: 1.1rem; color: #4b5563; }
        .card p { margin: 0; font-size: 2rem; font-weight: 700; color: #111827; }

        .card.emphasis { 
            background: linear-gradient(180deg, rgba(99,102,241,0.08), rgba(236,239,255,0.8)); 
        }
        .card.emphasis p { color: #4338ca; }

        /* Staggered Animation for Cards */
        .summary-grid .card:nth-child(1) { animation: revealUp 0.8s 0.2s both; }
        .summary-grid .card:nth-child(2) { animation: revealUp 0.8s 0.3s both; }
        .summary-grid .card:nth-child(3) { animation: revealUp 0.8s 0.4s both; }

        /* --- TABLE STYLE --- */
        .table-wrapper { 
            overflow-x: auto; 
            background: white; 
            border-radius: 24px;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08);
            animation: revealUp 0.8s 0.5s both;
            -webkit-overflow-scrolling: touch;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            min-width: 700px; 
        }
        th, td { padding: 18px 20px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { 
            background: #f8fafc; 
            font-weight: 700; 
            color: #64748b; 
            font-size: 0.85rem; 
            text-transform: uppercase; 
        }
        
        tbody tr { transition: all 0.2s ease; }
        tbody tr:hover { background: #f5f3ff; transform: translateX(8px); }

        /* --- RESPONSIVE MAGIC --- */
        @media (max-width: 980px) {
            .hero { grid-template-columns: 1fr; text-align: center; }
            .summary-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 640px) {
            .navbar { padding: 15px 20px; flex-direction: column; gap: 15px; }
            .summary-grid { grid-template-columns: 1fr; }
            .hero h1 { font-size: 2rem; }
            .content { padding: 20px 15px; }
            tbody tr:hover { transform: none; } /* Matikan animasi geser di HP biar gak ganggu scroll */
        }
    </style>
</head>
<body>

    <header class="navbar">
        <div class="brand">syaa.co Dashboard</div>
        <div class="nav-right">
            <span style="font-weight: 600; color: #4b5563; margin-right: 10px;">
                Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>! 
            </span>
            <a class="button-logout" href="logout.php">Logout</a>
        </div>
    </header>

    <main class="content">
        <section class="hero">
            <div>
                <h1>Daftar Akun Terdaftar</h1>
                <p>Database realtime pengguna syaa.co. Pantau semua akun yang aktif dalam sistem dengan antarmuka yang bersih dan responsif.</p>
            </div>
            <div class="card emphasis">
                <h2>Total Akun Terdaftar</h2>
                <p><?php echo number_format($total_data['total']); ?></p>
            </div>
        </section>

        <section class="summary-grid">
            <div class="card">
                <h2>Database Status</h2>
                <p style="font-size: 1.2rem; color: #10b981;">● Connected</p>
            </div>
            <div class="card">
                <h2>Update Type</h2>
                <p style="font-size: 1.2rem;">Manual Refresh</p>
            </div>
            <div class="card">
                <h2>Otoritas</h2>
                <p style="font-size: 1.2rem;">Full Access</p>
            </div>
        </section>

        <section class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Ambil data user dari tabel users
                    $users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
                    while($row = mysqli_fetch_assoc($users)) {
                    ?>
                        <tr>
                            <td style="font-weight: 700; color: #4f46e5;">
                                <?php echo htmlspecialchars($row['username']); ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                            <td>
                                <span style="background: #dcfce7; color: #15803d; padding: 6px 12px; border-radius: 12px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase;">
                                    Active
                                </span>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </main>

</body>
</html>