<?php
session_start();
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['ADMIN', 'EMPLOYE'])) {
    header('Location: login.php');
    exit;
}
require_once 'src/config/db.php';

$resources = [];
if ($pdo) {
    $resources = $pdo->query("SELECT * FROM ressources")->fetchAll();
}
include 'src/includes/header.php'; 
?>

<style>
    nav#navbar { display: none; }
    .resource-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 24px;
    }
    .resource-card {
        padding: 30px;
        position: relative;
        overflow: hidden;
        border: 1px solid var(--glass-border);
        transition: var(--transition);
    }
    .resource-card:hover {
        transform: translateY(-5px);
        border-color: var(--accent-blue);
        box-shadow: 0 10px 30px rgba(157, 113, 83, 0.1);
    }
    .status-badge {
        position: absolute;
        top: 20px;
        right: 20px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
    }
    .status-available { background: rgba(139, 157, 119, 0.1); color: var(--accent-green); border: 1px solid rgba(139, 157, 119, 0.2); }
    .status-busy { background: rgba(157, 113, 83, 0.1); color: var(--accent-blue); border: 1px solid rgba(157, 113, 83, 0.2); }
    .status-return { background: rgba(163, 91, 79, 0.1); color: var(--accent-red); border: 1px solid rgba(163, 91, 79, 0.2); }

    .res-type {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        color: var(--text-secondary);
    }
</style>

<?php include 'src/includes/sidebar.php'; ?>

<main class="admin-content">
    <header style="margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 style="font-size: 1.8rem;">Gestion des Ressources</h1>
            <p style="color: var(--text-secondary);">Suivi et gestion de la flotte de transport.</p>
        </div>
        <?php if ($_SESSION['user']['role'] === 'ADMIN'): ?>
            <a href="Ajoute.php" class="btn btn-primary"><i data-lucide="plus"></i> Ajouter une Ressource</a>
        <?php endif; ?>
    </header>

    <div class="resource-grid">
        <?php if (empty($resources)): ?>
            <p style="color: var(--text-secondary); grid-column: 1 / -1; text-align: center;">Aucune ressource enregistrée.</p>
        <?php else: ?>
            <?php foreach ($resources as $res): ?>
                <?php 
                    $statusClass = 'status-available';
                    $statusLabel = 'Disponible';
                    if ($res['statut'] === 'EN_COURS') { $statusClass = 'status-busy'; $statusLabel = 'En Cours'; }
                    elseif ($res['statut'] === 'EN_RETOUR') { $statusClass = 'status-return'; $statusLabel = 'En Retour'; }
                    
                    $icon = $res['type_ressource'] === 'CAMION' ? 'truck' : 'car';
                    $typeLabel = $res['type_ressource'] === 'CAMION' ? 'Poids lourd' : 'Véhicule service';
                ?>
                <div class="glass resource-card">
                    <span class="status-badge <?php echo $statusClass; ?>"><?php echo $statusLabel; ?></span>
                    <div class="res-type"><i data-lucide="<?php echo $icon; ?>"></i> <span><?php echo $typeLabel; ?></span></div>
                    <h3 style="margin-bottom: 8px;"><?php echo htmlspecialchars($res['immatriculation']); ?></h3>
                    <p style="color: var(--text-secondary); margin-bottom: 20px;">Type: <?php echo $res['type_ressource']; ?></p>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 0.85rem; color: var(--text-secondary);">ID: #<?php echo $res['id_ressource']; ?></span>
                        <?php if ($_SESSION['user']['role'] === 'ADMIN'): ?>
                            <a href="gere_ressource.php?id=<?php echo $res['id_ressource']; ?>" class="btn btn-outline" style="padding: 8px 16px;">Gérer</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<script>
    lucide.createIcons();
</script>

<?php include 'src/includes/footer.php'; ?>
