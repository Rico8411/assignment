<?php
$products = [
  ['سیم برق افشان ۱.۵', 'سیم و کابل', '۱۸,۵۰۰', 'wire.svg', 'مناسب سیم‌کشی روشنایی و مصارف عمومی'],
  ['کابل برق افشان ۲×۲.۵', 'سیم و کابل', '۷۸,۰۰۰', 'cable.svg', 'انعطاف‌پذیر برای مصارف برق ساختمان'],
  ['لامپ LED حبابی ۱۲ وات', 'لامپ و روشنایی', '۶۵,۰۰۰', 'bulb.svg', 'نوردهی مناسب با مصرف انرژی پایین'],
  ['پنل LED سقفی ۱۸ وات', 'لامپ و روشنایی', '۲۴۵,۰۰۰', 'panel.svg', 'مناسب روشنایی فضاهای داخلی'],
  ['کلید یک پل روکار', 'کلید و پریز', '۸۹,۰۰۰', 'switch.svg', 'طراحی ساده برای نصب و استفاده روزمره'],
  ['پریز برق ارت‌دار', 'کلید و پریز', '۱۲۵,۰۰۰', 'socket.svg', 'دارای اتصال ارت برای سیم‌کشی استاندارد'],
  ['مینیاتوری تک‌فاز ۱۶ آمپر', 'تجهیزات حفاظتی', '۲۱۵,۰۰۰', 'breaker.svg', 'کلید حفاظتی مدارهای روشنایی و پریز'],
  ['جعبه فیوز ۸ تایی', 'تجهیزات حفاظتی', '۳۸۵,۰۰۰', 'box.svg', 'مناسب نصب تجهیزات حفاظتی ساختمان']
];
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="فروشگاه لوازم برق ساختمان؛ سیم و کابل، لامپ، کلید و پریز و تجهیزات حفاظتی">
  <title>برق‌سنتر | فروشگاه لوازم برق ساختمان</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <header class="site-header">
    <div class="wrap header-row">
      <a class="logo" href="index.php"><span class="logo-icon">⚡</span><span>برق‌سنتر<small>فروشگاه لوازم برق ساختمان</small></span></a>
      <nav>
        <a href="#home">خانه</a><a href="#products">محصولات</a><a href="about.php">درباره ما</a><a href="contact.php">تماس با ما</a>
      </nav>
      <a class="cart-link" href="#products">سبد خرید <b id="cart-count">۰</b></a>
    </div>
  </header>

  <main>
    <section class="hero" id="home">
      <div class="wrap hero-grid">
        <div class="hero-copy">
          <span class="tag">فروشگاه تخصصی تجهیزات برق ساختمان</span>
          <h1>انتخاب مطمئن برای برق‌کشی و روشنایی ساختمان</h1>
          <p>از سیم و کابل تا لامپ، کلید و پریز و تجهیزات حفاظتی؛ لوازم مورد نیاز پروژه‌های ساختمانی را یک‌جا ببینید.</p>
          <div class="hero-actions"><a class="btn primary" href="#products">مشاهده محصولات</a><a class="btn ghost" href="contact.php">ارتباط با ما</a></div>
          <div class="hero-points"><span>✓ تنوع کالا</span><span>✓ دسترسی آسان به محصولات</span><span>✓ پاسخگویی و راهنمایی</span></div>
        </div>
        <div class="hero-art">
          <div class="hero-glow"></div>
          <img src="images/wire.svg" alt="قرقره سیم برق">
          <div class="floating-note"><strong>لوازم برق ساختمان</strong><small>از زیرساخت تا روشنایی</small></div>
        </div>
      </div>
    </section>

    <section class="benefits wrap">
      <div><span>〰️</span><strong>سیم و کابل</strong><small>انواع سیم و کابل ساختمانی</small></div>
      <div><span>💡</span><strong>لامپ و روشنایی</strong><small>راهکارهای روشنایی داخلی</small></div>
      <div><span>🔌</span><strong>کلید و پریز</strong><small>تجهیزات کاربردی برق</small></div>
      <div><span>🛡️</span><strong>تجهیزات حفاظتی</strong><small>محافظت از مدارهای الکتریکی</small></div>
    </section>

    <section class="products-section wrap" id="products">
      <div class="section-title">
        <div><span class="tag">ویترین فروشگاه</span>
          <h2>محصولات فروشگاه</h2>
          <p>محصول مورد نیاز خود را جستجو یا بر اساس دسته‌بندی فیلتر کنید.</p>
        </div><span class="product-total"><?php echo count($products); ?> محصول</span>
      </div>
      <div class="filter-row">
        <input type="text" id="search" placeholder="جستجوی محصول...">
        <select id="category">
          <option value="همه">همه دسته‌بندی‌ها</option>
          <option value="سیم و کابل">سیم و کابل</option>
          <option value="لامپ و روشنایی">لامپ و روشنایی</option>
          <option value="کلید و پریز">کلید و پریز</option>
          <option value="تجهیزات حفاظتی">تجهیزات حفاظتی</option>
        </select>
      </div>
      <div class="product-grid" id="product-grid">
        <?php foreach ($products as $product): ?>
          <article class="product-card" data-name="<?php echo htmlspecialchars($product[0]); ?>" data-category="<?php echo htmlspecialchars($product[1]); ?>">
            <div class="product-image"><img src="images/<?php echo $product[3]; ?>" alt="<?php echo htmlspecialchars($product[0]); ?>"></div>
            <div class="product-info">
              <span class="category"><?php echo $product[1]; ?></span>
              <h3><?php echo $product[0]; ?></h3>
              <p><?php echo $product[4]; ?></p>
              <div class="product-bottom"><strong><?php echo $product[2]; ?> <small>تومان</small></strong><button class="add-cart" type="button">افزودن +</button></div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <p class="empty-message" id="empty-message" hidden>محصولی با این مشخصات پیدا نشد.</p>

    </section>

    <section class="cta">
      <div class="wrap cta-row">
        <div>
          <h2>برای انتخاب تجهیزات مناسب راهنمایی می‌خواهید؟</h2>
          <p>برای دریافت اطلاعات بیشتر درباره محصولات با فروشگاه تماس بگیرید.</p>
        </div><a class="btn light" href="contact.php">تماس با فروشگاه</a>
      </div>
    </section>
  </main>
  <footer class="footer">
    <div class="wrap footer-row">
      <div><strong>برق‌سنتر</strong>
        <p>فروشگاه نمونه لوازم برق ساختمان</p>
      </div>
      <div><a href="about.php">درباره ما</a><a href="contact.php">تماس با ما</a></div><small>© تمامی حقوق برای برق‌سنتر محفوظ است.</small>
    </div>
  </footer>
  <script src="script.js"></script>
</body>

</html>