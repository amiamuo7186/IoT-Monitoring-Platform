USE iot_platform;


CREATE DATABASE quiz_app;

-- Connect to quiz_app before executing the following statements.

CREATE TABLE questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    text TEXT NOT NULL,
    next_question INT NULL,

    CONSTRAINT fk_next_question
        FOREIGN KEY (next_question)
        REFERENCES questions(id)
        ON DELETE SET NULL
);

CREATE TABLE answers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    text TEXT NOT NULL,
    is_correct BOOLEAN NOT NULL DEFAULT FALSE,
    question_id INT NOT NULL,

    CONSTRAINT fk_question
        FOREIGN KEY (question_id)
        REFERENCES questions(id)
        ON DELETE CASCADE
);

INSERT INTO questions (id, text, next_question) VALUES
(15, 'Which PHP keyword is used to implement an interface?', NULL),
(14, 'What does OOP stand for?', 15),
(13, 'Which method helps prevent SQL injection when using PDO?', 14),
(12, 'What is the purpose of PHP sessions?', 13),
(11, 'Which HTTP method is commonly used to submit form data?', 12),
(10, 'What does MVC stand for?', 11),
(9, 'Which SQL function counts rows?', 10),
(8, 'What is the purpose of a FOREIGN KEY?', 9),
(7, 'Which SQL clause filters records?', 8),
(6, 'Which SQL command retrieves data from a table?', 7),
(5, 'What does PDO stand for?', 6),
(4, 'Which principle allows a class to inherit properties from another class?', 5),
(3, 'What is the purpose of a constructor?', 4),
(2, 'Which keyword is used to declare a class in PHP?', 3),
(1, 'What is PHP?', 2);
  

INSERT INTO answers (text, is_correct, question_id) VALUES

-- Question 1
('A programming language', TRUE, 1),
('A database management system', FALSE, 1),
('An operating system', FALSE, 1),

-- Question 2
('class', TRUE, 2),
('object', FALSE, 2),
('function', FALSE, 2),

-- Question 3
('Initialize an object when it is created', TRUE, 3),
('Delete an object', FALSE, 3),
('Connect to a database automatically', FALSE, 3),

-- Question 4
('Inheritance', TRUE, 4),
('Encapsulation', FALSE, 4),
('Polymorphism', FALSE, 4),

-- Question 5
('PHP Data Objects', TRUE, 5),
('Personal Database Operations', FALSE, 5),
('Programming Data Organization', FALSE, 5),

-- Question 6
('SELECT', TRUE, 6),
('INSERT', FALSE, 6),
('DELETE', FALSE, 6),

-- Question 7
('WHERE', TRUE, 7),
('ORDER BY', FALSE, 7),
('GROUP BY', FALSE, 7),

-- Question 8
('Create a relationship between two tables', TRUE, 8),
('Delete all records from a table', FALSE, 8),
('Sort records alphabetically', FALSE, 8),

-- Question 9
('COUNT()', TRUE, 9),
('SUM()', FALSE, 9),
('AVG()', FALSE, 9),

-- Question 10
('Model View Controller', TRUE, 10),
('Main Variable Class Object', FALSE, 10),
('Multiple View Components', FALSE, 10),

-- Question 11
('POST', TRUE, 11),
('GET', FALSE, 11),
('DELETE', FALSE, 11),

-- Question 12
('Store user information across multiple requests', TRUE, 12),
('Create database tables', FALSE, 12),
('Compile PHP code', FALSE, 12),

-- Question 13
('Prepared statements', TRUE, 13),
('echo()', FALSE, 13),
('var_dump()', FALSE, 13),

-- Question 14
('Object-Oriented Programming', TRUE, 14),
('Operational Object Processing', FALSE, 14),
('Organized Output Programming', FALSE, 14),

-- Question 15
('implements', TRUE, 15),
('extends', FALSE, 15),
('interface', FALSE, 15);
