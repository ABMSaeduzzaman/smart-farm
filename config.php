<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = new mysqli("localhost", "root", "", "smart_farm_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("
    CREATE TABLE IF NOT EXISTS users (
        user_id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(120) NOT NULL UNIQUE,
        role VARCHAR(40) DEFAULT 'Farm Manager',
        password_hash VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit;
    }
}

function render_header($title, $show_nav = true) {
    $user_name = $_SESSION['user_name'] ?? '';
    $current_page = basename($_SERVER['PHP_SELF']);

    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>' . htmlspecialchars($title) . '</title><style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(rgba(9, 28, 17, 0.62), rgba(9, 28, 17, 0.72)),
                        url("https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1600&q=80") no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            color: #1f2937;
        }
        .navbar {
            background: #0b2416; color: #fff; padding: 16px 36px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        .brand { font-size: 21px; font-weight: 700; letter-spacing: 0.4px; }
        .nav-right { display: flex; align-items: center; gap: 14px; font-size: 14px; }
        .logout-btn {
            background: #fee2e2; color: #991b1b; text-decoration: none;
            padding: 7px 14px; border-radius: 6px; font-weight: 600;
        }
        .auth-card {
            max-width: 430px; margin: 65px auto; background: #fff;
            border-radius: 14px; padding: 34px; box-shadow: 0 18px 40px rgba(0,0,0,0.3);
        }
        .auth-card h2 { text-align: center; margin-bottom: 22px; color: #0b2416; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-size: 12px; font-weight: 700; color: #4b5563; margin-bottom: 6px; text-transform: uppercase; }
        input, select {
            width: 100%; padding: 11px 12px; border: 1px solid #d1d5db;
            border-radius: 8px; font-size: 14px;
        }
        .btn-primary {
            width: 100%; padding: 12px; background: #0b2416; color: #fff;
            border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer;
        }
        .btn-primary:hover { background: #143d26; }
        .btn-secondary {
            display: block; width: 100%; margin-top: 10px; padding: 11px;
            background: #f3f4f6; color: #0b2416; border: 1px solid #d1d5db;
            border-radius: 8px; font-size: 14px; font-weight: 600;
            text-align: center; text-decoration: none;
        }
        .btn-secondary:hover { background: #e5e7eb; }
        .auth-footer { text-align: center; margin-top: 16px; font-size: 13px; color: #4b5563; }
        .auth-footer a { color: #b45309; font-weight: 600; text-decoration: none; }

        /* Dropdown Category Menu */
        .app-shell { max-width: 1120px; margin: 32px auto; padding: 0 18px; }
        .cat-bar { position: relative; display: inline-block; margin-bottom: 14px; }
        .cat-toggle {
            background: #ffffff; color: #0b2416; border: none; border-radius: 10px;
            padding: 10px 18px; font-size: 14px; font-weight: 700; cursor: pointer;
            box-shadow: 0 8px 20px rgba(0,0,0,0.22); display: flex; align-items: center; gap: 8px;
        }
        .cat-dropdown {
            display: none; position: absolute; top: calc(100% + 8px); left: 0;
            width: 265px; background: #ffffff; border-radius: 12px; overflow: hidden;
            box-shadow: 0 18px 38px rgba(0,0,0,0.32); z-index: 50;
        }
        .cat-dropdown.open { display: block; }
        .cat-link {
            display: flex; justify-content: space-between; align-items: center;
            padding: 13px 16px; text-decoration: none; color: #1f2937;
            font-size: 14px; font-weight: 600; border-bottom: 1px solid #f1f5f9;
        }
        .cat-link:last-child { border-bottom: none; }
        .cat-link:hover { background: #f0fdf4; color: #0b2416; }
        .cat-link.active { background: #dcfce7; color: #0b2416; border-left: 4px solid #0b2416; }

        .card {
            background: #fff; border-radius: 14px; padding: 30px 34px;
            box-shadow: 0 18px 40px rgba(0,0,0,0.28);
        }
        .page-title { text-align: center; margin: 4px 0 20px; color: #0b2416; font-size: 24px; }
        table { width: 100%; border-collapse: collapse; margin: 12px 0 22px; font-size: 14px; }
        th { background: #0b2416; color: #fff; padding: 12px 14px; text-align: left; font-size: 12px; text-transform: uppercase; }
        td { padding: 12px 14px; border-bottom: 1px solid #f0f0f0; }
        .badge { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .profit { background: #d1fae5; color: #065f46; }
        .loss { background: #fee2e2; color: #991b1b; }
        .alert { padding: 11px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .alert-err { background: #fee2e2; color: #991b1b; }
        .alert-ok { background: #d1fae5; color: #065f46; }
.welcome-hero {
            background: transparent;
            backdrop-filter: none;
            border: none;
            border-radius: 0;
            padding: 120px 24px;
            text-align: center;
            color: #ffffff;
            box-shadow: none;
            margin-top: 8px;
        }
        .welcome-hero h1 {
            font-size: 40px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            line-height: 1.25;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.75);
            margin: 0;
        }

    </style></head><body>';

    echo '<div class="navbar"><div class="brand">Smart Farm & Crop Distribution</div>';
    if ($show_nav && $user_name !== '') {
        echo '<div class="nav-right"><span>Hi, ' . htmlspecialchars($user_name) . '</span><a class="logout-btn" href="logout.php">Logout</a></div>';
    }
    echo '</div>';

    if ($show_nav) {
        $items = [
            "home.php"          => ["🏠", "Welcome"],
            "profitability.php" => ["📈", "Cycle Profitability"],
            "stock.php"         => ["🌾", "Harvest Stock"],
            "shipment.php"      => ["🚚", "Add Shipment Item"],
            "reports.php"       => ["📊", "SQL Reports"],
        ];
        echo '<div class="app-shell"><div class="cat-bar">';
        echo '<button type="button" class="cat-toggle" id="catToggle">☰ Categories ▾</button>';
        echo '<div class="cat-dropdown" id="catDropdown">';
        foreach ($items as $file => [$icon, $label]) {
            $active = ($current_page === $file) ? " active" : "";
            echo '<a class="cat-link' . $active . '" href="' . $file . '"><span>' . $icon . ' ' . $label . '</span><span>›</span></a>';
        }
        echo '</div></div><main>';
    }
}

function render_footer($show_nav = true) {
    if ($show_nav) {
        echo '</main></div>
        <script>
            const toggleBtn = document.getElementById("catToggle");
            const dropdown = document.getElementById("catDropdown");
            if (toggleBtn && dropdown) {
                toggleBtn.addEventListener("click", (e) => {
                    e.stopPropagation();
                    dropdown.classList.toggle("open");
                });
                document.addEventListener("click", () => dropdown.classList.remove("open"));
            }
        </script>';
    }
    echo '</body></html>';
}