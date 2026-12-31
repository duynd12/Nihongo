-- A separate database for the automated tests, so tests never touch development data.
CREATE DATABASE IF NOT EXISTS nihongo_testing CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
GRANT ALL PRIVILEGES ON nihongo_testing.* TO 'nihongo'@'%';
FLUSH PRIVILEGES;
