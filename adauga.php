<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tip = $_POST['tip_formular'] ?? '';

    if ($tip === 'antrenor') {
        $stmt = $pdo->prepare("INSERT INTO ANTRENORI (NUME_ANTRENOR, SPORT, CLUB_SPORTIV, DATA_ANGAJARII) VALUES (?, ?, ?, ?)");
        $stmt->execute([trim($_POST['nume_antrenor']), trim($_POST['sport']), trim($_POST['club_sportiv']), $_POST['data_angajarii']]);
        header("Location: index.php");
    } elseif ($tip === 'sportiv') {
        $stmt = $pdo->prepare("INSERT INTO SPORTIVI (CNP_SPORTIV, NUME_SPORTIV, DATA_NASTERII, INALTIME, GREUTATE, ID_ANTRENOR) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([trim($_POST['cnp_sportiv']), trim($_POST['nume_sportiv']), $_POST['data_nasterii'], (int)$_POST['inaltime'], (int)$_POST['greutate'], (int)$_POST['id_antrenor']]);
        header("Location: index.php");
    } elseif ($tip === 'program') {
        $stmt = $pdo->prepare("INSERT INTO PROGRAM_ANTRENAMENTE (ID_ANTRENOR, TIPUL_ANTRENAMENTULUI, DATA_ANTRENAMENTULUI, DURATA) VALUES (?, ?, ?, ?)");
        $stmt->execute([(int)$_POST['id_antrenor'], trim($_POST['tipul_antrenamentului']), $_POST['data_antrenamentului'], (int)$_POST['durata']]);
        header("Location: antrenamente_echipamente.php");
    } elseif ($tip === 'echipament') {
        $stmt = $pdo->prepare("INSERT INTO INVENTAR_ECHIPAMENTE (NUME_ECHIPAMENT, STARE_DE_UZURA, DATA_ULTIMEI_UTILIZARI, CNP_SPORTIV) VALUES (?, ?, ?, ?)");
        $stmt->execute([trim($_POST['nume_echipament']), $_POST['stare_de_uzura'], $_POST['data_ultimei_utilizari'], trim($_POST['cnp_sportiv'])]);
        header("Location: antrenamente_echipamente.php");
    } elseif ($tip === 'competitie') {
        $stmt = $pdo->prepare("INSERT INTO COMPETITII (DENUMIRE_COMPETITIEI, NIVEL_COMPETITIE, RAMURA_SPORTIVA, LOCATIE, INTERVAL_DESFASURARE_COMPETITIE) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([trim($_POST['denumire_competitiei']), trim($_POST['nivel_competitie']), trim($_POST['ramura_sportiva']), trim($_POST['locatie']), $_POST['interval_desfasurare']]);
        header("Location: competitii_performante.php");
    } elseif ($tip === 'performanta') {
        $stmt = $pdo->prepare("INSERT INTO PERFORMANTE_SPORTIVE (CNP_SPORTIV, NR_COMPETITIE, PREMIUL_OBTINUT, SCORUL_OBTINUT) VALUES (?, ?, ?, ?)");
        $stmt->execute([trim($_POST['cnp_sportiv']), (int)$_POST['nr_competitie'], (int)$_POST['premiul_obtinut'], (int)$_POST['scorul_obtinut']]);
        header("Location: competitii_performante.php");
    } elseif ($tip === 'medical') {
        $stmt = $pdo->prepare("INSERT INTO ISTORIC_MEDICAL (CNP_SPORTIV, DIAGNOSTIC, DATA_ACCIDENTARII, STATUS_RECUPERARE) VALUES (?, ?, ?, ?)");
        $stmt->execute([trim($_POST['cnp_sportiv']), trim($_POST['diagnostic']), $_POST['data_accidentarii'], trim($_POST['status_recuperare'])]);
        header("Location: medical_profil.php");
    } elseif ($tip === 'profil') {
        $stmt = $pdo->prepare("INSERT INTO PROFIL_SPORTIV (CNP_SPORTIV, BIOGRAFIE, GRUPA_SANGUINA, RECOMANDARI_NUTRITIONALE) VALUES (?, ?, ?, ?)");
        $stmt->execute([trim($_POST['cnp_sportiv']), trim($_POST['biografie']), trim($_POST['grupa_sanguina']), trim($_POST['recomandari_nutritionale'])]);
        header("Location: medical_profil.php");
    }
    exit;
}
?>