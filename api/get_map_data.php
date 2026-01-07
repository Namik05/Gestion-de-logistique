<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once '../src/config/db.php';

$data = [
    'hubs' => [],
    'entrepots' => [],
    'deliveries' => []
];

if ($pdo) {
    try {
        // Fetch Hubs
        $data['hubs'] = $pdo->query("SELECT nom_hub as name, latitude, longitude FROM hubs_logistiques")->fetchAll();
        
        // Fetch Warehouses
        $data['entrepots'] = $pdo->query("SELECT nom_entrepot as name, latitude, longitude FROM entrepots")->fetchAll();
        
        // Fetch Latest Delivery Positions
        // We get the most recent tracking point for each active delivery
        $data['deliveries'] = $pdo->query("
            SELECT s.latitude, s.longitude, l.id_livraison, l.statut_livraison as status, l.destination
            FROM suivi_livraison s
            JOIN livraisons l ON s.id_livraison = l.id_livraison
            WHERE s.id_suivi IN (
                SELECT MAX(id_suivi) 
                FROM suivi_livraison 
                GROUP BY id_livraison
            )
            AND l.statut_livraison != 'LIVRE'
        ")->fetchAll();
        
    } catch (Exception $e) {
        $data['error'] = $e->getMessage();
    }
}

echo json_encode($data);
?>
