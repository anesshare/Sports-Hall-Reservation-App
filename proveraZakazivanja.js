const validateEventForm = (event) => {
    const name = document.querySelector('input[name="name"]').value;
    const email = document.querySelector('input[name="email"]').value;
    const phone = document.querySelector('input[name="phone"]').value;
    const eventDate = document.querySelector('input[name="event_date"]').value;

    let isValid = true;

    if (name.trim() === '') {
        alert('Ime i prezime su obavezni.');
        isValid = false;
    }

    if (email.trim() === '') {
        alert('Email adresa je obavezna.');
        isValid = false;
    } else {
        const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
        if (!emailPattern.test(email)) {
            alert('Unesite validnu email adresu.');
            isValid = false;
        }
    }

    if (phone.trim() === '') {
        alert('Naziv događaja je obavezan.');
        isValid = false;
    }

    if (eventDate.trim() === '') {
        alert('Datum događaja je obavezan.');
        isValid = false;
    }

    if (!isValid) {
        event.preventDefault();
    }
};

document.querySelector('.forma').addEventListener('submit', validateEventForm);
