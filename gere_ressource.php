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
$resource = null;

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0 && $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM ressources WHERE id_ressource = ?");
    $stmt->execute([$id]);
    $resource = $stmt->fetch();
}

if (!$resource) {
    header('Location: resources.php');
    exit;
}

// Handle Form Submission (Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_resource'])) {
    $type = $_POST['type_ressource'] ?? '';
    $immatriculation = $_POST['immatriculation'] ?? '';
    $statut = $_POST['statut'] ?? '';

    try {
        $stmt = $pdo->prepare("UPDATE ressources SET type_ressource = ?, immatriculation = ?, statut = ? WHERE id_ressource = ?");
        $stmt->execute([$type, $immatriculation, $statut, $id]);
        
        $message = "Ressource mise à jour avec succès !";
        $messageType = "success";
        
        // Refresh resource data
        $stmt = $pdo->prepare("SELECT * FROM ressources WHERE id_ressource = ?");
        $stmt->execute([$id]);
        $resource = $stmt->fetch();
    } catch (PDOException $e) {
        $message = "Erreur lors de la mise à jour : " . $e->getMessage();
        $messageType = "error";
    }
}

// Handle Deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_resource'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM ressources WHERE id_ressource = ?");
        $stmt->execute([$id]);
        header('Location: resources.php?msg=deleted');
        exit;
    } catch (PDOException $e) {
        $message = "Erreur lors de la suppression : " . $e->getMessage();
        $messageType = "error";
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
</style>

<?php include 'src/includes/sidebar.php'; ?>

<main class="admin-content">
    <div class="form-container">
        <header style="margin-bottom: 40px;">
            <h1 style="font-size: 2rem;">Gérer la Ressource #<?php echo $id; ?></h1>
            <p style="color: var(--text-secondary);">Modifier ou supprimer cette ressource de transport.</p>
        </header>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <i data-lucide="<?php echo $messageType === 'success' ? 'check-circle' : 'alert-circle'; ?>"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="gere_ressource.php?id=<?php echo $id; ?>" method="POST" class="glass" style="padding: 30px; border-radius: 20px; margin-bottom: 20px;">
            <div class="form-group">
                <label for="type_ressource">Type de Véhicule</label>
                <select name="type_ressource" id="type_ressource" class="form-control" required>
                    <option value="CAMION" <?php echo $resource['type_ressource'] === 'CAMION' ? 'selected' : ''; ?>>CAMION (Poids lourd)</option>
                    <option value="VOITURE" <?php echo $resource['type_ressource'] === 'VOITURE' ? 'selected' : ''; ?>>VOITURE (Véhicule de service)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="immatriculation">Immatriculation</label>
                <input type="text" name="immatriculation" id="immatriculation" class="form-control" value="<?php echo htmlspecialchars($resource['immatriculation']); ?>" required>
            </div>

            <div class="form-group">
                <label for="statut">Statut Actuel</label>
                <select name="statut" id="statut" class="form-control" required>
                    <option value="DISPONIBLE" <?php echo $resource['statut'] === 'DISPONIBLE' ? 'selected' : ''; ?>>DISPONIBLE</option>
                    <option value="EN_COURS" <?php echo $resource['statut'] === 'EN_COURS' ? 'selected' : ''; ?>>EN COURS (En mission)</option>
                    <option value="EN_RETOUR" <?php echo $resource['statut'] === 'EN_RETOUR' ? 'selected' : ''; ?>>EN RETOUR</option>
                </select>
            </div>

            <div style="margin-top: 40px; display: flex; gap: 15px;">
                <button type="submit" name="update_resource" class="btn btn-primary" style="flex: 1;">
                    Enregistrer les modifications
                </button>
                <a href="resources.php" class="btn" style="background: rgba(255,255,255,0.05); text-align: center; line-height: 2.5;">Retour</a>
            </div>
        </form>

        <form action="gere_ressource.php?id=<?php echo $id; ?>" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette ressource ? Cette action est irréversible.');">
            <button type="submit" name="delete_resource" class="btn" style="width: 100%; background: rgba(239, 68, 68, 0.1); color: var(--accent-red); border: 1px solid rgba(239, 68, 68, 0.2);">
                <i data-lucide="trash-2" style="width: 18px; height: 18px; vertical-align: middle; margin-right: 8px;"></i> Supprimer la ressource
            </button>
        </form>
    </div>
</main>

<script>
    lucide.createIcons();
</script>

<?php include 'src/includes/footer.php'; ?>
