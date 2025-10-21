<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Bilet Platformu</title>
    <style>
        
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        main {
            padding: 2rem;
        }
        
        a {
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }

        
        header {
            background-color: #ffffff;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ddd;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .balance {
            font-size: 0.9rem;
            color: #28a745;
            font-weight: bold;
            background-color: #eaf6ec;
            padding: 0.3rem 0.6rem;
            border-radius: 15px;
            margin-right: 1rem;
        }

        
        a.trip-link {
            text-decoration: none;
            color: inherit;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #007bff;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            padding: 0.6rem 1rem;
            border-radius: 5px;
            font-weight: 600;
            transition: background-color 0.2s;
        }
        .nav-links a:hover {
            text-decoration: none;
        }

        .nav-links .button, .nav-links a.login {
            background-color: #007bff;
            color: white;
        }
        .nav-links .button:hover, .nav-links a.login:hover {
            background-color: #0056b3;
        }

        .nav-links .secondary, .nav-links a.register {
            background-color: #f0f2f5;
            color: #333;
            border: 1px solid #ddd;
        }
        .nav-links .secondary:hover, .nav-links a.register:hover {
            background-color: #e2e6ea;
        }

        .welcome-msg {
            font-weight: 600;
            color: #555;
            margin-right: 1rem;
        }

        
        .container {
            max-width: 600px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 1rem;
        }

        label {
            margin-bottom: 0.5rem;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 0.7rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; 
        }

        button[type="submit"] {
            width: 100%;
            padding: 0.8rem;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
        }
        button[type="submit"]:hover {
            background-color: #218838;
        }

    </style>
</head>
<body>

<header>
    <a href="/index.php" class="logo">Bilet Platformu</a>
    <nav class="nav-links">
        <?php if (isset($_SESSION['user_id'])): ?>
            <span class="welcome-msg">Hoş geldin, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</span>

            <span class="balance">Bakiye: <?php echo number_format($_SESSION['balance'], 2, ',', '.'); ?> TL</span>
            <a href="/my_tickets.php" class="secondary">Biletlerim</a>
            
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="/admin_panel.php" class="secondary">Admin Paneli</a>
            <?php elseif ($_SESSION['role'] === 'company'): ?>
                <a href="/company_panel.php" class="secondary">Firma Paneli</a>
            <?php endif; ?>

            <a href="/logout.php" class="button">Çıkış Yap</a>

        <?php else: ?>
            <a href="/login.html" class="button">Giriş Yap</a>
            <a href="/register.html" class="secondary">Kayıt Ol</a>
        <?php endif; ?>
    </nav>
</header>

<main>