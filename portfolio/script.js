
function validateForm() {

    // Werte aus Formular auslesen
    let name = document.forms["kontaktForm"]["name"].value;
    let email = document.forms["kontaktForm"]["email"].value;
    let nachricht = document.forms["kontaktForm"]["nachricht"].value;

    // Prüfen ob Felder leer sind
    if (name == "" || email == "" || nachricht == "") {
        alert("Bitte alle Felder ausfüllen!");
        return false;
    }

    // Prüfen ob E-Mail ein @ enthält
    if (!email.includes("@")) {
        alert("Bitte gültige E-Mail eingeben!");
        return false;
    }

    // Formular darf gesendet werden
    return true;
}