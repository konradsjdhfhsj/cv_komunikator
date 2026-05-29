function panel(type) {
    var rej = document.getElementById('rejestracja');
    var log = document.getElementById('logowanie');

    if(type === 'rejestracja') {
        rej.style.display = "block";
        log.style.display = "none";
    }

    if(type === 'logowanie') {
        log.style.display = "block";
        rej.style.display = "none";
    }
}
window.panel = panel;