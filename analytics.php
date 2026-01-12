<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'ADMIN') {
    header('Location: login.php');
    exit;
}
require_once 'src/config/db.php';

// 1. Total Inventory Valuation
$totalValuation = 0;
if ($pdo) {
    $totalValuation = $pdo->query("
        SELECT SUM(s.quantite * p.prix_unitaire) 
        FROM stock s 
        JOIN produits p ON s.id_produit = p.id_produit
    ")->fetchColumn();
}

// 2. Orders by Type
$ordersByType = ['LIVRAISON' => 0, 'RECEPTION' => 0];
if ($pdo) {
    $stmt = $pdo->query("SELECT type_commande, COUNT(*) as count FROM commandes GROUP BY type_commande");
    while ($row = $stmt->fetch()) {
        $ordersByType[$row['type_commande']] = $row['count'];
    }
}

// 3. Top Suppliers
$topSuppliers = [];
if ($pdo) {
    $topSuppliers = $pdo->query("
        SELECT f.nom_fournisseur, COUNT(c.id_commande) as orders_count 
        FROM fournisseurs f 
        JOIN commandes c ON f.id_fournisseur = c.id_fournisseur 
        GROUP BY f.id_fournisseur 
        ORDER BY orders_count DESC 
        LIMIT 5
    ")->fetchAll();
}

include 'src/includes/header.php';
?>

<style>
    nav#navbar { display: none; }
    .analytics-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; margin-bottom: 24px; }
    .kpi-card { 
        padding: 30px; 
        display: flex; 
        flex-direction: column; 
        justify-content: center; 
        border: 1px solid var(--glass-border);
        transition: var(--transition);
    }
    .kpi-card:hover { transform: translateY(-5px); border-color: var(--accent-blue); box-shadow: 0 10px 30px rgba(157, 113, 83, 0.1); }
    .kpi-val { font-size: 2.8rem; font-weight: 800; color: var(--accent-blue); margin: 10px 0; letter-spacing: -1px; }
    .chart-box { padding: 30px; height: 350px; border: 1px solid var(--glass-border); }
</style>

<?php include 'src/includes/sidebar.php'; ?>

<main class="admin-content">
    <header style="margin-bottom: 40px;">
        <h1 style="font-size: 2rem;">Analytics 360</h1>
        <p style="color: var(--text-secondary);">Analyse approfondie de la performance logistique et financière.</p>
    </header>

    <div class="analytics-grid">
        <div class="glass kpi-card animate-fade-in" style="animation-delay: 0.1s;">
            <p style="text-transform: uppercase; letter-spacing: 1px; font-size: 0.8rem; color: var(--text-secondary);">Valorisation Totale du Stock</<?php echo 'p'; ?>>
            <div class="kpi-val"><?php echo number_format($totalValuation, 2); ?> DH</div>
            <p style="font-size: 0.9rem; color: var(--accent-green);">+4.2% ce mois-ci</p>
        </div>
        <div class="glass kpi-card animate-fade-in" style="animation-delay: 0.2s;">
            <p style="text-transform: uppercase; letter-spacing: 1px; font-size: 0.8rem; color: var(--text-secondary);">Volume de Transactions</<?php echo 'p'; ?>>
            <div class="kpi-val"><?php echo array_sum($ordersByType); ?></div>
            <p style="font-size: 0.9rem; color: var(--text-secondary);">Commandes traitées</p>
        </div>
    </div>

    <div class="analytics-grid">
        <div class="glass chart-box">
            <h3 style="margin-bottom: 20px;">Répartition des Flux</h3>
            <canvas id="typeChart"></canvas>
        </div>
        <div class="glass chart-box">
            <h3 style="margin-bottom: 20px;">Top Fournisseurs</h3>
            <canvas id="supplierChart"></canvas>
        </div>
    </div>

    <div class="glass chart-box" style="height: 400px; margin-top: 24px;">
        <h3 style="margin-bottom: 20px;">Évolution du Chiffre d'Affaires Liquide</h3>
        <canvas id="revenueChart"></canvas>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Flux Distribution
    new Chart(document.getElementById('typeChart'), {
        type: 'doughnut',
        data: {
            labels: ['Livraisons', 'Réceptions'],
            datasets: [{
                data: [<?php echo $ordersByType['LIVRAISON']; ?>, <?php echo $ordersByType['RECEPTION']; ?>],
                backgroundColor: ['#9d7153', '#c5a059'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { color: '#9ca3af' } } }
        }
    });

    // Supplier Distribution
    new Chart(document.getElementById('supplierChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_column($topSuppliers, 'nom_fournisseur')); ?>,
            datasets: [{
                label: 'Commandes',
                data: <?php echo json_encode(array_column($topSuppliers, 'orders_count')); ?>,
                backgroundColor: 'rgba(157, 113, 83, 0.4)',
                borderColor: '#9d7153',
                borderWidth: 2,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#9ca3af' } },
                x: { grid: { display: false }, ticks: { color: '#9ca3af' } }
            }
        }
    });

    // Revenue Evolution (Trend)
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Féb', 'Mar', 'Avr', 'Mai', 'Juin'],
            datasets: [{
                label: 'Valorisation Stock (K DH)',
                data: [120, 150, 140, 180, 210, <?php echo round($totalValuation/1000); ?>],
                borderColor: '#9d7153',
                tension: 0.4,
                fill: true,
                backgroundColor: 'rgba(157, 113, 83, 0.1)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#9ca3af' } },
                x: { grid: { display: false }, ticks: { color: '#9ca3af' } }
            }
        }
    });

    lucide.createIcons();
</script>

<?php include 'src/includes/footer.php'; ?>
