<?php
$jumlah_cart = (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) ? count($_SESSION['cart']) : 0;
$halaman_ini = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div>
        <div class="brand">
            <svg class="brand-mark" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="20" cy="20" r="17" stroke="currentColor" stroke-width="1.4"/>
                <path d="M9 19c2.5-4 5-4 7.5 0s5 4 7.5 0 5-4 7.5 0" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                <path d="M9 25c2.5-4 5-4 7.5 0s5 4 7.5 0 5-4 7.5 0" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" opacity="0.55"/>
            </svg>
            <div class="brand-text">
                <span class="brand-name">Laundrykan</span>
                <span class="brand-tagline">Admin Panel</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item <?php echo ($halaman_ini == 'dashboard.php') ? 'aktif' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="3" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.6"/>
                    <rect x="14" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.6"/>
                    <rect x="3" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.6"/>
                    <rect x="14" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.6"/>
                </svg>
                <span>Dashboard</span>
            </a>
            <a href="layanan.php" class="nav-item <?php echo (in_array($halaman_ini, ['layanan.php','tambah_layanan.php','edit_layanan.php'])) ? 'aktif' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <line x1="8" y1="6" x2="21" y2="6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    <line x1="8" y1="12" x2="21" y2="12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    <line x1="8" y1="18" x2="21" y2="18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    <circle cx="4" cy="6" r="1.4" fill="currentColor"/>
                    <circle cx="4" cy="12" r="1.4" fill="currentColor"/>
                    <circle cx="4" cy="18" r="1.4" fill="currentColor"/>
                </svg>
                <span>Data Layanan</span>
            </a>
            <a href="pelanggan.php" class="nav-item <?php echo (in_array($halaman_ini, ['pelanggan.php','tambah_pelanggan.php','edit_pelanggan.php'])) ? 'aktif' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="8" r="3.4" stroke="currentColor" stroke-width="1.6"/>
                    <path d="M5 20c0-3.6 3.1-6.2 7-6.2s7 2.6 7 6.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
                <span>Data Pelanggan</span>
            </a>
            <a href="cart.php" class="nav-item <?php echo ($halaman_ini == 'cart.php') ? 'aktif' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h7.6a2 2 0 0 0 2-1.6L20.5 8H6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="10" cy="20" r="1.4" fill="currentColor"/>
                    <circle cx="17" cy="20" r="1.4" fill="currentColor"/>
                </svg>
                <span>Keranjang</span>
                <?php if ($jumlah_cart > 0) : ?>
                    <span class="badge-cart"><?php echo $jumlah_cart; ?></span>
                <?php endif; ?>
            </a>
            <a href="transaksi.php" class="nav-item <?php echo (in_array($halaman_ini, ['transaksi.php','transaksi_detail.php'])) ? 'aktif' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 3h9l4 4v14a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                    <line x1="8" y1="12" x2="16" y2="12" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                    <line x1="8" y1="16" x2="16" y2="16" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                </svg>
                <span>Transaksi</span>
            </a>
        </nav>
    </div>

    <div class="sidebar-footer">
        <div class="user-box">
            <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['nama_lengkap'], 0, 1)); ?></div>
            <div class="user-info">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></span>
                <span class="user-role">Administrator</span>
            </div>
        </div>
        <a href="logout.php" class="btn-logout">Keluar</a>
    </div>
</aside>
