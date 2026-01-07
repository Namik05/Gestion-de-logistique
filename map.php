<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
require_once 'src/config/db.php';

$resStats = ['total' => 0, 'active' => 0];
if ($pdo) {
    $resStats['total'] = $pdo->query("SELECT COUNT(*) FROM ressources")->fetchColumn();
    $resStats['active'] = $pdo->query("SELECT COUNT(*) FROM ressources WHERE statut = 'EN_COURS'")->fetchColumn();
}

include 'src/includes/header.php'; 
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    nav#navbar { display: none; }
    #map {
        height: calc(100vh - 100px);
        width: 100%;
        border-radius: 16px;
        z-index: 10;
        background: #1a1a1c;
    }
    .map-controls {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }
    /* Custom Leaflet Dark Mode Popup */
    .leaflet-popup-content-wrapper, .leaflet-popup-tip {
        background: #1a1a1c !important;
        color: white !important;
        border: 1px solid var(--glass-border);
    }
</style>

<?php include 'src/includes/sidebar.php'; ?>

<main class="admin-content">
    <header style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 style="font-size: 1.8rem;">Carte Logistique Interactive</h1>
            <p style="color: var(--text-secondary);">Localisation des entrepôts et flottes en temps réel.</p>
        </div>
        <div class="map-controls">
            <button class="btn btn-outline" onclick="centerMap('hubs')"><i data-lucide="building"></i> Hubs</button>
            <button class="btn btn-outline" onclick="centerMap('trucks')"><i data-lucide="truck"></i> Livraisons</button>
        </div>
    </header>

    <div style="position: relative;">
        <!-- Stats Overlay -->
        <div class="glass" style="position: absolute; top: 20px; right: 20px; z-index: 1000; padding: 15px; border-radius: 12px; width: 220px;">
            <div style="margin-bottom: 12px;">
                <p style="font-size: 0.75rem; color: var(--text-secondary); text-transform: uppercase;">Flotte Totale</p>
                <h2 style="font-size: 1.5rem; color: var(--accent-blue);"><?php echo $resStats['total']; ?> Ressources</h2>
            </div>
            <div>
                <p style="font-size: 0.75rem; color: var(--text-secondary); text-transform: uppercase;">En Course</p>
                <h2 style="font-size: 1.5rem; color: var(--accent-green);"><?php echo $resStats['active']; ?> Missions</h2>
            </div>
        </div>
        <div id="map" class="glass"></div>
    </div>
</main>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Initialize map focused on Morocco (as an example)
    const map = L.map('map').setView([33.5731, -7.5898], 6);

    // Dark mode tile layer (CartoDB Dark Matter)
    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
        subdomains: 'abcd',
        maxZoom: 20
    }).addTo(map);

    // Simulated data
    const hubs = [
        { name: "Casablanca Hub", pos: [33.5731, -7.5898], type: "Hub Principal" },
        { name: "Tanger Med", pos: [35.7595, -5.8340], type: "Hub International" },
        { name: "Marrakech Depot", pos: [31.6295, -7.9811], type: "Entrepôt Regional" }
    ];

    const shipments = [
        { id: "#TRK-982", pos: [34.0209, -6.8416], status: "En transit vers Rabat", icon: "truck" },
        { id: "#TRK-115", pos: [32.8800, -6.9079], status: "En route vers Agadir", icon: "truck" }
    ];

    // Add markers
    hubs.forEach(h => {
        L.marker(h.pos).addTo(map)
            .bindPopup(`<b>${h.name}</b><br>${h.type}`);
    });

    shipments.forEach(s => {
        L.circleMarker(s.pos, {
            color: '#3b82f6',
            radius: 8,
            fillOpacity: 0.8
        }).addTo(map).bindPopup(`<b>Expédition ${s.id}</b><br>${s.status}`);
    });

    function centerMap(type) {
        if (type === 'hubs') map.setView([33.5731, -7.5898], 6);
        else map.setView([34.0209, -6.8416], 10);
    }

    lucide.createIcons();
</script>

<?php include 'src/includes/footer.php'; ?>
