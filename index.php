<?php

$apiUrl = "https://fakestoreapi.com/products";
$products = [];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
  $errorMsg = "cURL Error: " . $err;
} else {
  $products = json_decode($response, true);
  if (!is_array($products)) {
    $errorMsg = "Invalid API response.";
    $products = [];
  }
}

// print_r($products);

function escapeHtml($str) {
  return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
function formatPrice($num) {
  return "€" . number_format((float)$num, 2);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Product</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #fafafa;
      color: #111827;
    }
    header {
      border-bottom: 1px solid #e5e7eb;
      padding: 12px 24px;
    }
    .nav-link {
      color: #374151;
      font-weight: 500;
    }
    .nav-link:hover {
      color: #111827;
    }
    .hero {
      background-color: #f9fafb;
      text-align: center;
      padding: 50px 20px;
      margin-bottom: 20px;
    }
    .hero h2 {
      font-size: 1.8rem;
      font-weight: 600;
      color: #111827;
    }
    .category-tabs {
      border-bottom: 1px solid #e5e7eb;
      margin-bottom: 20px;
    }
    .category-tabs .nav-link {
      border: none;
      border-radius: 0;
      padding: 10px 15px;
      color: #374151;
    }
    .category-tabs .nav-link.active {
      border-bottom: 2px solid #111827;
      color: #111827;
      font-weight: 600;
    }
    .product-card {
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      background-color: #fff;
      transition: box-shadow 0.2s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .product-card:hover {
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }
    .product-img {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 200px;
      padding: 10px;
    }
    .product-img img {
      max-height: 100%;
      max-width: 100%;
      object-fit: contain;
    }
    .product-info {
      padding: 15px;
      flex: 1;
    }
    .product-title {
      font-size: 0.95rem;
      font-weight: 500;
      margin-bottom: 6px;
      min-height: 40px;
      color: #111827;
    }
    .product-price {
      font-weight: 600;
      color: #111827;
    }
    .product-footer {
      padding: 0 15px 15px 15px;
    }
    .btn-cart {
      width: 100%;
      background-color: #111827;
      color: #fff;
      font-size: 0.9rem;
      border-radius: 8px;
      padding: 6px 12px;
    }
    .btn-cart:hover {
      background-color: #374151;
    }
    @media (max-width: 767px) {
      .hero {
        padding: 30px 15px;
      }
      .hero h2 {
        font-size: 1.4rem;
      }
    }
  </style>
</head>
<body>

<header class="d-flex justify-content-between align-items-center">
  <div class="d-flex align-items-center">
    <span class="fs-4 fw-bold">Logo</span>
  </div>
  <ul class="nav d-none d-md-flex">
    <li class="nav-item"><a class="nav-link" href="#"></a></li>
  </ul>
  <div class="d-flex align-items-center gap-3">
    <input type="text" class="form-control d-none d-md-block" placeholder="Search here..." style="max-width:200px;">
    <a href="#" class="nav-link">Cart</a>
  </div>
</header>

<div class="container">
  <ul class="nav category-tabs">
    <li class="nav-item"><a class="nav-link active" href="#">All Products</a></li>
  </ul>

  <div class="row" id="products">
    <?php if (!empty($errorMsg)) : ?>
      <div class="text-danger mt-4"><?php echo escapeHtml($errorMsg); ?></div>
    <?php elseif (empty($products)) : ?>
      <div class="text-center p-5">No products found.</div>
    <?php else: ?>
      <?php foreach ($products as $p): ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
          <div class="product-card">
            <div class="product-img">
              <img src="<?php echo escapeHtml($p['image']); ?>" alt="<?php echo escapeHtml($p['title']); ?>">
            </div>
            <div class="product-info">
              <div class="product-title"><?php echo escapeHtml($p['title']); ?></div>
              <div class="product-price"><?php echo formatPrice($p['price']); ?></div>
            </div>
            <div class="product-footer">
              <button class="btn btn-cart">Add to Cart</button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
