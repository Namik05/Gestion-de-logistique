<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

require_once 'src/config/db.php';

$message = '';
$messageType = '';

$type = $_GET['type'] ?? 'LIVRAISON';
if (!in_array($type, ['LIVRAISON', 'RECEPTION'])) $type = 'LIVRAISON';

// Fetch Data for Dropdowns
$entreprises = [];
$fournisseurs = [];
if ($pdo) {
    $entreprises = $pdo->query("SELECT id_entreprise, nom_entreprise FROM entreprises")->fetchAll();
    $fournisseurs = $pdo->query("SELECT id_fournisseur, nom_fournisseur FROM fournisseurs")->fetchAll();
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_commande'])) {
    try {
        $pdo->beginTransaction();

        $type = $_POST['type_commande'] ?? 'LIVRAISON';
        $portee = $_POST['portee'] ?? 'NATIONAL';
        $date = $_POST['date_commande'] ?? date('Y-m-d');
        $id_entreprise = !empty($_POST['id_entreprise']) ? $_POST['id_entreprise'] : null;
        $id_fournisseur = !empty($_POST['id_fournisseur']) ? $_POST['id_fournisseur'] : null;

        // 1. Create Commande
        $stmtCmd = $pdo->prepare("INSERT INTO commandes (type_commande, portee, date_commande, statut_commande, id_entreprise, id_fournisseur) VALUES (?, ?, ?, 'EN_COURS', ?, ?)");
        $stmtCmd->execute([$type, $portee, $date, $id_entreprise, $id_fournisseur]);
        $id_commande = $pdo->lastInsertId();

        // File Upload Setup
        $uploadDir = 'uploads/commandes/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        // 2. Create Livraison or Reception
        if ($type === 'LIVRAISON') {
            $destination = $_POST['destination'] ?? 'Non spécifié';
            $stmtLiv = $pdo->prepare("INSERT INTO livraisons (id_commande, date_livraison, destination, statut_livraison) VALUES (?, ?, ?, 'PLANIFIE')");
            $stmtLiv->execute([$id_commande, $date, $destination]);
            $id_specific = $pdo->lastInsertId();
        } else {
            $incoterm = ($portee === 'INTERNATIONAL') ? ($_POST['incoterm'] ?? null) : null;
            $titre = ($portee === 'INTERNATIONAL') ? ($_POST['titre_importation'] ?? null) : null;
            $stmtRec = $pdo->prepare("INSERT INTO receptions (id_commande, date_reception, statut_reception, incoterm, titre_importation) VALUES (?, ?, 'PLANIFIE', ?, ?)");
            $stmtRec->execute([$id_commande, $date, $incoterm, $titre]);
        }

        // 3. Handle Facture
        $file_facture = null;
        if (!empty($_FILES['file_facture']['name'])) {
            $fileName = 'FAC_' . time() . '_' . basename($_FILES['file_facture']['name']);
            if (move_uploaded_file($_FILES['file_facture']['tmp_name'], $uploadDir . $fileName)) {
                $file_facture = $fileName;
            }
        }

        if (!empty($_POST['num_facture'])) {
            $ordre_virement = null;
            if ($portee === 'INTERNATIONAL' && !empty($_FILES['ordre_virement']['name'])) {
                $fileName = 'OV_' . time() . '_' . basename($_FILES['ordre_virement']['name']);
                if (move_uploaded_file($_FILES['ordre_virement']['tmp_name'], $uploadDir . $fileName)) {
                    $ordre_virement = $fileName;
                }
            }

            $stmtFact = $pdo->prepare("INSERT INTO factures (numero_facture, date_facture, montant, avance, reste, ordre_virement, file_facture, id_commande) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmtFact->execute([
                $_POST['num_facture'], 
                $_POST['date_facture'] ?: $date, 
                $_POST['montant_facture'] ?: 0,
                $_POST['avance_facture'] ?? 0,
                ($_POST['montant_facture'] ?? 0) - ($_POST['avance_facture'] ?? 0),
                $ordre_virement,
                $file_facture,
                $id_commande
            ]);
        }

        // 4. Handle Bon de Livraison (BL)
        $file_bl = null;
        if (!empty($_FILES['file_bl']['name'])) {
            $fileName = 'BL_' . time() . '_' . basename($_FILES['file_bl']['name']);
            if (move_uploaded_file($_FILES['file_bl']['tmp_name'], $uploadDir . $fileName)) {
                $file_bl = $fileName;
            }
        }
        if (!empty($_POST['num_bl'])) {
            $stmtBL = $pdo->prepare("INSERT INTO bons_livraison (numero_bl, date_bl, file_bl, id_commande) VALUES (?, ?, ?, ?)");
            $stmtBL->execute([$_POST['num_bl'], $_POST['date_bl'] ?: $date, $file_bl, $id_commande]);
        }

        // 5. Handle Bon de Commande (BC)
        $file_bc = null;
        if (!empty($_FILES['file_bc']['name'])) {
            $fileName = 'BC_' . time() . '_' . basename($_FILES['file_bc']['name']);
            if (move_uploaded_file($_FILES['file_bc']['tmp_name'], $uploadDir . $fileName)) {
                $file_bc = $fileName;
            }
        }
        if (!empty($_POST['num_bc'])) {
            $stmtBC = $pdo->prepare("INSERT INTO bons_commande (numero_bc, date_bc, file_bc, id_commande) VALUES (?, ?, ?, ?)");
            $stmtBC->execute([$_POST['num_bc'], $_POST['date_bc'] ?: $date, $file_bc, $id_commande]);
        }

        // 6. Handle Documentation de Transport
        $file_transport = null;
        if (!empty($_FILES['file_facture_transport']['name'])) {
            $fileName = 'TRP_' . time() . '_' . basename($_FILES['file_facture_transport']['name']);
            if (move_uploaded_file($_FILES['file_facture_transport']['tmp_name'], $uploadDir . $fileName)) {
                $file_transport = $fileName;
            }
        }
        if (!empty($_POST['nom_transporteur'])) {
            $stmtTrp = $pdo->prepare("INSERT INTO documentation_transport (nom_transporteur, matricule, montant_transport, avance_transport, reste_transport, file_facture_transport, ref_transport, id_commande) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmtTrp->execute([
                $_POST['nom_transporteur'],
                $_POST['matricule_transporteur'],
                $_POST['montant_transport'] ?: 0,
                $_POST['avance_transport'] ?: 0,
                ($_POST['montant_transport'] ?: 0) - ($_POST['avance_transport'] ?: 0),
                $file_transport,
                $_POST['ref_transport'],
                $id_commande
            ]);
        }

        $pdo->commit();
        $redirect = ($type === 'LIVRAISON') ? 'livraisons.php?msg=success' : 'reception.php?msg=success';
        header("Location: $redirect");
        exit;

    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $message = "Erreur : " . $e->getMessage();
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
    .form-control:focus { border-color: var(--accent-blue); background: rgba(157, 113, 83, 0.08); outline: none; }
    
    .type-switcher { display: flex; gap: 10px; margin-bottom: 30px; background: var(--card-bg); padding: 5px; border-radius: 12px; border: 1px solid var(--glass-border); }
    .type-btn { flex: 1; padding: 12px; border-radius: 10px; border: none; background: transparent; color: var(--text-secondary); cursor: pointer; transition: 0.3s; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.5px; }
    .type-btn.active { background: var(--accent-blue); color: var(--bg-color); box-shadow: 0 4px 12px rgba(157, 113, 83, 0.2); }

    .input-with-icon { position: relative; display: flex; align-items: center; }
    .input-with-icon i { position: absolute; left: 15px; color: var(--text-secondary); width: 18px; height: 18px; }
    .input-with-icon .form-control { padding-left: 45px; }

    .finance-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        background: rgba(197, 160, 89, 0.04);
        padding: 25px;
        border-radius: 16px;
        border: 1px solid var(--glass-border);
        margin-top: 15px;
    }

    .reste-display { background: rgba(197, 160, 89, 0.08) !important; color: var(--accent-blue) !important; font-weight: 700 !important; }
</style>

<?php include 'src/includes/sidebar.php'; ?>

<main class="admin-content">
    <div class="form-container">
        <header style="margin-bottom: 40px;">
            <h1 style="font-size: 2.2rem; font-weight: 800;">
                <?php echo ($type === 'LIVRAISON') ? 'Nouvelle Livraison' : 'Nouvelle Réception'; ?>
            </h1>
            <p style="color: var(--text-secondary);">Enregistrez une <?php echo strtolower($type); ?> avec documentation complète.</p>
        </header>

        <?php if ($message): ?>
            <div class="alert alert-error" style="background: rgba(239, 68, 68, 0.1); color: var(--accent-red); padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                <i data-lucide="alert-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="commande.php" method="POST" enctype="multipart/form-data" class="glass" style="padding: 40px; border-radius: 24px;">
            <!-- Hidden Type -->
            <input type="hidden" name="type_commande" id="type_commande" value="<?php echo $type; ?>">

            <input type="hidden" name="portee" id="portee_input" value="NATIONAL">

            <!-- Section 1: Acteurs -->
            <div class="form-section">
                <div class="form-section-title"><i data-lucide="users"></i> Acteurs et Logistique</div>
                <div class="grid-2">
                    <div id="client_container" class="form-group">
                        <label>Client / Destination</label>
                        <select name="id_entreprise" class="form-control">
                            <option value="">Sélectionner une entreprise</option>
                            <?php foreach ($entreprises as $ent): ?>
                                <option value="<?php echo $ent['id_entreprise']; ?>"><?php echo htmlspecialchars($ent['nom_entreprise']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div id="fournisseur_container" class="form-group" style="display: none;">
                        <label>Fournisseur</label>
                        <select name="id_fournisseur" class="form-control">
                            <option value="">Sélectionner un fournisseur</option>
                            <?php foreach ($fournisseurs as $four): ?>
                                <option value="<?php echo $four['id_fournisseur']; ?>"><?php echo htmlspecialchars($four['nom_fournisseur']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date de l'opération</label>
                        <input type="date" name="date_commande" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
                <div id="destination_container" class="form-group">
                    <label>Adresse de Destination finale</label>
                    <input type="text" name="destination" class="form-control" placeholder="Ex: Port de Casablanca, Hub Zenata...">
                </div>
            </div>

            <!-- Section 2: Documents (Facture & BL) -->
            <div class="form-section">
                <div class="form-section-title"><i data-lucide="file-check"></i> Documentation financière & transport</div>
                
                <!-- Facture -->
                <div style="margin-bottom: 25px;">
                    <h4 style="margin-bottom: 15px; font-size: 0.95rem; display: flex; align-items: center; gap: 8px;"><i data-lucide="receipt" style="width: 16px;"></i> Détails Facture</h4>
                    <div class="grid-2">
                        <div class="form-group">
                            <label>N° Facture</label>
                            <input type="text" name="num_facture" class="form-control" placeholder="Ex: FAC-2024-001">
                        </div>
                        <div class="form-group">
                            <label>Fichier Facture</label>
                            <input type="file" name="file_facture" class="form-control" style="padding: 8px;">
                        </div>
                    </div>
                    <div class="finance-grid">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Montant Total (DH)</label>
                            <input type="number" step="0.01" name="montant_facture" id="montant_facture" class="form-control" oninput="calculateFinance()">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Avance (DH)</label>
                            <input type="number" step="0.01" name="avance_facture" id="avance_facture" class="form-control" oninput="calculateFinance()">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Reste à Payer (DH)</label>
                            <input type="number" id="reste_facture" class="form-control reste-display" readonly>
                        </div>
                    </div>
                </div>

                <!-- Documents de Transport (BC & BL) -->
                <div class="grid-2">
                    <!-- Bon de Commande -->
                    <div style="background: rgba(157, 113, 83, 0.02); padding: 20px; border-radius: 16px; border: 1px solid var(--glass-border);">
                         <h4 style="margin-bottom: 15px; font-size: 0.95rem; display: flex; align-items: center; gap: 8px;"><i data-lucide="file-text" style="width: 16px;"></i> Bon de Commande (BC)</h4>
                         <div class="grid-2">
                            <div class="form-group">
                                <label>N° BC</label>
                                <input type="text" name="num_bc" class="form-control" placeholder="Ex: BC-2024-001">
                            </div>
                            <div class="form-group">
                                <label>Date du BC</label>
                                <input type="date" name="date_bc" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                            </div>
                         </div>
                         <div class="form-group" style="margin-bottom: 0;">
                            <label>Importation BC (PDF/IMG)</label>
                            <input type="file" name="file_bc" class="form-control" style="padding: 8px;">
                         </div>
                    </div>

                    <!-- Bon de Livraison -->
                    <div style="background: rgba(157, 113, 83, 0.02); padding: 20px; border-radius: 16px; border: 1px solid var(--glass-border);">
                         <h4 style="margin-bottom: 15px; font-size: 0.95rem; display: flex; align-items: center; gap: 8px;"><i data-lucide="truck" style="width: 16px;"></i> Bon de Livraison (BL)</h4>
                         <div class="grid-2">
                            <div class="form-group">
                                <label>N° BL</label>
                                <input type="text" name="num_bl" class="form-control" placeholder="Ex: BL-2024-001">
                            </div>
                            <div class="form-group">
                                <label>Date du BL</label>
                                <input type="date" name="date_bl" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                            </div>
                         </div>
                         <div class="form-group" style="margin-bottom: 0;">
                            <label>Fichier BL (PDF/IMG)</label>
                            <input type="file" name="file_bl" class="form-control" style="padding: 8px;">
                         </div>
                    </div>
                </div>

                <!-- Documentation de Transport -->
                <div style="background: rgba(157, 113, 83, 0.02); padding: 25px; border-radius: 20px; border: 1px solid var(--glass-border); margin-top: 30px;">
                    <h4 style="margin-bottom: 20px; font-size: 1.1rem; display: flex; align-items: center; gap: 10px; color: var(--accent-blue);">
                        <i data-lucide="truck" style="width: 20px;"></i> Documentation de Transport
                    </h4>
                    <div class="grid-2">
                        <div class="form-group">
                            <label>ID / Réf Transport</label>
                            <input type="text" name="ref_transport" class="form-control" placeholder="Ex: TRP-10023">
                        </div>
                        <div class="form-group">
                            <label>Nom du Transporteur</label>
                            <input type="text" name="nom_transporteur" class="form-control" placeholder="Ex: CTM Messagerie, SDTM...">
                        </div>
                    </div>
                    <div class="grid-2" style="margin-top: 10px;">
                        <div class="form-group">
                            <label>Matricule du Véhicule</label>
                            <input type="text" name="matricule_transporteur" class="form-control" placeholder="Ex: 12345-A-67">
                        </div>
                         <div class="form-group">
                            <label>Facture Transport (Joint)</label>
                            <input type="file" name="file_facture_transport" class="form-control" style="padding: 8px;">
                        </div>
                    </div>

                    <div class="finance-grid" style="margin-top: 20px;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Montant Total Transport</label>
                            <input type="number" step="0.01" name="montant_transport" id="montant_transport" class="form-control" oninput="calculateTransportFinance()" placeholder="0.00">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Avance (DH)</label>
                            <input type="number" step="0.01" name="avance_transport" id="avance_transport" class="form-control" oninput="calculateTransportFinance()" placeholder="0.00">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Reste à Payer (DH)</label>
                            <input type="number" id="reste_transport" class="form-control reste-display" readonly placeholder="0.00">
                        </div>
                    </div>
                </div>
                </div>
            </div>


            <div style="margin-top: 40px; display: flex; gap: 15px;">
                <button type="submit" name="submit_commande" class="btn btn-primary" style="flex: 2; height: 55px;">
                    Enregistrer l'opération
                </button>
                <a href="dashboard.php" class="btn btn-outline" style="flex: 1; height: 55px;">Annuler</a>
            </div>
        </form>
    </div>
</main>

<script>
    function updateUI() {
        const type = document.getElementById('type_commande').value;
        document.getElementById('client_container').style.display = (type === 'LIVRAISON') ? 'block' : 'none';
        document.getElementById('fournisseur_container').style.display = (type === 'RECEPTION') ? 'block' : 'none';
        document.getElementById('destination_container').style.display = (type === 'LIVRAISON') ? 'block' : 'none';
    }

    function setPortee(val) {
        // Obsolete but kept for compatibility in case of shared JS, 
        // effectively forces national.
        document.getElementById('portee_input').value = 'NATIONAL';
    }

    function calculateFinance() {
        const total = parseFloat(document.getElementById('montant_facture').value) || 0;
        const avance = parseFloat(document.getElementById('avance_facture').value) || 0;
        document.getElementById('reste_facture').value = (total - avance).toFixed(2);
    }

    function calculateTransportFinance() {
        const total = parseFloat(document.getElementById('montant_transport').value) || 0;
        const avance = parseFloat(document.getElementById('avance_transport').value) || 0;
        document.getElementById('reste_transport').value = (total - avance).toFixed(2);
    }

    lucide.createIcons();
    updateUI(); // Initial run
</script>

<?php include 'src/includes/footer.php'; ?>
