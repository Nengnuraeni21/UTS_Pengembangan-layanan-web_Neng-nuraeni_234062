<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Cake and Coffee' ?></title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Font -->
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
            background-color: var(--cream);
            color: #2d1b00;
        }
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: var(--accent) !important;
            letter-spacing: 1px;
        }
        .navbar {
            background: linear-gradient(135deg, var(--brown-dark) 0%, var(--brown-mid) 100%);
            box-shadow: 0 2px 12px rgba(0,0,0,0.3);
        }
        .nav-link {
            color: #f5e6c8 !important;
            font-weight: 500;
            transition: color 0.2s;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--accent) !important;
        }
        .sidebar {
            background: linear-gradient(180deg, var(--brown-dark) 0%, #5c2e00 100%);
            min-height: calc(100vh - 70px);
            padding-top: 20px;
        }
        .sidebar .nav-link {
            padding: 10px 20px;
            border-radius: 8px;
            margin: 3px 8px;
            font-size: 0.92rem;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(232, 184, 109, 0.2);
            color: var(--accent) !important;
        }
        .sidebar .nav-link i { width: 22px; }
        .sidebar-heading {
            color: var(--brown-light);
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 10px 28px 4px;
        }
        .main-content {
            padding: 30px 25px;
        }
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(135deg, var(--brown-dark), var(--brown-mid));
            color: var(--accent);
            font-family: 'Playfair Display', serif;
            font-size: 1.15rem;
            padding: 15px 20px;
            border-bottom: 3px solid var(--accent);
        }
        .stat-card {
            border-radius: 14px;
            color: white;
            padding: 22px;
            text-align: center;
            transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-4px); }
        .stat-card .number {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
        }
        .stat-card .label { font-size: 0.9rem; opacity: 0.85; }
        .bg-kategori  { background: linear-gradient(135deg, #7b3f00, #c8723a); }
        .bg-produk    { background: linear-gradient(135deg, #1a6b3a, #2ea862); }
        .bg-supplier  { background: linear-gradient(135deg, #1a3a6b, #2e6ea8); }
        .bg-transaksi { background: linear-gradient(135deg, #6b1a4a, #a82e7c); }
        .btn-primary { background: var(--brown-mid); border-color: var(--brown-mid); }
        .btn-primary:hover { background: var(--brown-dark); border-color: var(--brown-dark); }
        .table thead th {
            background: var(--brown-dark);
            color: var(--accent);
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .table tbody tr:hover { background: rgba(200, 162, 107, 0.08); }
        .badge-pending  { background: #ffc107; color: #000; }
        .badge-proses   { background: #0dcaf0; color: #000; }
        .badge-selesai  { background: #198754; }
        .badge-batal    { background: #dc3545; }
        .page-title {
            font-family: 'Playfair Display', serif;
            color: var(--brown-dark);
            font-size: 1.8rem;
            margin-bottom: 4px;
        }
        .breadcrumb { font-size: 0.85rem; }
        .form-control:focus, .form-select:focus {
            border-color: var(--brown-light);
            box-shadow: 0 0 0 0.2rem rgba(123, 63, 0, 0.15);
        }
        .logo-icon { font-size: 1.4rem; margin-right: 8px; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="index.php">
            <span class="logo-icon">☕</span> Cake & Coffee
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="index.php"><i class="fas fa-home me-1"></i>Beranda</a>
                </li>
                <li class="nav-item">
                    <span class="nav-link text-warning">
                        <i class="fas fa-calendar me-1"></i>
                        <?= date('d M Y') ?>
                    </span>
                </li>
                <?php if (isset($_SESSION['user'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#"
                       id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span style="background:var(--accent);color:var(--brown-dark);border-radius:50%;
                                     width:30px;height:30px;display:flex;align-items:center;
                                     justify-content:center;font-weight:700;font-size:0.85rem;">
                            <?= strtoupper(substr($_SESSION['user']['nama'], 0, 1)) ?>
                        </span>
                        <?= htmlspecialchars($_SESSION['user']['nama']) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                        <li>
                            <span class="dropdown-item-text text-muted" style="font-size:0.8rem;">
                                <i class="fas fa-user me-1"></i><?= htmlspecialchars($_SESSION['user']['username']) ?>
                            </span>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="index.php?page=auth&action=logout"
                               onclick="return confirm('Yakin ingin logout?')">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid">
<div class="row">

    <!-- SIDEBAR -->
    <div class="col-md-2 px-0 sidebar">
        <div class="pt-3">
            <p class="sidebar-heading">Menu Utama</p>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= (!isset($_GET['page']) || $_GET['page']=='home') ? 'active' : '' ?>"
                       href="index.php">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
            </ul>

            <p class="sidebar-heading mt-3">Master Data</p>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= (isset($_GET['page']) && $_GET['page']=='kategori') ? 'active' : '' ?>"
                       href="index.php?page=kategori">
                        <i class="fas fa-tags"></i> Kategori
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (isset($_GET['page']) && $_GET['page']=='produk') ? 'active' : '' ?>"
                       href="index.php?page=produk">
                        <i class="fas fa-birthday-cake"></i> Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (isset($_GET['page']) && $_GET['page']=='supplier') ? 'active' : '' ?>"
                       href="index.php?page=supplier">
                        <i class="fas fa-truck"></i> Supplier
                    </a>
                </li>
            </ul>

            <p class="sidebar-heading mt-3">Penjualan</p>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= (isset($_GET['page']) && $_GET['page']=='transaksi') ? 'active' : '' ?>"
                       href="index.php?page=transaksi">
                        <i class="fas fa-receipt"></i> Transaksi
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="col-md-10 main-content">

        <!-- Flash Messages -->
        <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?= $_SESSION['success'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?= $_SESSION['error'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error']); endif; ?>
