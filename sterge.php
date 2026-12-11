<?php
require 'db.php';

$tip = $_GET['tip'] ?? '';
$id = $_GET['id'] ?? '';

if ($tip === 'antrenor' && is_numeric($id)) {
    try {
        $pdo->prepare("DELETE FROM ANTRENORI WHERE ID_ANTRENOR = ?")->execute([$id]);
    } catch (PDOException $e) {
        die("Nu poți șterge un antrenor care are sportivi sau programe asociate! <a href='index.php'>Înapoi</a>");
    }
    header("Location: index.php");
} elseif ($tip === 'sportiv' && is_numeric($id)) {
    try {
        $pdo->prepare("DELETE FROM SPORTIVI WHERE CNP_SPORTIV = ?")->execute([$id]);
    } catch (PDOException $e) {
        die("Nu poți șterge un sportiv care are echipamente, performanțe, dosar medical sau profil! <a href='index.php'>Înapoi</a>");
    }
    header("Location: index.php");
} elseif ($tip === 'program' && is_numeric($id)) {
    $pdo->prepare("DELETE FROM PROGRAM_ANTRENAMENTE WHERE ID_PROGRAM = ?")->execute([$id]);
    header("Location: antrenamente_echipamente.php");
} elseif ($tip === 'echipament' && is_numeric($id)) {
    $pdo->prepare("DELETE FROM INVENTAR_ECHIPAMENTE WHERE ID_ECHIPAMENT = ?")->execute([$id]);
    header("Location: antrenamente_echipamente.php");
} elseif ($tip === 'competitie' && is_numeric($id)) {
    try {
        $pdo->prepare("DELETE FROM COMPETITII WHERE NR_COMPETITIE = ?")->execute([$id]);
    } catch (PDOException $e) {
        die("Nu poți șterge o competiție care are performanțe asociate! <a href='competitii_performante.php'>Înapoi</a>");
    }
    header("Location: competitii_performante.php");
} elseif ($tip === 'performanta') {
    $cnp = $_GET['cnp'] ?? '';
    $comp = $_GET['comp'] ?? '';
    $pdo->prepare("DELETE FROM PERFORMANTE_SPORTIVE WHERE CNP_SPORTIV = ? AND NR_COMPETITIE = ?")->execute([$cnp, $comp]);
    header("Location: competitii_performante.php");
} elseif ($tip === 'medical' && is_numeric($id)) {
    $pdo->prepare("DELETE FROM ISTORIC_MEDICAL WHERE ID_DOSAR = ?")->execute([$id]);
    header("Location: medical_profil.php");
} elseif ($tip === 'profil' && is_numeric($id)) {
    $pdo->prepare("DELETE FROM PROFIL_SPORTIV WHERE CNP_SPORTIV = ?")->execute([$id]);
    header("Location: medical_profil.php");
}
exit;
?>