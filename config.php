<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli('localhost', 'root', '', 'gestion_etudiants');
$conn->set_charset('utf8mb4');

// Requête préparée : protège contre l'injection SQL
function executer($sql, $params = []) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if ($params) {
        $stmt->bind_param(str_repeat('s', count($params)), ...$params);
    }
    $stmt->execute();
    return $stmt->get_result();
}

// Protège l'affichage contre le code HTML/JS saisi
function e($v) { return htmlspecialchars((string)$v); }
