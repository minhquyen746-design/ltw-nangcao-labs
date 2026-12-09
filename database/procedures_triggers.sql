USE ltw_training_db;

DELIMITER //

CREATE TRIGGER IF NOT EXISTS trg_students_after_insert
AFTER INSERT ON students
FOR EACH ROW
BEGIN
    INSERT INTO audit_logs (user_id, action, target_table, target_id, details)
    VALUES (NEW.user_id, 'DB_INSERT_STUDENT', 'students', NEW.id, CONCAT('Inserted student_code=', NEW.student_code));
END//

CREATE TRIGGER IF NOT EXISTS trg_students_after_delete
AFTER DELETE ON students
FOR EACH ROW
BEGIN
    INSERT INTO audit_logs (user_id, action, target_table, target_id, details)
    VALUES (OLD.user_id, 'DB_DELETE_STUDENT', 'students', OLD.id, CONCAT('Deleted student_code=', OLD.student_code));
END//

CREATE PROCEDURE IF NOT EXISTS sp_recalculate_student_gpa(IN p_student_id INT)
BEGIN
    DECLARE v_avg DECIMAL(4,2) DEFAULT 0.00;
    SELECT IFNULL(ROUND(AVG(score) / 2.5, 2), 0.00) INTO v_avg
    FROM enrollments
    WHERE student_id = p_student_id AND score IS NOT NULL;

    UPDATE students SET gpa = LEAST(v_avg, 4.00) WHERE id = p_student_id;
END//

CREATE PROCEDURE IF NOT EXISTS sp_summary_course_scores()
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE v_course_id INT;
    DECLARE v_title VARCHAR(150);
    DECLARE v_avg DECIMAL(4,2);
    DECLARE cur CURSOR FOR
        SELECT c.id, c.title, IFNULL(ROUND(AVG(e.score), 2), 0.00)
        FROM courses c
        LEFT JOIN enrollments e ON c.id = e.course_id
        GROUP BY c.id, c.title;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;

    CREATE TEMPORARY TABLE IF NOT EXISTS tmp_course_summary (
        course_id INT,
        course_title VARCHAR(150),
        avg_score DECIMAL(4,2)
    );
    TRUNCATE TABLE tmp_course_summary;

    OPEN cur;
    read_loop: LOOP
        FETCH cur INTO v_course_id, v_title, v_avg;
        IF done THEN
            LEAVE read_loop;
        END IF;
        INSERT INTO tmp_course_summary VALUES (v_course_id, v_title, v_avg);
    END LOOP;
    CLOSE cur;

    SELECT * FROM tmp_course_summary;
END//

DELIMITER ;
