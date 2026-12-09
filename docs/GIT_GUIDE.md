# GitHub-та топпен жұмыс істеу

Әр студенттің кемінде 3 мағыналы коммиті болуы керек, сондықтан жұмысты бөліп алыңыз.

## 1. Репозиторий жасау (топ лидері)

1. github.com → **New repository** → атауы `online-library` → Public → **Create**.
2. Settings → Collaborators → барлық топ мүшелерін қосыңыз.

## 2. Жобаны алғаш жүктеу (топ лидері)

```bash
cd library            # жоба папкасы
git init
git branch -M main
git add .
git commit -m "Initial commit: жоба құрылымы және дерекқор схемасы"
git remote add origin https://github.com/<username>/online-library.git
git push -u origin main
```

## 3. Басқа студенттердің жұмысы

```bash
git clone https://github.com/<username>/online-library.git
cd online-library
git checkout -b feature/<тақырып>      # мысалы feature/admin-panel
# ... файлдарды өзгертіңіз ...
git add .
git commit -m "Әкімші панеліне кітап қосу формасын қостым"
git push -u origin feature/<тақырып>
```

Содан кейін GitHub-та **Compare & pull request** → топ мүшесі қарап шығып **Merge** жасайды.

## 4. Жұмысты бөлу ұсынысы (коммит қосуға болатын жерлер)

| Студент | Мысал коммиттер |
|---|---|
| 1 | «database.sql: кестелер қосылды», «register.php валидациясы», «login.php brute-force қорғанысы» |
| 2 | «Каталог беті», «Іздеу және санат сүзгісі», «Кітап толық беті» |
| 3 | «Кітап алу транзакциясы», «my_loans.php», «Мерзімі өткендерді белгілеу» |
| 4 | «admin/books.php тізімі», «book_form.php валидациясы», «admin/loans.php» |
| 5 | «style.css дизайны», «README және ER-диаграмма», «Хостингке орналастыру» |

## 5. Ережелер

- Коммит хабарламасы мағыналы болсын: «fix» емес, «Кітап жою кезінде белсенді берілімді тексеру қостым».
- `config.php` ешқашан жүктелмейді (құпия деректер).
- Коммитті өз GitHub аккаунтыңыздан жасаңыз: `git config user.name "Аты"` және `git config user.email "email@github"`.
- Басқа топтың жобасын көшірмеңіз — академиялық адалдық.
