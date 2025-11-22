<?php 
include 'includes/header.php'; 

// Get all products from database
$products = getProducts();
?>
<main>
    <div class="container">
        <h2 class="section-title">Our Beauty Products</h2>

        <!-- Search & Filter -->
        <div class="search-filter-container">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Search products...">
                <button class="search-btn" id="searchBtn">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            
            <div class="filter-container">
                <select id="categoryFilter">
                    <option value="all">All Categories</option>
                    <option value="Face">Face</option>
                    <option value="Eyes">Eyes</option>
                    <option value="Lips">Lips</option>
                    <option value="Tools">Tools</option>
                </select>
            </div>
        </div>

        <!-- Product List -->
        <div class="products-grid" id="productsGrid">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card" data-category="<?php echo htmlspecialchars($product['category']); ?>">
                        <div class="product-img">
                            <i class="fas fa-cube"></i>
                        </div>
                        <div class="product-content">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                            <div class="product-price">
                                <div class="current-price">P<?php echo number_format($product['price'], 2); ?></div>
                                <button class="add-to-cart" 
                                        data-id="<?php echo $product['id']; ?>" 
                                        data-name="<?php echo htmlspecialchars($product['name']); ?>" 
                                        data-price="<?php echo $product['price']; ?>">
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center; padding: 40px;">No products available at the moment.</p>
            <?php endif; ?>
        </div>
    </div>
</main>

<script src="assets/js/products.js"></script>
<?php include 'includes/footer.php'; ?>