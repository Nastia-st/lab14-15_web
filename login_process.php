<?php
session_start();

if (!isset($_SESSION['chronos_auth_log'])) {
    $_SESSION['chronos_auth_log'] = [];
}

$authEntry = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Введіть email та пароль для входу в систему.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Некоректний формат email.';
    } else {
        $authEntry = [
            'email'      => $email,
            'status'     => 'Авторизовано',
            'login_time' => date('d.m.Y H:i:s'),
        ];
        $_SESSION['chronos_auth_log'][] = $authEntry;
    }
}
?>
<html>
<head>
    <title>CHRONOS. Вхід у систему</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1f2937; }
        .box { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; max-width: 560px; margin-bottom: 20px; }
        form { display: flex; flex-direction: column; gap: 10px; }
        input, button { padding: 10px; font-size: 14px; border-radius: 6px; border: 1px solid #cbd5e1; }
        button { background: #b48a3c; color: #fff; border: none; cursor: pointer; font-weight: bold; }
        .hint { background: #f8fafc; padding: 10px; border-radius: 6px; font-size: 13px; color: #475569; }
        .error { color: #b91c1c; }
        pre { background: #f1f5f9; padding: 12px; border-radius: 6px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="box">
        <h2>CHRONOS. Вхід у систему</h2>
        <form method="POST" action="">
            <label>Email
                <input type="email" name="email" placeholder="name@example.com" required>
            </label>
            <label>Пароль
                <input type="password" name="password" placeholder="Введіть пароль" required>
            </label>
            <button type="submit">Увійти</button>
        </form>
        <div class="hint" style="margin-top: 12px;">
            <strong>Тестові акаунти:</strong><br>
            Адміністратор: admin@chronos.ua / admin123<br>
            Покупець: user@chronos.ua / user123
        </div>
    </div>

    <?php if ($error !== ''): ?>
        <div class="box error"><p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p></div>
    <?php endif; ?>

    <?php if ($authEntry !== null): ?>
        <div class="box">
            <h3>Дані, введені у форму авторизації:</h3>
            <ul>
                <li><strong>Email:</strong> <?= htmlspecialchars($authEntry['email'], ENT_QUOTES, 'UTF-8') ?></li>
                <li><strong>Статус:</strong> <?= htmlspecialchars($authEntry['status'], ENT_QUOTES, 'UTF-8') ?></li>
                <li><strong>Час входу:</strong> <?= htmlspecialchars($authEntry['login_time'], ENT_QUOTES, 'UTF-8') ?></li>
            </ul>

            <h4>Запис у PHP-масиві (<code>$_SESSION['chronos_auth_log']</code>):</h4>
            <pre><?php print_r($_SESSION['chronos_auth_log']); ?></pre>
        </div>
    <?php endif; ?>
</body>
</html>