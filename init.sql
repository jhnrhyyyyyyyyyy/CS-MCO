CREATE DATABASE IF NOT EXISTS consultation_system;
USE consultation_system;

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    role ENUM('student','faculty') NOT NULL,
    password VARCHAR(255) NOT NULL
);


CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    faculty_id INT NOT NULL,
    start_datetime DATETIME NOT NULL,
    end_datetime DATETIME NOT NULL,
    status ENUM('pending','approved','cancelled') NOT NULL DEFAULT 'pending',
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (faculty_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE faculty_availability (
    id INT AUTO_INCREMENT PRIMARY KEY,
    faculty_id INT NOT NULL,
    subject VARCHAR(150),
    day_of_week TINYINT NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    slot_duration INT NOT NULL DEFAULT 30,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (faculty_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Users: all password = 'password123'
INSERT INTO users (id,name,email,password,role) VALUES
(1,'Alice Student','alice@student.local','password123','student'),
(2,'Ben Faculty','ben@faculty.local','password123','faculty'),
(3,'Helen Valdez','helen.valdez@faculty.local','password123','faculty'),
(4,'Harold Cabatic','harold.cabatic@faculty.local','password123','faculty'),
(5,'Cliff Owen Pascua','cliff.pascua@faculty.local','password123','faculty'),
(6,'Ninia Dumling','ninia.dumling@faculty.local','password123','faculty'),
(7,'Clarisse Sunio','clarisse.sunio@faculty.local','password123','faculty'),
(8,'Rosemarie Lee','rosemarie.lee@faculty.local','password123','faculty'),
(9,'Harvie Virocel','harvie.virocel@faculty.local','password123','faculty'),
(10,'Arjay Gacula','arjay.gacula@faculty.local','password123','faculty');

-- Sample faculty availability
INSERT INTO faculty_availability (faculty_id,subject,day_of_week,start_time,end_time) VALUES
(3,'Software Engineering',2,'07:30:00','09:00:00'),
(3,'Software Engineering',4,'07:30:00','09:00:00'),
(4,'Networks and Communications',1,'08:00:00','09:00:00'),
(4,'Networks and Communications',5,'08:00:00','09:00:00'),
(5,'Operating Systems',2,'09:00:00','10:00:00'),
(5,'Operating Systems',4,'09:00:00','10:00:00'),
(6,'Programming Languages',1,'10:00:00','12:00:00'),
(5,'Operating Systems',3,'10:00:00','12:00:00'),
(6,'Programming Languages',5,'10:00:00','12:00:00');
