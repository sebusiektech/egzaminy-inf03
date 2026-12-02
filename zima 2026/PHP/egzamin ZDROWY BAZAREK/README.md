# Zdrowy bazarek – dokumentacja PHP

## 1. Opis projektu

Projekt **„Zdrowy bazarek”** jest stroną internetową napisaną w języku **PHP**, która korzysta z bazy danych **MySQL**.

Program umożliwia:

- pobranie produktów z bazy danych,
- wyświetlenie ich zdjęć,
- wybranie produktu z listy,
- podanie jego wagi,
- pobranie ceny produktu,
- obliczenie wartości zamówienia,
- zapisanie zamówienia w bazie danych.

Głównym plikiem projektu jest:

```text
index.php
```

---

## 2. Połączenie PHP z bazą danych

Na początku kodu PHP wykonywane jest połączenie z bazą danych:

```php
$polaczenie = mysqli_connect("localhost", "root", "", "bazar");
```

Funkcja `mysqli_connect()` służy do połączenia programu PHP z serwerem MySQL.

Podane parametry oznaczają:

| Parametr | Wartość | Znaczenie |
|---|---|---|
| serwer | `localhost` | baza znajduje się na lokalnym komputerze |
| użytkownik | `root` | użytkownik MySQL |
| hasło | `""` | brak hasła |
| baza danych | `bazar` | nazwa używanej bazy |

Połączenie jest zapisane w zmiennej:

```php
$polaczenie
```

Zmienna ta jest później używana przy wykonywaniu zapytań SQL.

---

## 3. Pobieranie produktów

Pierwsze zapytanie SQL znajduje się w kodzie:

```php
$zapytanie = "SELECT nazwa, plik FROM towar LIMIT 10";
```

Zapytanie pobiera z tabeli `towar`:

- `nazwa` – nazwę produktu,
- `plik` – nazwę lub ścieżkę do jego zdjęcia.

`LIMIT 10` powoduje, że zostanie pobranych maksymalnie 10 rekordów.

Zapytanie jest wykonywane za pomocą:

```php
$wynik = mysqli_query($polaczenie, $zapytanie);
```

Funkcja `mysqli_query()` wykonuje zapytanie SQL na wcześniej utworzonym połączeniu.

---

## 4. Odczytywanie wyników zapytania

Do odczytywania kolejnych rekordów wykorzystywana jest pętla `while`:

```php
while ($wiersz = mysqli_fetch_array($wynik)) {
    echo "<img src='" . $wiersz['plik'] . "' alt='" . $wiersz['nazwa'] . "' height='150px'>";
}
```

Funkcja:

```php
mysqli_fetch_array()
```

pobiera kolejny rekord z wyniku zapytania i zapisuje go do zmiennej:

```php
$wiersz
```

Dane można następnie odczytać za pomocą nazw pól, np.:

```php
$wiersz['nazwa']
$wiersz['plik']
```

W tym przypadku PHP tworzy kod HTML wyświetlający zdjęcie produktu.

---

## 5. Pobieranie produktów do formularza

Kolejne zapytanie pobiera identyfikator oraz nazwę wszystkich produktów:

```php
$zapytanie = "SELECT id, nazwa FROM towar";
```

Następnie wykonywane jest:

```php
$wynik = mysqli_query($polaczenie, $zapytanie);
```

Wyniki są odczytywane za pomocą pętli:

```php
while ($wiersz = mysqli_fetch_array($wynik)) {
    echo "<option value='" . $wiersz['id'] . "'>" . $wiersz['nazwa'] . "</option>";
}
```

PHP tworzy w ten sposób elementy listy wyboru:

```html
<option>
```

Przykładowo:

```html
<option value="1">Jabłko</option>
<option value="2">Marchew</option>
<option value="3">Banan</option>
```

Wartość `value` zawiera identyfikator produktu z bazy danych.

---

## 6. Formularz i metoda POST

Formularz został zapisany w kodzie HTML znajdującym się w pliku PHP:

```html
<form action="index.php" method="post">
```

Oznacza to, że po kliknięciu przycisku **„Zamów”** dane zostaną wysłane do pliku:

```text
index.php
```

Dane są przesyłane metodą:

```text
POST
```

Formularz wysyła dwie wartości:

```html
<select id="id" name="id">
```

oraz:

```html
<input type="number" name="waga" id="waga">
```

PHP może później odczytać te wartości za pomocą tablicy:

```php
$_POST
```

---

## 7. Sprawdzenie przesłanych danych

Po wysłaniu formularza wykonywany jest warunek:

```php
if(isset($_POST['waga'], $_POST['id'])){
```

Funkcja:

```php
isset()
```

sprawdza, czy podane elementy istnieją.

W tym przypadku sprawdzane jest, czy formularz przesłał:

- `waga`,
- `id`.

---

## 8. Pobranie danych z formularza

Dane przesłane metodą POST są pobierane za pomocą:

```php
$id = (int)$_POST['id'];
$waga = (int)$_POST['waga'];
```

Operator:

```php
(int)
```

konwertuje otrzymaną wartość na liczbę całkowitą.

Dzięki temu:

```php
$id
```

zawiera identyfikator wybranego produktu, a:

```php
$waga
```

zawiera podaną przez użytkownika wagę.

---

## 9. Sprawdzenie poprawności danych

Program sprawdza, czy identyfikator produktu oraz waga są większe od zera:

```php
if($id > 0 && $waga > 0){
```

Operator:

```text
&&
```

oznacza logiczne **AND**.

Warunek zostanie spełniony tylko wtedy, gdy:

```text
id > 0
```

oraz:

```text
waga > 0
```

---

## 10. Pobranie wybranego produktu

Jeżeli dane są poprawne, PHP wykonuje zapytanie:

```php
$zapytanie = "SELECT rodzaj, nazwa, cena FROM towar WHERE id = $id";
```

Zapytanie pobiera z tabeli `towar`:

- `rodzaj`,
- `nazwa`,
- `cena`.

Warunek:

```sql
WHERE id = $id
```

powoduje pobranie tylko produktu o identyfikatorze wybranym przez użytkownika.

Następnie zapytanie jest wykonywane:

```php
$wynik = mysqli_query($polaczenie, $zapytanie);
```

---

## 11. Pobranie rekordu z bazy

Po wykonaniu zapytania program pobiera znaleziony rekord:

```php
$wiersz = mysqli_fetch_array($wynik);
```

Następnie sprawdzane jest, czy rekord został znaleziony:

```php
if ($wiersz){
```

Jeżeli produkt istnieje, jego dane są przypisywane do zmiennych:

```php
$nazwa = $wiersz['nazwa'];
$rodzaj = $wiersz['rodzaj'];
```

Cena jest pobierana i używana do obliczenia wartości zamówienia.

---

## 12. Obliczanie ceny

Wartość zamówienia jest obliczana za pomocą:

```php
$cena = $wiersz['cena'] * $waga;
```

Program pobiera cenę jednego kilograma produktu i mnoży ją przez wagę podaną przez użytkownika.

Przykład:

```text
Cena: 5 zł/kg
Waga: 4 kg

5 × 4 = 20 zł
```

Wynik zostaje zapisany w zmiennej:

```php
$cena
```

---

## 13. Wyświetlenie wyniku

Po obliczeniu ceny PHP wyświetla komunikat:

```php
echo "<p>" . $rodzaj . " " . $nazwa . " wartość: " . $cena . " zł</p>";
```

Instrukcja:

```php
echo
```

służy do wyświetlania treści na stronie.

Przykładowy wynik:

```text
owoc Jabłko wartość: 20 zł
```

---

## 14. Dodanie zamówienia do bazy

Po obliczeniu ceny wykonywane jest zapytanie `INSERT`:

```php
$zapytanie = "INSERT INTO zamowienie (id_towar, id_sklep, liczba_kg) 
VALUES ($id, 2, $waga)";
```

Zapytanie dodaje nowy rekord do tabeli:

```text
zamowienie
```

Zapisywane są:

```text
id_towar → identyfikator wybranego produktu
id_sklep → identyfikator sklepu
liczba_kg → podana waga
```

Zapytanie zostaje wykonane:

```php
mysqli_query($polaczenie, $zapytanie);
```

---

## 15. Zamknięcie połączenia

Na końcu działania PHP połączenie z bazą danych zostaje zamknięte:

```php
mysqli_close($polaczenie);
```

Funkcja `mysqli_close()` kończy połączenie z serwerem MySQL.

---

## 16. Kolejność działania programu

Cały program działa według następującego schematu:

```text
Uruchomienie strony
       ↓
Połączenie z bazą danych
       ↓
Pobranie 10 produktów
       ↓
Wyświetlenie zdjęć
       ↓
Pobranie produktów do listy
       ↓
Użytkownik wybiera produkt
       ↓
Użytkownik podaje wagę
       ↓
Wysłanie formularza metodą POST
       ↓
Sprawdzenie danych
       ↓
Pobranie ceny produktu
       ↓
Obliczenie wartości zamówienia
       ↓
Wyświetlenie wyniku
       ↓
Zapis zamówienia w bazie
       ↓
Zamknięcie połączenia z bazą
```

---

## 17. Kwerendy SQL

W projekcie wykorzystano cztery podstawowe kwerendy.

### SELECT – wyświetlenie produktów

```sql
SELECT nazwa, plik FROM towar LIMIT 10;
```

### SELECT – pobranie listy produktów

```sql
SELECT id, nazwa FROM towar;
```

### SELECT – pobranie wybranego produktu

```sql
SELECT rodzaj, nazwa, cena FROM towar WHERE id = 1;
```

W kodzie PHP wartość `1` jest zastępowana przez zmienną `$id`.

### INSERT – zapis zamówienia

```sql
INSERT INTO zamowienie (id_towar, id_sklep, liczba_kg)
VALUES (1, 2, 20);
```

W kodzie PHP wartości są pobierane ze zmiennych:

```php
$id
$waga
```

---

## 18. Najważniejsze funkcje PHP wykorzystane w projekcie

| Funkcja / element | Zastosowanie |
|---|---|
| `mysqli_connect()` | połączenie z bazą danych |
| `mysqli_query()` | wykonanie zapytania SQL |
| `mysqli_fetch_array()` | pobranie rekordu z wyniku zapytania |
| `mysqli_close()` | zamknięcie połączenia |
| `isset()` | sprawdzenie, czy zmienna istnieje |
| `(int)` | konwersja wartości na liczbę całkowitą |
| `echo` | wyświetlanie informacji na stronie |
| `$_POST` | pobieranie danych wysłanych formularzem |
| `if` | sprawdzanie warunków |
| `while` | wykonywanie instrukcji dla kolejnych rekordów |

---

## 19. Podsumowanie

Kod PHP odpowiada za całą logikę działania strony. Program komunikuje się z bazą danych MySQL, pobiera informacje o produktach, obsługuje formularz, oblicza wartość zamówienia oraz zapisuje zamówienie w tabeli `zamowienie`.

Najważniejszymi elementami PHP w projekcie są:

- połączenie z bazą danych,
- wykonywanie zapytań SQL,
- odczytywanie wyników,
- obsługa danych z formularza,
- instrukcje warunkowe,
- pętla `while`,
- obliczenie ceny,
- zapis danych do bazy.