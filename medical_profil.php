<?php
require 'db.php';

// Date pentru dropdown-uri
$sportivi = $pdo->query("SELECT CNP_SPORTIV, NUME_SPORTIV FROM SPORTIVI ORDER BY NUME_SPORTIV")->fetchAll(PDO::FETCH_ASSOC);

// Citim istoricul medical cu JOIN
$dosare = $pdo->query("SELECT m.*, s.NUME_SPORTIV 
                       FROM ISTORIC_MEDICAL m 
                       JOIN SPORTIVI s ON m.CNP_SPORTIV = s.CNP_SPORTIV 
                       ORDER BY m.DATA_ACCIDENTARII DESC")->fetchAll(PDO::FETCH_ASSOC);

// Citim profilurile sportive cu JOIN
$profiluri = $pdo->query("SELECT pr.*, s.NUME_SPORTIV 
                          FROM PROFIL_SPORTIV pr 
                          JOIN SPORTIVI s ON pr.CNP_SPORTIV = s.CNP_SPORTIV 
                          ORDER BY s.NUME_SPORTIV ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Istoric Medical & Profil Sportiv</title>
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

    <h2>1. Adaugă Înregistrare Istoric Medical</h2>
    <form action="adauga.php" method="POST">
        <input type="hidden" name="tip_formular" value="medical">

        <label>Sportiv:</label>
        <select name="cnp_sportiv" required>
            <option value="">-- Alege sportivul --</option>
            <?php foreach ($sportivi as $s): ?>
                <option value="<?= $s['CNP_SPORTIV'] ?>"><?= htmlspecialchars($s['NUME_SPORTIV']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Diagnostic:</label>
        <input type="text" name="diagnostic" placeholder="ex: Entorsă gleznă, Apt medical" required>

        <label>Data accidentării / controlului:</label>
        <input type="date" name="data_accidentarii" required>

        <label>Status recuperare:</label>
        <input type="text" name="status_recuperare" placeholder="ex: Recuperat complet, În terapie" required>

        <button type="submit">Salvează Dosar Medical</button>
    </form>

    <h3>Istoric Medical</h3>
    <table>
        <tr>
            <th>ID Dosar</th>
            <th>Sportiv</th>
            <th>Diagnostic</th>
            <th>Dată</th>
            <th>Status Recuperare</th>
            <th>Acțiune</th>
        </tr>
        <?php foreach ($dosare as $d): ?>
        <tr>
            <td><?= htmlspecialchars($d['ID_DOSAR']) ?></td>
            <td><?= htmlspecialchars($d['NUME_SPORTIV']) ?></td>
            <td><?= htmlspecialchars($d['DIAGNOSTIC']) ?></td>
            <td><?= htmlspecialchars($d['DATA_ACCIDENTARII']) ?></td>
            <td><?= htmlspecialchars($d['STATUS_RECUPERARE']) ?></td>
            <td><a href="sterge.php?tip=medical&id=<?= $d['ID_DOSAR'] ?>" onclick="return confirm('Sigur ștergi?');">Șterge</a></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <hr>

    <h2>2. Creează Profil Sportiv (1 la 1)</h2>
    <form action="adauga.php" method="POST">
        <input type="hidden" name="tip_formular" value="profil">

        <label>Sportiv:</label>
        <select name="cnp_sportiv" required>
            <option value="">-- Alege sportivul --</option>
            <?php foreach ($sportivi as $s): ?>
                <option value="<?= $s['CNP_SPORTIV'] ?>"><?= htmlspecialchars($s['NUME_SPORTIV']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Biografie scurtă:</label>
        <input type="text" name="biografie" maxlength="100" placeholder="ex: Ridicător, 9 ani experiență" required>

        <label>Grupa sanguină:</label>
        <select name="grupa_sanguina" required>
            <option value="0+">0+</option>
            <option value="0-">0-</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
        </select>

        <label>Recomandări nutriționale:</label>
        <input type="text" name="recomandari_nutritionale" maxlength="200" placeholder="ex: Regim hiperproteic, hidratare 3L/zi" required>

        <button type="submit">Salvează Profil</button>
    </form>

    <h3>Profiluri Sportive</h3>
    <table>
        <tr>
            <th>Sportiv</th>
            <th>Biografie</th>
            <th>Grupa Sanguină</th>
            <th>Recomandări Nutriționale</th>
            <th>Acțiune</th>
        </tr>
        <?php foreach ($profiluri as $pr): ?>
        <tr>
            <td><?= htmlspecialchars($pr['NUME_SPORTIV']) ?></td>
            <td><?= htmlspecialchars($pr['BIOGRAFIE']) ?></td>
            <td><?= htmlspecialchars($pr['GRUPA_SANGUINA']) ?></td>
            <td><?= htmlspecialchars($pr['RECOMANDARI_NUTRITIONALE']) ?></td>
            <td><a href="sterge.php?tip=profil&id=<?= $pr['CNP_SPORTIV'] ?>" onclick="return confirm('Sigur ștergi?');">Șterge</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>