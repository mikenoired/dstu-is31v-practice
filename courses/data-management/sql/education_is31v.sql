CREATE DATABASE IF NOT EXISTS education_is31v
    CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE education_is31v;

CREATE TABLE IF NOT EXISTS Students (
    stud_ID INT UNSIGNED NOT NULL AUTO_INCREMENT,
    no_zk VARCHAR(6) NOT NULL,
    fam VARCHAR(20) NOT NULL,
    im VARCHAR(20) NOT NULL,
    ot VARCHAR(20) NOT NULL,
    spec VARCHAR(7) NOT NULL,
    kurs VARCHAR(1) NOT NULL,
    gr VARCHAR(2) NOT NULL,
    data_r DATE NOT NULL,
    biogr LONGTEXT NULL,
    foto BLOB NULL,
    PRIMARY KEY (stud_ID),
    CONSTRAINT uq_students_record_book UNIQUE (no_zk),
    CONSTRAINT uq_students_full_name UNIQUE (fam, im, ot),
    CONSTRAINT ck_students_record_book CHECK (REGEXP_LIKE(no_zk, '^[0-9]{6}$', 'c')),
    CONSTRAINT ck_students_full_name CHECK (
        TRIM(fam) <> '' AND TRIM(im) <> '' AND TRIM(ot) <> ''
    )
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS Subjects (
    predm_ID INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    cycle VARCHAR(60) NOT NULL,
    hours SMALLINT UNSIGNED NOT NULL,
    dep VARCHAR(100) NOT NULL,
    PRIMARY KEY (predm_ID),
    CONSTRAINT uq_subjects_name UNIQUE (name)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS Uspev (
    stud INT UNSIGNED NOT NULL,
    predm INT UNSIGNED NOT NULL,
    ocenka CHAR(1) NOT NULL,
    data DATE NOT NULL,
    PRIMARY KEY (stud, predm),
    CONSTRAINT fk_uspev_student FOREIGN KEY (stud) REFERENCES Students (stud_ID)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_uspev_subject FOREIGN KEY (predm) REFERENCES Subjects (predm_ID)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE = InnoDB;

DROP TRIGGER IF EXISTS students_constraints_insert;
DROP TRIGGER IF EXISTS students_constraints_update;
DROP TRIGGER IF EXISTS subjects_constraints_insert;
DROP TRIGGER IF EXISTS subjects_constraints_update;
DROP TRIGGER IF EXISTS uspev_constraints_insert;
DROP TRIGGER IF EXISTS uspev_constraints_update;

DELIMITER $$
CREATE TRIGGER students_constraints_insert BEFORE INSERT ON Students
FOR EACH ROW
BEGIN
    IF NOT REGEXP_LIKE(NEW.kurs, '^[1-6]$', 'c') THEN SET NEW.kurs = '0'; END IF;
    IF NOT REGEXP_LIKE(NEW.spec COLLATE utf8mb4_0900_as_cs, '^[А-Яа-яЁё]{1,7}$', 'c')
        THEN SET NEW.spec = '0'; END IF;
    IF NOT REGEXP_LIKE(NEW.gr, '^(0[1-9]|[1-9][0-9])$', 'c')
        THEN SET NEW.gr = '0'; END IF;
END$$

CREATE TRIGGER students_constraints_update BEFORE UPDATE ON Students
FOR EACH ROW
BEGIN
    IF NOT REGEXP_LIKE(NEW.kurs, '^[1-6]$', 'c') THEN SET NEW.kurs = '0'; END IF;
    IF NOT REGEXP_LIKE(NEW.spec COLLATE utf8mb4_0900_as_cs, '^[А-Яа-яЁё]{1,7}$', 'c')
        THEN SET NEW.spec = '0'; END IF;
    IF NOT REGEXP_LIKE(NEW.gr, '^(0[1-9]|[1-9][0-9])$', 'c')
        THEN SET NEW.gr = '0'; END IF;
END$$

CREATE TRIGGER subjects_constraints_insert BEFORE INSERT ON Subjects
FOR EACH ROW
BEGIN
    IF NEW.hours = 0 OR TRIM(NEW.name) = '' OR TRIM(NEW.cycle) = '' OR TRIM(NEW.dep) = '' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Укажите дисциплину, цикл, кафедру и часы (> 0)';
    END IF;
END$$

CREATE TRIGGER subjects_constraints_update BEFORE UPDATE ON Subjects
FOR EACH ROW
BEGIN
    IF NEW.hours = 0 OR TRIM(NEW.name) = '' OR TRIM(NEW.cycle) = '' OR TRIM(NEW.dep) = '' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Укажите дисциплину, цикл, кафедру и часы (> 0)';
    END IF;
END$$

CREATE TRIGGER uspev_constraints_insert BEFORE INSERT ON Uspev
FOR EACH ROW
BEGIN
    IF NEW.ocenka NOT IN ('2', '3', '4', '5') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Оценка должна быть от 2 до 5';
    END IF;
END$$

CREATE TRIGGER uspev_constraints_update BEFORE UPDATE ON Uspev
FOR EACH ROW
BEGIN
    IF NEW.ocenka NOT IN ('2', '3', '4', '5') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Оценка должна быть от 2 до 5';
    END IF;
END$$
DELIMITER ;

START TRANSACTION;
INSERT INTO Students (no_zk, fam, im, ot, spec, kurs, gr, data_r)
VALUES
    ('031201', 'Рябинин', 'Артём', 'Игоревич', 'ИС', '3', '01', '2005-04-12'),
    ('031202', 'Лескова', 'Алина', 'Павловна', 'ИС', '3', '01', '2005-07-26'),
    ('031203', 'Ларионова', 'Софья', 'Алексеевна', 'ИС', '3', '01', '2005-01-19'),
    ('031204', 'Северин', 'Илья', 'Денисович', 'ПИ', '2', '02', '2006-02-02'),
    ('031205', 'Волкова', 'Елена', 'Викторовна', 'ПИ', '2', '02', '2006-08-03')
ON DUPLICATE KEY UPDATE stud_ID = Students.stud_ID;

INSERT INTO Subjects (name, cycle, hours, dep)
VALUES
    ('Базы данных', 'Профессиональный', 108, 'Информационные системы'),
    ('Веб-программирование', 'Профессиональный', 144, 'Информационные системы'),
    ('Математическая статистика', 'Математический', 72, 'Прикладная математика')
ON DUPLICATE KEY UPDATE predm_ID = Subjects.predm_ID;

INSERT INTO Uspev (stud, predm, ocenka, data)
SELECT st.stud_ID, sb.predm_ID, results.ocenka, results.grade_date
FROM (
    SELECT '031201' AS no_zk, 'Базы данных' AS subject_name, '5' AS ocenka, '2026-10-12' AS grade_date
    UNION ALL SELECT '031201', 'Веб-программирование', '4', '2026-10-19'
    UNION ALL SELECT '031201', 'Математическая статистика', '5', '2026-10-26'
    UNION ALL SELECT '031202', 'Базы данных', '4', '2026-10-12'
    UNION ALL SELECT '031202', 'Веб-программирование', '5', '2026-10-19'
    UNION ALL SELECT '031202', 'Математическая статистика', '4', '2026-10-26'
    UNION ALL SELECT '031203', 'Базы данных', '5', '2026-10-12'
    UNION ALL SELECT '031203', 'Веб-программирование', '5', '2026-10-19'
    UNION ALL SELECT '031204', 'Базы данных', '3', '2026-10-13'
    UNION ALL SELECT '031204', 'Математическая статистика', '4', '2026-10-27'
    UNION ALL SELECT '031205', 'Базы данных', '4', '2026-10-13'
    UNION ALL SELECT '031205', 'Математическая статистика', '5', '2026-10-27'
) AS results
JOIN Students AS st ON st.no_zk = results.no_zk
JOIN Subjects AS sb ON sb.name = results.subject_name
ON DUPLICATE KEY UPDATE ocenka = Uspev.ocenka;
COMMIT;

CREATE OR REPLACE SQL SECURITY INVOKER VIEW Students_info AS
SELECT stud_ID,
       no_zk,
       CONCAT(fam, ' ', LEFT(im, 1), '.', LEFT(ot, 1), '.') AS FIO,
       CONCAT(spec, '-', kurs, gr) AS Gruppa
FROM Students;

CREATE OR REPLACE SQL SECURITY INVOKER VIEW Students_uspev AS
SELECT st.no_zk, st.FIO, st.Gruppa, sb.name AS Predmet, u.data, u.ocenka
FROM Uspev AS u
JOIN Students_info AS st ON st.stud_ID = u.stud
JOIN Subjects AS sb ON sb.predm_ID = u.predm;

DROP PROCEDURE IF EXISTS studs;
DELIMITER $$
CREATE PROCEDURE studs (
    IN IN_ZK VARCHAR(6),
    OUT V_ID INT UNSIGNED,
    OUT V_ZK VARCHAR(6),
    OUT V_FIO VARCHAR(25),
    OUT V_GR VARCHAR(25)
)
SQL SECURITY INVOKER
READS SQL DATA
BEGIN
    DECLARE CONTINUE HANDLER FOR NOT FOUND
        SET V_ID = NULL, V_ZK = NULL, V_FIO = NULL, V_GR = NULL;

    SELECT st.stud_ID, st.no_zk, st.FIO, st.Gruppa INTO V_ID, V_ZK, V_FIO, V_GR
    FROM Students_info AS st
    WHERE st.no_zk = IN_ZK;
END$$
DELIMITER ;
