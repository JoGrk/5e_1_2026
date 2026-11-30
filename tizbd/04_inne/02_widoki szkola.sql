

-- Szkoła dysponuje danymi zawartymi w trzech plikach: uczniowie.txt, oceny.txt, przedmioty.txt.

-- • Plik uczniowie.txt zawiera następujące dane o uczniach: idUcznia, nazwisko, imie, ulica, dom, idKlasy.

-- • Plik oceny.txt zawiera dane o ocenach: idUcznia, ocena, data, idPrzedmiotu.

-- • Plik przedmioty.txt zawiera dane o przedmiotach: idPrzedmiotu, nazwaPrzedmiotu, nazwisko_naucz, imie_naucz.

-- 1. Z poziomu wiersza poleceń utwórz tabelę uczniowie  (tabela ma pasować do pliku o tej nazwie)

CREATE TABLE uczniowie(
    IDucznia int primary key AUTO_INCREMENT,
    nazwisko varchar(255),
    imie varchar(255),
    ulica varchar(255),
    dom varchar(255),
    IDklasy varchar(255)
);

-- 2. Z poziomu wiersza poleceń zaimportuj dane do tabeli uczniowie

LOAD DATA LOCAL INFILE 'C:\\xampp\\htdocs\\5e_1\\tizbd\\04_inne\\uczniowie.txt'
INTO TABLE uczniowie
FIELDS TERMINATED BY ';'
LINES TERMINATED BY '\n'
IGNORE 1 LINES;

-- 3.  zaimportuj tabelę oceny oraz przedmioty  z poziomu phpMyAdmin 

-- 4. Sprawdź strukturę zaimportowanych tabel. Jeśli trzeba, popraw typy danych.


-- 5. Z poziomu wiersza poleceń

-- dodaj do tabeli oceny pole idOceny,
-- określi klucz podstawowy na tym polu, pole typu całkowitego, autonumerowane.
-- dodai do tabeli przedmioty indeks na polu nazwaPrzedmiotu

ALTER TABLE oceny
ADD COLUMN IDOceny INT PRIMARY KEY AUTO_INCREMENT;

CREATE INDEX przedmiot_idx ON 5e_1_szkola.przedmioty(nazwaPrzedmiotu);

-- 6.  Z poziomu phpMyAdmin wyeksportuj do pliku uczniowie.csv imiona i nazwiska uczniów z wszystkich klas pierwszych posortowane rosnąco według klas, następnie według nazwisk. Dane oddziel znakiem tabulatora, pierwszy wiersz powinien zawierać nazwy pól.

SELECT 
    imie,
    nazwisko
FROM uczniowie
WHERE idKlasy LIKE '1%'
ORDER BY idKlasy, nazwisko;

-- 7. Utwórz widok OcenyUczniowie z polami idUcznia, imie, nazwisko, idKlasy, ocena

create view OcenyUczniowie as 
SELECT 
idUcznia,
imie,
nazwisko,
idKlasy,
ocena
FROM uczniowie
inner join oceny using(idUcznia);

-- 8. Korzystając z widoku wyświetl nazwisko, imię, klasę oraz średnią ocen osoby, która osiągnęła najwyższą średn ią ocen w całej szkole

-- 9. Utwórz widok przedmiotySrednie obliczający średnią ocenę dla każdego idPrzedmiotu

-- 10. Korzystając z widoku przedmiotySrednie i tabeli przedmioty wyświetl nazwy dwóch przedmiotów, które mają najwyższe średnie

-- -------------------------------------------------------

 

-- a)
-- Poza rejonem szkoły leżą ulice Worcella oraz Sportowa. Podaj, ilu uczniów mieszka poza
-- rejonem szkoły (czyli na jednej z tych dwóch ulic).
-- b)
-- Wypisz wszystkie oceny ucznia Jana Augustyniaka z języka polskiego.
-- c)
-- Oblicz, ile dziewcząt i ilu chłopców jest w poszczególnych klasach. Wynik przedstaw
-- w postaci zestawienia: idKlasy, liczba dziewcząt, liczba chłopców. Załóż, że imiona
-- dziewcząt (i tylko dziewcząt) kończą się na literę a.
-- d)
-- Utwórz zestawienie dla klasy 2a zawierające nazwy przedmiotów i średnie ocen klasy
-- z tych przedmiotów (średnie podaj z zaokrągleniem do dwóch miejsc po przecinku)
-- Zestawienie posortuj nierosnąco według średnich ocen.
-- e)
-- Utwórz zestawienie uporządkowane alfabetycznie według nazwisk zawierające wykaz
-- osób z klasy 2c, które w kwietniu 2009 roku otrzymały oceny niedostateczne (imię,
-- nazwisko, przedmiot).
-- f)
-- Podaj nazwisko, imię, klasę oraz średnią ocen osoby, która osiągnęła najwyższą średnią
-- ocen w całej szkole (jest tylko jedna taka osoba).
 