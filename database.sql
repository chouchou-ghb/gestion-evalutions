CREATE DATABASE IF NOT EXISTS dss_guelma CHARACTER SET utf8mb4;
USE dss_guelma;
DROP TABLE IF EXISTS evaluations, students, specializations, criteria;
CREATE TABLE students (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(120));
CREATE TABLE specializations (id INT AUTO_INCREMENT PRIMARY KEY, code VARCHAR(10) NOT NULL, name VARCHAR(120) NOT NULL);
CREATE TABLE criteria (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, type ENUM('max','min') NOT NULL, weight DECIMAL(4,2) NOT NULL);
CREATE TABLE evaluations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL, specialization_id INT NOT NULL, criterion_id INT NOT NULL,
  score TINYINT NOT NULL CHECK (score BETWEEN 1 AND 10),
  UNIQUE KEY uq_eval (student_id, specialization_id, criterion_id),
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  FOREIGN KEY (specialization_id) REFERENCES specializations(id) ON DELETE CASCADE,
  FOREIGN KEY (criterion_id) REFERENCES criteria(id) ON DELETE CASCADE
);
INSERT INTO specializations (code,name) VALUES ('P1','Artificial Intelligence'),('P2','Cybersecurity'),('P3','Data Science'),('P4','Information Systems and Software Engineering');
INSERT INTO criteria (name,type,weight) VALUES ('Programming','max',0.20),('Mathematics','max',0.15),('Alignment with the student''s competencies','max',0.20),('Career opportunities','max',0.20),('Difficulty','min',0.10),('Personal interest','max',0.15);
INSERT INTO students (name,email) VALUES ('Exemple Étudiant','etudiant@univ-guelma.dz');
INSERT INTO evaluations (student_id,specialization_id,criterion_id,score) VALUES
(1,1,1,7),(1,1,2,9),(1,1,3,8),(1,1,4,9),(1,1,5,8),(1,1,6,9),
(1,2,1,7),(1,2,2,6),(1,2,3,7),(1,2,4,8),(1,2,5,7),(1,2,6,6),
(1,3,1,7),(1,3,2,9),(1,3,3,8),(1,3,4,9),(1,3,5,7),(1,3,6,8),
(1,4,1,9),(1,4,2,5),(1,4,3,8),(1,4,4,8),(1,4,5,5),(1,4,6,7);
