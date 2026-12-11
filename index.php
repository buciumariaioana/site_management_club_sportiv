<?php
require 'db.php';

// Citim antrenorii (pentru tabel și pentru dropdown-ul de la sportivi)
$antrenori = $pdo->query("SELECT * FROM ANTRENORI ORDER BY ID_ANTRENOR DESC")->fetchAll(PDO::FETCH_ASSOC);

// Citim sportivii împreună cu numele antrenorului lor (JOIN)
$sqlSportivi = "SELECT s.*, a.NUME_ANTRENOR 
                FROM SPORTIVI s 
                JOIN ANTRENORI a ON s.ID_ANTRENOR = a.ID_ANTRENOR 
                ORDER BY s.NUME_SPORTIV ASC";
$sportivi = $pdo->query($sqlSportivi)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Management Club Sportiv</title>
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
    <!-- FORMULAR 1: ADĂUGARE ANTRENOR -->
    <h2>1. Adaugă Antrenor</h2>
    <form id="formAntrenor" action="adauga.php" method="POST">
        <input type="hidden" name="tip_formular" value="antrenor">

        <label>Nume antrenor:</label>
        <input type="text" name="nume_antrenor" required>

        <label>Sport:</label>
        <input type="text" name="sport" required>

        <label>Club sportiv:</label>
        <input type="text" name="club_sportiv" required>

        <label>Data angajării:</label>
        <input type="date" name="data_angajarii" required>

        <button type="submit">Salvează Antrenor</button>
    </form>

    <!-- TABEL ANTRENORI -->
    <h3>Lista Antrenori</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Nume</th>
            <th>Sport</th>
            <th>Club</th>
            <th>Data Angajării</th>
            <th>Acțiune</th>
        </tr>
        <?php foreach ($antrenori as $a): ?>
        <tr>
            <td><?= htmlspecialchars($a['ID_ANTRENOR']) ?></td>
            <td><?= htmlspecialchars($a['NUME_ANTRENOR']) ?></td>
            <td><?= htmlspecialchars($a['SPORT']) ?></td>
            <td><?= htmlspecialchars($a['CLUB_SPORTIV']) ?></td>
            <td><?= htmlspecialchars($a['DATA_ANGAJARII']) ?></td>
            <td>
                <a href="sterge.php?tip=antrenor&id=<?= $a['ID_ANTRENOR'] ?>" onclick="return confirm('Sigur ștergi?');">Șterge</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <hr>

    <!-- FORMULAR 2: ADĂUGARE SPORTIV (legat de un antrenor prin FOREIGN KEY) -->
    <h2>2. Adaugă Sportiv</h2>
    <form id="formSportiv" action="adauga.php" method="POST">
        <input type="hidden" name="tip_formular" value="sportiv">

        <label>CNP Sportiv (13 cifre):</label>
        <input type="text" id="cnp_sportiv" name="cnp_sportiv" maxlength="13" required>

        <label>Nume sportiv:</label>
        <input type="text" name="nume_sportiv" required>

        <label>Data nașterii:</label>
        <input type="date" name="data_nasterii" required>

        <label>Înălțime (cm):</label>
        <input type="number" id="inaltime" name="inaltime" required>

        <label>Greutate (kg):</label>
        <input type="number" id="greutate" name="greutate" required>

        <label>Antrenor coordonator:</label>
        <select name="id_antrenor" required>
            <option value="">-- Alege antrenorul --</option>
            <?php foreach ($antrenori as $a): ?>
                <option value="<?= $a['ID_ANTRENOR'] ?>">
                    <?= htmlspecialchars($a['NUME_ANTRENOR']) ?> (<?= htmlspecialchars($a['SPORT']) ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <p id="eroareSportiv" style="color: red;"></p>
        <button type="submit">Salvează Sportiv</button>
    </form>

    <!-- TABEL SPORTIVI -->
    <h3>Lista Sportivi</h3>
    <table>
        <tr>
            <th>CNP</th>
            <th>Nume</th>
            <th>Data Nașterii</th>
            <th>Înălțime</th>
            <th>Greutate</th>
            <th>Antrenor</th>
            <th>Acțiune</th>
        </tr>
        <?php foreach ($sportivi as $s): ?>
        <tr>
            <td><?= htmlspecialchars($s['CNP_SPORTIV']) ?></td>
            <td><?= htmlspecialchars($s['NUME_SPORTIV']) ?></td>
            <td><?= htmlspecialchars($s['DATA_NASTERII']) ?></td>
            <td><?= htmlspecialchars($s['INALTIME']) ?> cm</td>
            <td><?= htmlspecialchars($s['GREUTATE']) ?> kg</td>
            <td><?= htmlspecialchars($s['NUME_ANTRENOR']) ?></td>
            <td>
                <a href="sterge.php?tip=sportiv&id=<?= $s['CNP_SPORTIV'] ?>" onclick="return confirm('Sigur ștergi?');">Șterge</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <script src="script.js"></script>
</body>
</html>