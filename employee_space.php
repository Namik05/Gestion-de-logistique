<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'EMPLOYE') {
    header('Location: login.php');
    exit;
}
require_once 'src/config/db.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        try {
            if ($_POST['action'] === 'delivery') {
                $destination = $_POST['destination'];
                // 1. Create a "commande"
                $stmtCmd = $pdo->prepare("INSERT INTO commandes (type_commande, portee, date_commande, statut_commande) VALUES ('LIVRAISON', 'NATIONAL', CURDATE(), 'EMISE')");
                $stmtCmd->execute();
                $id_commande = $pdo->lastInsertId();
                
                // 2. Create delivery record
                $stmtDel = $pdo->prepare("INSERT INTO livraisons (id_commande, date_livraison, destination, statut_livraison) VALUES (?, CURDATE(), ?, 'INITIALISÉ')");
                $stmtDel->execute([$id_commande, $destination]);
                
                $message = "Livraison #$id_commande initialisée !";
            }
        } catch (Exception $e) {
            $message = "Erreur : " . $e->getMessage();
        }
    }
}

include 'src/includes/header.php'; 
?>

<style>
    nav#navbar { display: none; }
    .form-section {
        max-width: 800px;
        margin: 0 auto;
        padding: 40px;
    }
    .module-card {
        padding: 40px;
        text-align: center;
        cursor: pointer;
        transition: var(--transition);
        border: 2px solid transparent;
    }
    .module-card:hover {
        border-color: var(--accent-blue);
        transform: translateY(-5px);
    }
    .module-card i { font-size: 3rem; color: var(--accent-blue); margin-bottom: 20px; }
    
    .view-content { display: none; animation: fadeIn 0.4s ease; }
    .view-content.active { display: block; }
</style>

<?php 
// Override sidebar for employee
$isEmployee = true; 
include 'src/includes/sidebar.php'; 
?>

<main class="admin-content">
    <header style="margin-bottom: 40px;">
        <h1 style="font-size: 2rem;">Espace Employé 👋</h1>
        <p style="color: var(--text-secondary);">Sélectionnez un module pour gérer vos opérations logistiques.</p>
        <?php if ($message): ?>
            <div style="margin-top: 20px; padding: 15px; background: rgba(16, 185, 129, 0.1); color: var(--accent-green); border-radius: 8px; border: 1px solid rgba(16, 185, 129, 0.2);">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
    </header>

    <!-- Module Selection -->
    <div id="module-selection" class="stats-grid">
        <div class="module-card glass" onclick="window.location.href='reception.php'">
            <i data-lucide="package-plus"></i>
            <h3>Module Réception</h3>
            <p>Gérer les arrivées nationales et internationales</p>
        </div>
        <div class="module-card glass" onclick="showView('delivery')">
            <i data-lucide="truck"></i>
            <h3>Module Livraison</h3>
            <p>Générer factures et bons de livraison</p>
        </div>
    </div>



    <!-- Delivery View -->
    <div id="view-delivery" class="view-content">
        <button class="btn btn-outline" onclick="showView('selection')" style="margin-bottom: 20px;">
            <i data-lucide="arrow-left"></i> Retour
        </button>
        <div class="glass form-section">
            <h2 style="margin-bottom: 30px;">Initialiser Livraison</h2>
            <form action="employee_space.php" method="POST">
                <input type="hidden" name="action" value="delivery">
                <div class="form-group">
                    <label>Destination</label>
                    <input type="text" name="destination" class="form-control" placeholder="Adresse du client" required>
                </div>
                <div class="form-group">
                    <label>Ressource Assignée</label>
                    <select name="ressource" class="form-control">
                        <option value="1">Camion #1 - Disponible</option>
                        <option value="2">Camion #2 - Disponible</option>
                        <option value="5">Véhicule Service #5 - Disponible</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Documents à générer</label>
                    <div style="display: flex; gap: 20px; margin-top: 10px;">
                        <label style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" checked disabled> Facture
                        </label>
                        <label style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" checked disabled> Bon de Livraison
                        </label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Lancer la Livraison</button>
            </form>
        </div>
    </div>

</main>

<script>
    function showView(viewId) {
        document.querySelectorAll('.view-content').forEach(v => v.classList.remove('active'));
        document.getElementById('module-selection').style.display = 'none';
        
        if (viewId === 'selection') {
            document.getElementById('module-selection').style.display = 'grid';
        } else {
            document.getElementById(`view-${viewId}`).classList.add('active');
        }
    }

    function toggleIntl(val) {
        document.getElementById('intl-fields').style.display = (val === 'INTERNATIONAL') ? 'block' : 'none';
    }

    lucide.createIcons();
</script>

<?php include 'src/includes/footer.php'; ?>
