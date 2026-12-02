let trojkat = document.getElementById("trojkat");
let prostokat = document.getElementById("prostokat");
let oblicz = document.getElementById("oblicz");
let wynik = document.getElementById("wynik");
let obraz = document.getElementById("obraz");

let wybranaFigura = "trojkat";

trojkat.addEventListener("click", function(){
    obraz.src = "1d.bmp";
    wybranaFigura = "trojkat";
});

prostokat.addEventListener("click", function(){
    obraz.src = "2d.bmp";
    wybranaFigura = "prostokat";
});

oblicz.addEventListener("click", function(){
    const a = parseFloat(document.getElementById("bok-podstawa").value);
    const b = parseFloat(document.getElementById("bok-wysokosc").value);

    if(isNaN(a) || isNaN(b)){
        wynik.innerHTML = "Wprowadź poprawne liczby!";    //Można ale nie trzeba!
        return;
    }

    let pole = 0;

    if(wybranaFigura === "trojkat"){
        pole = (a * b) / 2;
        wynik.innerHTML = pole;
    }
    else if(wybranaFigura === "prostokat"){
        pole = a * b;
        wynik.innerHTML = pole;
    }
});