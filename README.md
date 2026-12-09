# 📚 Онлайн кітапхана жүйесі

PHP + MySQL негізінде жасалған топтық жоба: оқырмандар каталогтан кітап іздеп, алып, қайтара алады; әкімші кітаптарды басқарады және берілген кітаптарды бақылайды.

## Топ мүшелері

| Аты-жөні | GitHub | Жауапкершілігі |
|---|---|---|
| _Студент 1_ | @username | Дерекқор, тіркелу/кіру |
| _Студент 2_ | @username | Каталог, іздеу/сүзу |
| _Студент 3_ | @username | Кітап алу/қайтару |
| _Студент 4_ | @username | Әкімші панелі (CRUD) |
| _Студент 5_ | @username | Дизайн, құжаттама, хостинг |

## Мүмкіндіктері

- **Тіркелу және кіру** (құпиясөз `password_hash`-пен сақталады, рөлдер: `user` / `admin`)
- **Каталог** — атауы / авторы / ISBN бойынша **іздеу**, санат бойынша және «тек қолжетімді» **сүзгісі**
- **Кітап беті** — толық ақпарат, «Кітапты алу» батырмасы
- **Менің кітаптарым** — алынған кітаптар тарихы, қайтару, мерзімі өткендерді белгілеу
- **Әкімші панелі** — кітап қосу, өзгерту, жою (**CRUD**), берілген кітаптар тізімі

Беттер: `index.php`, `book.php`, `login.php`, `register.php`, `my_loans.php`, `admin/books.php`, `admin/book_form.php`, `admin/loans.php` (8 бет).

## Қауіпсіздік

| Қауіп | Шара |
|---|---|
| SQL injection | PDO prepared statements (барлық сұраныста) |
| XSS | Шығарылатын деректердің бәрі `e()` (`htmlspecialchars`) арқылы |
| CSRF | Барлық POST формада токен, `hash_equals` тексеруі |
| Құпиясөз | `password_hash` / `password_verify`, кемінде 8 таңба + әріп + сан |
| Session fixation | Кіргенде `session_regenerate_id(true)`, `HttpOnly` + `SameSite` cookie |
| Brute-force | 5 сәтсіз әрекеттен кейін 60 секунд блок |
| Рұқсат | `require_login()` / `require_admin()` әр қорғалған бетте |
| Race condition | Кітап алу/қайтару транзакция + `SELECT … FOR UPDATE` |
| Құпия деректер | `config.php` `.gitignore`-да, репозиторийде тек `config.sample.php` |

## ER-диаграмма

```mermaid
erDiagram
    USERS ||--o{ LOANS : "алады"
    BOOKS ||--o{ LOANS : "беріледі"
    CATEGORIES ||--o{ BOOKS : "қамтиды"

    USERS {
        int id PK
        varchar full_name
        varchar email UK
        varchar password_hash
        enum role
        timestamp created_at
    }
    CATEGORIES {
        int id PK
        varchar name UK
    }
    BOOKS {
        int id PK
        varchar title
        varchar author
        varchar isbn UK
        int category_id FK
        smallint publish_year
        text description
        int total_copies
        int available_copies
    }
    LOANS {
        int id PK
        int user_id FK
        int book_id FK
        date loan_date
        date due_date
        date return_date
    }
```

## Жергілікті іске қосу (XAMPP / OpenServer)

1. Репозиторийді жүктеңіз: `git clone https://github.com/<username>/online-library.git`
2. Папканы `htdocs` ішіне қойыңыз.
3. phpMyAdmin-де `database.sql` файлын импорттаңыз (`library` дерекқоры жасалады).
4. `config.sample.php` файлын `config.php` деп көшіріп, дерекқор деректерін жазыңыз.
5. Браузерде `http://localhost/online-library/` ашыңыз.
6. Тіркеліңіз, содан соң phpMyAdmin-де өзіңізді әкімші етіңіз:
   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'сіздің@email.kz';
   ```

## Хостингке орналастыру (InfinityFree)

1. InfinityFree-де аккаунт және сайт жасаңыз.
2. **MySQL Databases** бөлімінде дерекқор жасап, хост/атау/пайдаланушы/құпиясөзді жазып алыңыз.
3. phpMyAdmin → жасалған дерекқорды таңдап → `database.sql` импорттаңыз
   (⚠️ файлдың алғашқы екі жолын — `CREATE DATABASE` және `USE library` — алып тастаңыз, хостингте дерекқор дайын болады).
4. File Manager / FTP арқылы барлық файлдарды `htdocs` ішіне жүктеңіз.
5. `config.php` жасап, хостингтің дерекқор деректерін жазыңыз.
6. Сайт сілтемесі: _<мұнда жазыңыз>_

## Құжаттама

- [`docs/REPORT_TEMPLATE.md`](docs/REPORT_TEMPLATE.md) — қорытынды есеп үлгісі
- [`docs/GIT_GUIDE.md`](docs/GIT_GUIDE.md) — топпен GitHub-та жұмыс істеу нұсқаулығы

## Жоба құрылымы

```
├── index.php, book.php, login.php, register.php, logout.php, my_loans.php
├── admin/            books.php, book_form.php, loans.php
├── includes/         init.php (DB, session, қауіпсіздік функциялары), header.php, footer.php
├── assets/style.css
├── database.sql
├── config.sample.php
└── docs/
```
