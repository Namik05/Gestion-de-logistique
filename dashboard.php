<?php
session_start();
// Redirect if not logged in
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'ADMIN') {
    header('Location: login.php');
    exit;
}
require_once 'src/config/db.php';

// Fetch Statistics
$totalOrders = 0;
$activeDeliveries = 0;
$validatedReceptions = 0;
$delays = 0;

if ($pdo) {
    // Total Orders
    $totalOrders = $pdo->query("SELECT COUNT(*) FROM commandes")->fetchColumn();
    
    // Active Deliveries (En cours, En transit, Expedie)
    $activeDeliveries = $pdo->query("SELECT COUNT(*) FROM livraisons WHERE statut_livraison != 'LIVRE'")->fetchColumn();
    
    // Validated Receptions
    $validatedReceptions = $pdo->query("SELECT COUNT(*) FROM receptions WHERE statut_reception = 'RECU'")->fetchColumn();
    
    // Potential Delays (simplified logic: deliveries where date < today and not delivered)
    $delays = $pdo->query("SELECT COUNT(*) FROM livraisons WHERE date_livraison < CURDATE() AND statut_livraison != 'LIVRE'")->fetchColumn();

    // Recent Operations
    $stmtRecent = $pdo->query("
        (SELECT 'LIVRAISON' as type, destination as info, statut_livraison as status, date_livraison as date FROM livraisons)
        UNION
        (SELECT 'RECEPTION' as type, incoterm as info, statut_reception as status, date_reception as date FROM receptions)
        ORDER BY date DESC LIMIT 5
    ");
    $recentOps = $stmtRecent->fetchAll();
}

include 'src/includes/header.php'; 
?>

<style>
    nav#navbar { display: none; } /* Hide main nav on dashboard */
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
    }
    .stat-card {
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .stat-info h3 { font-size: 1.8rem; margin-bottom: 4px; }
    .stat-info p { color: var(--text-secondary); font-size: 0.9rem; }

    .charts-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
    }
    .chart-container {
        padding: 24px;
        height: 400px;
    }
</style>

<?php include 'src/includes/sidebar.php'; ?>

<main class="admin-content">
    <header style="margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 style="font-size: 2.2rem; font-weight: 800;">LogiTrack Dashboard</h1>
            <p style="color: var(--text-secondary);">Analyse globale de vos flux logistiques en temps réel.</p>
        </div>
        <div style="display: flex; gap: 12px;">
            <div class="pro-date-picker">
                <i data-lucide="calendar"></i>
                <span>Jan 01 - Jan 06</span>
            </div>
            <a href="reception.php" class="btn btn-primary"><i data-lucide="package-plus"></i> Nouveau flux</a>
        </div>
    </header>

    <!-- KPI Stats -->
    <div class="stats-grid">
        <div class="stat-card glass animate-fade-in" style="animation-delay: 0.1s;">
            <div class="stat-icon" style="background: rgba(157, 113, 83, 0.1); color: var(--accent-blue);">
                <i data-lucide="trending-up"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $totalOrders; ?></h3>
                <p>Volume Commandes</p>
                <div class="trend up">+12% vs hier</div>
            </div>
        </div>
        <div class="stat-card glass animate-fade-in" style="animation-delay: 0.2s;">
            <div class="stat-icon" style="background: rgba(139, 157, 119, 0.1); color: var(--accent-green);">
                <i data-lucide="truck"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $activeDeliveries; ?></h3>
                <p>Missions Actives</p>
                <div class="trend up">Flotte 85% chargée</div>
            </div>
        </div>
        <div class="stat-card glass animate-fade-in" style="animation-delay: 0.3s;">
            <div class="stat-icon" style="background: rgba(212, 175, 55, 0.1); color: var(--accent-gold);">
                <i data-lucide="package-check"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $validatedReceptions; ?></h3>
                <p>Réceptions Terminées</p>
                <div class="trend neutral">Stabilité stocks</div>
            </div>
        </div>
        <div class="stat-card glass animate-fade-in" style="animation-delay: 0.4s;">
            <div class="stat-icon" style="background: rgba(163, 91, 79, 0.1); color: var(--accent-red);">
                <i data-lucide="alert-triangle"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $delays; ?></h3>
                <p>Alertes / Retards</p>
                <div class="trend down">-2 depuis matin</div>
            </div>
        </div>
    </div>

    <style>
        .stat-info h3 { font-size: 1.8rem; margin-bottom: 2px; }
        .stat-info .trend { font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 6px; margin-top: 5px; display: inline-block; }
        .trend.up { background: rgba(16, 185, 129, 0.1); color: var(--accent-green); }
        .trend.down { background: rgba(239, 68, 68, 0.1); color: var(--accent-red); }
        .trend.neutral { background: rgba(255,255,255,0.05); color: var(--text-secondary); }
        .pro-date-picker { background: var(--card-bg); border: 1px solid var(--glass-border); padding: 0 16px; border-radius: 12px; display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: var(--text-secondary); cursor: pointer; }
    </style>

    <div class="charts-grid">
        <div class="chart-container glass">
            <h3 style="margin-bottom: 20px;">Volume des Flux</h3>
            <canvas id="flowChart"></canvas>
        </div>
        <div class="chart-container glass">
            <h3 style="margin-bottom: 20px;">Ressources</h3>
            <canvas id="resourceChart"></canvas>
        </div>
    </div>

    <!-- Recent Operations Table -->
    <div class="glass" style="margin-top: 40px; padding: 24px;">
        <h3 style="margin-bottom: 20px;">Dernières Opérations</h3>
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid var(--glass-border); color: var(--text-secondary);">
                    <th style="padding: 12px 0;">ID</th>
                    <th>Type</th>
                    <th>Destination/Source</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentOps)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 20px;">Aucune opération récente.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recentOps as $op): ?>
                    <tr style="border-bottom: 1px solid var(--glass-border);">
                        <td style="padding: 16px 0;">#<?php echo strtoupper(substr($op['type'], 0, 3)); ?>-<?php echo rand(1000, 9999); ?></td>
                        <td>
                            <span style="background: <?php echo $op['type'] == 'LIVRAISON' ? 'rgba(157, 113, 83, 0.1)' : 'rgba(197, 160, 89, 0.1)'; ?>; 
                                       color: <?php echo $op['type'] == 'LIVRAISON' ? 'var(--accent-blue)' : 'var(--accent-gold)'; ?>; 
                                       padding: 4px 8px; border-radius: 6px; font-size: 0.8rem;">
                                <?php echo $op['type']; ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($op['info']); ?></td>
                        <td><span style="color: <?php echo strpos($op['status'], 'EN') !== false ? 'var(--accent-blue)' : 'var(--accent-green)'; ?>;">● <?php echo $op['status']; ?></span></td>
                        <td><button style="background: none; border: none; color: var(--text-secondary); cursor: pointer;"><i data-lucide="more-horizontal"></i></button></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Flow Chart
    const flowCtx = document.getElementById('flowChart').getContext('2d');
    new Chart(flowCtx, {
        type: 'line',
        data: {
            labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
            datasets: [{
                label: 'Livraisons',
                data: [12, 19, 15, 25, 22, 10, 8],
                borderColor: '#9d7153',
                tension: 0.4,
                fill: true,
                backgroundColor: 'rgba(157, 113, 83, 0.1)'
            }, {
                label: 'Réceptions',
                data: [8, 10, 12, 18, 15, 5, 4],
                borderColor: '#c5a059',
                tension: 0.4,
                fill: true,
                backgroundColor: 'rgba(197, 160, 89, 0.1)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { 
                    labels: { color: getComputedStyle(document.body).getPropertyValue('--text-secondary') } 
                } 
            },
            scales: {
                y: { 
                    grid: { color: 'rgba(157, 113, 83, 0.1)' }, 
                    ticks: { color: getComputedStyle(document.body).getPropertyValue('--text-secondary') } 
                },
                x: { 
                    grid: { display: false }, 
                    ticks: { color: getComputedStyle(document.body).getPropertyValue('--text-secondary') } 
                }
            }
        }
    });

    // Resource Chart
    const resCtx = document.getElementById('resourceChart').getContext('2d');
    new Chart(resCtx, {
        type: 'doughnut',
        data: {
            labels: ['Disponibles', 'En cours', 'Maintenance'],
            datasets: [{
                data: [45, 25, 5],
                backgroundColor: ['#8b9d77', '#9d7153', '#a35b4f'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { 
                    position: 'bottom', 
                    labels: { color: getComputedStyle(document.body).getPropertyValue('--text-secondary') } 
                } 
            }
        }
    });
</script>

<?php include 'src/includes/footer.php'; ?>
