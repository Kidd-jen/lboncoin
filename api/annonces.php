<?php
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/annonce.controller.php';
require_once __DIR__ . '/../controllers/favori.controller.php';

$annonceController = new AnnonceController();
$favoriController  = new FavoriController();
$userId = $_SESSION['user_id'] ?? null;

// ── Formate une annonce pour le JSON ──
function formatAnnonce(array $a, $favoriController, $userId): array {
    return [
        'id'            => $a['id'],
        'titre'         => $a['titre'],
        'prix'          => number_format((float)$a['prix'], 2, ',', ' '),
        'categorie'     => $a['categorie'],
        'photo'         => $a['photo'] ?? null,
        'vendeur_email' => $a['vendeur_email'],
        'nb_vues'       => (int) $a['nb_vues'],
        'created_at'    => date('d/m/Y', strtotime($a['created_at'])),
        'is_favori'     => $userId ? $favoriController->isFavori((int)$a['id']) : false,
    ];
}

// ── Annonces filtrées ──
$filtres = [
    'recherche' => trim($_GET['recherche'] ?? ''),
    'categorie' => trim($_GET['categorie'] ?? ''),
    'prix_min'  => $_GET['prix_min']  ?? '',
    'prix_max'  => $_GET['prix_max']  ?? '',
    'tri'       => $_GET['tri']       ?? 'created_at_desc',
];

$annonces    = $annonceController->getAll($filtres);
$populaires  = $annonceController->getPopulaires(5);

echo json_encode([
    'success'    => true,
    'count'      => count($annonces),
    'data'       => array_map(fn($a) => formatAnnonce($a, $favoriController, $userId), $annonces),
    'populaires' => array_map(fn($a) => formatAnnonce($a, $favoriController, $userId), $populaires),
], JSON_UNESCAPED_UNICODE);