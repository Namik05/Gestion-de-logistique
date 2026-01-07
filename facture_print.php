<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
require_once 'src/config/db.php';

$id_commande = $_GET['id'] ?? null;

if (!$id_commande) {
    die("ID Commande manquant.");
}

// Fetch complete order details
$stmt = $pdo->prepare("
    SELECT c.*, 
           e.nom_entreprise, e.adresse as adresse_ent, e.ville as ville_ent, e.telephone as tel_ent,
           f.nom_fournisseur, f.adresse as adresse_four, f.contact_nom,
           fac.numero_facture, fac.date_facture, fac.montant,
           bc.numero_bc, bc.date_bc,
           bl.numero_bl, bl.date_bl
    FROM commandes c
    LEFT JOIN entreprises e ON c.id_entreprise = e.id_entreprise
    LEFT JOIN fournisseurs f ON c.id_fournisseur = f.id_fournisseur
    LEFT JOIN factures fac ON c.id_commande = fac.id_commande
    LEFT JOIN bons_commande bc ON c.id_commande = bc.id_commande
    LEFT JOIN bons_livraison bl ON c.id_commande = bl.id_commande
    WHERE c.id_commande = ?
");
$stmt->execute([$id_commande]);
$order = $stmt->fetch();

if (!$order) {
    die("Commande non trouvée.");
}

$title = ($order['type_commande'] === 'LIVRAISON') ? "BON DE LIVRAISON" : "BON DE RÉCEPTION";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title . " #" . $order['id_commande']; ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');
        
        body { font-family: 'Inter', sans-serif; color: #1e293b; background: #fff; margin: 0; padding: 40px; }
        .invoice-card { max-width: 800px; margin: 0 auto; border: 1px solid #e2e8f0; padding: 40px; border-radius: 8px; }
        
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #3b82f6; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { font-size: 1.5rem; font-weight: 800; color: #3b82f6; }
        
        .invoice-info { display: flex; justify-content: space-between; margin-bottom: 40px; }
        .info-col h4 { margin-bottom: 8px; color: #64748b; font-size: 0.8rem; text-transform: uppercase; }
        .info-col p { margin: 0; font-weight: 600; line-height: 1.5; }

        .table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        .table th { background: #f8fafc; text-align: left; padding: 12px; border-bottom: 1px solid #e2e8f0; color: #64748b; font-size: 0.85rem; }
        .table td { padding: 12px; border-bottom: 1px solid #f1f5f9; }

        .total-section { display: flex; justify-content: flex-end; }
        .total-box { width: 250px; background: #f8fafc; padding: 20px; border-radius: 8px; }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 10px; }
        .total-row.grand { border-top: 1px solid #e2e8f0; padding-top: 10px; font-weight: 800; font-size: 1.1rem; color: #3b82f6; }

        .footer-note { margin-top: 60px; font-size: 0.8rem; color: #94a3b8; text-align: center; border-top: 1px dashed #e2e8f0; padding-top: 20px; }

        @media print {
            body { padding: 0; }
            .invoice-card { border: none; padding: 0; max-width: 100%; }
            .no-print { display: none; }
        }

        .btn-print { background: #3b82f6; color: white; border: none; padding: 12px 24px; border-radius: 6px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; }
    </style>
</head>
<body>

    <div class="no-print" style="text-align: center; margin-bottom: 30px;">
        <button onclick="window.print()" class="btn-print">Imprimer / Exporter en PDF</button>
        <a href="reception.php" style="margin-left: 15px; color: #64748b; text-decoration: none;">Retour</a>
    </div>

    <div class="invoice-card">
        <div class="header">
            <div class="logo">LogiTrack Enterprise</div>
            <div style="text-align: right;">
                <h1 style="margin: 0; font-size: 1.4rem;"><?php echo $title; ?></h1>
                <p style="margin: 4px 0; color: #64748b;">Réf: #<?php echo str_pad($order['id_commande'], 6, "0", STR_PAD_LEFT); ?></p>
            </div>
        </div>

        <div class="invoice-info">
            <div class="info-col">
                <h4>Émetteur</h4>
                <p><?php echo $order['nom_fournisseur'] ?: 'LogiTrack Internal'; ?></p>
                <span style="font-size: 0.85rem; color: #64748b;"><?php echo $order['adresse_four'] ?: ''; ?></span>
            </div>
            <div class="info-col" style="text-align: right;">
                <h4>Destinataire</h4>
                <p><?php echo $order['nom_entreprise']; ?></p>
                <span style="font-size: 0.85rem; color: #64748b;"><?php echo $order['adresse_ent'] . " " . $order['ville_ent']; ?></span>
            </div>
        </div>

        <div class="invoice-info" style="background: #f8fafc; padding: 20px; border-radius: 8px;">
            <div class="info-col">
                <h4>Date Documents</h4>
                <p>Création: <?php echo date('d/m/Y', strtotime($order['date_commande'])); ?></p>
                <p>Échéance: <?php echo date('d/m/Y', strtotime($order['date_commande'] . ' + 30 days')); ?></p>
            </div>
            <div class="info-col" style="text-align: right;">
                <h4>Statut</h4>
                <p style="color: #3b82f6;"><?php echo $order['statut_commande']; ?></p>
                <p>Portée: <?php echo $order['portee']; ?></p>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Document Réf</th>
                    <th>Date Doc</th>
                    <th style="text-align: right;">Valeur</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($order['numero_facture']): ?>
                <tr>
                    <td><strong>Facture Fournisseur</strong></td>
                    <td><?php echo $order['numero_facture']; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($order['date_facture'])); ?></td>
                    <td style="text-align: right;"><?php echo number_format($order['montant'], 2); ?> DH</td>
                </tr>
                <?php endif; ?>
                <?php if ($order['numero_bc']): ?>
                <tr>
                    <td>Bon de Commande interne</td>
                    <td><?php echo $order['numero_bc']; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($order['date_bc'])); ?></td>
                    <td style="text-align: right;">-</td>
                </tr>
                <?php endif; ?>
                <?php if ($order['numero_bl']): ?>
                <tr>
                    <td>Bon de Livraison associé</td>
                    <td><?php echo $order['numero_bl']; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($order['date_bl'])); ?></td>
                    <td style="text-align: right;">-</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="total-section">
            <div class="total-box">
                <div class="total-row">
                    <span>Sous-total</span>
                    <span><?php echo number_format($order['montant'], 2); ?> DH</span>
                </div>
                <div class="total-row">
                    <span>Taxe (0%)</span>
                    <span>0.00 DH</span>
                </div>
                <div class="total-row grand">
                    <span>TOTAL</span>
                    <span><?php echo number_format($order['montant'], 2); ?> DH</span>
                </div>
            </div>
        </div>

        <div class="footer-note">
            <p>Document généré électroniquement par LogiTrack Enterprise.</p>
            <p>Ce document fait foi de preuve pour la réception/livraison des marchandises mentionnées ci-dessus.</p>
        </div>
    </div>

</body>
</html>
