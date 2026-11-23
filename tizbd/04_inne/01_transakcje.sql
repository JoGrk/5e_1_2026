-- 1.  Utwórz tabelę Dane z jednym polem typu int o nazwie numer . 

CREATE TABLE Dane (
    numer INT
);

-- 2. Zapisz w tabeli liczbę 10.

INSERT INTO Dane
VALUES
(10);

-- 3.  rozpocznij transakcję  

START TRANSACTION;

-- 4. Zmień liczbę na 20

UPDATE Dane
SET numer = 20
WHERE numer = 10;

-- 5. Wycofaj się z transakcji. 

ROLLBACK;

-- 6. jaka jest zawartość tabeli Dane?

10

-- 7. rozpocznij transakcję

START TRANSACTION;

-- 8. zmień liczbę na 30

UPDATE Dane
SET numer = 30
WHERE numer = 10;

-- 9. zatwierdź transakcję
COMMIT;

-- 10. Jaka jest zawartość tabeli Dane?

-- -----------------------------

-- 11 Utwórz tabelę statystyki z dwoma polami typu int: numer i kwota. Wpisz dwa wiersze: (1, 10) oraz (2, 20).
CREATE TABLE statystyki(
    numer int,
    kwota int
);
INSERT INTO statystyki
VALUES
    (1, 10),
    (2, 20)
;
DELETE FROM statystyki;
-- 12. Otwórz dwa wiersze okna poleceń Rozpocznij w obu transakcje.
START TRANSACTION;
-- 13. Pokaż zawartość tabeli dane;

-- 14. W pierwszej zmodyfikuj kwotę w wierszu o numerze 1, w drugiej kwotę w wierszu o numerze 2 (udało się? ____ )
UPDATE statystyki
SET kwota = 30
WHERE numer = 1;

UPDATE statystyki
SET kwota = 50
WHERE numer = 2;
-- 15. Zatwierdź transakcję w tym oknie, w którym jest to możliwe. Co się stało w drugim oknie? 

-- 16. Jaka jest zawartość tabeli statystyki?

-- 17. Zatwierdź drugą transakcję. Jaka jest zawartość tabeli statystyki?