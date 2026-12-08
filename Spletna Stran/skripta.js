
const obrazec = document.querySelector("#main-form");

if (obrazec instanceof HTMLFormElement) {
    obrazec.addEventListener("submit", (dogodek) => {
        dogodek.preventDefault();   //prepreči osvežitev strani

        const podatki = new FormData(obrazec);
        const polja = {
            ime: document.querySelector("#izpis-ime"),
            email: document.querySelector("#izpis-email"),
            tema: document.querySelector("#izpis-tema"),
            sporocilo: document.querySelector("#izpis-sporocilo")
        };

        for (const [imePolja, izpis] of Object.entries(polja)) {  //z zanko kroži po "polja", preveri za napako in izpiše
            if (!(izpis instanceof HTMLElement)) {
                throw new Error(`Manjka element za izpis polja "${imePolja}".`);
            }

            izpis.textContent = String(podatki.get(imePolja) ?? "");
        }

       const rezultat = document.querySelector("#oddano-sporocilo");  //kilče da se v podstran 1 pojavi izpis oddanega sporočila
        if (!(rezultat instanceof HTMLElement)) {
            throw new Error("Napaka");
        }

        rezultat.hidden = false;

        
    });
}

 