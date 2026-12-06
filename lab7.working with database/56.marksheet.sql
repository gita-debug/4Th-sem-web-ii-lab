USE college_db1;
CREATE TABLE student_marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    english INT,
    account INT,
    economics INT,
    computer INT,
    statistics INT,
    FOREIGN KEY (student_id) REFERENCES students(id)
);
INSERT INTO student_marks
(student_id, english, account, economics, computer, statistics)
VALUES
(1, 75, 80, 70, 85, 90),
(2, 65, 70, 75, 80, 85),
(3, 55, 60, 65, 70, 75);
SELECT * FROM student_marks;