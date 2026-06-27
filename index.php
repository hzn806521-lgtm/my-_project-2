<?php
include 'db.php';
include 'header.php';

$search = isset($_GET['search']) ? cleanInput($_GET['search']) : "";
$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;
$sort = isset($_GET['sort']) ? cleanInput($_GET['sort']) : "newest";
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;

$categories = $conn->query("SELECT * FROM categories ORDER BY id ASC");
$featured = $conn->query("SELECT p.*, d.percentage FROM products p LEFT JOIN discounts d ON p.id = d.product_id WHERE p.featured = 1 LIMIT 8");
?>

<style>


:root {
        --shop-gold: #d4af37;
        --shop-dark: #0f172a;
        --shop-panel: #1e293b;
    }

    * {
        font-family: 'Vazir', sans-serif;
    }

    body {
        background-color: #111827;
        min-height: 100vh;
        cursor: default;
        overflow-x: hidden;
    }

    .top-nav {
        background: rgba(17, 24, 39, 0.95);
        border-bottom: 1px solid #374151;
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 50;
        backdrop-filter: blur(10px);
    }

    .hero-banner {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7e22ce 100%);
        position: relative;
        overflow: hidden;
    }

    .hero-banner::before {
        content: '';
        position: absolute;
        inset: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 600"><defs><pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M 40 0 L 0 0 0 40" fill="none" stroke="rgba(255,255,255,0.03)" stroke-width="1"/></pattern></defs><rect width="1200" height="600" fill="url(%23grid)"/></svg>');
    }

    .product-card {
        background: #1e293b;
        border: 1px solid #374151;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .product-card:hover {
        transform: translateY(-12px);
        border-color: #d4af37;
        box-shadow: 0 20px 40px rgba(212, 175, 55, 0.2);
    }

    .product-image {
        aspect-ratio: 1;
        background: #111827;
        overflow: hidden;
        position: relative;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .product-card:hover .product-image img {
        transform: scale(1.08);
    }

    .product-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: #d4af37;
        color: #111827;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: bold;
        z-index: 10;
    }

    .badge-sale {
        background: #ef4444;
        color: white;
    }

    .wishlist-btn {
        position: absolute;
        top: 12px;
        left: 12px;
        width: 40px;
        height: 40px;
        background: rgba(212, 175, 55, 0.9);
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        transition: all 0.3s;
        z-index: 10;
    }

    .wishlist-btn:hover {
        background: #d4af37;
        transform: scale(1.1);
    }

    .wishlist-btn.active {
        background: #ef4444;
    }

    .rating-stars {
        display: flex;
        gap: 2px;
        align-items: center;
    }

    .star {
        color: #fbbf24;
        font-size: 14px;
    }

    .star.empty {
        color: #6b7280;
    }

    .category-chip {
        padding: 10px 20px;
        background: #1e293b;
        border: 1.5px solid #374151;
        border-radius: 24px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 14px;
        font-weight: 500;
    }

    .category-chip:hover {
        border-color: #d4af37;
    }

    .category-chip.active {
        background: #d4af37;
        color: #111827;
        border-color: #d4af37;
    }

    .section-title {
        text-align: center;
        margin-bottom: 40px;
    }

    .section-title h2 {
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 12px;
        background: linear-gradient(135deg, #ffffff, #d4af37);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .section-title .underline {
        width: 100px;
        height: 4px;
        background: linear-gradient(90deg, #d4af37, transparent);
        margin: 0 auto 16px;
        border-radius: 2px;
    }

    .footer {
        background: #0f172a;
        border-top: 1px solid #374151;
        color: #d1d5db;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in-up {
        animation: fadeInUp 0.6s ease-out;
    }
</style>

<!-- نوار بالایی -->
<nav class="top-nav">
    <div class="container mx-auto px-4 py-3 flex items-center justify-between gap-4 flex-wrap">
        <div class="flex items-center gap-3">
            <img src="https://cdn-icons-png.flaticon.com/512/3159/3159614.png" class="w-7 h-7" alt="Logo">
            <span class="text-white font-bold text-lg">آلس اسپورت</span>
        </div>

        <form method="GET" class="flex-grow flex max-w-md">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="جستجو..."
                class="search-box w-full px-4 py-2 rounded-lg">
        </form>

        <div class="flex items-center gap-3">
            <a href="wishlist.php" class="text-[#d4af37] hover:text-white transition text-sm">❤️</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <button onclick="openProfileModal()" class="w-9 h-9 rounded-full bg-[#d4af37] overflow-hidden">
                    <img src="<?php echo isset($_SESSION['user_pic']) ? $_SESSION['user_pic'] : 'https://cdn-icons-png.flaticon.com/512/747/747376.png'; ?>"
                        class="w-full h-full object-cover">
                </button>
            <?php else: ?>
                <button onclick="openAuthModal()" class="btn-shop px-4 py-2 rounded-lg text-xs font-bold">ورود</button>
            <?php endif; ?>
            <?php if (isset($_SESSION['is_admin'])): ?>
                <a href="admin.php" class="text-[#d4af37] text-sm font-bold">⚙️</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="h-16"></div>

<!-- بنر اصلی -->
<?php if (empty($search)): ?>
    <div class="hero-banner py-20 relative z-0">
        <div class="container mx-auto px-4 relative z-10">
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <div class="fade-in-up">
                    <span class="text-[#d4af37] text-sm font-bold">🌟 کالکشن جدید</span>
                    <h1 class="text-5xl md:text-6xl font-black text-white mt-4 mb-6 leading-tight">
                        بهترین لباس‌ها برای <span class="text-[#d4af37]">تو</span>
                    </h1>
                    <p class="text-gray-200 text-lg mb-8">جدیدترین و محبوب‌ترین کالکشن‌های بهاری و تابستانی اینجا هستند</p>
                    <div class="flex gap-4">
                        <a href="#products-section" class="btn-shop px-8 py-4 rounded-lg font-bold inline-block">مشاهده
                            محصولات</a>
                        <button
                            class="px-8 py-4 border-2 border-[#d4af37] rounded-lg font-bold text-white hover:bg-[#d4af37]/10 transition">بیشتر
                            بدانید</button>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="relative w-full h-80 rounded-2xl overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1509631179647-0177331693ae?w=500&h=500&fit=crop"
                            class="w-full h-full object-cover" alt="Featured">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#1e3c72] via-transparent to-transparent"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- بخش محصولات پیشنهادی -->
<?php if ($featured && $featured->num_rows > 0): ?>
    <div class="py-16 bg-gradient-to-b from-transparent to-[#1e293b]/20">
        <div class="container mx-auto px-4">
            <div class="section-title">
                <div class="underline"></div>
                <h2>🌟 محصولات ویژه</h2>
                <p class="text-gray-400">برترین انتخاب‌های ما برای شما</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php while ($row = $featured->fetch_assoc()):
                    $img = !empty($row['image']) ? $row['image'] : 'https://via.placeholder.com/400';
                    $discount = $row['percentage'] ?? 0;
                    $new_price = $discount > 0 ? $row['price'] * (100 - $discount) / 100 : $row['price'];
                    ?>
                    <div class="product-card fade-in-up" style="animation-delay: 0.1s">
                        <div class="product-image relative">
                            <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                            <?php if ($discount > 0): ?>
                                <span class="product-badge badge-sale">%<?php echo $discount; ?> تخفیف</span>
                            <?php endif; ?>
                            <button class="wishlist-btn" onclick="toggleWishlist(<?php echo $row['id']; ?>, this)">♡</button>
                        </div>
                        <div class="p-4 flex flex-col flex-grow">
                            <h3 class="text-white font-bold mb-2 line-clamp-1"><?php echo $row['name']; ?></h3>
                            <div class="rating-stars mb-2">
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star empty">★</span>
                                <span class="text-xs text-gray-400 mr-2">(۳۲)</span>
                            </div>
                            <p class="text-gray-400 text-xs mb-3 line-clamp-2"><?php echo $row['description']; ?></p>
                            <div class="border-t border-[#374151] pt-3 mt-auto">
                                <div class="flex justify-between items-end">
                                    <div>
                                        <span
                                            class="text-[#d4af37] font-bold text-lg"><?php echo number_format($new_price); ?></span>
                                        <?php if ($discount > 0): ?>
                                            <span
                                                class="text-gray-500 line-through text-xs mr-2"><?php echo number_format($row['price']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <a href="order.php?id=<?php echo $row['id']; ?>"
                                        class="btn-shop px-3 py-1.5 rounded text-xs font-bold">خرید</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- قسمت محصولات -->
<div id="products-section" class="py-16">
    <div class="container mx-auto px-4">
        <div class="section-title">
            <div class="underline"></div>
            <h2>کالکشن محصولات</h2>
            <p class="text-gray-400">تمام محصولات ما را اینجا ببینید</p>
        </div>

        <!-- فیلتر دسته‌بندی -->
        <div class="mb-8 flex gap-3 overflow-x-auto pb-3">
            <button class="category-chip active" onclick="filterCategory(0, this)">همه</button>
            <?php while ($cat = $categories->fetch_assoc()): ?>
                <button class="category-chip" onclick="filterCategory(<?php echo $cat['id']; ?>, this)">
                    <?php echo $cat['icon'] ?? '📦'; ?>     <?php echo $cat['name']; ?>
                </button>
            <?php endwhile; ?>
        </div>

        <!-- خیارهای مرتب‌سازی و جستجو -->
        <div class="flex gap-4 mb-8 flex-wrap">
            <form method="GET" class="flex-grow flex gap-2">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                    placeholder="نام محصول..." class="input-shop flex-grow rounded-lg px-4 py-3 text-sm">
                <?php if ($category_id > 0): ?>
                    <input type="hidden" name="category" value="<?php echo $category_id; ?>">
                <?php endif; ?>
                <button type="submit" class="btn-shop px-6 py-3 rounded-lg font-bold text-sm">🔍 جستجو</button>
            </form>
            <select class="input-shop rounded-lg px-4 py-3 text-sm"
                onchange="location.href = '?<?php echo (empty($search) ? '' : 'search=' . urlencode($search) . '&'); ?>sort=' + this.value">
                <option value="newest">جدیدترین</option>
                <option value="price-low">کمترین قیمت</option>
                <option value="price-high">بیشترین قیمت</option>
                <option value="popular">محبوب‌ترین</option>
            </select>
        </div>

        <!-- شبکه محصولات -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php
            $per_page = 12;
            $where = "1=1";
            $params = [];
            $types = "";

            if (!empty($search)) {
                $where .= " AND name LIKE ?";
                $params[] = "%$search%";
                $types .= "s";
            }

            if ($category_id > 0) {
                $where .= " AND id IN (SELECT product_id FROM product_categories WHERE category_id = ?)";
                $params[] = $category_id;
                $types .= "i";
            }

            $count_query = "SELECT COUNT(*) as total FROM products WHERE $where";
            if (!empty($params)) {
                $count_stmt = $conn->prepare($count_query);
                $count_stmt->bind_param($types, ...$params);
                $count_stmt->execute();
                $count_row = $count_stmt->get_result()->fetch_assoc();
            } else {
                $count_row = $conn->query($count_query)->fetch_assoc();
            }

            $total = $count_row['total'];
            $total_pages = ceil($total / $per_page);
            $offset = ($page - 1) * $per_page;

            $order_by = "ORDER BY id DESC";
            if ($sort === 'price-low')
                $order_by = "ORDER BY price ASC";
            elseif ($sort === 'price-high')
                $order_by = "ORDER BY price DESC";

            $query = "SELECT p.*, d.percentage FROM products p LEFT JOIN discounts d ON p.id = d.product_id WHERE $where $order_by LIMIT ? OFFSET ?";
            $stmt = $conn->prepare($query);
            $params[] = $per_page;
            $params[] = $offset;
            $types .= "ii";
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $i = 0;
                while ($row = $result->fetch_assoc()) {
                    $i++;
                    $img = !empty($row['image']) ? $row['image'] : 'https://via.placeholder.com/400';
                    $discount = $row['percentage'] ?? 0;
                    $new_price = $discount > 0 ? $row['price'] * (100 - $discount) / 100 : $row['price'];
                    ?>
                    <div class="product-card fade-in-up" style="animation-delay: <?php echo ($i % 4) * 0.1; ?>s">
                        <div class="product-image relative">
                            <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>"
                                onclick="trackView(<?php echo $row['id']; ?>)">
                            <?php if ($discount > 0): ?>
                                <span class="product-badge badge-sale">%<?php echo $discount; ?></span>
                            <?php endif; ?>
                            <?php if ($row['on_sale']): ?>
                                <span class="product-badge">🔥 فروش‌شده</span>
                            <?php endif; ?>
                            <button class="wishlist-btn" onclick="toggleWishlist(<?php echo $row['id']; ?>, this)">♡</button>
                        </div>
                        <div class="p-4 flex flex-col flex-grow">
                            <h3 class="text-white font-bold mb-1 line-clamp-1"><?php echo $row['name']; ?></h3>
                            <div class="rating-stars mb-2">
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star empty">★</span>
                                <span class="text-xs text-gray-400 mr-1">(۲۴)</span>
                            </div>
                            <p class="text-gray-400 text-xs mb-3 line-clamp-2"><?php echo $row['description']; ?></p>
                            <?php if ($row['stock_quantity'] < 10): ?>
                                <p class="text-[#ef4444] text-xs font-bold mb-2">⚠ تنها <?php echo $row['stock_quantity']; ?> عدد
                                    باقی</p>
                            <?php endif; ?>
                            <div class="border-t border-[#374151] pt-3 mt-auto">
                                <div class="flex justify-between items-end">
                                    <div>
                                        <span
                                            class="text-[#d4af37] font-bold text-lg"><?php echo number_format($new_price); ?></span>
                                        <?php if ($discount > 0): ?>
                                            <div class="text-gray-500 line-through text-xs">
                                                <?php echo number_format($row['price']); ?> ت</div>
                                        <?php endif; ?>
                                    </div>
                                    <a href="order.php?id=<?php echo $row['id']; ?>"
                                        class="btn-shop px-3 py-1.5 rounded text-xs font-bold">خرید</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="col-span-full py-12 text-center"><p class="text-gray-500 text-lg">محصولی یافت نشد 😔</p></div>';
            }
            ?>
        </div>

        <!-- صفحه‌بندی -->
        <?php if ($total_pages > 1): ?>
            <div class="flex justify-center items-center gap-3 mt-12">
                <?php if ($page > 1): ?>
                    <a href="?<?php echo (empty($search) ? '' : 'search=' . urlencode($search) . '&'); ?><?php echo ($category_id > 0 ? 'category=' . $category_id . '&' : ''); ?>page=<?php echo $page - 1; ?>"
                        class="btn-shop px-4 py-2 rounded-lg text-sm">← قبلی</a>
                <?php endif; ?>

                <div class="flex gap-2">
                    <?php
                    $start = max(1, $page - 2);
                    $end = min($total_pages, $page + 2);
                    for ($i = $start; $i <= $end; $i++):
                        ?>
                        <a href="?<?php echo (empty($search) ? '' : 'search=' . urlencode($search) . '&'); ?><?php echo ($category_id > 0 ? 'category=' . $category_id . '&' : ''); ?>page=<?php echo $i; ?>"
                            class="px-3 py-2 rounded-lg text-sm <?php echo $i == $page ? 'bg-[#d4af37] text-black font-bold' : 'bg-[#1e293b] text-white border border-[#374151]'; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                </div>

                <?php if ($page < $total_pages): ?>
                    <a href="?<?php echo (empty($search) ? '' : 'search=' . urlencode($search) . '&'); ?><?php echo ($category_id > 0 ? 'category=' . $category_id . '&' : ''); ?>page=<?php echo $page + 1; ?>"
                        class="btn-shop px-4 py-2 rounded-lg text-sm">بعدی →</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- فوتر -->
<footer class="footer py-16 mt-20">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-4 gap-8 mb-12">
            <!-- درباره ما -->
            <div>
                <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                    <img src="https://cdn-icons-png.flaticon.com/512/3159/3159614.png" class="w-6 h-6" alt="">
                    آلس
                </h3>
                <p class="text-gray-400 text-sm leading-relaxed">بهترین پوشاک‌های دختری و پسری با کیفیت‌ترین قیمت</p>
                <div class="flex gap-3 mt-4">
                    <a href="#" class="text-[#d4af37] hover:text-white transition">f</a>
                    <a href="#" class="text-[#d4af37] hover:text-white transition">📷</a>
                    <a href="#" class="text-[#d4af37] hover:text-white transition">𝕏</a>
                </div>
            </div>

            <!-- دسته‌بندی‌ها -->
            <div>
                <h4 class="text-white font-bold mb-4">دسته‌بندی‌ها</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="?category=1" class="hover:text-[#d4af37] transition">کاپشن و ژاکت</a></li>
                    <li><a href="?category=2" class="hover:text-[#d4af37] transition">تی‌شرت و پیراهن</a></li>
                    <li><a href="?category=3" class="hover:text-[#d4af37] transition">شلوار و دامن</a></li>
                    <li><a href="?category=4" class="hover:text-[#d4af37] transition">لباس‌ها</a></li>
                </ul>
            </div>

            <!-- راهنمایی -->
            <div>
                <h4 class="text-white font-bold mb-4">راهنمایی</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="#" class="hover:text-[#d4af37] transition">درباره ما</a></li>
                    <li><a href="#" class="hover:text-[#d4af37] transition">شرایط و قوانین</a></li>
                    <li><a href="#" class="hover:text-[#d4af37] transition">سیاست حریم خصوصی</a></li>
                    <li><a href="#" class="hover:text-[#d4af37] transition">تماس با ما</a></li>
                </ul>
            </div>

            <!-- خبرنامه -->
            <div>
                <h4 class="text-white font-bold mb-4">📧 خبرنامه</h4>
                <p class="text-gray-400 text-sm mb-3">آخرین تخفیف‌ها را دریافت کن</p>
                <form id="newsletter-form" class="flex flex-col gap-2">
                    <input type="email" placeholder="ایمیل خود را وارد کن"
                        class="input-shop rounded-lg px-4 py-2 text-sm" required>
                    <button type="submit" class="btn-shop px-4 py-2 rounded-lg font-bold text-sm">عضویت</button>
                </form>
            </div>
        </div>

        <div
            class="border-t border-[#374151] pt-8 flex flex-col md:flex-row justify-between items-center text-gray-400 text-sm">
            <p>© ۱۴۰۳ آلس. تمام حقوق محفوظ است.</p>
            <div class="flex gap-4 mt-4 md:mt-0">
                <img src="https://img.shields.io/badge/SSL_Secure-Yes-green" alt="SSL">
            </div>
        </div>
    </div>
</footer>

<!-- =========================================
     مدال‌های ورود، ثبت نام و پروفایل
     ========================================= -->

<div id="auth-modal"
    class="fixed inset-0 z-[100] hidden flex items-center justify-center bg-black/90 backdrop-blur-md transition-opacity duration-300 opacity-0">
    <div class="relative w-full max-w-md shop-modal rounded-3xl p-8 text-center transform scale-90 transition-transform duration-300"
        id="auth-box-content">
        <button onclick="closeAuthModal()"
            class="absolute top-5 right-5 text-gray-400 hover:text-white transition">&times;</button>

        <div class="flex justify-center mb-6">
            <div
                class="bg-gradient-to-br from-[#d4af37] to-[#8a7222] p-4 rounded-2xl shadow-[0_0_20px_rgba(212,175,55,0.3)]">
                <img src="https://cdn-icons-png.flaticon.com/512/3159/3159614.png"
                    class="w-10 h-10 brightness-0 invert">
            </div>
        </div>

        <!-- فرم ثبت نام -->
        <div id="register-step-1">
            <h2 class="text-2xl font-bold text-white mb-2">عضویت در باشگاه</h2>
            <p class="text-gray-400 text-xs mb-8">لطفاً اطلاعات زیر را دقیق وارد کنید</p>
            <input type="hidden" id="csrf-token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
            <div class="space-y-4">
                <input type="text" id="reg-name" placeholder="نام و نام خانوادگی"
                    class="w-full input-shop rounded-xl p-3 text-sm">
                <input type="email" id="reg-email" placeholder="ایمیل"
                    class="w-full input-shop rounded-xl p-3 text-sm text-left" dir="ltr">
                <input type="number" id="reg-phone" placeholder="شماره موبایل"
                    class="w-full input-shop rounded-xl p-3 text-sm text-left" dir="ltr">
                <input type="password" id="reg-pass" placeholder="رمز عبور"
                    class="w-full input-shop rounded-xl p-3 text-sm text-left" dir="ltr">
                <input type="password" id="reg-confirm-pass" placeholder="تکرار رمز عبور"
                    class="w-full input-shop rounded-xl p-3 text-sm text-left" dir="ltr">
                <div id="error-message" class="text-red-500 text-xs hidden"></div>
            </div>
            <button onclick="requestRegister()"
                class="w-full btn-shop py-3.5 rounded-xl mt-8 text-sm font-bold shadow-lg cursor-pointer">دریافت کد
                تایید</button>
            <p class="mt-6 text-xs text-gray-500">حساب دارید؟ <span onclick="switchAuthMode('login')"
                    class="text-[#d4af37] cursor-pointer hover:underline font-bold">وارد شوید</span></p>
        </div>

        <!-- فرم تایید کد -->
        <div id="register-step-2" class="hidden">
            <h2 class="text-2xl font-bold text-white mb-2">تایید ایمیل 📧</h2>
            <p class="text-gray-400 text-xs mb-8">کد ارسال شده به ایمیل را وارد کنید.</p>
            <input type="number" id="verify-code" placeholder="• • • •"
                class="w-2/3 mx-auto text-center text-3xl tracking-[12px] input-shop rounded-xl p-4 mb-8 font-mono text-white focus:border-[#d4af37]">
            <button onclick="verifyAndLogin()"
                class="w-full btn-shop py-3.5 rounded-xl text-sm font-bold shadow-lg cursor-pointer">تایید و
                ورود</button>
            <p onclick="switchAuthMode('register')" class="mt-6 text-xs text-gray-500 cursor-pointer hover:text-white">
                بازگشت</p>
        </div>

        <!-- فرم ورود (با ایمیل) -->
        <div id="login-form" class="hidden">
            <h2 class="text-2xl font-bold text-white mb-2">خوش آمدید 👋</h2>
            <p class="text-gray-400 text-xs mb-8">برای ورود، ایمیل و رمز عبور خود را وارد کنید.</p>
            <div class="space-y-4">
                <input type="email" id="login-email" placeholder="ایمیل"
                    class="w-full input-shop rounded-xl p-3 text-sm text-left" dir="ltr">
                <input type="password" id="login-pass" placeholder="رمز عبور"
                    class="w-full input-shop rounded-xl p-3 text-sm text-left" dir="ltr">
            </div>
            <button onclick="performLogin()"
                class="w-full btn-shop py-3.5 rounded-xl mt-8 text-sm font-bold shadow-lg cursor-pointer">ورود به
                حساب</button>
            <p class="mt-6 text-xs text-gray-500">حساب ندارید؟ <span onclick="switchAuthMode('register')"
                    class="text-[#d4af37] cursor-pointer hover:underline font-bold">ثبت نام کنید</span></p>
        </div>
    </div>
</div>

<!-- مدال پروفایل -->
<div id="profile-modal"
    class="fixed inset-0 z-[100] hidden flex items-center justify-center bg-black/90 backdrop-blur-md transition-opacity duration-300 opacity-0">
    <div class="relative w-full max-w-lg shop-modal rounded-3xl overflow-hidden flex flex-col max-h-[85vh] transform scale-95 transition-all"
        id="profile-box-content">
        <!-- هدر پروفایل -->
        <div class="bg-[#111827] p-6 border-b border-gray-700 relative flex items-center gap-5">
            <button onclick="closeProfileModal()"
                class="absolute top-4 right-4 text-gray-500 hover:text-white">&times;</button>
            <div class="relative group cursor-pointer">
                <img src="<?php echo isset($_SESSION['user_pic']) ? $_SESSION['user_pic'] : ''; ?>" id="dash-img"
                    class="w-20 h-20 rounded-full object-cover border-4 border-[#1e293b] ring-2 ring-[#d4af37]">
                <div id="dash-loader"
                    class="absolute inset-0 bg-black/60 rounded-full hidden items-center justify-center">
                    <div class="w-6 h-6 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                </div>
                <label for="dash-upload"
                    class="absolute bottom-0 right-0 bg-[#d4af37] text-black p-1.5 rounded-full cursor-pointer hover:scale-110 transition shadow-lg border border-[#111827]">
                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                </label>
                <input type="file" id="dash-upload" class="hidden" accept="image/*" onchange="uploadProfile()">
            </div>
            <div>
                <h3 class="text-xl font-bold text-white">
                    <?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'کاربر مهمان'; ?></h3>
                <span
                    class="text-xs text-[#d4af37] bg-[#d4af37]/10 px-2 py-0.5 rounded border border-[#d4af37]/20 mt-1 inline-block">
                    <?php echo isset($_SESSION['user_phone']) ? $_SESSION['user_phone'] : ''; ?>
                </span>
            </div>
        </div>

        <!-- چت پشتیبانی -->
        <div class="flex-1 flex flex-col bg-[#0f172a] p-0 min-h-[350px]">
            <div class="p-3 bg-[#1e293b] border-b border-gray-700 text-xs text-gray-400 flex items-center gap-2">
                <span>💬</span> چت با پشتیبانی</div>
            <div id="chat-history" class="flex-1 overflow-y-auto space-y-4 p-5 custom-scroll">
                <?php
                if (isset($_SESSION['user_id'])) {
                    $uid = intval($_SESSION['user_id']);
                    $msgs = $conn->query("SELECT * FROM messages WHERE user_id = $uid ORDER BY created_at ASC");
                    if ($msgs->num_rows > 0) {
                        while ($m = $msgs->fetch_assoc()) {
                            $isUser = $m['sender'] == 'user';
                            $align = $isUser ? 'justify-end' : 'justify-start';
                            $bg = $isUser ? 'bg-[#4f46e5] text-white rounded-tl-sm' : 'bg-gray-700 text-white rounded-tr-sm';
                            echo "<div class='flex $align animate__animated animate__fadeInUp animate__faster'><div class='$bg text-sm px-4 py-2.5 rounded-2xl max-w-[85%] leading-relaxed'>{$m['message']}</div></div>";
                        }
                    } else {
                        echo '<div class="h-full flex flex-col items-center justify-center text-gray-600 gap-3 opacity-50"><p class="text-sm">پیامی نیست...</p></div>';
                    }
                }
                ?>
            </div>
            <div class="p-4 bg-[#111827] border-t border-gray-700 flex gap-3">
                <input type="text" id="chat-input" placeholder="متن پیام..."
                    class="flex-grow bg-gray-800 border border-gray-600 rounded-full px-5 py-3 text-white text-sm focus:border-[#d4af37] focus:outline-none transition">
                <button onclick="sendMessage()"
                    class="bg-[#d4af37] text-black rounded-full w-12 h-12 flex items-center justify-center hover:scale-105 transition shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 rotate-180" viewBox="0 0 20 20"
                        fill="currentColor">
                        <path
                            d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                    </svg>
                </button>
            </div>
        </div>
        <div class="bg-[#0f172a] p-2 text-center">
            <a href="auth.php?logout=true"
                class="text-red-500/70 text-[10px] hover:text-red-500 font-bold tracking-wider uppercase transition">خروج</a>
        </div>
    </div>
</div>

<!-- توابع جاوااسکریپت -->
<script>
    function filterCategory(id, btn) {
        const buttons = document.querySelectorAll('.category-chip');
        buttons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const url = new URL(window.location);
        if (id === 0) {
            url.searchParams.delete('category');
        } else {
            url.searchParams.set('category', id);
        }
        url.searchParams.set('page', '1');
        window.location = url.toString();
    }

    function toggleWishlist(productId, btn) {
        fetch('api/wishlist.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=check&product_id=' + productId
        })
            .then(r => r.json())
            .then(d => {
                const action = d.in_wishlist ? 'remove' : 'add';
                return fetch('api/wishlist.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'action=' + action + '&product_id=' + productId
                });
            })
            .then(r => r.json())
            .then(d => {
                if (d.status === 'success') {
                    btn.classList.toggle('active');
                    btn.textContent = btn.classList.contains('active') ? '❤️' : '♡';
                }
            })
            .catch(err => alert('خطا در ارتباط'));
    }

    function trackView(productId) {
        fetch('api/track-view.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'product_id=' + productId
        }).catch(() => { });
    }

    document.getElementById('newsletter-form')?.addEventListener('submit', function (e) {
        e.preventDefault();
        const email = this.querySelector('input[type="email"]').value;

        fetch('api/newsletter.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'email=' + encodeURIComponent(email)
        })
            .then(r => r.json())
            .then(d => {
                alert(d.message);
                if (d.status === 'success') {
                    this.reset();
                }
            });
    });

    // توابع مدال‌ها (ورود/ثبت‌نام)
    function toggleModal(mId, bId, show) {
        const m = document.getElementById(mId), b = document.getElementById(bId);
        if (show) {
            m.classList.remove('hidden');
            setTimeout(() => { m.classList.remove('opacity-0'); b.classList.remove('scale-90'); b.classList.add('scale-100') }, 10);
            if (mId === 'profile-modal') setTimeout(() => document.getElementById('chat-history').scrollTop = document.getElementById('chat-history').scrollHeight, 100);
        } else {
            m.classList.add('opacity-0'); b.classList.remove('scale-100'); b.classList.add('scale-90');
            setTimeout(() => { m.classList.add('hidden') }, 300);
        }
    }
    const openAuthModal = () => toggleModal('auth-modal', 'auth-box-content', true);
    const closeAuthModal = () => toggleModal('auth-modal', 'auth-box-content', false);
    const openProfileModal = () => toggleModal('profile-modal', 'profile-box-content', true);
    const closeProfileModal = () => toggleModal('profile-modal', 'profile-box-content', false);
    function switchAuthMode(mode) {
        document.getElementById('login-form').classList.toggle('hidden', mode !== 'login');
        document.getElementById('register-step-1').classList.toggle('hidden', mode === 'login');
    }

    function showError(msg) {
        const errorDiv = document.getElementById('error-message');
        if (errorDiv) {
            errorDiv.innerText = msg;
            errorDiv.classList.remove('hidden');
            setTimeout(() => errorDiv.classList.add('hidden'), 5000);
        }
    }

    function requestRegister() {
        const n = document.getElementById('reg-name').value, e = document.getElementById('reg-email').value, p = document.getElementById('reg-phone').value, pw = document.getElementById('reg-pass').value, cpw = document.getElementById('reg-confirm-pass').value;
        if (!n || !e || !p || !pw || !cpw) return showError("لطفا تمام فیلدها را پر کنید");
        if (pw !== cpw) return showError("رمز عبور و تکرار آن مطابقت ندارند");

        const fd = new FormData();
        fd.append('action', 'register_request');
        fd.append('name', n);
        fd.append('email', e);
        fd.append('phone', p);
        fd.append('password', pw);
        fd.append('csrf_token', document.getElementById('csrf-token').value);

        fetch('auth.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(d => {
                if (d.status === 'success') {
                    document.getElementById('register-step-1').classList.add('hidden');
                    document.getElementById('register-step-2').classList.remove('hidden');
                } else {
                    showError(d.message);
                }
            })
            .catch(err => showError('خطا در ارتباط'));
    }

    function verifyAndLogin() {
        const e = document.getElementById('reg-email').value, c = document.getElementById('verify-code').value;
        const fd = new FormData();
        fd.append('action', 'verify_code');
        fd.append('email', e);
        fd.append('code', c);
        fd.append('csrf_token', document.getElementById('csrf-token').value);

        fetch('auth.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(d => d.status === 'success' ? location.reload() : showError(d.message))
            .catch(err => showError('خطا در ارتباط'));
    }

    function performLogin() {
        const e = document.getElementById('login-email').value, pw = document.getElementById('login-pass').value;
        const fd = new FormData();
        fd.append('action', 'login');
        fd.append('email', e);
        fd.append('password', pw);
        fd.append('csrf_token', document.getElementById('csrf-token').value);

        fetch('auth.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(d => d.status === 'success' ? location.reload() : showError(d.message))
            .catch(err => showError('خطا در ارتباط'));
    }

    function uploadProfile() {
        const f = document.getElementById('dash-upload').files[0];
        if (!f) return;

        const maxSize = 5 * 1024 * 1024;
        if (f.size > maxSize) return showError('اندازه فایل بیشتر از ۵ مگابایت است');

        document.getElementById('dash-loader').classList.replace('hidden', 'flex');
        const fd = new FormData();
        fd.append('action', 'upload_profile');
        fd.append('profile_img', f);
        fd.append('csrf_token', document.getElementById('csrf-token').value);

        fetch('auth.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(d => {
                document.getElementById('dash-loader').classList.replace('flex', 'hidden');
                if (d.status === 'success') {
                    document.getElementById('dash-img').src = d.url;
                    location.reload();
                } else showError(d.message);
            })
            .catch(err => {
                document.getElementById('dash-loader').classList.replace('flex', 'hidden');
                showError('خطا در بارگذاری');
            });
    }

    function sendMessage() {
        const m = document.getElementById('chat-input').value;
        if (!m.trim()) return;

        const fd = new FormData();
        fd.append('action', 'send_msg');
        fd.append('message', m);
        fd.append('csrf_token', document.getElementById('csrf-token').value);

        fetch('auth.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(d => {
                if (d.status === 'success') {
                    const c = document.getElementById('chat-history');
                    c.innerHTML += `<div class='flex justify-start animate__animated animate__fadeInUp animate__faster'><div class='bg-gray-700 text-white text-sm px-4 py-2.5 rounded-2xl max-w-[85%] leading-relaxed'>${m}</div></div>`;
                    c.scrollTop = c.scrollHeight;
                    document.getElementById('chat-input').value = '';
                }
            });
    }
</script>

<!-- اضافه کردن دستیار هوشمند - DISABLED temporarily due to performance -->
<!-- <?php include 'assistant.php'; ?> -->