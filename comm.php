La c'est pour les avis + commentaire <?php

// normalement c'est celui pour les roles ect....
require_once 'config.php';


// Pour le book ID + Commentaire 
$book_id = isset($_POST['book_id']) ? (int)$_POST['book_id'] : 0;
$note = isset($_POST['note']) ? (int)$_POST['note'] : 0;
$commentaire = isset($_POST['commentaire']) . trim($_POST['commentaire']) : '';

if ($book_id <= 0) {
    die("Livre invalide");
}
// les 2 sont obligatoires obliger de mettre un commentaire et un avis plus impossible note négative
if ($note < 1 || $note > 5) {
    die("Note invalide");
}

if ($commentaire === '') {
    die("Commentaire vide");
}
//  Pour le sql
$stmt = $prep->prepare("SELECT id FROM reviews WHERE book_id = ? AND user_id = ?");
$stmt->execute([$book_id, userId()]);
$existe = $stmt->fetch();
// pour pas de double
if ($existe) {
    die("Avis déjà existant");
}
// tu le mets dans la base
$stmt = $prep->prepare("INSERT INTO reviews (book_id, user_id, note, commentaire)
                       VALUES (?, ?, ?, ?)");
$stmt->execute([
    $book_id,
    userId(),
    $note,
    $commentaire
]);

header("Location: index.php");
exit;
la pour deposer le pdf
<?php
require_once 'config.php';
// obliger un ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("ID invalide");
}
// chercher le document dans la bdd
$stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ?");
$stmt->execute([$id]);
$doc = $stmt->fetch();

if (!$doc) {
    die("Document introuvable");
}

if (!file_exists($doc['filepath'])) {
    die("Fichier absent");
}
// télechargement + pouvoir déposer que du PDF
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $doc['filename'] . '"');
header('Content-Length: ' . filesize($doc['filepath']));

readfile($doc['filepath']);
exit; 