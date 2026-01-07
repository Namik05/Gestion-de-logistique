<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

require_once 'src/config/db.php';

// Fetch Deliveries
$livraisonsNational = [];
$livraisonsInternational = [];

if ($pdo) {
    $stmt = $pdo->query("
        SELECT 
            l.id_livraison, 
            l.date_livraison, 
            l.destination, 
            l.statut_livraison, 
            c.portee, 
            e.nom_entreprise 
        FROM livraisons l
        JOIN commandes c ON l.id_commande = c.id_commande
        LEFT JOIN entreprises e ON c.id_entreprise = e.id_entreprise
        ORDER BY l.date_livraison DESC
    ");
    
    $allLivraisons = $stmt->fetchAll();
    
    foreach ($allLivraisons as $liv) {
        if ($liv['portee'] === 'NATIONAL') {
            $livraisonsNational[] = $liv;
        } else {
            $livraisonsInternational[] = $liv;
        }
    }
}

include 'src/includes/header.php';
include 'src/includes/sidebar.php';
?>

<style>
    nav#navbar { display: none; }
</style>

<main class="admin-content">
    <header class="page-header">
        <div>
            <h1>Gestion des Livraisons</h1>
            <p>Suivez et gérez vos expéditions nationales et internationales.</p>
        </div>
        <div class="header-actions">
            <!-- Placeholder for future functionality, or link to create order -->
            <a href="commande.php" class="btn btn-primary">
                <i data-lucide="plus"></i> Nouvelle Livraison
            </a>
        </div>
    </header>

    <div class="tabs">
        <button class="tab-btn active" onclick="openTab(event, 'national')">National</button>
        <button class="tab-btn" onclick="openTab(event, 'international')">International</button>
    </div>

    <!-- National Tab -->
    <div id="national" class="tab-content glass" style="display: block;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>Destination</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($livraisonsNational)): ?>
                    <tr><td colspan="6" class="empty-state">Aucune livraison nationale en cours.</td></tr>
                <?php else: ?>
                    <?php foreach ($livraisonsNational as $liv): ?>
                        <tr>
                            <td>#LIV-<?php echo str_pad($liv['id_livraison'], 4, '0', STR_PAD_LEFT); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($liv['date_livraison'])); ?></td>
                            <td class="client-name"><?php echo htmlspecialchars($liv['nom_entreprise'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($liv['destination']); ?></td>
                            <td>
                                <span class="status-badge <?php echo strtolower($liv['statut_livraison']); ?>">
                                    <?php echo $liv['statut_livraison']; ?>
                                </span>
                            </td>
                            <td class="actions">
                                <button class="btn-icon" title="Voir"><i data-lucide="eye"></i></button>
                                <button class="btn-icon" title="Modifier"><i data-lucide="edit-2"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- International Tab -->
    <div id="international" class="tab-content glass" style="display: none;">
         <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>Destination</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
             <tbody>
                <?php if (empty($livraisonsInternational)): ?>
                    <tr><td colspan="6" class="empty-state">Aucune livraison internationale en cours.</td></tr>
                <?php else: ?>
                    <?php foreach ($livraisonsInternational as $liv): ?>
                        <tr>
                            <td>#INT-<?php echo str_pad($liv['id_livraison'], 4, '0', STR_PAD_LEFT); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($liv['date_livraison'])); ?></td>
                            <td class="client-name"><?php echo htmlspecialchars($liv['nom_entreprise'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($liv['destination']); ?></td>
                            <td>
                                <span class="status-badge <?php echo strtolower($liv['statut_livraison']); ?>">
                                    <?php echo $liv['statut_livraison']; ?>
                                </span>
                            </td>
                            <td class="actions">
                                <button class="btn-icon" title="Voir"><i data-lucide="eye"></i></button>
                                <button class="btn-icon" title="Modifier"><i data-lucide="edit-2"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }
    .page-header h1 { font-size: 2rem; font-weight: 700; margin-bottom: 5px; }
    .page-header p { color: var(--text-secondary); }

    /* Tabs */
    .tabs { margin-bottom: 20px; display: flex; gap: 10px; border-bottom: 1px solid var(--glass-border); padding-bottom: 1px; }
    .tab-btn {
        background: none;
        border: none;
        color: var(--text-secondary);
        padding: 10px 20px;
        cursor: pointer;
        font-size: 1rem;
        font-weight: 500;
        position: relative;
        transition: 0.3s;
    }
    .tab-btn:hover { color: var(--text-primary); }
    .tab-btn.active { color: var(--accent-blue); }
    .tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 100%;
        height: 2px;
        background: var(--accent-blue);
        box-shadow: 0 0 10px var(--accent-blue);
    }

    /* Table Styles */
    .tab-content { padding: 25px; border-radius: 16px; animation: fadeIn 0.3s ease; }
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table th { text-align: left; padding: 15px; color: var(--text-secondary); font-weight: 600; border-bottom: 1px solid var(--glass-border); }
    .data-table td { padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.03); color: var(--text-primary); }
    .data-table tr:last-child td { border-bottom: none; }
    .data-table tr:hover td { background: rgba(255,255,255,0.02); }
    
    .client-name { font-weight: 600; }
    .empty-state { text-align: center; padding: 40px; color: var(--text-secondary); font-style: italic; }

    /* Status Badges */
    .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; display: inline-block; }
    .status-badge.en_transit, .status-badge.en_cours { background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.2); }
    .status-badge.livre { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.2); }
    .status-badge.retard { background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2); }
    .status-badge.expedie { background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.2); }

    /* Actions */
    .actions { display: flex; gap: 8px; }
    .btn-icon { background: rgba(255,255,255,0.05); border: none; color: var(--text-secondary); padding: 6px; border-radius: 6px; cursor: pointer; transition: 0.2s; }
    .btn-icon:hover { background: var(--accent-blue); color: white; }
    .btn-icon i { width: 16px; height: 16px; }

    @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
</style>

<script>
    function openTab(evt, tabName) {
        var i, tabcontent, tablinks;
        
        // Hide all tab content
        tabcontent = document.getElementsByClassName("tab-content");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
        }
        
        // Remove active class from all buttons
        tablinks = document.getElementsByClassName("tab-btn");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].classList.remove("active");
        }
        
        // Show the current tab and add active class
        document.getElementById(tabName).style.display = "block";
        evt.currentTarget.classList.add("active");
    }
    
    // Refresh icons
    lucide.createIcons();
</script>

<?php include 'src/includes/footer.php'; ?>
