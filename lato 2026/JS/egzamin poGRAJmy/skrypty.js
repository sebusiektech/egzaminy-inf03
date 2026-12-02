function licznik(){
    let liczbaWejsc = localStorage.getItem("licznikWejsc");

    if(liczbaWejsc === null){
        liczbaWejsc = 1;
    }
    else{
        liczbaWejsc = parseInt(liczbaWejsc) + 1;
    }

    localStorage.setItem("licznikWejsc", liczbaWejsc);

    const wynik = document.getElementById("wynik");

    wynik.innerHTML = "Liczba wejść na stronę: "  + liczbaWejsc;
}

licznik();