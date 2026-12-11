document.addEventListener("DOMContentLoaded", function () {
    const formSportiv = document.getElementById("formSportiv");
    const eroareSportiv = document.getElementById("eroareSportiv");

    if (formSportiv) {
        formSportiv.addEventListener("submit", function (event) {
            eroareSportiv.textContent = "";

            const cnp = document.getElementById("cnp_sportiv").value.trim();
            const inaltime = parseInt(document.getElementById("inaltime").value, 10);
            const greutate = parseInt(document.getElementById("greutate").value, 10);

            // Verificăm ca CNP-ul să aibă exact 13 cifre
            if (!/^\d{13}$/.test(cnp)) {
                event.preventDefault();
                eroareSportiv.textContent = "CNP-ul trebuie să conțină exact 13 cifre!";
                return;
            }

            // Verificăm intervale realiste pentru înălțime și greutate
            if (isNaN(inaltime) || inaltime < 100 || inaltime > 250) {
                event.preventDefault();
                eroareSportiv.textContent = "Introdu o înălțime validă (între 100 și 250 cm).";
                return;
            }

            if (isNaN(greutate) || greutate < 30 || greutate > 200) {
                event.preventDefault();
                eroareSportiv.textContent = "Introdu o greutate validă (între 30 și 200 kg).";
                return;
            }
        });
    }
});