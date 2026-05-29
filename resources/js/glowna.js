  function Sekcje(type) {

        // ukryj wszystkie
        document.getElementById('profil').style.display = 'none';
        document.getElementById('posty').style.display = 'none';
        document.getElementById('chat').style.display = 'none';

        // pokaż wybraną
        document.getElementById(type).style.display = 'block';
    }

    window.Sekcje = Sekcje;
