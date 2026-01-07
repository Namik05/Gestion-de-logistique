<?php
session_start();
// Redirect if not logged in
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
require_once 'src/config/db.php';

$message = '';
$messageType = '';

// Fetch Companies and Suppliers
$entreprises = [];
$fournisseurs = [];
if ($pdo) {
    $entreprises = $pdo->query("SELECT id_entreprise, nom_entreprise FROM entreprises")->fetchAll();
    $fournisseurs = $pdo->query("SELECT id_fournisseur, nom_fournisseur FROM fournisseurs")->fetchAll();
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_commande'])) {
    $type = $_POST['type_commande'] ?? '';
    $portee = $_POST['portee'] ?? '';
    $date = $_POST['date_commande'] ?? date('Y-m-d');
    $entreprise_id = !empty($_POST['id_entreprise']) ? $_POST['id_entreprise'] : null;
    $fournisseur_id = !empty($_POST['id_fournisseur']) ? $_POST['id_fournisseur'] : null;
    $statut = 'PLANIFIE';

    try {
        $stmt = $pdo->prepare("INSERT INTO commandes (type_commande, portee, date_commande, statut_commande, id_entreprise, id_fournisseur) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$type, $portee, $date, $statut, $entreprise_id, $fournisseur_id]);
        
        $lastId = $pdo->lastInsertId();
        
        // Optionally create related record
        if ($type === 'LIVRAISON') {
            $stmtL = $pdo->prepare("INSERT INTO livraisons (id_commande, date_livraison, statut_livraison) VALUES (?, ?, ?)");
            $stmtL->execute([$lastId, $date, 'PLANIFIE']);
        } else {
            $stmtR = $pdo->prepare("INSERT INTO receptions (id_commande, date_reception, statut_reception) VALUES (?, ?, ?)");
            $stmtR->execute([$lastId, $date, 'PLANIFIE']);
        }

        $message = "Commande #$lastId créée avec succès !";
        $messageType = "success";
    } catch (PDOException $e) {
        $message = "Erreur lors de la création : " . $e->getMessage();
        $messageType = "error";
    }
}

include 'src/includes/header.php';
?>

<style>
    nav#navbar { display: none; }
    
    .form-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 40px;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: var(--text-secondary);
    }

    .form-control {
        width: 100%;
        padding: 12px 16px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid var(--glass-border);
        border-radius: 10px;
        color: var(--text-primary);
        font-family: inherit;
        transition: var(--transition);
    }

    .form-control:focus {
        outline: none;
        border-color: var(--accent-blue);
        background: rgba(255, 255, 255, 0.1);
    }

    .alert {
        padding: 16px;
        border-radius: 10px;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .alert-success {
        background: rgba(16, 185, 129, 0.1);
        color: var(--accent-green);
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .alert-error {
        background: rgba(239, 68, 68, 0.1);
        color: var(--accent-red);
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .hidden {
        display: none;
    }
</style>

<?php include 'src/includes/sidebar.php'; ?>

<main class="admin-content">
    <div class="form-container">
        <header style="margin-bottom: 40px;">
            <h1 style="font-size: 2rem;">Créer une Commande</h1>
            <p style="color: var(--text-secondary);">Enregistrez un nouveau flux logistique dans le système.</p>
        </header>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <i data-lucide="<?php echo $messageType === 'success' ? 'check-circle' : 'alert-circle'; ?>"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="commande.php" method="POST" class="glass" style="padding: 30px; border-radius: 20px;">
            <div class="grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                <div class="form-group">
                    <label for="type_commande">Type de Commande</label>
                    <select name="type_commande" id="type_commande" class="form-control" required onchange="toggleFields()">
                        <option value="RECEPTION">RECEPTION (Achat/Entrée)</option>
                        <option value="LIVRAISON">LIVRAISON (Vente/Sortie)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="portee">Portée</label>
                    <select name="portee" id="portee" class="form-control" required>
                        <option value="NATIONAL">National</option>
                        <option value="INTERNATIONAL">International</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="date_commande">Date de Commande</label>
                <input type="date" name="date_commande" id="date_commande" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div id="entreprise_field" class="form-group hidden">
                <label for="id_entreprise">Client / Entreprise Destinataire</label>
                <select name="id_entreprise" id="id_entreprise" class="form-control">
                    <option value="">Sélectionner une entreprise</option>
                    <?php foreach ($entreprises as $ent): ?>
                        <option value="<?php echo $ent['id_entreprise']; ?>"><?php echo htmlspecialchars($ent['nom_entreprise']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div id="fournisseur_field" class="form-group">
                <label for="id_fournisseur">Fournisseur</label>
                <select name="id_fournisseur" id="id_fournisseur" class="form-control">
                    <option value="">Sélectionner un fournisseur</option>
                    <?php foreach ($fournisseurs as $four): ?>
                        <option value="<?php echo $four['id_fournisseur']; ?>"><?php echo htmlspecialchars($four['nom_fournisseur']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="margin-top: 40px; display: flex; gap: 15px;">
                <button type="submit" name="submit_commande" class="btn btn-primary" style="flex: 1;">
                    Créer la Commande
                </button>
                <a href="dashboard.php" class="btn" style="background: rgba(255,255,255,0.05); text-align: center; line-height: 2.5;">Annuler</a>
            </div>
        </form>
    </div>
</main>

<script>
    function toggleFields() {
        const type = document.getElementById('type_commande').value;
        const entField = document.getElementById('entreprise_field');
        const fourField = document.getElementById('fournisseur_field');

        if (type === 'LIVRAISON') {
            entField.classList.remove('hidden');
            fourField.classList.add('hidden');
            document.getElementById('id_fournisseur').value = "";
        } else {
            entField.classList.add('hidden');
            fourField.classList.remove('hidden');
            document.getElementById('id_entreprise').value = "";
        }
    }

    // Initialize on load
    window.onload = toggleFields;
    
    lucide.createIcons();
</script>

<?php include 'src/includes/footer.php'; ?>
