CREATE DATABASE techstore_db;
USE techstore_db;

SHOW TABLES;

DESCRIBE users;

DESCRIBE productos;

USE techstore_db;

SELECT id, name, email, password, created_at
FROM users;

USE techstore_db;

SELECT * FROM productos;