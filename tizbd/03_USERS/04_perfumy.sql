-- 1. Utwórz bazę perfumy i zaimportuj tabele marki.txt perfumy.txt i skład.txt (2019)

USE 5e_1_perfumy;

-- 2. Utwórz użytkownika edytor z prawami do modyfikowania, usuwania i wstawiania danych we wszystkich tabelach bazy danych perfumy.

CREATE user edytor1@localhost;

grant insert, delete, update on 5e_1_perfumy.* to edytor1@localhost;
grant select on 5e_1_perfumy.* to edytor1@localhost;
-- 3. Utwórz użytkownika selektor z prawami do wyszukiwania danych w tabeli perfumy z hasłem 1234

CREATE USER 'selektor1'@'localhost' IDENTIFIED BY '1234';

GRANT SELECT ON 5e_1_perfumy.perfumy TO 'selektor1'@'localhost';

-- 4. Nadaj hasło użytkownikowi edytor 1234 oraz użytkownikowi selektor 5678
SET PASSWORD FOR edytor1@localhost = PASSWORD('1234');
SET PASSWORD FOR 'selektor1'@'localhost' = PASSWORD('5678');
-- 5. Odbierz użytkownikowi edytor prawo do usuwania danych z wszystkich tabel

REVOKE DELETE ON 5e_1_perfumy.* FROM edytor1@localhost;

-- 6. Sprawdź uprawnienia:

 

-- A. zaloguj się jako edytor i  zmień cenę perfum o id p_1 na 400 (powinno się udać)
UPDATE perfumy
SET CENA = 400
WHERE id_perfum = 'p_1';
-- B. z poziomu konta edytor usuń wszystkie składniki perfum o id p_1 (nie powinno się udać)

DELETE FROM sklad
WHERE id_perfum = 1;

GRANT DELETE 

-- C. zaloguj się jako selektor i wyszukaj wszystkie perfumy o cenie 400  (powinno się udać)

SELECT *
FROM perfumy
WHERE cena = 400;

-- D. z poziomu konta selektor wyszukaj wszystkie składniki perfum o id p_1 (nie powinno się udać)

SELECT 
-- ------------------------------------

-- CREATE ROLE 'app_developer', 'app_read', 'app_write';
-- GRANT ALL ON app_db.* TO 'app_developer';
-- GRANT 'app_developer' TO 'dev1'@'localhost';
-- REVOKE INSERT, UPDATE, DELETE ON app_db.* FROM 'app_write';
 

-- 7. Dodaj rolę usuwanie

CREATE ROLE 'usuwanie1';

-- 8. Nadaj prawo do usuwania danych z wszystkich tabel dla roli usuwanie

GRANT DELETE, SELECT ON 5e_1_perfumy.* TO 'usuwanie1';

-- 9. Dodaj użytkownika selektor oraz edytor do roli usuwanie

GRANT 'usuwanie1' TO 'selektor1'@'localhost';

GRANT 'usuwanie1' TO 'edytor1'@'localhost';

-- 10. Sprawdź czy selektor oraz edytor mają prawa do usuwania danych z bazy (usuń skład perfum p_2 oraz p_3)

DELETE FROM sklad
WHERE id_perfum = 'p_2' OR id_perfum = 'p_3';

-- 11. Odmów selektorowi praw do usuwania (deny) z tabeli skład i sprawdź ponownie jego prawa do usuwania