<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
require_once 'src/config/db.php';

$id_stock = $_GET['id'] ?? null;
$message = '';

if (!$id_stock) {
    header('Location: stock.php');
    exit;
}

$stmt = $pdo->prepare("SELECT s.*, p.nom_produit, p.unite FROM stock s JOIN produits p ON s.id_produit = p.id_produit WHERE s.id_stock = ?");
$stmt->execute([$id_stock]);
$item = $stmt->fetch();

if (!$item) {
    header('Location: stock.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantite = intval($_POST['quantite']);
    $type = $_POST['type_ajustement']; // 'ADD' or 'SUB'
    
    $newQty = ($type === 'ADD') ? ($item['quantite'] + $quantite) : ($item['quantite'] - $quantite);
    
    if ($newQty < 0) {
        $message = "Erreur : La quantité en stock ne peut pas être négative.";
    } else {
        $stmtUpdate = $pdo->prepare("UPDATE stock SET quantite = ?, dernier_maj = CURRENT_TIMESTAMP WHERE id_stock = ?");
        $stmtUpdate->execute([$newQty, $id_stock]);
        
        // Add a notification if stock is low
        if ($newQty < 20) {
            $msg = "Alerte Stock Faible : " . $item['nom_produit'] . " n'en possède plus que " . $newQty . " " . $item['unite'] . ".";
            $stmtNotif = $pdo->prepare("INSERT INTO notifications (message, type, id_user) VALUES (?, 'WARNING', ?)");
            $stmtNotif->execute([$msg, $_SESSION['user']['id_user']]);
        }
        
        header('Location: stock.php?msg=stock_adjusted');
        exit;
    }
}

include 'src/includes/header.php';
?>

<style>
    nav#navbar { display: none; }
    .form-container { max-width: 500px; margin: 60px auto; padding: 40px; }
</style>

<?php include 'src/includes/sidebar.php'; ?>

<main class="admin-content">
    <div class="form-container glass text-center">
        <h2 style="margin-bottom: 10px;">Ajuster le Stock</h2>
        <p style="color: var(--text-secondary); margin-bottom: 30px;"><?php echo htmlspecialchars($item['nom_produit']); ?> (Actuel: <?php echo $item['quantite']; ?> <?php echo $item['unite']; ?>)</p>
        
        <?php if ($message): ?>
            <div style="background: rgba(239, 68, 68, 0.1); color: var(--accent-red); padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="ajuster_stock.php?id=<?php echo $id_stock; ?>" method="POST">
            <div style="display: flex; gap: 10px; margin-bottom: 24px; background: rgba(255,255,255,0.05); padding: 5px; border-radius: 10px;">
                <label style="flex: 1; text-align: center; cursor: pointer; padding: 10px; border-radius: 8px;" id="lbl-add">
                    <input type="radio" name="type_ajustement" value="ADD" checked style="display: none;" onchange="updateStyle()"> 
                    <i data-lucide="plus-circle" style="vertical-align: middle;"></i> Entrée
                </label>
                <label style="flex: 1; text-align: center; cursor: pointer; padding: 10px; border-radius: 8px;" id="lbl-sub">
                    <input type="radio" name="type_ajustement" value="SUB" style="display: none;" onchange="updateStyle()"> 
                    <i data-lucide="minus-circle" style="vertical-align: middle;"></i> Sortie
                </label>
            </div>

            <div class="form-group" style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px;">Quantité (<?php echo $item['unite']; ?>)</label>
                <input type="number" name="quantite" class="form-control" value="1" min="1" required style="text-align: center; font-size: 1.5rem; height: 60px; font-weight: 800;">
            </div>

            <div style="display: flex; gap: 15px;">
                <button type="submit" class="btn btn-primary" style="flex: 2;">Valider l'ajustement</button>
                <a href="stock.php" class="btn btn-outline" style="flex: 1; text-align: center; display: block; line-height: 1.5;">Annuler</a>
            </div>
        </form>
    </div>
</main>

<script>
    function updateStyle() {
        const isAdd = document.querySelector('input[name="type_ajustement"]:checked').value === 'ADD';
        document.getElementById('lbl-add').style.background = isAdd ? 'var(--accent-green)' : 'transparent';
        document.getElementById('lbl-add').style.color = isAdd ? 'white' : 'var(--text-secondary)';
        document.getElementById('lbl-sub').style.background = !isAdd ? 'var(--accent-red)' : 'transparent';
        document.getElementById('lbl-sub').style.color = !isAdd ? 'white' : 'var(--text-secondary)';
    }
    updateStyle();
    lucide.createIcons();
</script>

<?php include 'src/includes/footer.php'; ?>
