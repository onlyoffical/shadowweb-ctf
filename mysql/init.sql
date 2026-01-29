CREATE DATABASE shadowdb;
USE shadowdb;

CREATE USER 'shadow'@'%' IDENTIFIED BY 'shadowpass';
GRANT ALL PRIVILEGES ON shadowdb.* TO 'shadow'@'%';

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50)
);

INSERT INTO users VALUES
(1,'admin','admin123'),
(2,'employee','password');

CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    email VARCHAR(50)
);

INSERT INTO employees VALUES
(1,'Ali','ali@shadowcorp.local'),
(2,'Sara','sara@shadowcorp.local'),
(3,'DBFLAG','flag{layer4_database_dump}');
