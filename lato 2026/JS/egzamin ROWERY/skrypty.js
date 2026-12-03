function skrypt1(){
    let wzrost = document.getElementById("wzrost");
    let wzrost_n = document.getElementById("wzrost_n");

    wzrost_n.value = wzrost.value;
}

function skrypt2(){
    let pwzrost = document.getElementById("wzrost");
    let pwzrost_n = document.getElementById("wzrost_n");
    let typroweru = document.querySelector('input[name="rowery"]:checked');

    const wspolczynnikramy = {
        gorski: 0.26,
        szosa: 0.3,
        trekking: 0.28
    };

    let wzrost = Number(pwzrost_n.value || pwzrost.value);
    let wspolczynnik = wspolczynnikramy[typroweru.value];
    let rozmiarramy = Math.round((wzrost * wspolczynnik) / 2.54);

    document.getElementById("wynik").textContent = `Zalecany rozmiar ramy to: ${rozmiarramy} cali`;
}

function skrypt3(){
    const dzisiejszadata = new Date();
    const dzien = String(dzisiejszadata.getDate()).padStart(2, "0");
    const miesiac = String(dzisiejszadata.getMonth() + 1).padStart(2, "0");
    const rok = dzisiejszadata.getFullYear()

    document.getElementById("data").textContent = `${dzien}.${miesiac}.${rok}`;
}
window.addEventListener("load", skrypt3);