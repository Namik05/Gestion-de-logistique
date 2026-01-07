<div class="sidebar glass">
    <div class="sidebar-header">
        <div class="logo">LOGITRACK</div>
        <button id="sidebar-toggle" class="sidebar-toggle">
            <i data-lucide="chevron-left"></i>
        </button>
    </div>
    <ul class="sidebar-links">
        <?php if ($_SESSION['user']['role'] === 'ADMIN'): ?>
            <li><a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>"><i data-lucide="layout-dashboard"></i> <span>Dashboard</span></a></li>
        <?php else: ?>
            <li><a href="employee_space.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'employee_space.php' ? 'active' : ''; ?>"><i data-lucide="layout-dashboard"></i> <span>Mes Opérations</span></a></li>
        <?php endif; ?>
        <li><a href="livraisons.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'livraisons.php' ? 'active' : ''; ?>"><i data-lucide="send"></i> <span>Livraisons</span></a></li>
        <li><a href="reception.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'reception.php' ? 'active' : ''; ?>"><i data-lucide="package-plus"></i> <span>Réceptions</span></a></li>
        <li><a href="stock.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'stock.php' ? 'active' : ''; ?>"><i data-lucide="boxes"></i> <span>Stock & Inventaire</span></a></li>
        <li><a href="logistics_list.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'logistics_list.php' ? 'active' : ''; ?>"><i data-lucide="package"></i> <span>Historique</span></a></li>
        <li><a href="analytics.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'analytics.php' ? 'active' : ''; ?>"><i data-lucide="bar-chart-3"></i> <span>Statistiques</span></a></li>
        <li><a href="map.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'map.php' ? 'active' : ''; ?>"><i data-lucide="map"></i> <span>Carte Logistique</span></a></li>
        <li><a href="resources.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'resources.php' ? 'active' : ''; ?>"><i data-lucide="truck"></i> <span>Ressources</span></a></li>
        <li class="divider"></li>
        <li><a href="logout.php"><i data-lucide="log-out"></i> <span>Déconnexion</span></a></li>
        <?php if ($_SESSION['user']['role'] === 'ADMIN'): ?>
            <li class="sidebar-sep">Administration</li>
            <li><a href="users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>"><i data-lucide="users"></i> <span>Utilisateurs</span></a></li>
            <li><a href="system_alerts.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'system_alerts.php' ? 'active' : ''; ?>"><i data-lucide="bell-ring"></i> <span>Alertes Système</span></a></li>
        <?php endif; ?>
    </ul>
</div>

<style>
    .sidebar {
        width: 260px;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        border-radius: 0;
        padding: 30px 20px;
        border-right: 1px solid var(--glass-border);
        z-index: 100;
        overflow-y: auto;
    }
    
    /* Custom Scrollbar */
    .sidebar::-webkit-scrollbar {
        width: 4px;
    }
    .sidebar::-webkit-scrollbar-track {
        background: transparent;
    }
    .sidebar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
    }
    .sidebar::-webkit-scrollbar-thumb:hover {
        background: rgba(59, 130, 246, 0.3);
    }

    .sidebar-header {
        margin-bottom: 40px;
        padding-left: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    .sidebar-toggle {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid var(--glass-border);
        color: var(--text-secondary);
        border-radius: 8px;
        padding: 5px;
        cursor: pointer;
        transition: 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .sidebar-toggle:hover {
        background: rgba(59, 130, 246, 0.1);
        color: var(--accent-blue);
    }

    /* Collapsed State */
    .sidebar.collapsed {
        width: 80px;
        padding: 30px 10px;
    }
    .sidebar.collapsed .logo {
        display: none;
    }
    .sidebar.collapsed .sidebar-links a span {
        display: none;
    }
    .sidebar.collapsed .sidebar-links a {
        justify-content: center;
        padding: 12px;
    }
    .sidebar.collapsed .sidebar-sep,
    .sidebar.collapsed .divider {
        opacity: 0;
    }
    .sidebar.collapsed #sidebar-toggle {
        transform: rotate(180deg);
        margin: 0 auto;
    }
    
    /* Global Content Adjustment */
    body.sidebar-collapsed main.admin-content {
        margin-left: 80px;
    }
    
    main.admin-content {
        transition: margin-left 0.3s ease;
    }
    
    .sidebar {
        transition: width 0.3s ease, padding 0.3s ease;
    }
    .sidebar-links {
        list-style: none;
    }
    .sidebar-links li {
        margin-bottom: 8px;
    }
    .sidebar-links a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        color: var(--text-secondary);
        text-decoration: none;
        border-radius: 10px;
        transition: var(--transition);
        font-weight: 500;
    }
    .sidebar-links a i {
        width: 20px;
        height: 20px;
    }
    .sidebar-links a:hover, .sidebar-links a.active {
        background: rgba(255, 255, 255, 0.05);
        color: var(--accent-blue);
    }
    .sidebar-links a.active {
        background: rgba(59, 130, 246, 0.1);
        border: 1px solid rgba(59, 130, 246, 0.2);
    }
    .divider {
        height: 1px;
        background: var(--glass-border);
        margin: 20px 0;
    }
    main.admin-content {
        margin-left: 260px;
        padding: 40px;
    }
</style>

<script>
    document.getElementById('sidebar-toggle').addEventListener('click', function() {
        const sidebar = document.querySelector('.sidebar');
        const body = document.body;
        
        sidebar.classList.toggle('collapsed');
        body.classList.toggle('sidebar-collapsed');
        
        // Persist state in localStorage
        localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
    });

    // Restore state on load
    if (localStorage.getItem('sidebar-collapsed') === 'true') {
        document.querySelector('.sidebar').classList.add('collapsed');
        document.body.classList.add('sidebar-collapsed');
    }

    lucide.createIcons();
</script>
