<?php
session_start();
// Redirect if not logged in or not admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'ADMIN') {
    header('Location: login.php');
    exit;
}
require_once 'src/config/db.php';

$message = '';
$messageType = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_resource'])) {
    $type = $_POST['type_ressource'] ?? '';
    $immatriculation = $_POST['immatriculation'] ?? '';
    $statut = $_POST['statut'] ?? 'DISPONIBLE';

    if (empty($immatriculation)) {
        $message = "L'immatriculation est requise.";
        $messageType = "error";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO ressources (type_ressource, immatriculation, statut) VALUES (?, ?, ?)");
            $stmt->execute([$type, $immatriculation, $statut]);
            
            $message = "Ressource enregistrée avec succès !";
            $messageType = "success";
        } catch (PDOException $e) {
            $message = "Erreur lors de l'ajout : " . $e->getMessage();
            $messageType = "error";
        }
    }
}

include 'src/includes/header.php';
?>

<style>
    nav#navbar { display: none; }
    
    .form-container {
        max-width: 600px;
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
        background: rgba(43, 31, 23, 0.4);
        box-shadow: 0 0 0 4px rgba(197, 160, 89, 0.1);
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
</style>

<?php include 'src/includes/sidebar.php'; ?>

<main class="admin-content">
    <div class="form-container">
        <header style="margin-bottom: 40px;">
            <h1 style="font-size: 2rem;">Ajouter une Ressource</h1>
            <p style="color: var(--text-secondary);">Enregistrez un nouveau véhicule dans la flotte logistique.</p>
        </header>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <i data-lucide="<?php echo $messageType === 'success' ? 'check-circle' : 'alert-circle'; ?>"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="Ajoute.php" method="POST" class="glass" style="padding: 30px; border-radius: 20px;">
            <div class="form-group">
                <label for="type_ressource">Type de Véhicule</label>
                <select name="type_ressource" id="type_ressource" class="form-control" required>
                    <option value="CAMION">CAMION (Poids lourd)</option>
                    <option value="VOITURE">VOITURE (Véhicule de service)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="immatriculation">Immatriculation</label>
                <input type="text" name="immatriculation" id="immatriculation" class="form-control" placeholder="Ex: ABC-123-MA" required>
            </div>

            <div class="form-group">
                <label for="statut">Statut Initial</label>
                <select name="statut" id="statut" class="form-control">
                    <option value="DISPONIBLE">DISPONIBLE</option>
                    <option value="EN_COURS">EN COURS (En mission)</option>
                    <option value="EN_RETOUR">EN RETOUR</option>
                </select>
            </div>

            <div style="margin-top: 40px; display: flex; gap: 15px;">
                <button type="submit" name="submit_resource" class="btn btn-primary" style="flex: 2; height: 55px;">
                    <i data-lucide="plus" style="width: 18px; height: 18px;"></i> Enregistrer la Ressource
                </button>
                <a href="resources.php" class="btn btn-outline" style="flex: 1; height: 55px;">Retour</a>
            </div>
        </form>
    </div>
</main>

<script>
    lucide.createIcons();
</script>

<?php include 'src/includes/footer.php'; ?>
