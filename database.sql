CREATE DATABASE ai_system;
USE ai_system;

CREATE TABLE subjects(
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(10),
  name VARCHAR(100),
  difficulty INT
);

CREATE TABLE tasks(
  id INT AUTO_INCREMENT PRIMARY KEY,
  subject VARCHAR(100),
  type VARCHAR(50),
  due_date DATE
);

CREATE TABLE users(
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  password VARCHAR(50)
);