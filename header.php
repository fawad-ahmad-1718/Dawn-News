<?php
// PHP date() function - automatically displays today's date, forever accurate
$today = date("l, F j, Y"); // e.g., "Wednesday, April 1, 2026"
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dawn News – Pakistan's Leading English Newspaper</title>
 
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
 
    <!-- Google Fonts: Playfair Display (editorial) + Source Sans 3 (body) -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
 
    <style>
        :root {
            --dawn-red:    #C8102E;   /* Dawn's brand red */
            --dawn-dark:   #111111;
            --dawn-gold:   #B8972A;
            --dawn-light:  #F5F0EB;
        }
 
        body {
            font-family: 'Source Sans 3', sans-serif;
            background-color: var(--dawn-light);
            color: var(--dawn-dark);
        }
 
        /* ── Top utility bar ─────────────────────────────── */
        .top-bar {
            background-color: var(--dawn-red);
            color: #fff;
            font-size: 0.78rem;
            padding: 5px 0;
            letter-spacing: 0.03em;
        }
        .top-bar .date-display {
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .top-bar .social-links a {
            color: rgba(255,255,255,0.85);
            margin-left: 10px;
            font-size: 0.9rem;
            transition: color 0.2s;
        }
        .top-bar .social-links a:hover { color: #fff; }
 
        /* ── Masthead / brand ────────────────────────────── */
        .masthead {
            background: #fff;
            border-bottom: 3px solid var(--dawn-red);
            padding: 16px 0 12px;
        }
        .masthead .brand-name {
            font-family: Georgia, serif;
            font-size: 2.8rem;
            font-weight: 900;
            color: var(--dawn-red);
            letter-spacing: -1px;
            line-height: 1;
            text-decoration: none;
        }
        .masthead .brand-tagline {
            font-size: 0.72rem;
            color: #777;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin-top: 2px;
        }
        .masthead .subscribe-btn {
            background: var(--dawn-red);
            color: #fff;
            border: none;
            padding: 8px 20px;
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            border-radius: 2px;
            text-decoration: none;
            transition: background 0.2s;
        }
        .masthead .subscribe-btn:hover { background: #a00d24; color: #fff; }
 
        /* ── Main Bootstrap Navbar ───────────────────────── */
        .main-nav {
            background-color: var(--dawn-dark) !important;
        }
        .main-nav .navbar-nav .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-family: Arial, sans-serif;
            font-size: 0.88rem;
            font-weight: 600;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            padding: 12px 14px !important;
            transition: color 0.2s, border-bottom 0.2s;
            border-bottom: 2px solid transparent;
        }
        .main-nav .navbar-nav .nav-link:hover,
        .main-nav .navbar-nav .nav-link.active {
            color: #fff !important;
            border-bottom: 2px solid var(--dawn-red);
        }
        .main-nav .navbar-toggler {
            border-color: rgba(255,255,255,0.3);
        }
        .main-nav .navbar-toggler-icon {
            filter: invert(1);
        }
        .main-nav .search-form input {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: #fff;
            font-size: 0.82rem;
            border-radius: 2px 0 0 2px;
            width: 180px;
        }
        .main-nav .search-form input::placeholder { color: rgba(255,255,255,0.5); }
        .main-nav .search-form input:focus {
            background: rgba(255,255,255,0.15);
            box-shadow: none;
            border-color: var(--dawn-red);
            color: #fff;
        }
        .main-nav .search-form button {
            background: var(--dawn-red);
            border: none;
            border-radius: 0 2px 2px 0;
            color: #fff;
            padding: 6px 12px;
        }
    </style>
</head>
<body>
 
<!-- ════════════════════════════════════════════════
     TOP UTILITY BAR  — PHP date() lives here
     ════════════════════════════════════════════════ -->
<div class="top-bar">
    <div class="container d-flex justify-content-between align-items-center">
 
        <!-- PHP injects today's date automatically — no manual update ever needed -->
        <div class="date-display">
            <i class="bi bi-calendar3"></i>
            <?php echo $today; ?>
        </div>
 
        <div class="social-links">
            <span style="opacity:0.7;">Follow us:</span>
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-twitter-x"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
            <a href="#"><i class="bi bi-youtube"></i></a>
        </div>
    </div>
</div>
 
<!-- ════════════════════════════════════════════════
     MASTHEAD / BRAND LOGO
     ════════════════════════════════════════════════ -->
<div class="masthead">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <a href="index.php" class="brand-name">Dawn</a>
            <div class="brand-tagline">Pakistan's Premier English Newspaper Since 1947</div>
        </div>
        <a href="#" class="subscribe-btn">Subscribe Now</a>
    </div>
</div>
 
<!-- ════════════════════════════════════════════════
     MAIN BOOTSTRAP 5 NAVBAR
     Edit this ONE file → all 500 pages update instantly
     ════════════════════════════════════════════════ -->
<nav class="navbar navbar-expand-lg main-nav sticky-top">
    <div class="container">
 
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNavMenu"
                aria-controls="mainNavMenu" aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
 
        <div class="collapse navbar-collapse" id="mainNavMenu">
            <!-- Navigation Links — add/remove links HERE for all 500 pages -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Pakistan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">World</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Business</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Sports</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Technology</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Opinion</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Health</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Entertainment</a>
                </li>
            </ul>
 
            <!-- Search Bar -->
            <form class="d-flex search-form" role="search">
                <input class="form-control" type="search" placeholder="Search Dawn...">
                <button type="submit"><i class="bi bi-search"></i></button>
            </form>
        </div>
 
    </div>
</nav>
<!-- END header.php -->
 