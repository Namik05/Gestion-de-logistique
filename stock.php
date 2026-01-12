<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
require_once 'src/config/db.php';

$stocks = [];
$dbError = false;

// Handle Export
if (isset($_GET['export']) && $_GET['export'] === 'true') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="Inventaire_LogiTrack_' . date('Y-m-d') . '.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['SKU', 'Produit', 'Description', 'Quantite', 'Unite', 'Prix Unitaire', 'Valeur Totale', 'Derniere MAJ']);
    
    $data = $pdo->query("SELECT s.*, p.nom_produit, p.description, p.unite, p.prix_unitaire FROM stock s JOIN produits p ON s.id_produit = p.id_produit")->fetchAll();
    foreach ($data as $row) {
        fputcsv($output, [
            'PROD-' . $row['id_produit'],
            $row['nom_produit'],
            $row['description'],
            $row['quantite'],
            $row['unite'],
            $row['prix_unitaire'] . ' DH',
            ($row['quantite'] * $row['prix_unitaire']) . ' DH',
            $row['dernier_maj']
        ]);
    }
    fclose($output);
    exit;
}

if ($pdo) {
    try {
        $stocks = $pdo->query("
            SELECT s.*, p.nom_produit, p.description, p.unite, p.prix_unitaire 
            FROM stock s
            JOIN produits p ON s.id_produit = p.id_produit
            ORDER BY s.quantite ASC
        ")->fetchAll();
    } catch (PDOException $e) {
        $dbError = true;
    }
}

include 'src/includes/header.php'; 
?>

<style>
    nav#navbar { display: none; }
    .stock-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 24px;
        margin-top: 30px;
    }
    .stock-card {
        padding: 30px;
        transition: var(--transition);
        border: 1px solid var(--glass-border);
    }
    .stock-card:hover {
        transform: translateY(-5px);
        border-color: var(--accent-blue);
        box-shadow: 0 10px 30px rgba(197, 160, 89, 0.1);
    }
    .stock-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 20px;
    }
    .stock-qty {
        font-size: 2rem;
        font-weight: 800;
        line-height: 1;
    }
    .qty-label {
        font-size: 0.8rem;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .low-stock {
        border-color: rgba(239, 68, 68, 0.3);
    }
    .low-stock .stock-qty {
        color: var(--accent-red);
    }
    .progress-bar {
        height: 6px;
        background: rgba(30, 25, 22, 0.6);
        border-radius: 10px;
        overflow: hidden;
        margin-top: 15px;
        border: 1px solid rgba(255,255,255,0.05);
    }
    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #7a5840, #9d7153);
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(157, 113, 83, 0.3);
    }
    .progress-fill.danger { background: linear-gradient(90deg, #a35b4f, #c66e60); box-shadow: 0 0 10px rgba(163, 91, 79, 0.3); }

    .data-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem; }
    .data-table th { 
        padding: 15px 20px; 
        color: var(--text-secondary); 
        font-weight: 700; 
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 1px solid var(--glass-border); 
        background: rgba(30, 25, 22, 0.2);
    }
    .data-table td { padding: 15px 20px; border-bottom: 1px solid rgba(197, 160, 89, 0.05); color: var(--text-primary); }
    .btn-icon-sm {
        background: rgba(197, 160, 89, 0.05);
        border: 1px solid rgba(197, 160, 89, 0.1);
        color: var(--text-secondary);
        padding: 6px;
        border-radius: 6px;
        transition: 0.2s;
        cursor: pointer;
    }
    .btn-icon-sm:hover {
        background: rgba(157, 113, 83, 0.1);
        color: var(--accent-blue);
        border-color: var(--accent-blue);
    }
</style>

<?php include 'src/includes/sidebar.php'; ?>

<main class="admin-content">
    <header style="margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 style="font-size: 2rem;">Stock & Inventaire</h1>
            <p style="color: var(--text-secondary);">État actuel de vos consommables et équipements logistiques.</p>
        </div>
        <div style="display: flex; gap: 15px;">
            <a href="stock.php?export=true" class="btn btn-outline"><i data-lucide="download"></i> Exporter</a>
            <a href="ajouter_produit.php" class="btn btn-primary"><i data-lucide="plus"></i> Nouveau Produit</a>
        </div>
    </header>

    <?php if (isset($_GET['msg'])): ?>
        <div style="margin-bottom: 20px; padding: 15px; border-radius: 12px; background: rgba(59, 130, 246, 0.1); color: var(--accent-blue); display: flex; align-items: center; gap: 10px;">
            <i data-lucide="info"></i>
            <?php 
                if ($_GET['msg'] === 'product_added') echo "Nouveau produit ajouté avec succès !";
                if ($_GET['msg'] === 'stock_adjusted') echo "Inventaire mis à jour.";
            ?>
        </div>
    <?php endif; ?>

    <div class="stock-grid">
        <?php if ($dbError): ?>
            <div class="glass" style="grid-column: 1 / -1; padding: 40px; text-align: center; border-color: var(--accent-red);">
                <i data-lucide="database-zap" style="width: 48px; height: 48px; color: var(--accent-red); margin-bottom: 20px;"></i>
                <h2 style="margin-bottom: 10px;">Mise à jour de la base de données requise</h2>
                <p style="color: var(--text-secondary); margin-bottom: 30px;">Les nouvelles tables pour le stock n'ont pas encore été créées dans votre base de données.</p>
                <a href="update_db.php" class="btn btn-primary">Cliquez ici pour mettre à jour automatiquement</a>
            </div>
        <?php elseif (empty($stocks)): ?>
            <p style="color: var(--text-secondary); grid-column: 1 / -1; text-align: center;">Aucun article en stock.</p>
        <?php else: ?>
            <?php foreach ($stocks as $s): ?>
                <?php 
                    $isLow = $s['quantite'] < 20;
                    $fillWidth = min(($s['quantite'] / 100) * 100, 100);
                ?>
                <div class="glass stock-card <?php echo $isLow ? 'low-stock' : ''; ?>">
                    <div class="stock-header">
                        <div>
                            <h3 style="margin-bottom: 5px;"><?php echo htmlspecialchars($s['nom_produit']); ?></h3>
                            <p style="color: var(--text-secondary); font-size: 0.85rem;"><?php echo htmlspecialchars($s['description']); ?></p>
                        </div>
                        <div style="text-align: right;">
                            <div class="stock-qty"><?php echo $s['quantite']; ?></div>
                            <div class="qty-label"><?php echo $s['unite']; ?></div>
                        </div>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; font-size: 0.85rem; color: var(--text-secondary);">
                        <span>Sûreté: 20 <?php echo $s['unite']; ?></span>
                        <span>Dernière MAJ: <?php echo date('d/m H:i', strtotime($s['dernier_maj'])); ?></span>
                    </div>
                    
                    <div class="progress-bar">
                        <div class="progress-fill <?php echo $isLow ? 'danger' : ''; ?>" style="width: <?php echo $fillWidth; ?>%;"></div>
                    </div>

                    <div style="margin-top: 25px; display: flex; justify-content: flex-end;">
                        <?php if ($_SESSION['user']['role'] === 'ADMIN'): ?>
                            <a href="ajuster_stock.php?id=<?php echo $s['id_stock']; ?>" class="btn-icon-sm" title="Ajuster">
                                <i data-lucide="settings-2" style="width: 16px; height: 16px;"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Inventory History (Simplified) -->
    <div class="glass" style="margin-top: 40px; padding: 0; overflow: hidden;">
        <div style="padding: 20px; border-bottom: 1px solid var(--glass-border); background: rgba(30, 25, 22, 0.2);">
            <h3 style="font-size: 1.1rem; font-weight: 700;">Mouvements récents</h3>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Action</th>
                    <th>Quantité</th>
                    <th>Utilisateur</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-weight: 600;">Palettes Bois</td>
                    <td><span style="display: flex; align-items: center; gap: 6px; color: var(--accent-green); font-weight: 700;"><i data-lucide="arrow-up-right" style="width: 14px; height: 14px;"></i> Entrée</span></td>
                    <td>50</td>
                    <td>Admin</td>
                    <td>Aujourd'hui, 14:20</td>
                </tr>
                <tr>
                    <td style="font-weight: 600;">Film Étirable</td>
                    <td><span style="display: flex; align-items: center; gap: 6px; color: var(--accent-red); font-weight: 700;"><i data-lucide="arrow-down-right" style="width: 14px; height: 14px;"></i> Sortie</span></td>
                    <td>12</td>
                    <td>Employé Logi</td>
                    <td>Hier, 09:12</td>
                </tr>
            </tbody>
        </table>
    </div>
</main>

<script>
    lucide.createIcons();
</script>

<?php include 'src/includes/footer.php'; ?>
