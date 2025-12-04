<?php
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: ../auth.php');
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=crumb_and_co;charset=utf8", 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Определяем раздел
$section = $_GET['section'] ?? 'dashboard';

// Загружаем данные только по необходимости
$products = $orders = $reviews = $categories = [];

if ($section === 'products') {
    $categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
    $products = $pdo->query("SELECT p.id, p.name, p.price_min, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.name")->fetchAll();
} elseif ($section === 'orders') {
    $orders = $pdo->query("SELECT id, user_name, user_phone, product_name, price, status, created_at FROM orders ORDER BY created_at DESC")->fetchAll();
} elseif ($section === 'reviews') {
    $reviews = $pdo->query("SELECT id, user_name, review_text, rating, created_at, is_approved FROM reviews ORDER BY created_at DESC")->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель | Crumb & Co</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* ============ Боковая панель ============ */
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
        .admin-sidebar li {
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
            transition: all 0.2s;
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

        /* ============ Основной контент ============ */
        .main-content {
            flex: 1;
            padding: 25px 30px;
            background: #faf9f8;
        }
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            text-align: center;
        }
        .card h3 {
            font-size: 1.6rem;
            margin: 10px 0;
            color: #a89f96;
        }
        .card p {
            color: #666;
            font-size: 0.95rem;
        }

        /* ============ Адаптивность ============ */
        @media (max-width: 768px) {
            .admin-layout {
                flex-direction: column;
            }
            .admin-sidebar {
                width: 100%;
                position: relative;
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
                <li><a href="?section=dashboard" class="<?= $section === 'dashboard' ? 'active' : '' ?>"><i class="fas fa-home"></i> Обзор</a></li>
                <li><a href="?section=products" class="<?= $section === 'products' ? 'active' : '' ?>"><i class="fas fa-cookie-bite"></i> Товары</a></li>
                <li><a href="?section=orders" class="<?= $section === 'orders' ? 'active' : '' ?>"><i class="fas fa-shopping-basket"></i> Заказы</a></li>
                <li><a href="?section=reviews" class="<?= $section === 'reviews' ? 'active' : '' ?>"><i class="fas fa-star"></i> Отзывы</a></li>
                <li><a href="add_product.php"><i class="fas fa-plus-circle"></i> Добавить товар</a></li>
                <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Выйти</a></li>
            </ul>
        </aside>

        <!-- Основной контент -->
        <main class="main-content">
            <?php if ($section === 'dashboard'): ?>
                <h1>Панель управления</h1>
                <p>Добро пожаловать! Здесь вы можете управлять всеми аспектами кондитерской.</p>

                <div class="dashboard-cards">
                    <?php
                    $productsCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
                    $ordersCount = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
                    $reviewsCount = $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
                    ?>
                    <div class="card">
                        <i class="fas fa-cookie-bite" style="font-size: 2rem; color: #a89f96;"></i>
                        <h3><?= $productsCount ?></h3>
                        <p>Товаров</p>
                    </div>
                    <div class="card">
                        <i class="fas fa-shopping-basket" style="font-size: 2rem; color: #a89f96;"></i>
                        <h3><?= $ordersCount ?></h3>
                        <p>Заказов</p>
                    </div>
                    <div class="card">
                        <i class="fas fa-star" style="font-size: 2rem; color: #a89f96;"></i>
                        <h3><?= $reviewsCount ?></h3>
                        <p>Отзывов</p>
                    </div>
                </div>

                <div style="margin-top: 30px; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                    <h3>Последние заказы</h3>
                    <?php
                    $recentOrders = $pdo->query("SELECT id, user_name, product_name, created_at FROM orders ORDER BY created_at DESC LIMIT 5")->fetchAll();
                    if ($recentOrders): ?>
                        <ul style="list-style: none; padding: 0;">
                            <?php foreach ($recentOrders as $o): ?>
                                <li style="padding: 8px 0; border-bottom: 1px solid #f0f0f0;">
                                    <strong>Заказ #<?= $o['id'] ?></strong> — <?= htmlspecialchars($o['user_name']) ?><br>
                                    <?= htmlspecialchars($o['product_name']) ?> — <?= date('d.m.Y', strtotime($o['created_at'])) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>Нет заказов.</p>
                    <?php endif; ?>
                </div>

            <?php elseif ($section === 'products'): ?>
                <h1>Товары (<?= count($products) ?>)</h1>
                

                <!-- Таблица товаров -->
                <div class="section">
                    <table style="width:100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8f6f4;">
                                <th style="padding: 12px; text-align: left;">ID</th>
                                <th style="padding: 12px; text-align: left;">Название</th>
                                <th style="padding: 12px; text-align: left;">Категория</th>
                                <th style="padding: 12px; text-align: left;">Цена</th>
                                <th style="padding: 12px; text-align: left;">Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $p): ?>
                            <tr style="border-bottom: 1px solid #f0f0f0;">
                                <td style="padding: 12px;"><?= $p['id'] ?></td>
                                <td style="padding: 12px;"><?= htmlspecialchars($p['name']) ?></td>
                                <td style="padding: 12px;"><?= htmlspecialchars($p['category_name']) ?></td>
                                <td style="padding: 12px;"><?= number_format($p['price_min'], 0, '', ' ') ?> ₽</td>
                                <td style="padding: 12px;">
                                    <a href="edit_product.php?id=<?= $p['id'] ?>" style="display: inline-block; background: #3498db; color: white; padding: 6px 10px; border-radius: 4px; text-decoration: none; margin-right: 5px;">Редактировать</a>
                                    <a href="delete_product.php?id=<?= $p['id'] ?>" onclick="return confirm('Удалить?')" style="display: inline-block; background: #e74c3c; color: white; padding: 6px 10px; border-radius: 4px; text-decoration: none;">Удалить</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($section === 'orders'): ?>
                <h1>Заказы (<?= count($orders) ?>)</h1>
                <div class="section">
                    <table style="width:100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8f6f4;">
                                <th style="padding: 12px; text-align: left;">ID</th>
                                <th style="padding: 12px; text-align: left;">Клиент</th>
                                <th style="padding: 12px; text-align: left;">Телефон</th>
                                <th style="padding: 12px; text-align: left;">Товар</th>
                                <th style="padding: 12px; text-align: left;">Сумма</th>
                                <th style="padding: 12px; text-align: left;">Статус</th>
                                <th style="padding: 12px; text-align: left;">Дата</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $o): ?>
                            <tr style="border-bottom: 1px solid #f0f0f0;">
                                <td><?= $o['id'] ?></td>
                                <td><?= htmlspecialchars($o['user_name']) ?></td>
                                <td><?= htmlspecialchars($o['user_phone']) ?></td>
                                <td><?= htmlspecialchars($o['product_name']) ?></td>
                                <td><?= number_format($o['price'], 0, '', ' ') ?> ₽</td>
                                <td>
                                    <form method="POST" action="update_order_status.php" style="display:inline;">
                                        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                        <select name="status" onchange="this.form.submit()" style="padding: 4px; border-radius: 4px;">
                                            <option value="new" <?= $o['status'] === 'new' ? 'selected' : '' ?>>Новый</option>
                                            <option value="processing" <?= $o['status'] === 'processing' ? 'selected' : '' ?>>В работе</option>
                                            <option value="completed" <?= $o['status'] === 'completed' ? 'selected' : '' ?>>Выполнен</option>
                                        </select>
                                    </form>
                                </td>
                                <td><?= date('d.m.Y', strtotime($o['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($section === 'reviews'): ?>
                <h1>Отзывы (<?= count($reviews) ?>)</h1>
                <div class="section">
                    <table style="width:100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8f6f4;">
                                <th style="padding: 12px; text-align: left;">ID</th>
                                <th style="padding: 12px; text-align: left;">Имя</th>
                                <th style="padding: 12px; text-align: left;">Текст</th>
                                <th style="padding: 12px; text-align: left;">Рейтинг</th>
                                <th style="padding: 12px; text-align: left;">Статус</th>
                                <th style="padding: 12px; text-align: left;">Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reviews as $r): ?>
                            <tr style="border-bottom: 1px solid #f0f0f0;">
                                <td><?= $r['id'] ?></td>
                                <td><?= htmlspecialchars($r['user_name']) ?></td>
                                <td><?= htmlspecialchars(substr($r['review_text'], 0, 40)) ?>...</td>
                                <td><?= $r['rating'] ?> ★</td>
                                <td>
                                    <?= $r['is_approved'] ? '<span style="color:#27ae60;">✅</span>' : '<span style="color:#e67e22;">⏳</span>' ?>
                                </td>
                                <td>
                                    <?php if (!$r['is_approved']): ?>
                                        <a href="approve_review.php?id=<?= $r['id'] ?>" style="display: inline-block; background: #27ae60; color: white; padding: 6px 10px; border-radius: 4px; text-decoration: none; margin-right: 5px;">Одобрить</a>
                                    <?php endif; ?>
                                    <a href="delete_review.php?id=<?= $r['id'] ?>" onclick="return confirm('Удалить?')" style="display: inline-block; background: #e74c3c; color: white; padding: 6px 10px; border-radius: 4px; text-decoration: none;">Удалить</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>