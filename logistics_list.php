<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
require_once 'src/config/db.php';
include 'src/includes/sidebar.php';

$operations = [];
if ($pdo) {
    $operations = $pdo->query("
        (SELECT 'LIVRAISON' as type, destination as info, statut_livraison as status, date_livraison as date, id_commande FROM livraisons)
        UNION
        (SELECT 'RECEPTION' as type, incoterm as info, statut_reception as status, date_reception as date, id_commande FROM receptions)
        ORDER BY date DESC
    ")->fetchAll();
}
?>

<main class="admin-content">
    <header style="margin-bottom: 40px;">
        <h1 style="font-size: 1.8rem;">Historique Logistiques</h1>
        <p style="color: var(--text-secondary);">Liste complète des réceptions et livraisons.</p>
            <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Main Style -->
    <link rel="stylesheet" href="public/css/style.css">
    <!-- Icons (Lucide) -->
    <script src="https://unpkg.com/lucide@latest"></script>
    </header>

    <div class="glass" style="padding: 24px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid var(--glass-border); color: var(--text-secondary);">
                    <th style="padding: 12px 0;">Commande #</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Détails/Destination</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($operations)): ?>
                    <tr><td colspan="5" style="text-align: center; padding: 20px;">Aucune opération.</td></tr>
                <?php else: ?>
                    <?php foreach ($operations as $op): ?>
                    <tr style="border-bottom: 1px solid var(--glass-border);">
                        <td style="padding: 16px 0;">#CMD-<?php echo $op['id_commande']; ?></td>
                        <td>
                            <span style="background: <?php echo $op['type'] == 'LIVRAISON' ? 'rgba(59, 130, 246, 0.1)' : 'rgba(245, 158, 11, 0.1)'; ?>; 
                                       color: <?php echo $op['type'] == 'LIVRAISON' ? 'var(--accent-blue)' : '#f59e0b'; ?>; 
                                       padding: 4px 8px; border-radius: 6px; font-size: 0.8rem;">
                                <?php echo $op['type']; ?>
                            </span>
                        </td>
                        <td><?php echo $op['date']; ?></td>
                        <td><?php echo htmlspecialchars($op['info']); ?></td>
                        <td><span style="color: <?php echo strpos($op['status'], 'EN') !== false ? 'var(--accent-blue)' : 'var(--accent-green)'; ?>;">● <?php echo $op['status']; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include 'src/includes/footer.php'; ?>
