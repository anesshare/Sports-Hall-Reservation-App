// Funkcija za validaciju forme
const validateForm = (event) =>{
  
    const fname = document.querySelector('input[name="fname"]').value;
    const lname = document.querySelector('input[name="lname"]').value;
    const pass = document.querySelector('input[name="pass"]').value;
    const mail = document.querySelector('input[name="mail"]').value;
    const club = document.querySelector('input[name="club"]').value;
    const sport = document.querySelector('select[name="sport"]').value;

   
    let isValid = true;

    if (fname.trim() === '') {
        alert('Ime je obavezno.');
        isValid = false;
    }
    if (lname.trim() === '') {
        alert('Prezime je obavezno.');
        isValid = false;
    }
    if (pass.trim() === '') {
        alert('Password je obavezan.');
        isValid = false;
    }
    const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    if (!emailPattern.test(mail)) {
        alert('Unesite validan email.');
        isValid = false;
    }
    if (club.trim() === '') {
        alert('Ime kluba je obavezno.');
        isValid = false;
    }
    if (sport === '') {
        alert('Morate odabrati sport.');
        isValid = false;
    }
    if (!isValid) {
        event.preventDefault();
    }
}
document.querySelector('.forma').addEventListener('submit', validateForm);
