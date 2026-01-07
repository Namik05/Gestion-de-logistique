<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'ADMIN') {
    header('Location: login.php');
    exit;
}
require_once 'src/config/db.php';

$users = [];
if ($pdo) {
    $stmt = $pdo->query("
        SELECT u.*, r.nom_role 
        FROM utilisateurs u 
        JOIN roles r ON u.id_role = r.id_role 
        ORDER BY u.date_creation DESC
    ");
    $users = $stmt->fetchAll();
}

include 'src/includes/header.php';
?>

<style>
    nav#navbar { display: none; }
    .users-container { padding: 40px; }
    .user-table { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
    .user-table th { text-align: left; padding: 15px; color: var(--text-secondary); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; }
    .user-row { transition: 0.3s; }
    .user-row:hover { transform: translateX(5px); }
    .user-row td { padding: 20px 15px; background: rgba(255,255,255,0.02); border-top: 1px solid var(--glass-border); border-bottom: 1px solid var(--glass-border); }
    .user-row td:first-child { border-left: 1px solid var(--glass-border); border-radius: 12px 0 0 12px; }
    .user-row td:last-child { border-right: 1px solid var(--glass-border); border-radius: 0 12px 12px 0; }
    
    .role-badge { padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 700; }
    .role-admin { background: rgba(59, 130, 246, 0.1); color: var(--accent-blue); }
    .role-employe { background: rgba(16, 185, 129, 0.1); color: var(--accent-green); }
</style>

<?php include 'src/includes/sidebar.php'; ?>

<main class="admin-content">
    <div class="users-container">
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
            <div>
                <h1 style="font-size: 2rem;">Gestion des Utilisateurs</h1>
                <p style="color: var(--text-secondary);">Gérez les comptes employés et leurs permissions.</p>
            </div>
            <a href="ajouter_utilisateur.php" class="btn btn-primary"><i data-lucide="user-plus"></i> Nouvel Utilisateur</a>
        </header>

        <div class="glass animate-fade-in" style="padding: 30px;">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Date Création</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr class="user-row">
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div class="avatar" style="width: 35px; height: 35px; background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.8rem; color: var(--accent-blue);">
                                    <?php echo strtoupper(substr($u['nom'], 0, 1)); ?>
                                </div>
                                <div>
                                    <div style="font-weight: 600;"><?php echo htmlspecialchars($u['prenom'] . ' ' . $u['nom']); ?></div>
                                    <div style="font-size: 0.75rem; color: var(--text-secondary);">ID: #<?php echo $u['id_user']; ?></div>
                                </div>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                        <td>
                            <span class="role-badge <?php echo $u['nom_role'] == 'ADMIN' ? 'role-admin' : 'role-employe'; ?>">
                                <?php echo $u['nom_role']; ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($u['date_creation'])); ?></td>
                        <td style="text-align: right;">
                            <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                <button class="btn-icon" title="Modifier"><i data-lucide="edit-2"></i></button>
                                <button class="btn-icon" style="color: var(--accent-red);" title="Supprimer"><i data-lucide="trash-2"></i></button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<style>
    .btn-icon { background: transparent; border: 1px solid var(--glass-border); color: var(--text-secondary); cursor: pointer; padding: 8px; border-radius: 8px; transition: 0.2s; }
    .btn-icon:hover { background: rgba(255,255,255,0.05); color: var(--accent-blue); border-color: var(--accent-blue); }
</style>

<script>
    lucide.createIcons();
</script>

<?php include 'src/includes/footer.php'; ?>
