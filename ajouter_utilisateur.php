<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'ADMIN') {
    header('Location: login.php');
    exit;
}
require_once 'src/config/db.php';

$message = '';
$roles = [];

if ($pdo) {
    $roles = $pdo->query("SELECT * FROM roles")->fetchAll();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
    $id_role = $_POST['id_role'];

    if ($pdo) {
        try {
            $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, id_role) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nom, $prenom, $email, $pass, $id_role]);
            
            header('Location: users.php?msg=user_added');
            exit;
        } catch (Exception $e) {
            $message = "Erreur : Cet email est peut-être déjà utilisé.";
        }
    }
}

include 'src/includes/header.php';
?>

<style>
    nav#navbar { display: none; }
    .form-container { max-width: 600px; margin: 40px auto; padding: 40px; }
</style>

<?php include 'src/includes/sidebar.php'; ?>

<main class="admin-content">
    <div class="form-container glass animate-fade-in">
        <h2 style="margin-bottom: 30px;">Ajouter un Collaborateur</h2>
        
        <?php if ($message): ?>
            <div style="background: rgba(239, 68, 68, 0.1); color: var(--accent-red); padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                <i data-lucide="alert-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="ajouter_utilisateur.php" method="POST">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; color: var(--text-secondary);">Prénom</label>
                    <input type="text" name="prenom" class="form-control" required placeholder="John">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; color: var(--text-secondary);">Nom</label>
                    <input type="text" name="nom" class="form-control" required placeholder="Doe">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-secondary);">Email Professionnel</label>
                <input type="email" name="email" class="form-control" required placeholder="john.doe@logitrack.pro">
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-secondary);">Mot de passe initial</label>
                <input type="password" name="mot_de_passe" class="form-control" required placeholder="••••••••">
            </div>

            <div class="form-group" style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-secondary);">Rôle / Permission</label>
                <select name="id_role" class="form-control" required>
                    <?php foreach ($roles as $r): ?>
                        <option value="<?php echo $r['id_role']; ?>"><?php echo $r['nom_role']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div style="display: flex; gap: 15px;">
                <button type="submit" class="btn btn-primary" style="flex: 2;">Créer le compte</button>
                <a href="users.php" class="btn btn-outline" style="flex: 1; text-align: center; display: block; line-height: 1.5;">Annuler</a>
            </div>
        </form>
    </div>
</main>

<script>
    lucide.createIcons();
</script>

<?php include 'src/includes/footer.php'; ?>
