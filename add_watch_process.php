<?php
session_start();

if (!isset($_SESSION['chronos_catalog'])) {
    $_SESSION['chronos_catalog'] = [
        [
            'title'         => 'Tissot Le Locle Automatic',
            'manufacturer'  => 'Tissot',
            'category'      => 'Класичні',
            'mechanism'     => 'Механічний',
            'price'         => 24500,
            'description'   => 'Класичний швейцарський автоматичний годинник зі скляною задньою кришкою.',
        ],
        [
            'title'         => 'Orient Bambino V4',
            'manufacturer'  => 'Orient',
            'category'      => 'Класичні',
            'mechanism'     => 'Механічний',
            'price'         => 9800,
            'description'   => 'Елегантна модель із куполоподібним склом та шкіряним ремінцем.',
        ],
    ];
}

$addedWatch = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title        = trim($_POST['title'] ?? '');
    $manufacturer = trim($_POST['manufacturer'] ?? '');
    $category     = trim($_POST['category'] ?? '');
    $mechanism    = trim($_POST['mechanism'] ?? '');
    $price        = floatval($_POST['price'] ?? 0);
    $description  = trim($_POST['description'] ?? '');

    if ($title === '' || $manufacturer === '' || $category === '' || $mechanism === '') {
        $errors[] = 'Заповніть назву моделі, виробника, категорію та механізм.';
    }
    if ($price <= 0) {
        $errors[] = 'Ціна має бути більшою за 0 грн.';
    }

    if (empty($errors)) {
        $addedWatch = [
            'title'        => $title,
            'manufacturer' => $manufacturer,
            'category'     => $category,
            'mechanism'    => $mechanism,
            'price'        => $price,
            'description'  => $description !== '' ? $description : 'Опис відсутній',
        ];
        $_SESSION['chronos_catalog'][] = $addedWatch;
    }
}
?>
<html>
<head>
    <title>CHRONOS. Додати годинник</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1f2937; }
        .box { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; max-width: 780px; margin-bottom: 20px; }
        form { display: flex; flex-direction: column; gap: 10px; max-width: 440px; }
        input, select, textarea, button { padding: 10px; font-size: 14px; border-radius: 6px; border: 1px solid #cbd5e1; }
        button { background: #b48a3c; color: #fff; border: none; cursor: pointer; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #e5e7eb; padding: 8px 10px; text-align: left; }
        th { background: #f8fafc; }
        .error { color: #b91c1c; }
        pre { background: #f1f5f9; padding: 12px; border-radius: 6px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Додати годинник</h2>
        <form method="POST" action="">
            <label>Назва моделі
                <input type="text" name="title" placeholder="Наприклад, Tissot PRX" required>
            </label>
            <label>Виробник
                <input type="text" name="manufacturer" placeholder="Наприклад, Tissot" required>
            </label>
            <label>Категорія
                <select name="category" required>
                    <option value="Класичні">Класичні</option>
                    <option value="Спортивні">Спортивні</option>
                    <option value="Смарт-годинники">Смарт-годинники</option>
                </select>
            </label>
            <label>Механізм
                <select name="mechanism" required>
                    <option value="Механічний">Механічний</option>
                    <option value="Кварцовий">Кварцовий</option>
                    <option value="Електронний / Smart">Електронний / Smart</option>
                </select>
            </label>
            <label>Ціна (грн)
                <input type="number" name="price" step="0.01" min="1" placeholder="12500" required>
            </label>
            <label>Опис
                <textarea name="description" rows="3" placeholder="Короткий опис моделі..."></textarea>
            </label>
            <button type="submit">Зберегти товар</button>
        </form>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="box error">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($addedWatch !== null): ?>
        <div class="box">
            <h3>Дані, введені у форму додавання годинника:</h3>
            <ul>
                <li><strong>Назва моделі:</strong> <?= htmlspecialchars($addedWatch['title'], ENT_QUOTES, 'UTF-8') ?></li>
                <li><strong>Виробник:</strong> <?= htmlspecialchars($addedWatch['manufacturer'], ENT_QUOTES, 'UTF-8') ?></li>
                <li><strong>Категорія:</strong> <?= htmlspecialchars($addedWatch['category'], ENT_QUOTES, 'UTF-8') ?></li>
                <li><strong>Механізм:</strong> <?= htmlspecialchars($addedWatch['mechanism'], ENT_QUOTES, 'UTF-8') ?></li>
                <li><strong>Ціна:</strong> <?= number_format($addedWatch['price'], 0, '.', ' ') ?> грн</li>
                <li><strong>Опис:</strong> <?= htmlspecialchars($addedWatch['description'], ENT_QUOTES, 'UTF-8') ?></li>
            </ul>
        </div>
    <?php endif; ?>

    <div class="box">
        <h3>Товари в каталозі (із PHP-масиву <code>$_SESSION['chronos_catalog']</code>):</h3>
        <table>
            <tr>
                <th>#</th>
                <th>Назва</th>
                <th>Виробник</th>
                <th>Категорія</th>
                <th>Механізм</th>
                <th>Ціна</th>
            </tr>
            <?php foreach ($_SESSION['chronos_catalog'] as $idx => $watch): ?>
                <tr>
                    <td><?= $idx + 1 ?></td>
                    <td><?= htmlspecialchars($watch['title'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($watch['manufacturer'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($watch['category'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($watch['mechanism'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= number_format($watch['price'], 0, '.', ' ') ?> грн</td>
                </tr>
            <?php endforeach; ?>
        </table>

        <h4>Повний вміст PHP-масиву:</h4>
        <pre><?php print_r($_SESSION['chronos_catalog']); ?></pre>
    </div>
</body>
</html>