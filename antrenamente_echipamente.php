<?php
require 'db.php';

// Date pentru dropdown-uri
$antrenori = $pdo->query("SELECT ID_ANTRENOR, NUME_ANTRENOR, SPORT FROM ANTRENORI ORDER BY NUME_ANTRENOR")->fetchAll(PDO::FETCH_ASSOC);
$sportivi = $pdo->query("SELECT CNP_SPORTIV, NUME_SPORTIV FROM SPORTIVI ORDER BY NUME_SPORTIV")->fetchAll(PDO::FETCH_ASSOC);

// Citim programul antrenamentelor cu numele antrenorului (JOIN)
$programe = $pdo->query("SELECT p.*, a.NUME_ANTRENOR 
                         FROM PROGRAM_ANTRENAMENTE p 
                         JOIN ANTRENORI a ON p.ID_ANTRENOR = a.ID_ANTRENOR 
                         ORDER BY p.DATA_ANTRENAMENTULUI DESC")->fetchAll(PDO::FETCH_ASSOC);

// Citim echipamentele cu numele sportivului (JOIN)
$echipamente = $pdo->query("SELECT e.*, s.NUME_SPORTIV 
                            FROM INVENTAR_ECHIPAMENTE e 
                            JOIN SPORTIVI s ON e.CNP_SPORTIV = s.CNP_SPORTIV 
                            ORDER BY e.ID_ECHIPAMENT DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Antrenamente & Echipamente</title>
    <link rel="stylesheet" href="design.css">
</head>
<body>
    <h1>Management Club Sportiv</h1>
    <nav>
        <a href="index.php">1. Antrenori & Sportivi</a>
        <a href="antrenamente_echipamente.php">2. Antrenamente & Echipamente</a>
        <a href="competitii_performante.php">3. Competiții & Performanțe</a>
        <a href="medical_profil.php">4. Istoric Medical & Profil</a>
    </nav>

    <h2>1. Adaugă Program Antrenament</h2>
    <form action="adauga.php" method="POST">
        <input type="hidden" name="tip_formular" value="program">

        <label>Antrenor:</label>
        <select name="id_antrenor" required>
            <option value="">-- Alege antrenorul --</option>
            <?php foreach ($antrenori as $a): ?>
                <option value="<?= $a['ID_ANTRENOR'] ?>"><?= htmlspecialchars($a['NUME_ANTRENOR']) ?> (<?= htmlspecialchars($a['SPORT']) ?>)</option>
            <?php endforeach; ?>
        </select>

        <label>Tipul antrenamentului:</label>
        <input type="text" name="tipul_antrenamentului" placeholder="ex: Forță, Tehnic, Rezistență" required>

        <label>Data antrenamentului:</label>
        <input type="date" name="data_antrenamentului" required>

        <label>Durata (minute):</label>
        <input type="number" name="durata" min="10" max="300" required>

        <button type="submit">Salvează Program</button>
    </form>

    <h3>Program Antrenamente</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Antrenor</th>
            <th>Tip Antrenament</th>
            <th>Data</th>
            <th>Durata</th>
            <th>Acțiune</th>
        </tr>
        <?php foreach ($programe as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['ID_PROGRAM']) ?></td>
            <td><?= htmlspecialchars($p['NUME_ANTRENOR']) ?></td>
            <td><?= htmlspecialchars($p['TIPUL_ANTRENAMENTULUI']) ?></td>
            <td><?= htmlspecialchars($p['DATA_ANTRENAMENTULUI']) ?></td>
            <td><?= htmlspecialchars($p['DURATA']) ?> min</td>
            <td><a href="sterge.php?tip=program&id=<?= $p['ID_PROGRAM'] ?>" onclick="return confirm('Sigur ștergi?');">Șterge</a></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <hr>

    <h2>2. Adaugă Echipament în Inventar</h2>
    <form action="adauga.php" method="POST">
        <input type="hidden" name="tip_formular" value="echipament">

        <label>Nume echipament:</label>
        <input type="text" name="nume_echipament" placeholder="ex: Rachetă tenis, Minge volei" required>

        <label>Stare de uzură:</label>
        <select name="stare_de_uzura" required>
            <option value="Nou">Nou</option>
            <option value="Bună">Bună</option>
            <option value="Medie">Medie</option>
            <option value="Uzată">Uzată</option>
        </select>

        <label>Data ultimei utilizări:</label>
        <input type="date" name="data_ultimei_utilizari" value="<?= date('Y-m-d') ?>" required>

        <label>Sportiv responsabil:</label>
        <select name="cnp_sportiv" required>
            <option value="">-- Alege sportivul --</option>
            <?php foreach ($sportivi as $s): ?>
                <option value="<?= $s['CNP_SPORTIV'] ?>"><?= htmlspecialchars($s['NUME_SPORTIV']) ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Salvează Echipament</button>
    </form>

    <h3>Inventar Echipamente</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Echipament</th>
            <th>Stare Uzură</th>
            <th>Ultima Utilizare</th>
            <th>Sportiv</th>
            <th>Acțiune</th>
        </tr>
        <?php foreach ($echipamente as $e): ?>
        <tr>
            <td><?= htmlspecialchars($e['ID_ECHIPAMENT']) ?></td>
            <td><?= htmlspecialchars($e['NUME_ECHIPAMENT']) ?></td>
            <td><?= htmlspecialchars($e['STARE_DE_UZURA']) ?></td>
            <td><?= htmlspecialchars($e['DATA_ULTIMEI_UTILIZARI']) ?></td>
            <td><?= htmlspecialchars($e['NUME_SPORTIV']) ?></td>
            <td><a href="sterge.php?tip=echipament&id=<?= $e['ID_ECHIPAMENT'] ?>" onclick="return confirm('Sigur ștergi?');">Șterge</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>