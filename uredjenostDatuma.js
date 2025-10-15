document.addEventListener("DOMContentLoaded", () => {
    const dateInputs = document.querySelectorAll("input[type='date']");
    const form = document.querySelector("form"); // Selektujte formu

    let terminiValidni = false; // Početno stanje da termini nisu validni dok se ne proveri oba

    dateInputs.forEach(input => {
        input.addEventListener("input", () => {
            const selectedDate = input.value;
            let zauzet = false;

            // Dobijanje drugog inputa (za proveru oba datuma, početni i krajnji)
            const otherInput = (input === dateInputs[0]) ? dateInputs[1] : dateInputs[0];

            // Provera da datum isteka ne može biti pre datuma početka
            if (input === dateInputs[1] && new Date(selectedDate) < new Date(dateInputs[0].value)) {
                input.setCustomValidity("Datum isteka ne može biti pre datuma početka!"); // Postavljanje greske u validaciji
                input.style.backgroundColor = "yellow"; // Promena boje pozadine da bi se prikazala greška
                input.style.color = "black";
            } else {
                input.setCustomValidity(""); // Uklanjanje greske kada su datumi validni
                if (!zauzet) {
                    // Provera da li je datum zauzet
                    zauzetiTermini.forEach(termin => {
                        const startDate = new Date(termin.start);
                        const endDate = new Date(termin.end);
                        const currentDate = new Date(selectedDate);

                        if (currentDate >= startDate && currentDate <= endDate) {
                            zauzet = true; // Ako je datum zauzet, postavimo varijablu na true
                        }
                    });
                }

                // Promena boje i validnosti
                if (zauzet) {
                    input.style.backgroundColor = "red"; // Datum je zauzet, postavljamo crvenu pozadinu
                    input.style.color = "white";
                } else {
                    input.style.backgroundColor = "blue"; // Datum je slobodan, postavljamo plavu pozadinu
                    input.style.color = "white";
                }
            }

            // Provera da li su oba inputa plava i ako jesu, postavljamo terminiValidni na true
            terminiValidni = Array.from(dateInputs).every(input => input.style.backgroundColor === 'blue' && input.validity.valid);
        });
    });

    // Validacija prilikom slanja forme
    form.addEventListener("submit", event => {
        if (!terminiValidni) {
            event.preventDefault(); // Sprečava slanje forme ako nisu svi termini validni
            alert("Izabrani termini nisu dostupni ili su podaci nevažeći. Molimo vas izaberite drugi termin!"); // Prikazuje poruku o grešci
        }
    });
});
