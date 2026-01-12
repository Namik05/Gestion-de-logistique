<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
require_once 'src/config/db.php';

$message = '';
$messageType = '';

// Fetch Data for Dropdowns
$entreprises = [];
$fournisseurs = [];
if ($pdo) {
    $entreprises = $pdo->query("SELECT id_entreprise, nom_entreprise FROM entreprises")->fetchAll();
    $fournisseurs = $pdo->query("SELECT id_fournisseur, nom_fournisseur FROM fournisseurs")->fetchAll();
}

// Handle Delivery Export
if (isset($_GET['export_livraisons']) && $_GET['export_livraisons'] === 'true') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="Livraisons_LogiTrack_' . date('Y-m-d') . '.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID Livraison', 'Date', 'Destination', 'Statut', 'ID Commande', 'Portee']);
    
    $data = $pdo->query("SELECT l.*, c.portee FROM livraisons l JOIN commandes c ON l.id_commande = c.id_commande ORDER BY l.date_livraison DESC")->fetchAll();
    foreach ($data as $row) {
        fputcsv($output, [
            $row['id_livraison'],
            $row['date_livraison'],
            $row['destination'],
            $row['statut_livraison'],
            $row['id_commande'],
            $row['portee']
        ]);
    }
    fclose($output);
    exit;
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_reception'])) {
    try {
        $pdo->beginTransaction();

        $portee = $_POST['portee'];
        $id_entreprise = !empty($_POST['id_entreprise']) ? $_POST['id_entreprise'] : null;
        $id_fournisseur = !empty($_POST['id_fournisseur']) ? $_POST['id_fournisseur'] : null;
        $date = $_POST['date_reception'] ?? date('Y-m-d');

        // File Upload Setup
        $uploadDir = 'uploads/receptions/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        
        $fichier_joint = null;
        if (!empty($_FILES['fichier_joint']['name'])) {
            $fileName = time() . '_' . basename($_FILES['fichier_joint']['name']);
            $targetPath = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['fichier_joint']['tmp_name'], $targetPath)) {
                $fichier_joint = $fileName;
            }
        }

        $ordre_virement = null;
        $file_titre = null;
        $file_facture_intl = null;
        
        if ($portee === 'INTERNATIONAL') {
            // Ordre de virement
            if (!empty($_FILES['ordre_virement']['name'])) {
                $fileName = 'OV_' . time() . '_' . basename($_FILES['ordre_virement']['name']);
                if (move_uploaded_file($_FILES['ordre_virement']['tmp_name'], $uploadDir . $fileName)) {
                    $ordre_virement = $fileName;
                }
            }
            // Titre d'importation
            if (!empty($_FILES['file_titre']['name'])) {
                $fileName = 'TITRE_' . time() . '_' . basename($_FILES['file_titre']['name']);
                if (move_uploaded_file($_FILES['file_titre']['tmp_name'], $uploadDir . $fileName)) {
                    $file_titre = $fileName;
                }
            }
            // Facture Internationale
            if (!empty($_FILES['file_facture_intl']['name'])) {
                $fileName = 'FAC_INTL_' . time() . '_' . basename($_FILES['file_facture_intl']['name']);
                if (move_uploaded_file($_FILES['file_facture_intl']['tmp_name'], $uploadDir . $fileName)) {
                    $file_facture_intl = $fileName;
                }
            }
        }

        // 1. Create Commande
        $stmtCmd = $pdo->prepare("INSERT INTO commandes (type_commande, portee, date_commande, statut_commande, id_entreprise, id_fournisseur) VALUES ('RECEPTION', ?, ?, 'EN_ATTENTE', ?, ?)");
        $stmtCmd->execute([$portee, $date, $id_entreprise, $id_fournisseur]);
        $id_commande = $pdo->lastInsertId();

        // 2. Create Reception
        $incoterm = ($portee === 'INTERNATIONAL') ? ($_POST['incoterm'] ?? null) : null;
        $titre = ($portee === 'INTERNATIONAL') ? ($_POST['titre_importation'] ?? null) : null;
        
        $stmtRec = $pdo->prepare("INSERT INTO receptions (id_commande, date_reception, statut_reception, incoterm, titre_importation, fichier_joint, file_titre, file_facture_intl) VALUES (?, ?, 'PLANIFIE', ?, ?, ?, ?, ?)");
        $stmtRec->execute([$id_commande, $date, $incoterm, $titre, $fichier_joint, $file_titre, $file_facture_intl]);

        // 3. Create Facture
        $file_facture = null;
        if (!empty($_FILES['file_facture']['name'])) {
            $fileName = 'FAC_' . time() . '_' . basename($_FILES['file_facture']['name']);
            if (move_uploaded_file($_FILES['file_facture']['tmp_name'], $uploadDir . $fileName)) {
                $file_facture = $fileName;
            }
        }

        if (!empty($_POST['num_facture'])) {
            $stmtFact = $pdo->prepare("INSERT INTO factures (numero_facture, date_facture, montant, avance, reste, ordre_virement, file_facture, id_commande) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmtFact->execute([
                $_POST['num_facture'], 
                $_POST['date_facture'], 
                $_POST['montant_facture'], 
                $_POST['avance_facture'] ?? 0, 
                $_POST['reste_facture'] ?? 0,
                $ordre_virement,
                $file_facture,
                $id_commande
            ]);
        }

        // 4. Create Bon de Commande (BC)
        $file_bc = null;
        if (!empty($_FILES['file_bc']['name'])) {
            $fileName = 'BC_' . time() . '_' . basename($_FILES['file_bc']['name']);
            if (move_uploaded_file($_FILES['file_bc']['tmp_name'], $uploadDir . $fileName)) {
                $file_bc = $fileName;
            }
        }
        if (!empty($_POST['num_bc'])) {
            $stmtBC = $pdo->prepare("INSERT INTO bons_commande (numero_bc, date_bc, id_commande, file_bc) VALUES (?, ?, ?, ?)");
            $stmtBC->execute([$_POST['num_bc'], $_POST['date_bc'], $id_commande, $file_bc]);
        }

        // 5. Create Bon de Livraison (BL)
        $file_bl = null;
        if (!empty($_FILES['file_bl']['name'])) {
            $fileName = 'BL_' . time() . '_' . basename($_FILES['file_bl']['name']);
            if (move_uploaded_file($_FILES['file_bl']['tmp_name'], $uploadDir . $fileName)) {
                $file_bl = $fileName;
            }
        }
        if (!empty($_POST['num_bl'])) {
            $stmtBL = $pdo->prepare("INSERT INTO bons_livraison (numero_bl, date_bl, id_commande, file_bl) VALUES (?, ?, ?, ?)");
            $stmtBL->execute([$_POST['num_bl'], $_POST['date_bl'], $id_commande, $file_bl]);
        }

        $pdo->commit();
        header('Location: reception.php?msg=success');
        exit;

    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $message = "Erreur lors de l'enregistrement : " . $e->getMessage();
        $messageType = "error";
    }
}

include 'src/includes/header.php';
?>

<style>
    nav#navbar { display: none; }
    .form-container { max-width: 900px; margin: 0 auto; padding: 40px; }
    .form-section { margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid var(--glass-border); }
    .form-section-title { font-size: 1.1rem; font-weight: 700; margin-bottom: 20px; color: var(--accent-blue); display: flex; align-items: center; gap: 10px; }
    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 500; color: var(--text-secondary); }
    .form-control { width: 100%; padding: 12px 16px; background: rgba(157, 113, 83, 0.03); border: 1px solid var(--glass-border); border-radius: 10px; color: var(--text-primary); font-family: inherit; transition: 0.3s; }
    .type-switcher { display: flex; gap: 10px; margin-bottom: 30px; background: var(--card-bg); padding: 5px; border-radius: 12px; border: 1px solid var(--glass-border); }
    .type-btn { flex: 1; padding: 12px; border-radius: 10px; border: none; background: transparent; color: var(--text-secondary); cursor: pointer; transition: 0.3s; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.5px; }
    .type-btn.active { background: var(--accent-blue); color: var(--bg-color); box-shadow: 0 4px 12px rgba(157, 113, 83, 0.2); }

    /* Financial Fields Professional Style */
    .finance-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        background: rgba(157, 113, 83, 0.02);
        padding: 25px;
        border-radius: 16px;
        border: 1px solid var(--glass-border);
        margin-top: 15px;
    }
    .input-with-icon {
        position: relative;
        display: flex;
        align-items: center;
    }
    .input-with-icon i {
        position: absolute;
        left: 15px;
        color: var(--text-secondary);
        width: 18px;
        height: 18px;
    }
    .input-with-icon .form-control {
        padding-left: 45px;
    }
    .reste-display {
        background: rgba(197, 160, 89, 0.08) !important;
        border-color: rgba(197, 160, 89, 0.2) !important;
        color: var(--accent-blue) !important;
        font-weight: 800 !important;
        font-size: 1.1rem !important;
    }
    .reste-display.settled {
        background: rgba(16, 185, 129, 0.1) !important;
        border-color: rgba(16, 185, 129, 0.3) !important;
        color: var(--accent-green) !important;
    }
</style>

<?php include 'src/includes/sidebar.php'; ?>

<main class="admin-content">
    <div class="form-container">
        <header style="margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h1 style="font-size: 2rem;">Nouvelle Réception</h1>
                <p style="color: var(--text-secondary);">Enregistrez les détails complets de la réception de marchandises.</p>
            </div>
            <a href="ajouter_reception.php?export_livraisons=true" class="btn btn-outline" style="background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2); color: var(--accent-green);">
                <i data-lucide="download"></i> Télécharger Livraisons
            </a>
        </header>

        <?php if ($message): ?>
            <div class="alert alert-error" style="background: rgba(239, 68, 68, 0.1); color: var(--accent-red); padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                <i data-lucide="alert-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="ajouter_reception.php" method="POST" enctype="multipart/form-data" class="glass" style="padding: 40px; border-radius: 24px;">
            <!-- Portée Selector -->
            <div class="type-switcher">
                <button type="button" class="type-btn active" id="btn-nat" onclick="setPortee('NATIONAL')">Réception Nationale</button>
                <button type="button" class="type-btn" id="btn-intl" onclick="setPortee('INTERNATIONAL')">Réception Internationale</button>
            </div>
            <input type="hidden" name="portee" id="portee_input" value="NATIONAL">

            <!-- Section 1: Acteurs -->
            <div class="form-section">
                <div class="form-section-title"><i data-lucide="users"></i> Acteurs de la Commande</div>
                <div class="grid-2">
                    <div class="form-group">
                        <label>dépôt/Hub</label>
                        <select name="id_entreprise" class="form-control" required>
                            <option value="">Sélectionner une entreprise</option>
                            <?php foreach ($entreprises as $ent): ?>
                                <option value="<?php echo $ent['id_entreprise']; ?>"><?php echo htmlspecialchars($ent['nom_entreprise']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Fournisseur</label>
                        <select name="id_fournisseur" class="form-control" required>
                            <option value="">Sélectionner un fournisseur</option>
                            <?php foreach ($fournisseurs as $four): ?>
                                <option value="<?php echo $four['id_fournisseur']; ?>"><?php echo htmlspecialchars($four['nom_fournisseur']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label>Date de Réception Prévue</label>
                        <input type="date" name="date_reception" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Importation des Fichiers (Commandes)</label>
                        <input type="file" name="fichier_joint" class="form-control" style="padding: 8px;">
                    </div>
                </div>
            </div>

            <!-- Section 2: Documents Fournisseur -->
            <div class="form-section">
                <div class="form-section-title"><i data-lucide="file-text"></i> Données du Fournisseur (Documents)</div>
                
                <h4 style="margin-bottom: 15px; font-size: 0.9rem; color: var(--text-secondary);">1. Facture</h4>
                <div class="grid-2">
                    <div class="form-group">
                        <label>Numéro de Facture</label>
                        <div class="input-with-icon">
                            <i data-lucide="hash"></i>
                            <input type="text" name="num_facture" class="form-control" placeholder="FAC-202X-...">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Date Facture</label>
                        <div class="input-with-icon">
                            <i data-lucide="calendar"></i>
                            <input type="date" name="date_facture" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="finance-grid">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Montant Total (DH)</label>
                        <div class="input-with-icon">
                            <i data-lucide="banknote"></i>
                            <input type="number" step="0.01" name="montant_facture" id="montant_facture" class="form-control" placeholder="0.00" oninput="calculateReste()">
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Avance Effectuée (DH)</label>
                        <div class="input-with-icon">
                            <i data-lucide="credit-card"></i>
                            <input type="number" step="0.01" name="avance_facture" id="avance_facture" class="form-control" placeholder="0.00" oninput="calculateReste()">
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Reste à Payer (DH)</label>
                        <div class="input-with-icon">
                            <i data-lucide="calculator"></i>
                            <input type="number" step="0.01" name="reste_facture" id="reste_facture" class="form-control reste-display" placeholder="0.00" readonly>
                        </div>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 20px;">
                    <label>Importation de la Facture</label>
                    <div class="input-with-icon">
                        <i data-lucide="file-text"></i>
                        <input type="file" name="file_facture" class="form-control" style="padding: 8px 8px 8px 45px;">
                    </div>
                </div>

                <div class="grid-2" style="margin-top: 10px;">
                    <div>
                        <h4 style="margin-bottom: 15px; font-size: 0.9rem; color: var(--text-secondary);">2. Bon de Commande</h4>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div class="form-group">
                                <label>N° BC</label>
                                <input type="text" name="num_bc" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Date BC</label>
                                <input type="date" name="date_bc" class="form-control">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Importation BC</label>
                            <input type="file" name="file_bc" class="form-control" style="padding: 8px;">
                        </div>
                    </div>
                    <div>
                        <h4 style="margin-bottom: 15px; font-size: 0.9rem; color: var(--text-secondary);">3. Bon de Livraison</h4>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div class="form-group">
                                <label>N° BL</label>
                                <input type="text" name="num_bl" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Date BL</label>
                                <input type="date" name="date_bl" class="form-control">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Importation BL</label>
                            <input type="file" name="file_bl" class="form-control" style="padding: 8px;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 3: International (Hidden by default) -->
            <div id="intl-section" class="form-section" style="display: none;">
                <div class="form-section-title"><i data-lucide="globe"></i> Données Importation (International)</div>
                <div class="grid-2">
                    <div class="form-group">
                        <label>Incoterm</label>
                        <select name="incoterm" class="form-control">
                            <option value="">Sélectionner</option>
                            <option value="EXW">EXW - Ex Works</option>
                            <option value="FOB">FOB - Free On Board</option>
                            <option value="CIF">CIF - Cost, Insurance, Freight</option>
                            <option value="DDP">DDP - Delivered Duty Paid</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Titre d'importation</label>
                        <input type="text" name="titre_importation" class="form-control" placeholder="N° Titre d'importation">
                    </div>
                </div>
                
                <div class="grid-2" style="margin-top: 15px;">
                    <div class="form-group">
                        <label>Importation Ordre de Virement</label>
                        <input type="file" name="ordre_virement" class="form-control" style="padding: 8px;">
                    </div>
                    <div class="form-group">
                        <label>Importation de Titre</label>
                        <input type="file" name="file_titre" class="form-control" style="padding: 8px;">
                    </div>
                </div>

                <div class="form-group" style="margin-top: 15px;">
                    <label>Importation de Factures Internationales</label>
                    <input type="file" name="file_facture_intl" class="form-control" style="padding: 8px;">
                </div>
            </div>

            <div style="margin-top: 40px; display: flex; gap: 15px;">
                <button type="submit" name="submit_reception" class="btn btn-primary" style="flex: 2; height: 55px; font-size: 1rem;">
                    Enregistrer la Réception
                </button>
                <a href="reception.php" class="btn btn-outline" style="flex: 1; height: 55px;">Annuler</a>
            </div>
        </form>
    </div>
</main>

<script>
    function setPortee(val) {
        document.getElementById('portee_input').value = val;
        
        // UI Tabs
        document.getElementById('btn-nat').classList.toggle('active', val === 'NATIONAL');
        document.getElementById('btn-intl').classList.toggle('active', val === 'INTERNATIONAL');
        
        // Toggle Intl Section
        document.getElementById('intl-section').style.display = (val === 'INTERNATIONAL') ? 'block' : 'none';
    }

    function calculateReste() {
        const montant = parseFloat(document.getElementById('montant_facture').value) || 0;
        const avance = parseFloat(document.getElementById('avance_facture').value) || 0;
        const resteField = document.getElementById('reste_facture');
        const reste = montant - avance;
        
        resteField.value = reste.toFixed(2);

        // Visual feedback based on balance
        if (reste <= 0 && montant > 0) {
            resteField.classList.add('settled');
        } else {
            resteField.classList.remove('settled');
        }
    }

    lucide.createIcons();
</script>

<?php include 'src/includes/footer.php'; ?>
