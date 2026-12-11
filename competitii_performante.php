<?php
require 'db.php';

// Date pentru dropdown-uri
$sportivi = $pdo->query("SELECT CNP_SPORTIV, NUME_SPORTIV FROM SPORTIVI ORDER BY NUME_SPORTIV")->fetchAll(PDO::FETCH_ASSOC);
$competitii = $pdo->query("SELECT * FROM COMPETITII ORDER BY INTERVAL_DESFASURARE_COMPETITIE DESC")->fetchAll(PDO::FETCH_ASSOC);

// Citim performanțele cu JOIN pe SPORTIVI și COMPETITII
$performante = $pdo->query("SELECT pf.*, s.NUME_SPORTIV, c.DENUMIRE_COMPETITIEI 
                            FROM PERFORMANTE_SPORTIVE pf 
                            JOIN SPORTIVI s ON pf.CNP_SPORTIV = s.CNP_SPORTIV 
                            JOIN COMPETITII c ON pf.NR_COMPETITIE = c.NR_COMPETITIE 
                            ORDER BY pf.SCORUL_OBTINUT DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Competiții & Performanțe</title>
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

    <h2>1. Adaugă Competiție</h2>
    <form action="adauga.php" method="POST">
        <input type="hidden" name="tip_formular" value="competitie">

        <label>Denumire competiție:</label>
        <input type="text" name="denumire_competitiei" placeholder="ex: Campionatul Național" required>

        <label>Nivel competiție:</label>
        <select name="nivel_competitie" required>
            <option value="Local">Local</option>
            <option value="Național">Național</option>
            <option value="Internațional">Internațional</option>
        </select>

        <label>Ramură sportivă:</label>
        <input type="text" name="ramura_sportiva" placeholder="ex: Volei, Atletism" required>

        <label>Locație:</label>
        <input type="text" name="locatie" placeholder="ex: București" required>

        <label>Data și ora desfășurării:</label>
        <input type="datetime-local" name="interval_desfasurare" required>

        <button type="submit">Salvează Competiție</button>
    </form>

    <h3>Lista Competiții</h3>
    <table>
        <tr>
            <th>Nr.</th>
            <th>Denumire</th>
            <th>Nivel</th>
            <th>Ramură</th>
            <th>Locație</th>
            <th>Dată / Oră</th>
            <th>Acțiune</th>
        </tr>
        <?php foreach ($competitii as $c): ?>
        <tr>
            <td><?= htmlspecialchars($c['NR_COMPETITIE']) ?></td>
            <td><?= htmlspecialchars($c['DENUMIRE_COMPETITIEI']) ?></td>
            <td><?= htmlspecialchars($c['NIVEL_COMPETITIE']) ?></td>
            <td><?= htmlspecialchars($c['RAMURA_SPORTIVA']) ?></td>
            <td><?= htmlspecialchars($c['LOCATIE']) ?></td>
            <td><?= htmlspecialchars($c['INTERVAL_DESFASURARE_COMPETITIE']) ?></td>
            <td><a href="sterge.php?tip=competitie&id=<?= $c['NR_COMPETITIE'] ?>" onclick="return confirm('Sigur ștergi?');">Șterge</a></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <hr>

    <h2>2. Înregistrează Performanță Sportivă</h2>
    <form action="adauga.php" method="POST">
        <input type="hidden" name="tip_formular" value="performanta">

        <label>Sportiv:</label>
        <select name="cnp_sportiv" required>
            <option value="">-- Alege sportivul --</option>
            <?php foreach ($sportivi as $s): ?>
                <option value="<?= $s['CNP_SPORTIV'] ?>"><?= htmlspecialchars($s['NUME_SPORTIV']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Competiție:</label>
        <select name="nr_competitie" required>
            <option value="">-- Alege competiția --</option>
            <?php foreach ($competitii as $c): ?>
                <option value="<?= $c['NR_COMPETITIE'] ?>"><?= htmlspecialchars($c['DENUMIRE_COMPETITIEI']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Premiul obținut (Locul):</label>
        <input type="number" name="premiul_obtinut" min="1" max="9" placeholder="ex: 1, 2, 3" required>

        <label>Scorul obținut:</label>
        <input type="number" name="scorul_obtinut" min="0" max="999" required>

        <button type="submit">Salvează Performanță</button>
    </form>

    <h3>Performanțe Sportive</h3>
    <table>
        <tr>
            <th>Sportiv</th>
            <th>Competiție</th>
            <th>Premiu (Loc)</th>
            <th>Scor</th>
            <th>Acțiune</th>
        </tr>
        <?php foreach ($performante as $pf): ?>
        <tr>
            <td><?= htmlspecialchars($pf['NUME_SPORTIV']) ?></td>
            <td><?= htmlspecialchars($pf['DENUMIRE_COMPETITIEI']) ?></td>
            <td>Locul <?= htmlspecialchars($pf['PREMIUL_OBTINUT']) ?></td>
            <td><?= htmlspecialchars($pf['SCORUL_OBTINUT']) ?> pct</td>
            <td><a href="sterge.php?tip=performanta&cnp=<?= $pf['CNP_SPORTIV'] ?>&comp=<?= $pf['NR_COMPETITIE'] ?>" onclick="return confirm('Sigur ștergi?');">Șterge</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>