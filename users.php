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
    
    .data-table { width: 100%; border-collapse: collapse; text-align: left; }
    .data-table th { 
        padding: 20px; 
        color: var(--text-secondary); 
        font-weight: 700; 
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 1px solid var(--glass-border); 
        background: rgba(30, 25, 22, 0.2);
    }
    .data-table td { padding: 18px 20px; border-bottom: 1px solid rgba(157, 113, 83, 0.05); color: var(--text-primary); }
    
    .role-badge { 
        padding: 5px 12px; 
        border-radius: 20px; 
        font-size: 0.75rem; 
        font-weight: 700; 
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .role-admin { background: rgba(157, 113, 83, 0.1); color: var(--accent-blue); border: 1px solid rgba(157, 113, 83, 0.2); }
    .role-employe { background: rgba(139, 157, 119, 0.1); color: var(--accent-green); border: 1px solid rgba(139, 157, 119, 0.2); }

    .btn-icon { 
        background: rgba(157, 113, 83, 0.05); 
        border: 1px solid rgba(157, 113, 83, 0.1); 
        color: var(--text-secondary); 
        cursor: pointer; 
        padding: 8px; 
        border-radius: 8px; 
        transition: 0.2s; 
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-icon:hover { 
        background: rgba(157, 113, 83, 0.1); 
        color: var(--accent-blue); 
        border-color: var(--accent-blue); 
        transform: translateY(-1px);
    }
    .btn-icon i { width: 18px; height: 18px; }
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

        <div class="glass animate-fade-in" style="padding: 0; overflow: hidden;">
            <table class="data-table">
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
                                <div class="avatar" style="width: 38px; height: 38px; background: rgba(157,113,83,0.1); border: 1px solid rgba(157,113,83,0.2); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.9rem; color: var(--accent-blue);">
                                    <?php echo strtoupper(substr($u['nom'], 0, 1)); ?>
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: var(--text-primary);"><?php echo htmlspecialchars($u['prenom'] . ' ' . $u['nom']); ?></div>
                                    <div style="font-size: 0.7rem; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.5px;">ID: #<?php echo $u['id_user']; ?></div>
                                </div>
                            </div>
                        </td>
                        <td style="color: var(--text-secondary);"><?php echo htmlspecialchars($u['email']); ?></td>
                        <td>
                            <span class="role-badge <?php echo $u['nom_role'] == 'ADMIN' ? 'role-admin' : 'role-employe'; ?>">
                                <?php echo $u['nom_role']; ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($u['date_creation'])); ?></td>
                        <td>
                            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                                <button class="btn-icon" title="Modifier"><i data-lucide="edit-2"></i></button>
                                <button class="btn-icon" style="color: var(--accent-red); border-color: rgba(163,91,79,0.2);" title="Supprimer"><i data-lucide="trash-2"></i></button>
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
