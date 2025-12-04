<?php
// Обробка POST-запиту для реєстрації
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    $errors = [];

    // Валідація логіна
    if (empty($login) || !preg_match('/^[a-zA-Z0-9_]{3,}$/', $login)) {
        $errors[] = 'Логін має містити мінімум 3 символи (латиниця, цифри, _)';
    }

    // Валідація email
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Невірний формат електронної пошти';
    }

    // Валідація телефону
    if (empty($phone) || !preg_match('/^\+380\d{9}$/', $phone)) {
        $errors[] = 'Телефон має бути у форматі +380XXXXXXXXX';
    }

    // Валідація пароля
    if (empty($password) || strlen($password) < 8 || strpos($password, ' ') !== false) {
        $errors[] = 'Пароль має містити щонайменше 8 символів та не повинен містити пробілів.';
    }

    // Перевірка підтвердження пароля
    if ($password !== $password_confirm) {
        $errors[] = 'Паролі не співпадають';
    }

    if (empty($errors)) {
        // Імітація успішної реєстрації (в реальному проекті тут буде збереження в БД)
        $message = 'Реєстрація успішна! Ласкаво просимо, ' . htmlspecialchars($login) . '! Тепер ви можете увійти в систему.';
        $messageType = 'success';
    } else {
        $message = implode('<br>', $errors);
        $messageType = 'error';
    }
}

$pageTitle = 'AGFT — Реєстрація';
$navLinks = [
    [
        'label' => 'Головна',
        'href'  => 'index.php',
        'class' => 'btn',
    ],
    [
        'label' => 'Логін',
        'href'  => 'login.php',
        'class' => 'btn',
    ],
    [
        'label' => 'Реєстрація',
        'href'  => 'registration.php',
        'class' => 'btn',
    ],
];
$currentPage = basename($_SERVER['PHP_SELF']) ?: 'registration.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="https://unpkg.com/@picocss/pico@latest/css/pico.min.css">
  <link rel="stylesheet" href="./css/main.css">
</head>
<body class="login-page">
  <div class="wrapper">
    <header class="container">
      <span class="logo">AGFT</span>
      <nav>
        <ul>
          <?php foreach ($navLinks as $link): 
            $isActive = basename($link['href']) === $currentPage;
            $classes = trim(($link['class'] ?? '') . ' ' . ($isActive ? 'active' : ''));
          ?>
          <li<?= $classes ? ' class="' . htmlspecialchars($classes, ENT_QUOTES, 'UTF-8') . '"' : '' ?>>
            <a href="<?= htmlspecialchars($link['href'], ENT_QUOTES, 'UTF-8') ?>">
              <?= htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8') ?>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
      </nav>
    </header>

    <main class="login-container">
      <h1 class="login">Реєстрація</h1>

      <?php if (!empty($message)): ?>
      <div class="message <?= $messageType ?>" style="
          padding: 10px;
          margin-bottom: 1rem;
          border-radius: 5px;
          text-align: center;
          font-weight: bold;
          <?= $messageType === 'success' ? 'background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb;' : 'background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;' ?>
      ">
          <?= $message ?>
      </div>
      <?php endif; ?>

      <form action="registration.php" method="POST">
        <label for="login">
          Логін
          <input type="text" id="login" name="login" placeholder="username">
        </label>
        <label for="email">
          Електронна пошта
          <input type="text" id="email" name="email" placeholder="user@gmail.com">
        </label>
        <label for="phone">
          Телефон
          <input type="text" id="phone" name="phone" placeholder="+380951235412">
        </label>
        <label for="password">
          Пароль
          <input type="password" id="password" name="password">
        </label>
        <label for="password_confirm">
          Підтвердження пароля
          <input type="password" id="password_confirm" name="password_confirm">
        </label>
        <button type="submit" class="contrast">Зареєструватися</button>
      </form>
      <p style="text-align: center; margin-top: 1rem;">
        Вже маєте акаунт? <a href="login.php">Увійти</a>
      </p>
    </main>
  </div>
  <script src="./scripts/script.js"></script>
</body>
</html>


