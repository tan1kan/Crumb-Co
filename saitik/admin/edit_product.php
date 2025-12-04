<?php
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    exit('Доступ запрещён');
}

$pdo = new PDO("mysql:host=localhost;dbname=crumb_and_co;charset=utf8", 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    exit('Товар не найден');
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    exit('Товар не найден');
}

$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
$error = '';

// Обработка сохранения
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $category_id = (int)($_POST['category_id'] ?? 0);

    if (!$name || !$price || !$category_id) {
        $error = 'Заполните все обязательные поля.';
    } else {
        $image = $product['image'];
        if (!empty($_FILES['image']['name'])) {
            $uploadDir = __DIR__ . '/../img/';
            $allowed = ['jpg', 'jpeg', 'png'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed) && $_FILES['image']['error'] === 0) {
                $filename = uniqid() . '.' . $ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
                    if ($product['image'] && file_exists($uploadDir . $product['image'])) {
                        unlink($uploadDir . $product['image']);
                    }
                    $image = $filename;
                }
            }
        }

        $pdo->prepare("
            UPDATE products 
            SET name = ?, description = ?, price_min = ?, image = ?, category_id = ? 
            WHERE id = ?
        ")->execute([$name, $description, $price, $image, $category_id, $id]);

        header("Location: index.php?edited=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать товар | Crumb & Co</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <div class="container">
        <h1>Редактировать товар</h1>
        <p><a href="index.php" class="btn btn--primary">&larr; Назад к списку товаров</a></p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="section">
            <h2><?= htmlspecialchars($product['name']) ?></h2>

            <form method="POST" enctype="multipart/form-data" class="form-group">
                <div class="form-group">
                    <label for="name">Название товара *</label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="description">Описание</label>
                    <textarea id="description" name="description" rows="4"><?= htmlspecialchars($product['description']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="price">Цена (мин.) *</label>
                    <input type="number" id="price" name="price" step="0.01" value="<?= $product['price_min'] ?>" required>
                </div>

                <div class="form-group">
                    <label for="image">Изображение (JPG, PNG)</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <?php if ($product['image']): ?>
                        <div style="margin-top: 10px;">
                            <strong>Текущее изображение:</strong><br>
                            <img src="../img/<?= htmlspecialchars($product['image']) ?>" 
                                 alt="Текущее изображение" 
                                 style="max-width: 200px; height: auto; border-radius: 6px; margin-top: 8px; border: 1px solid #eee;">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="category_id">Категория *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">— Выберите —</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $product['category_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 20px;">
                    <button type="submit" class="btn btn--success" style="flex: 1;">Сохранить изменения</button>
                    <a href="index.php" class="btn btn--danger" style="flex: 1; text-align: center; text-decoration: none; color: white; padding: 10px;">Отмена</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>