-- Онлайн кітапхана жүйесі: дерекқор схемасы
CREATE DATABASE IF NOT EXISTS library CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE books (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(150) NOT NULL,
    isbn VARCHAR(20) NULL UNIQUE,
    category_id INT UNSIGNED NOT NULL,
    publish_year SMALLINT UNSIGNED NULL,
    description TEXT NULL,
    total_copies INT UNSIGNED NOT NULL DEFAULT 1,
    available_copies INT UNSIGNED NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_title (title),
    INDEX idx_author (author),
    CONSTRAINT fk_books_category FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE loans (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    book_id INT UNSIGNED NOT NULL,
    loan_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE NULL,
    CONSTRAINT fk_loans_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_loans_book FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories (name) VALUES
('Көркем әдебиет'), ('Ғылыми әдебиет'), ('Бағдарламалау'), ('Тарих'), ('Балалар әдебиеті');

INSERT INTO books (title, author, isbn, category_id, publish_year, description, total_copies, available_copies) VALUES
('Абай жолы', 'Мұхтар Әуезов', '9786010000011', 1, 1942, 'Қазақ әдебиетінің классикалық роман-эпопеясы.', 3, 3),
('Қан мен тер', 'Әбдіжәміл Нұрпейісов', '9786010000028', 1, 1970, 'Арал теңізі жағасындағы өмір туралы трилогия.', 2, 2),
('Clean Code', 'Robert C. Martin', '9780132350884', 3, 2008, 'Таза код жазу принциптері.', 2, 2),
('PHP and MySQL Web Development', 'Luke Welling', '9780321833495', 3, 2016, 'PHP және MySQL бойынша оқулық.', 1, 1),
('Қазақстан тарихы', 'Бірнеше автор', '9786010000035', 4, 2015, 'Ежелгі дәуірден бүгінге дейінгі тарих.', 4, 4);

-- Админ жасау: сайтта тіркеліп, содан кейін келесі команданы орындаңыз:
-- UPDATE users SET role = 'admin' WHERE email = 'сіздің@email.kz';
