<?php
// 1. Подключаем шапку и базу данных
include 'header.php';
require_once __DIR__ . '/db.php';

// 2. СБОР ПАРАМЕТРОВ ИЗ URL
// Проверяем, какие фильтры выбрал пользователь
$cat_slug = isset($_GET['cat']) ? $_GET['cat'] : null;
$search_query = isset($_GET['q']) ? trim($_GET['q']) : null;
$min_price = isset($_GET['min_price']) && is_numeric($_GET['min_price']) ? (float)$_GET['min_price'] : null;
$max_price = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? (float)$_GET['max_price'] : null;
$only_sale = isset($_GET['sale']) ? 1 : 0;
// Специальный флаг ?view=catalog нужен, чтобы принудительно показать каталог
$view_all = isset($_GET['view']) && $_GET['view'] === 'catalog';

// 3. ОПРЕДЕЛЯЕМ РЕЖИМ РАБОТЫ СТРАНИЦЫ
// Если URL чистый (без параметров) -> показываем главную страницу
$is_homepage = empty($_GET);
?>

<main>

    <?php if ($is_homepage): ?>

        <section class="hero-banner">
            <div class="container">
                <img src="images/banner.jpg" alt="Sale Banner" class="banner-img">
            </div>
        </section>

        <section class="bestsellers" style="padding: 60px 0;">
            <div class="container">
                <h2 class="section-title" style="text-align: center;">Our Bestsellers</h2>

                <?php
                // Запрос для главной: берем первые 4 товара
                $stmt = $pdo->query("SELECT * FROM products LIMIT 4");
                $bestsellers = $stmt->fetchAll();
                ?>

                <div class="product-grid">
                    <?php foreach ($bestsellers as $product): ?>
                        <div class="product-card">
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="product-link">
                                <?php if ($product['is_sale'] == 1): ?>
                                    <span class="sale-badge">Sale</span>
                                <?php endif; ?>
                                <div class="product-image">
                                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                </div>
                                <div class="product-info">
                                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                    <p class="price">
                                        <?php if ($product['old_price']): ?>
                                            <span class="old-price"><?php echo $product['old_price']; ?> €</span>
                                        <?php endif; ?>
                                        <?php echo $product['price']; ?> €
                                    </p>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div style="text-align: center; margin-top: 40px;">
                    <a href="index.php?view=catalog" style="display: inline-block; padding: 15px 40px; background: var(--primary-color); color: white; border-radius: 30px; font-weight: bold; font-size: 18px; transition: 0.3s;">
                        Browse All Products <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

            </div>
        </section>

    <?php else: ?>

        <div class="container catalog-layout">
            
            <aside class="catalog-sidebar">
                <div class="filters-box">
                    <h3 class="filters-title">Filters</h3>
                    <form action="index.php" method="GET">
                        <?php if ($view_all): ?><input type="hidden" name="view" value="catalog"><?php endif; ?>
                        <?php if ($cat_slug): ?><input type="hidden" name="cat" value="<?php echo htmlspecialchars($cat_slug); ?>"><?php endif; ?>
                        <?php if ($search_query): ?><input type="hidden" name="q" value="<?php echo htmlspecialchars($search_query); ?>"><?php endif; ?>

                        <div class="filter-group">
                            <h4 class="filter-label">Price (€)</h4>
                            <div class="price-inputs">
                                <input type="number" name="min_price" placeholder="Min" value="<?php echo $min_price; ?>" min="0" step="0.01" class="form-input-sm">
                                <input type="number" name="max_price" placeholder="Max" value="<?php echo $max_price; ?>" min="0" step="0.01" class="form-input-sm">
                            </div>
                        </div>

                        <div class="filter-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="sale" value="1" <?php if ($only_sale) echo 'checked'; ?>>
                                Only Sale Items
                            </label>
                        </div>

                        <button type="submit" class="btn-primary-full">Apply Filters</button>
                        <a href="index.php?view=catalog" class="filter-reset">Reset All</a>
                    </form>
                </div>
            </aside>

            <section class="catalog-content">
                <?php
                try {
                    // Начинаем строить сложный SQL-запрос
                    $sql = "SELECT * FROM products WHERE 1=1";
                    $params = [];
                    $title_parts = []; // Массив для частей заголовка

                    // 1. Фильтр по категории
                    if ($cat_slug) {
                        $stmt_cat = $pdo->prepare("SELECT id, name FROM categories WHERE slug = ?");
                        $stmt_cat->execute([$cat_slug]);
                        $current_category = $stmt_cat->fetch();
                        if ($current_category) {
                            $sql .= " AND category_id = ?";
                            $params[] = $current_category['id'];
                            $title_parts[] = $current_category['name'];
                        } else {
                            $sql .= " AND 0"; // Если категории нет, ничего не найдем
                        }
                    }

                    // 2. Фильтр по поисковому запросу
                    if ($search_query) {
                        $sql .= " AND name LIKE ?";
                        $params[] = "%" . $search_query . "%";
                        $title_parts[] = 'Search: "' . htmlspecialchars($search_query) . '"';
                    }

                    // Определяем итоговый заголовок страницы
                    if (empty($title_parts)) {
                        $title = "Full Catalog";
                    } else {
                        $title = implode(" | ", $title_parts);
                    }

                    // 3. Дополнительные фильтры (цена, скидка)
                    if ($min_price !== null) {
                        $sql .= " AND price >= ?";
                        $params[] = $min_price;
                    }
                    if ($max_price !== null) {
                        $sql .= " AND price <= ?";
                        $params[] = $max_price;
                    }
                    if ($only_sale) {
                        $sql .= " AND is_sale = 1";
                    }

                    // Выполняем итоговый запрос
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute($params);
                    $products = $stmt->fetchAll();

                } catch (PDOException $e) {
                    $title = "Error";
                    $products = [];
                    echo "<p style='color: red;'>DB Error: " . $e->getMessage() . "</p>";
                }
                ?>

                <h2 class="section-title catalog-title">
                    <?php echo $title; ?>
                    <span class="catalog-count">(<?php echo count($products); ?> items)</span>
                </h2>

                <div class="product-grid catalog-grid">
                    <?php if (empty($products)): ?>
                        <p>No products found matching your criteria.</p>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                             <div class="product-card">
                                <a href="product.php?id=<?php echo $product['id']; ?>" class="product-link">
                                    <?php if ($product['is_sale'] == 1): ?>
                                        <span class="sale-badge">Sale</span>
                                    <?php endif; ?>
                                    <div class="product-image">
                                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    </div>
                                    <div class="product-info">
                                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                        <p class="price">
                                            <?php if ($product['old_price']): ?>
                                                <span class="old-price"><?php echo $product['old_price']; ?> €</span>
                                            <?php endif; ?>
                                            <?php echo $product['price']; ?> €
                                        </p>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

            </section>
        </div>

    <?php endif; ?>

</main>

<?php include 'footer.php'; ?>