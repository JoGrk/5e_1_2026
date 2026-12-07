-- 1. Wyświetl rating, tytul i ocenę książki: jeśli rating jest > 4, to "dobra" , w przeciwnym wypadku "przeciętna", autora

SELECT
    rating,
    title,
    CASE
        WHEN rating > 4 THEN "dobra"
        ELSE "przeciętna"
    END AS ocena,
    author
FROM ksiazki;

-- 2.  >4.2 bardzo dobra, pomiędzy 3.8 a 4.3 dobra, poniżej przeciętna

SELECT rating, title,
    CASE 
        WHEN rating > 4.2 THEN "bardzo dobra"
        WHEN rating BETWEEN 3.8 AND 4.2 THEN "dobra"
    ELSE "przeciętna"
    END AS ocena, author
FROM ksiazki;
-- IF(warunek, wartość_jeśli_prawda , wartość_jeśli_fałsz)
-- 3. to co w zadaniu 1, ale z wykorzystaniem instrukcji IF

SELECT
    rating,
    title,
    IF(rating>4,"dobra","przeciętna"),
    author
FROM ksiazki;

-- 4. Ile mamy książek dobrych, ale ile mniej dobrych? (granicą niech będzie rating 4)

SELECT id, 
    CASE
    WHEN rating > 4 THEN "dobra"
    ELSE "mniej dobra"
    END AS ocena
FROM ksiazki;

create view oceny as 
    SELECT id, 
    CASE
    WHEN rating > 4 THEN "dobra"
    ELSE "mniej dobra"
    END AS ocena
FROM ksiazki;


SELECT COUNT(id), ocena
FROM oceny
GROUP BY ocena;

SELECT
    IF(rating > 4,'dobra','mniej dobra') AS ocena,
    COUNT(*) AS liczba
FROM ksiazki
GROUP BY ocena;

CREATE VIEW oceny
SELECT
    IF(rating > 4,'dobra','mniej dobra') AS ocena,
    COUNT(*) AS liczba
FROM ksiazki
GROUP BY ocena;