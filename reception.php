<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
require_once 'src/config/db.php';

$receptions = [];
if ($pdo) {
    $receptions = $pdo->query("
        SELECT r.*, c.portee, c.statut_commande, e.nom_entreprise, f.nom_fournisseur 
        FROM receptions r
        JOIN commandes c ON r.id_commande = c.id_commande
        LEFT JOIN entreprises e ON c.id_entreprise = e.id_entreprise
        LEFT JOIN fournisseurs f ON c.id_fournisseur = f.id_fournisseur
        ORDER BY r.date_reception DESC
    ")->fetchAll();
}

include 'src/includes/header.php'; 
?>

<style>
    nav#navbar { display: none; }
    .table-container {
        margin-top: 30px;
        padding: 0;
        overflow: hidden;
    }
    .badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .badge-national { background: rgba(157, 113, 83, 0.1); color: var(--accent-blue); border: 1px solid rgba(157, 113, 83, 0.2); }
    .badge-intl { background: rgba(197, 160, 89, 0.1); color: var(--accent-gold); border: 1px solid rgba(197, 160, 89, 0.2); }
    
    .data-table { width: 100%; border-collapse: collapse; text-align: left; }
    .data-table th { 
        padding: 20px; 
        color: var(--text-secondary); 
        font-weight: 700; 
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 1px solid var(--glass-border); 
        background: rgba(157, 113, 83, 0.05);
    }
    .data-table td { padding: 18px 20px; border-bottom: 1px solid rgba(197, 160, 89, 0.05); color: var(--text-primary); }

    .btn-icon { 
        background: rgba(197, 160, 89, 0.05); 
        border: 1px solid rgba(197, 160, 89, 0.1); 
        color: var(--text-secondary); 
        cursor: pointer; 
        padding: 8px; 
        border-radius: 8px; 
        transition: 0.2s; 
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-icon:hover { 
        background: rgba(157, 113, 83, 0.1); 
        color: var(--accent-blue); 
        border-color: var(--accent-blue); 
        transform: translateY(-1px);
    }
    .btn-icon i { width: 18px; height: 18px; }
</style>

<?php include 'src/includes/sidebar.php'; ?>

<main class="admin-content">
    <header style="margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 style="font-size: 2rem;">Réceptions Logistiques</h1>
            <p style="color: var(--text-secondary);">Gérez vos arrivées de marchandises nationales et internationales.</p>
        </div>
        <a href="ajouter_reception.php" class="btn btn-primary">
            <i data-lucide="plus"></i> Ajouter une Réception
        </a>
    </header>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'success'): ?>
        <div class="alert alert-success" style="margin-bottom: 20px; display: flex; align-items: center; gap: 10px; background: rgba(139, 157, 119, 0.1); color: var(--accent-green); padding: 15px; border-radius: 10px; border: 1px solid rgba(139, 157, 119, 0.2);">
            <i data-lucide="check-circle"></i> Réception enregistrée avec succès !
        </div>
    <?php endif; ?>

    <div class="glass table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Portée</th>
                    <th>Fournisseur</th>
                    <th>Incoterm</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($receptions)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-secondary); font-style: italic;">Aucune réception trouvée.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($receptions as $rec): ?>
                    <tr>
                        <td>#RC-<?php echo str_pad($rec['id_reception'], 4, '0', STR_PAD_LEFT); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($rec['date_reception'])); ?></td>
                        <td>
                            <span class="badge <?php echo $rec['portee'] === 'INTERNATIONAL' ? 'badge-intl' : 'badge-national'; ?>">
                                <?php echo $rec['portee']; ?>
                            </span>
                        </td>
                        <td style="font-weight: 600;"><?php echo htmlspecialchars($rec['nom_fournisseur'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($rec['incoterm'] ?: '-'); ?></td>
                        <td>
                            <span style="display: flex; align-items: center; gap: 8px; color: <?php echo $rec['statut_reception'] === 'RECU' ? 'var(--accent-green)' : 'var(--accent-blue)'; ?>; font-weight: 600; font-size: 0.9rem;">
                                <span style="width: 8px; height: 8px; border-radius: 50%; background: currentColor; box-shadow: 0 0 8px currentColor;"></span>
                                <?php echo $rec['statut_reception']; ?>
                            </span>
                        </td>
                        <td style="display: flex; gap: 10px;">
                            <a href="facture_print.php?id=<?php echo $rec['id_commande']; ?>" target="_blank" class="btn-icon" title="Imprimer / PDF">
                                <i data-lucide="printer"></i>
                            </a>
                            <button class="btn-icon"><i data-lucide="more-horizontal"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<script>
    lucide.createIcons();
</script>

<?php include 'src/includes/footer.php'; ?>
