<?php
// Бұл файлды config.php деп көшіріп, өз деректеріңізді жазыңыз.
// config.php GitHub-қа жүктелмейді (.gitignore-да тұр).
return [
    'db_host' => 'localhost',          // InfinityFree-де: sqlXXX.infinityfree.com сияқты
    'db_name' => 'library',
    'db_user' => 'root',
    'db_pass' => '',
    'loan_days' => 14,                 // кітап беру мерзімі (күн)
    'max_active_loans' => 5,           // бір оқырманға бір мезгілде берілетін кітап саны
];
