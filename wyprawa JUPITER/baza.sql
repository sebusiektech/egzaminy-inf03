-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Wersja serwera: 10.4.32-MariaDB
-- Wersja PHP: 8.2.12
--
-- Arkusz próbny INF.03 – „Wyprawa Odyssey 11”

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Baza danych: `odyssey`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `funkcje`
--

CREATE TABLE `funkcje` (
  `id` int(10) UNSIGNED NOT NULL,
  `nazwa` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Zrzut danych tabeli `funkcje`
--

INSERT INTO `funkcje` (`id`, `nazwa`) VALUES
(1, 'Dowódca (CDR)'),
(2, 'Pilot (PLT)'),
(3, 'Nawigator'),
(4, 'Inżynier pokładowy (FE)'),
(5, 'Lekarz pokładowy'),
(6, 'Specjalista ds. łączności'),
(7, 'Oficer naukowy (SO)'),
(8, 'Specjalista misji (MS)');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `misje`
--

CREATE TABLE `misje` (
  `id` int(10) UNSIGNED NOT NULL,
  `nazwa` varchar(30) NOT NULL,
  `cel` varchar(30) DEFAULT NULL,
  `rok_startu` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Zrzut danych tabeli `misje`
--

INSERT INTO `misje` (`id`, `nazwa`, `cel`, `rok_startu`, `status`) VALUES
(1, 'Odyssey 8', 'Mars', 2005, 'zakończona'),
(2, 'Odyssey 9', 'Jowisz', 2007, 'zakończona'),
(3, 'Odyssey 10', 'Saturn', 2009, 'zakończona'),
(4, 'Odyssey 11', 'Jowisz', 2011, 'zakończona'),
(5, 'Odyssey 12', 'Jowisz', 2027, 'planowana');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `zaloga`
--

CREATE TABLE `zaloga` (
  `id` int(10) UNSIGNED NOT NULL,
  `imie` varchar(30) NOT NULL,
  `nazwisko` varchar(40) NOT NULL,
  `kryptonim` varchar(30) DEFAULT NULL,
  `id_funkcji` int(10) UNSIGNED NOT NULL,
  `id_misji` int(10) UNSIGNED NOT NULL,
  `powrot` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Zrzut danych tabeli `zaloga`
--

INSERT INTO `zaloga` (`id`, `imie`, `nazwisko`, `kryptonim`, `id_funkcji`, `id_misji`, `powrot`) VALUES
(1, 'Adam', 'Kowal', 'Mrówka', 1, 1, 1),
(2, 'Case D.', 'Baker', 'CaseOh', 1, 4, 1),
(3, 'Beata', 'Sowa', 'Iskra', 2, 1, 1),
(4, 'Krzysztof', 'Lewandowski', 'Orzeł', 1, 2, 1),
(5, 'Darren', 'Watkins Jr.', 'IShowSpeed', 4, 4, 0),
(6, 'Igor', 'Wilk', 'Radar', 3, 1, 1),
(7, 'Natalia', 'Dudek', 'Strzała', 2, 2, 1),
(8, 'Karolina', 'Mróz', 'Lodowa', 1, 3, 1),
(9, 'Forrest', 'Waldron', 'KreekCraft', 2, 4, 0),
(10, 'Dorota', 'Pawlak', 'Bursztyn', 4, 1, 1),
(11, 'Robert', 'Sikora', 'Gwiazdor', 3, 2, 1),
(12, 'Bartosz', 'Kaczmarek', 'Turbo', 2, 3, 1),
(13, 'Joseph J.', 'Bartolozzi', 'Joe Bartolozzi', 7, 4, 0),
(14, 'Agnieszka', 'Wójcik', 'Iglica', 5, 2, 1),
(15, 'Monika', 'Grabowska', 'Gwiazdka', 3, 3, 1),
(16, 'Mateo', 'O Algo', 'O. Algo', 8, 4, 0),
(17, 'Michał', 'Zając', 'Szyfr', 6, 2, 1),
(18, 'Łukasz', 'Pietrzak', 'Spawacz', 4, 3, 0),
(19, 'Anna', 'Witkowska', 'Aspiryna', 5, 1, 1),
(20, 'Jan', 'Krawczyk', 'Antena', 7, 2, 1);

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `funkcje`
--
ALTER TABLE `funkcje`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `misje`
--
ALTER TABLE `misje`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `zaloga`
--
ALTER TABLE `zaloga`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_funkcji` (`id_funkcji`),
  ADD KEY `id_misji` (`id_misji`);

--
-- AUTO_INCREMENT dla zrzuconych tabel
--

--
-- AUTO_INCREMENT dla tabeli `funkcje`
--
ALTER TABLE `funkcje`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT dla tabeli `misje`
--
ALTER TABLE `misje`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT dla tabeli `zaloga`
--
ALTER TABLE `zaloga`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Ograniczenia dla zrzutów tabel
--

--
-- Ograniczenia dla tabeli `zaloga`
--
ALTER TABLE `zaloga`
  ADD CONSTRAINT `zaloga_ibfk_1` FOREIGN KEY (`id_funkcji`) REFERENCES `funkcje` (`id`),
  ADD CONSTRAINT `zaloga_ibfk_2` FOREIGN KEY (`id_misji`) REFERENCES `misje` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
