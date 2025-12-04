<?php
// Настройки подключения
$host = 'localhost';
$dbname = 'crumb_and_co';
$username = 'ваш_логин';      // ← замените!
$password = 'ваш_пароль';    // ← замените!

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

// Получаем одобренные отзывы
$stmt = $pdo->prepare("SELECT user_name, review_text, rating, photo, created_at 
                       FROM reviews 
                       WHERE is_approved = 1 
                       ORDER BY created_at DESC 
                       LIMIT 10"); // максимум 10 отзывов
$stmt->execute();
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crumb & Co — Авторские торты на заказ в Иркутске</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Стили для отзывов — интегрированы прямо в файл */
/* Слайдер отзывов */
.reviews-slider-wrapper {
    width: 100%;
    max-width: 800px;
    margin: 0 auto 30px;
    overflow: hidden;
    border-radius: 12px;
}

.reviews-slider {
    display: flex;
    transition: transform 0.4s ease-in-out;
    width: 100%;
}

.review-slide {
    width: 100%;
    flex-shrink: 0;
    box-sizing: border-box;
    padding: 25px;
    background: #fff;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.reviewer-photo {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 50%;
    margin-bottom: 15px;
}

.reviewer-name {
    font-weight: bold;
    font-size: 1.2em;
    margin: 10px 0 8px;
}

.review-rating {
    color: #ff9f1a;
    font-size: 1.4em;
    margin-bottom: 12px;
}

.review-text {
    line-height: 1.6;
    color: #444;
}

/* Кнопки */
.slider__btn {
    background: #ff6b6b;
    color: white;
    border: none;
    padding: 10px 20px;
    margin: 0 10px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 18px;
}
.slider__btn:hover {
    background: #e55a5a;
}

/* Один слайд */
.review-slide {
    width: 100%;       /* ← именно width, не min-width */
    flex-shrink: 0;    /* ← запрещаем сжатие */
    box-sizing: border-box;
    padding: 25px;
    background: #fff;
    text-align: center;
}
        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .review-rating {
            color: #ff9f1a;
            font-size: 1.1em;
        }
        .review-photo {
            max-width: 180px;
            margin-top: 12px;
            border-radius: 8px;
            display: block;
        }
        .reviews-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .review-form-container {
            background: #fdf9f9;
            padding: 30px;
            border-radius: 12px;
            max-width: 600px;
            margin: 40px auto 0;
            border: 1px solid #eee;
        }
        .review-form-container h3 {
            text-align: center;
            margin-bottom: 20px;
            color: #d63031;
        }
        .review-form-container form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .review-form-container input,
        .review-form-container select,
        .review-form-container textarea {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
        }
        .review-form-container textarea {
            height: 100px;
            resize: vertical;
        }
        .alert {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 6px;
            text-align: center;
            font-weight: 500;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        /* Слайдер отзывов */
/* #reviewSlides {
    display: flex;
    transition: transform 0.4s ease-in-out;
    width: 100%;
    gap: 20px;
}
.review-slide {
    min-width: 100%;
    box-sizing: border-box;
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}
.reviewer-photo {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 50%;
    display: block;
    margin: 0 auto 15px;
}
.reviewer-name {
    font-weight: bold;
    font-size: 1.1em;
    margin-bottom: 8px;
    text-align: center;
}
.review-rating {
    color: #ff9f1a;
    font-size: 1.3em;
    text-align: center;
    margin-bottom: 12px;
}
.review-text {
    text-align: center;
    line-height: 1.5;
}
.navigation {
    text-align: center;
    margin-top: 20px;
}
.slider__btn {
    background: #ff6b6b;
    color: white;
    border: none;
    padding: 8px 16px;
    margin: 0 10px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 18px;
}
.slider__btn:hover {
    background: #ff5252;
} */
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header__logo">
                <a href="index.php">
                    <img src="img/logo.jpg" alt="Crumb & Co">
                </a>
            </div>
            <nav class="header__nav">
                <ul>
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="services.php">Категории</a></li>
                    <li><a href="about.html">Обо мне</a></li>
                    <li><a href="contacts.html">Контакты</a></li>
                    <li>
                        <a href="login.html" class="auth-button">
                            <i class="fas fa-sign-in-alt"></i> Вход
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="hero">
            <div class="container">
                <h1>Авторские торты на заказ в Иркутске</h1>
                <p>Создадим торт вашей мечты для любого праздника</p>
                <a href="services.php" class="btn btn--primary">Выбрать торт</a>
            </div>
        </div>

        <section class="categories">
            <div class="container">
                <h2>Категории</h2>
                <div class="categories__grid">
                    <a href="services.php?category=cakes" class="category-card">
                        <img src="img/1.jpg" alt="Торты">
                        <h3>Торты</h3>
                    </a>
                    <a href="services.php?category=cookies" class="category-card">
                        <img src="img/tema.jpg" alt="Печенье">
                        <h3>Печенье</h3>
                    </a>
                    <a href="services.php?category=desserts" class="category-card">
                        <img src="img/desserts.jpg" alt="Десерты">
                        <h3>Десерты</h3>
                    </a>
                    <a href="services.php?category=cupcakes" class="category-card">
                        <img src="img/cupcakes1.jpg" alt="Капкейки">
                        <h3>Капкейки</h3>
                    </a>
                </div>
            </div>
        </section>

        <section>
            <h2 style="text-align:center; margin: 40px 0 20px;">Почему стоит заказать у нас в кондитерской</h2>
            <div class="cards-container" id="prem">
                <div class="card">
                    <div class="card-icon">🍰</div>
                    <h3 class="card-title">Современное оборудование и технологии</h3>
                    <p class="card-text">Мы используем новейшие технологии и оборудование для производства нашей выпечки, что позволяет обеспечивать стабильное качество и уникальный вкус нашей продукции.</p>
                </div>
                <div class="card">
                    <div class="card-icon">🔬</div>
                    <h3 class="card-title">Контроль качества на каждом этапе</h3>
                    <p class="card-text">В нашей кондитерской имеется собственная аттестованная лаборатория, где мы проводим тщательный контроль всех ингредиентов и готовой продукции, гарантируя соответствие самым высоким стандартам.</p>
                </div>
                <div class="card">
                    <div class="card-icon">🚚</div>
                    <h3 class="card-title">Быстрая доставка с помощью современного автопарка</h3>
                    <p class="card-text">Наши курьеры обеспечивают быструю и надежную доставку, чтобы вы могли наслаждаться свежей выпечкой в любое время. Мы готовы доставить ваши заказы даже на самые сложные мероприятия.</p>
                </div>
                <div class="card">
                    <div class="card-icon">📅</div>
                    <h3 class="card-title">Индивидуальный подход и бесплатная консультация</h3>
                    <p class="card-text">Наши специалисты помогут вам выбрать идеальные десерты для вашего мероприятия и предложат индивидуальные решения, учитывая все ваши пожелания.</p>
                </div>
                <div class="card">
                    <div class="card-icon">💳</div>
                    <h3 class="card-title">Удобные способы оплаты</h3>
                    <p class="card-text">Мы предлагаем различные способы оплаты: наличный и безналичный расчет, чтобы сделать процесс заказа максимально комфортным для вас.</p>
                </div>
                <div class="card">
                    <div class="card-icon">🕑</div>
                    <h3 class="card-title">Скорость выполнения заказов</h3>
                    <p class="card-text">Мы гарантируем быструю отгрузку, чтобы вы могли получать свои сладости точно в срок.</p>
                </div>
            </div>
        </section>

        <section class="categories">
            <div class="container">
                <h2>Популярные товары</h2>
                <div class="categories__grid">
                    <a href="checkout.html?product=snickers" class="category-card">
                        <img src="img/1.jpg" alt="Торт Snickers">
                        <h3>Торт "Snickers"</h3>
                    </a>
                    <a href="checkout.html?product=raffaello" class="category-card">
                        <img src="img/2.jpg" alt="Торт Raffaello">
                        <h3>Торт "Raffaello"</h3>
                    </a>
                    <a href="checkout.html?product=red-velvet" class="category-card">
                        <img src="img/3.jpg" alt="Красный бархат">
                        <h3>Торт "Красный бархат"</h3>
                    </a>
                    <a href="checkout.html?product=napoleon" class="category-card">
                        <img src="img/4.jpg" alt="Наполеон">
                        <h3>Наполеон</h3>
                    </a>
                </div>
            </div>
        </section>

        <!-- Отзывы -->
<!-- Отзывы -->
<section class="section reviews" id="reviews-section" style="padding: 60px 0;">
    <h2 class="section-title" style="text-align:center; font-size:2.2rem; margin-bottom:40px;">Отзывы наших клиентов</h2>

    <div class="reviews-container" style="max-width:800px; margin:0 auto;">
        <?php
        // Подключаем БД и выводим отзывы
        try {
            require_once 'config/db.php';
            $stmt = $pdo->query("
                SELECT user_name, review_text, rating, photo, created_at 
                FROM reviews 
                WHERE is_approved = 1 
                ORDER BY created_at DESC 
                LIMIT 10
            ");
            $reviews = $stmt->fetchAll();

            if ($reviews):
                foreach ($reviews as $review):
                    $stars = str_repeat('★', (int)$review['rating']) . str_repeat('☆', 5 - (int)$review['rating']);
                    ?>
                    <div class="review-slide" style="
                        background:#fff;
                        padding:25px;
                        border-radius:12px;
                        box-shadow:0 4px 12px rgba(0,0,0,0.08);
                        margin-bottom:25px;
                        text-align:center;
                    ">
                        <?php if (!empty($review['photo']) && file_exists($review['photo'])): ?>
                            <img src="<?= htmlspecialchars($review['photo']) ?>" 
                                 alt="<?= htmlspecialchars($review['user_name']) ?>"
                                 style="width:80px; height:80px; object-fit:cover; border-radius:50%; margin-bottom:15px;">
                        <?php endif; ?>
                        <div style="font-weight:bold; font-size:1.2em; margin:10px 0;">
                            <?= htmlspecialchars($review['user_name']) ?>
                        </div>
                        <div style="color:#ff9f1a; font-size:1.4em; margin-bottom:12px;">
                            <?= $stars ?>
                        </div>
                        <p style="line-height:1.6; color:#444;">
                            <?= nl2br(htmlspecialchars($review['review_text'])) ?>
                        </p>
                        <small style="color:#888;"><?= date('d.m.Y', strtotime($review['created_at'])) ?></small>
                    </div>
                    <?php
                endforeach;
            else:
                ?>
                <p style="text-align:center; color:#777; font-style:italic;">Пока нет отзывов.</p>
                <?php
            endif;
        } catch (Exception $e) {
            echo '<p style="text-align:center; color:red;">Ошибка загрузки отзывов.</p>';
            error_log("Ошибка БД в отзывах: " . $e->getMessage());
        }
        ?>
    </div>

  <!-- Отзывы -->
<section class="section reviews" id="reviews-section">
    <h2 class="section-title">Отзывы наших клиентов</h2>

    <!-- Обёртка для слайдера -->
    <div class="reviews-slider-wrapper">
        <div id="reviewSlides" class="reviews-slider">
            <!-- Отзывы загрузятся сюда -->
        </div>
    </div>

    <!-- Кнопки навигации -->
    <div class="navigation" style="text-align: center; margin-top: 20px; display: none;">
        <button class="slider__btn prev" onclick="changeReview(-1)">❮</button>
        <button class="slider__btn next" onclick="changeReview(1)">❯</button>
    </div>

    <!-- Форма -->
    <div class="review-form-container">
        <h3>Оставьте свой отзыв</h3>
        <form id="reviewForm" action="add_review.php" method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Ваше имя" required>
            <input type="email" name="email" placeholder="Ваш email" required>
            <textarea name="reviewText" placeholder="Ваш отзыв" required></textarea>
            <input type="file" name="photo" accept="image/*">
            <select name="rating" required>
                <option value="">Оценка</option>
                <option value="5">5 ★</option>
                <option value="4">4 ★</option>
                <option value="3">3 ★</option>
                <option value="2">2 ★</option>
                <option value="1">1 ★</option>
            </select>
            <button type="submit" class="btn btn--primary">Добавить отзыв</button>
        </form>
    </div>
</section>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer__info">
                <img src="img/logo2.jpg" alt="Crumb & Co" class="footer__logo">
                <p>Кондитерская в Иркутске. Торты на заказ с 2025 года.</p>
            </div>
            <div class="footer__contacts">
                <h3>Контакты</h3>
                <p><i class="fas fa-phone"></i> +7 (3952) 123-456</p>
                <p><i class="fas fa-map-marker-alt"></i> г. Иркутск, ул. Ленина, 123</p>
            </div>
            <div class="footer__social">
                <h3>Мы в соцсетях</h3>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="ВКонтакте"><i class="fab fa-vk"></i></a>
                <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
    </footer>
    <script src="js/main.js"></script>
</body>
</html>