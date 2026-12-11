# Management Club Sportiv — Aplicație Web Full-Stack

Aplicație web de tip CRUD dezvoltată pentru gestionarea activității unui club sportiv (antrenori, sportivi, programe de antrenament, inventar echipamente, competiții, performanțe, istoric medical și profiluri sportive).

## Tehnologii utilizate
* **Frontend:** HTML5, CSS3 (Grid & Flexbox), JavaScript (validare formulare pe client)
* **Backend:** PHP 8 (PDO, Prepared Statements pentru prevenirea SQL Injection)
* **Bază de date:** MySQL / MariaDB (schemă relațională normalizată cu 8 tabele, relații 1:1, 1:N și M:N)
* **Mediu local:** XAMPP (Apache + MySQL)

## Structura aplicației
* `database.sql` — Scriptul SQL pentru crearea celor 8 tabele și a constrângerilor de integritate (`NOT NULL`, `PRIMARY KEY`, `FOREIGN KEY`).
* `db.php` — Configurarea conexiunii la baza de date prin PDO.
* `index.php` — Gestionarea antrenorilor și a sportivilor asociați.
* `antrenamente_echipamente.php` — Programarea antrenamentelor și evidența echipamentelor.
* `competitii_performante.php` — Administrarea competițiilor și a rezultatelor obținute (tabela asociativă `PERFORMANTE_SPORTIVE`).
* `medical_profil.php` — Evidența dosarelor medicale și a profilurilor sportive individuale (relație 1:1).
* `adauga.php` & `sterge.php` — Logica backend pentru operațiile de inserare și ștergere securizată.
* `script.js` — Validarea datelor în browser (format CNP 13 cifre, intervale valide pentru datele antropometrice).
* `design.css` — Stilizarea unitară a interfeței.

## Instalare și rulare locală
1. Copiază folderul proiectului în directorul `htdocs` din XAMPP.
2. Pornește modulele **Apache** și **MySQL** din XAMPP Control Panel.
3. Creează baza de date `management_club_sportiv` în `phpMyAdmin` și importă/rulează fișierul `database.sql`.
4. Accesează în browser `http://localhost/management_club_sportiv/index.php`.