<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'ADMIN') {
    header('Location: login.php');
    exit;
}
require_once 'src/config/db.php';
require_once 'src/includes/mailer.php';

$message = '';
$notifs = [];

if ($pdo) {
    $notifs = $pdo->query("SELECT * FROM notifications ORDER BY date_creation DESC LIMIT 20")->fetchAll();
}

if (isset($_POST['test_email'])) {
    if (Mailer::sendAlert("Test de Connexion", "Ceci est un email de test généré par LogiTrack Enterprise.")) {
        $message = "Simulation d'email envoyée avec succès (vérifiez logs/email_log.txt)";
    }
}

include 'src/includes/header.php';
?>

<style>
    nav#navbar { display: none; }
    .alerts-container { padding: 40px; }
    .alert-item { padding: 20px; border-radius: 12px; margin-bottom: 15px; display: flex; align-items: flex-start; gap: 15px; }
    .alert-item.DANGER { background: rgba(239, 68, 68, 0.05); border: 1px solid rgba(239, 68, 68, 0.1); }
    .alert-item.WARNING { background: rgba(245, 158, 11, 0.05); border: 1px solid rgba(245, 158, 11, 0.1); }
    .alert-item.INFO { background: rgba(59, 130, 246, 0.05); border: 1px solid rgba(59, 130, 246, 0.1); }
    .alert-icon { font-size: 1.2rem; margin-top: 3px; }
</style>

<?php include 'src/includes/sidebar.php'; ?>

<main class="admin-content">
    <div class="alerts-container">
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
            <div>
                <h1 style="font-size: 2rem;">Centre d'Alertes Système</h1>
                <p style="color: var(--text-secondary);">Historique des notifications automatisées et tests de connexion.</p>
            </div>
            <form method="POST">
                <button type="submit" name="test_email" class="btn btn-outline" style="border-color: var(--accent-blue); color: var(--accent-blue);">
                    <i data-lucide="mail"></i> Tester Simulation Email
                </button>
            </form>
        </header>

        <?php if ($message): ?>
            <div class="glass" style="margin-bottom: 20px; padding: 15px; color: var(--accent-green); border-color: var(--accent-green); display: flex; gap: 10px;">
                <i data-lucide="check-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="glass" style="padding: 30px;">
            <h3 style="margin-bottom: 25px;">Flux de Notifications</h3>
            
            <?php if (empty($notifs)): ?>
                <p style="text-align: center; color: var(--text-secondary); padding: 40px;">Aucune notification récente.</p>
            <?php else: ?>
                <?php foreach ($notifs as $n): ?>
                    <div class="alert-item <?php echo $n['type']; ?>">
                        <div class="alert-icon">
                            <?php 
                                if($n['type'] == 'DANGER') echo '<i data-lucide="x-circle" style="color:var(--accent-red)"></i>';
                                elseif($n['type'] == 'WARNING') echo '<i data-lucide="alert-triangle" style="color:#f59e0b"></i>';
                                else echo '<i data-lucide="info" style="color:var(--accent-blue)"></i>';
                            ?>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600; margin-bottom: 4px;"><?php echo htmlspecialchars($n['message']); ?></div>
                            <div style="font-size: 0.8rem; color: var(--text-secondary);"><?php echo date('d/m/Y H:i', strtotime($n['date_creation'])); ?></div>
                        </div>
                        <div style="font-size: 0.7rem; padding: 2px 6px; border-radius: 4px; border: 1px solid var(--glass-border); color: var(--text-secondary);">
                            <?php echo $n['lu'] ? 'Lu' : 'Nouveau'; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</main>

<script>
    lucide.createIcons();
</script>

<?php include 'src/includes/footer.php'; ?>
