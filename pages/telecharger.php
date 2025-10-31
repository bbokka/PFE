<?php
if (isset($_GET['file'])) {
    $file = basename($_GET['file']); // Sécurise le nom du fichier
    $filepath = "../images/" . $file; // dossier où sont stockés les fichiers

    if (file_exists($filepath)) {
        // Déclenche le téléchargement
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $file . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    } else {
        echo "❌ Fichier introuvable.";
    }
} else {
    echo "❗ Aucun fichier spécifié.";
}
