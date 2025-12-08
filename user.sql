CREATE TABLE daily_task (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    task TEXT,
    date DATE
);

CREATE TABLE daily_diary (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    diary TEXT,
    date DATE
);

CREATE TABLE daily_expense (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    item VARCHAR(255),
    amount DOUBLE,
    total_expense DOUBLE,
    date DATE
);

CREATE TABLE goals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    goal TEXT,
    deadline DATE
);

CREATE TABLE mess_meal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    meal VARCHAR(255),
    bazar_cost DOUBLE,
    date DATE
);

CREATE TABLE pdf_files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    uploaded_on DATETIME NOT NULL,
    share_token VARCHAR(32) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE routine (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    day VARCHAR(50),
    subject VARCHAR(255),
    time VARCHAR(50)
);
