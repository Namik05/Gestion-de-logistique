<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

require_once 'src/config/db.php';

// Fetch National Deliveries only
$livraisonsNational = [];

if ($pdo) {
    $stmt = $pdo->query("
        SELECT 
            l.id_livraison, 
            l.date_livraison, 
            l.destination, 
            l.statut_livraison, 
            c.id_commande,
            e.nom_entreprise 
        FROM livraisons l
        JOIN commandes c ON l.id_commande = c.id_commande
        LEFT JOIN entreprises e ON c.id_entreprise = e.id_entreprise
        WHERE c.portee = 'NATIONAL'
        ORDER BY l.date_livraison DESC
    ");
    
    $livraisonsNational = $stmt->fetchAll();
}
?>

<?php include 'src/includes/header.php'; ?>
<?php include 'src/includes/sidebar.php'; ?>

<style>
    nav#navbar { display: none; }
</style>

<main class="admin-content">
    <header class="page-header">
        <div>
            <h1>Gestion des Livraisons</h1>
            <p>Suivez et gérez vos expéditions nationales.</p>
        </div>
        <div class="header-actions">
            <!-- Placeholder for future functionality, or link to create order -->
            <a href="commande.php" class="btn btn-primary">
                <i data-lucide="plus"></i> Nouvelle Livraison
            </a>
        </div>
    </header>


    <div class="content-card glass">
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
        padding: 12px 24px;
        cursor: pointer;
        font-size: 0.9rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
        transition: 0.3s;
    }
    .tab-btn:hover { color: var(--text-primary); }
    .tab-btn.active { color: var(--accent-blue); }
    .tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, transparent, var(--accent-blue), transparent);
        box-shadow: 0 0 15px rgba(157, 113, 83, 0.4);
    }

    /* Table Styles */
    .content-card { padding: 0; overflow: hidden; }
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table th { 
        text-align: left; 
        padding: 20px; 
        color: var(--text-secondary); 
        font-weight: 700; 
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 1px solid var(--glass-border); 
        background: rgba(157, 113, 83, 0.05);
    }
    .data-table td { padding: 18px 20px; border-bottom: 1px solid rgba(197, 160, 89, 0.05); color: var(--text-primary); }
    .data-table tr:last-child td { border-bottom: none; }
    .data-table tr:hover td { background: rgba(157, 113, 83, 0.02); }
    
    .client-name { font-weight: 600; }
    .empty-state { text-align: center; padding: 40px; color: var(--text-secondary); font-style: italic; }

    /* Status Badges */
    .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; display: inline-block; }
    .status-badge.en_transit, .status-badge.en_cours { background: rgba(157, 113, 83, 0.15); color: #9d7153; border: 1px solid rgba(157, 113, 83, 0.2); }
    .status-badge.livre { background: rgba(139, 157, 119, 0.15); color: #8b9d77; border: 1px solid rgba(139, 157, 119, 0.2); }
    .status-badge.retard { background: rgba(163, 91, 79, 0.15); color: #a35b4f; border: 1px solid rgba(163, 91, 79, 0.2); }
    .status-badge.expedie, .status-badge.planifie { background: rgba(212, 175, 55, 0.15); color: #d4af37; border: 1px solid rgba(212, 175, 55, 0.2); }

    /* Actions */
    .actions { display: flex; gap: 10px; }
    .btn-icon { 
        background: rgba(197, 160, 89, 0.05); 
        border: 1px solid rgba(197, 160, 89, 0.1); 
        color: var(--text-secondary); 
        padding: 8px; 
        border-radius: 8px; 
        cursor: pointer; 
        transition: 0.2s; 
    }
    .btn-icon:hover { 
        background: rgba(157, 113, 83, 0.1); 
        color: var(--accent-blue); 
        border-color: var(--accent-blue);
        transform: translateY(-1px);
    }
    .btn-icon i { width: 18px; height: 18px; }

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
