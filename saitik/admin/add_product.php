<?php
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: ../auth.php');
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=crumb_and_co;charset=utf8", 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $category_id = (int)($_POST['category_id'] ?? 0);

    if (!$name || !$price || !$category_id) {
        $error = 'Заполните все обязательные поля.';
    } else {
        $imagePath = null;
        if (!empty($_FILES['image']['name'])) {
            $uploadDir = __DIR__ . '/../img/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $allowed = ['jpg', 'jpeg', 'png'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed) && $_FILES['image']['error'] === 0) {
                $filename = 'product_' . uniqid() . '.' . $ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
                    $imagePath = $filename;
                }
            }
        }

        $pdo->prepare("
            INSERT INTO products (name, description, price_min, image, category_id) 
            VALUES (?, ?, ?, ?, ?)
        ")->execute([$name, $description, $price, $imagePath, $category_id]);

        header('Location: index.php?section=products&added=1');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить товар | Crumb & Co</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Общая структура */
        .admin-layout {
            display: flex;
            min-height: calc(100vh - 60px);
        }
        .admin-sidebar {
            width: 240px;
            background: white;
            box-shadow: 2px 0 12px rgba(0,0,0,0.08);
            position: sticky;
            top: 0;
            padding: 20px 0;
        }
        .admin-sidebar h2 {
            font-size: 1.4rem;
            padding: 0 20px 20px;
            color: #a89f96;
            border-bottom: 1px solid #f0f0f0;
            margin-bottom: 15px;
        }
        .admin-sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .admin-sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            text-decoration: none;
            color: #444;
            font-weight: 500;
        }
        .admin-sidebar a:hover,
        .admin-sidebar a.active {
            background: #f9f7f5;
            color: #a89f96;
        }
        .admin-sidebar a i {
            width: 24px;
            text-align: center;
            color: #a89f96;
        }

        /* Основной контент — центрирование */
        .main-content {
            flex: 1;
            padding: 30px 20px;
            background: #faf9f8;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border 0.3s;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #a89f96;
            box-shadow: 0 0 0 3px rgba(168, 159, 150, 0.1);
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #a89f96;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 500;
            font-size: 16px;
            transition: background 0.2s;
        }
        .btn:hover {
            background: #958a7e;
        }
        .btn.back {
            background: #7f7f7f;
            margin-bottom: 20px;
            display: inline-block;
        }
        .error {
            color: #e74c3c;
            background: #ffecec;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #e74c3c;
        }

        /* Адаптивность */
        @media (max-width: 768px) {
            .admin-layout {
                flex-direction: column;
            }
            .admin-sidebar {
                width: 100%;
                position: relative;
            }
            .main-content {
                padding: 20px 15px;
            }
            .form-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <!-- Боковое меню -->
        <aside class="admin-sidebar">
            <h2>Crumb & Co</h2>
            <ul>
                <li><a href="index.php?section=dashboard"><i class="fas fa-home"></i> Обзор</a></li>
                <li><a href="index.php?section=products"><i class="fas fa-cookie-bite"></i> Товары</a></li>
                <li><a href="index.php?section=orders"><i class="fas fa-shopping-basket"></i> Заказы</a></li>
                <li><a href="index.php?section=reviews"><i class="fas fa-star"></i> Отзывы</a></li>
                <li><a href="add_product.php" class="active"><i class="fas fa-plus-circle"></i> Добавить товар</a></li>
                <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Выйти</a></li>
            </ul>
        </aside>

        <!-- Центрированная форма -->
        <main class="main-content">
            <a href="index.php?section=products" class="btn back">← Назад к товарам</a>

            <div class="form-container">
                <h2 style="text-align: center; margin-bottom: 24px; color: #a89f96;">Добавить новый товар</h2>

                <?php if ($error): ?>
                    <div class="error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">Название товара *</label>
                        <input type="text" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Описание</label>
                        <textarea id="description" name="description" rows="3"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="price">Цена (мин.) *</label>
                        <input type="number" id="price" name="price" step="0.01" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="image">Изображение (JPG, PNG)</label>
                        <input type="file" id="image" name="image" accept="image/*">
                    </div>

                    <div class="form-group">
                        <label for="category_id">Категория *</label>
                        <select id="category_id" name="category_id" required>
                            <option value="">— Выберите категорию —</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int)$cat['id'] ?>" <?= ((int)($_POST['category_id'] ?? 0) === (int)$cat['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div style="text-align: center; margin-top: 20px;">
                        <button type="submit" class="btn">Добавить товар</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>