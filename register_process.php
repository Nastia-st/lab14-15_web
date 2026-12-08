<?php
session_start();

if (!isset($_SESSION['chronos_users'])) {
    $_SESSION['chronos_users'] = [];
}

$registeredUser = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($fullName === '' || $email === '' || $password === '') {
        $errors[] = 'Заповніть усі поля форми реєстрації.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введіть коректну адресу електронної пошти.';
    } elseif (mb_strlen($password) < 6) {
        $errors[] = 'Пароль має містити не менше 6 символів.';
    }

    if (empty($errors)) {
        $registeredUser = [
            'full_name'     => $fullName,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role'          => 'Покупець',
            'registered_at' => date('d.m.Y H:i:s'),
        ];
        $_SESSION['chronos_users'][] = $registeredUser;
    }
}
?>
<html>
<head>
    <title>CHRONOS. Реєстрація</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1f2937; }
        .box { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; max-width: 560px; margin-bottom: 20px; }
        form { display: flex; flex-direction: column; gap: 10px; }
        input, button { padding: 10px; font-size: 14px; border-radius: 6px; border: 1px solid #cbd5e1; }
        button { background: #b48a3c; color: #fff; border: none; cursor: pointer; font-weight: bold; }
        .error { color: #b91c1c; }
        pre { background: #f1f5f9; padding: 12px; border-radius: 6px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="box">
        <h2>CHRONOS. Реєстрація</h2>
        <form method="POST" action="">
            <label>Ім’я та прізвище
                <input type="text" name="full_name" placeholder="Наприклад, Олена Коваль" required>
            </label>
            <label>Email
                <input type="email" name="email" placeholder="olena@example.com" required>
            </label>
            <label>Пароль (мінімум 6 символів)
                <input type="password" name="password" minlength="6" placeholder="Придумайте пароль" required>
            </label>
            <button type="submit">Зареєструватися</button>
        </form>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="box error">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($registeredUser !== null): ?>
        <div class="box">
            <h3>Дані, введені у форму реєстрації:</h3>
            <ul>
                <li><strong>Ім’я та прізвище:</strong> <?= htmlspecialchars($registeredUser['full_name'], ENT_QUOTES, 'UTF-8') ?></li>
                <li><strong>Email:</strong> <?= htmlspecialchars($registeredUser['email'], ENT_QUOTES, 'UTF-8') ?></li>
                <li><strong>Роль:</strong> <?= htmlspecialchars($registeredUser['role'], ENT_QUOTES, 'UTF-8') ?></li>
                <li><strong>Дата й час:</strong> <?= htmlspecialchars($registeredUser['registered_at'], ENT_QUOTES, 'UTF-8') ?></li>
            </ul>

            <h4>Запис у PHP-масиві (<code>$_SESSION['chronos_users']</code>):</h4>
            <pre><?php print_r($_SESSION['chronos_users']); ?></pre>
        </div>
    <?php endif; ?>
</body>
</html>