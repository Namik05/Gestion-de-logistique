<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'ADMIN') {
    header('Location: login.php');
    exit;
}
require_once 'src/config/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom_produit'];
    $description = $_POST['description'];
    $unite = $_POST['unite'];
    $prix = $_POST['prix_unitaire'];

    if ($pdo) {
        try {
            $pdo->beginTransaction();
            
            // 1. Insert product
            $stmt = $pdo->prepare("INSERT INTO produits (nom_produit, description, unite, prix_unitaire) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nom, $description, $unite, $prix]);
            $id_produit = $pdo->lastInsertId();
            
            // 2. Initialize stock record
            $stmtStock = $pdo->prepare("INSERT INTO stock (id_produit, quantite) VALUES (?, 0)");
            $stmtStock->execute([$id_produit]);
            
            $pdo->commit();
            header('Location: stock.php?msg=product_added');
            exit;
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $message = "Erreur : " . $e->getMessage();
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
    <div class="form-container glass">
        <h2 style="margin-bottom: 30px;">Nouveau Produit</h2>
        
        <?php if ($message): ?>
            <div style="background: rgba(239, 68, 68, 0.1); color: var(--accent-red); padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                <i data-lucide="alert-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="ajouter_produit.php" method="POST">
            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px;">Nom du Produit</label>
                <input type="text" name="nom_produit" class="form-control" required placeholder="E.g. Palettes, Film...">
            </div>
            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px;">Description</label>
                <textarea name="description" class="form-control" placeholder="Détails techniques..."></textarea>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px;">Unité (PCS, KG, L...)</label>
                    <input type="text" name="unite" class="form-control" placeholder="PCS" required>
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px;">Prix Unitaire (DH)</label>
                    <input type="number" step="0.01" name="prix_unitaire" class="form-control" placeholder="0.00">
                </div>
            </div>
            
            <div style="display: flex; gap: 15px;">
                <button type="submit" class="btn btn-primary" style="flex: 2;">Enregistrer le produit</button>
                <a href="stock.php" class="btn btn-outline" style="flex: 1; text-align: center; display: block; line-height: 1.5;">Annuler</a>
            </div>
        </form>
    </div>
</main>

<script>
    lucide.createIcons();
</script>

<?php include 'src/includes/footer.php'; ?>
