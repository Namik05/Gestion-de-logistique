<?php
// Fallback logic for when the database is not yet created or configured properly
// This ensures the UI can still be previewed even if local MySQL isn't running
function getKpiData() {
    return [
        'commandes' => 124,
        'livraisons' => 12,
        'receptions' => 85,
        'retards' => 3
    ];
}
?>
