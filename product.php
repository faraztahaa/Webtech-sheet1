<?php
// 1. Read and decode products.json
require_once "cartFunctions.php";
$jsonContent = file_get_contents("products.json");
$data = json_decode($jsonContent, true);
$products = $data["product"] ?? [];

// Helper: Find a single product by its pid
function findProductById($products, $id) {
    foreach ($products as $product) {
        if ((string)$product["pid"] === (string)$id) {
            return $product;
        }
    }
    return null;
}

// Helper: Map subcategory to the right back-link page and label
function getBackLinkInfo($subcategory) {
    switch (strtolower($subcategory)) {
        case "t20":
            return ["url" => "t20List.php", "label" => "T20 Edition Jerseys"];
        case "odi":
            return ["url" => "odiList.php", "label" => "ODI Edition Jerseys"];
        case "home":
            return ["url" => "homeKitsList.php", "label" => "Home Football Kits"];
        case "away":
            return ["url" => "awayKitsList.php", "label" => "Away Football Kits"];
        default:
            return ["url" => "index.php", "label" => "Home"];
    }
}

// Helper: Render a product article using your exact markup
function renderProductArticle($product) {
    $formattedPrice = number_format((float)$product["price"], 2);
    ?>
    <article>
        <h2><?php echo htmlspecialchars($product["name"]); ?></h2>

        <!-- High-resolution product image -->
        <img src="<?php echo htmlspecialchars($product["imagepath"]); ?>"
             alt="Detailed view of the <?php echo htmlspecialchars($product["name"]); ?>"
             width="300" height="300">

        <!-- Core Product Information -->
        <p><strong>Price:</strong> €<?php echo $formattedPrice; ?></p>
        <p><strong>Category:</strong> <?php echo htmlspecialchars(ucfirst($product["category"])); ?> (<?php echo htmlspecialchars(strtoupper($product["subcategory"])); ?>)</p>
        <p><strong>Availability:</strong> In Stock</p>

        <h3>Product Description</h3>
        <p><?php echo htmlspecialchars($product["description"]); ?></p>

        <h3>Specifications</h3>
        <table>
            <thead>
                <tr>
                    <th>Specification</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Material</td>
                    <td>100% Recycled Polyester</td>
                </tr>
                <tr>
                    <td>Fit</td>
                    <td>Athletic Fit</td>
                </tr>
                <tr>
                    <td>Care Instructions</td>
                    <td>Machine wash cold, do not iron on print</td>
                </tr>
            </tbody>
        </table>

        <hr>

        <!-- Add to Cart Form -->
        <form action="addToCart.php" method="post">
            <input type="hidden" name="pid" value="<?php echo htmlspecialchars($product["pid"]); ?>">

            <label for="size-<?php echo htmlspecialchars($product["pid"]); ?>">Select Size:</label>
            <select id="size-<?php echo htmlspecialchars($product["pid"]); ?>" name="size">
                <option value="s">Small</option>
                <option value="m">Medium</option>
                <option value="l">Large</option>
                <option value="xl">Extra Large</option>
            </select>

            <br><br>

            <label for="quantity-<?php echo htmlspecialchars($product["pid"]); ?>">Quantity:</label>
            <input type="number" id="quantity-<?php echo htmlspecialchars($product["pid"]); ?>" name="quantity" value="1" min="1" max="10">

            <br><br>

            <button type="submit">Add to Shopping Cart</button>
        </form>
    </article>
    <?php
}

// Determine dynamic page title
$pageTitle = "ProJersey Hub - Product Details";
$singleProduct = null;

if (isset($_GET["pid"]) && !empty($_GET["pid"])) {
    $singleProduct = findProductById($products, $_GET["pid"]);
    if ($singleProduct) {
        $pageTitle = "ProJersey Hub - " . $singleProduct["name"];
    }
} elseif (isset($_GET["pid1"]) || isset($_GET["pid2"])) {
    $pageTitle = "ProJersey Hub - Compare Jerseys";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="mystyle.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
</head>
<body>
    <header>
        <h1>ProJersey Hub</h1>
        <p>Premium Cricket and Football Kits</p>

        <?php include "nav.php"; ?>
    </header>

    <hr>

    <main>
        <?php
        // CASE 1: Two products passed via ?pid1=...&pid2=...
        if (isset($_GET["pid1"]) || isset($_GET["pid2"])) {
            if (empty($_GET["pid1"]) || empty($_GET["pid2"])) {
                echo "<p>No value for one or both parameters!</p>";
            } else {
                $prod1 = findProductById($products, $_GET["pid1"]);
                $prod2 = findProductById($products, $_GET["pid2"]);
                ?>
                <nav aria-label="Breadcrumb navigation">
                    <p><a href="index.php">&larr; Back to Home</a></p>
                </nav>

                <h2>Compare Jerseys</h2>
                <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
                    <div>
                        <?php
                        if ($prod1) {
                            renderProductArticle($prod1);
                        } else {
                            echo "<p>Product with ID " . htmlspecialchars($_GET["pid1"]) . " not found.</p>";
                        }
                        ?>
                    </div>
                    <div>
                        <?php
                        if ($prod2) {
                            renderProductArticle($prod2);
                        } else {
                            echo "<p>Product with ID " . htmlspecialchars($_GET["pid2"]) . " not found.</p>";
                        }
                        ?>
                    </div>
                </div>
                <?php
            }

        // CASE 2: Single product passed via ?pid=... (Task Sheet error-checking structure)
        } elseif (isset($_GET["pid"])) {
            if (empty($_GET["pid"])) {
                echo "<p>No value for the parameter!</p>";
            } else {
                if ($singleProduct) {
                    $backLink = getBackLinkInfo($singleProduct["subcategory"]);
                    $netPrice = number_format((float)$singleProduct["price"], 2, ".", "");
                    $vatAmount = number_format((float)$singleProduct["price"] * 0.19, 2, ".", "");
                    $grossTotal = number_format((float)$singleProduct["price"] * 1.19, 2, ".", "");
                    ?>
                    <nav aria-label="Breadcrumb navigation">
                        <p><a href="<?php echo htmlspecialchars($backLink["url"]); ?>">&larr; Back to <?php echo htmlspecialchars($backLink["label"]); ?></a></p>
                    </nav>
                    <?php if (isset($_GET["added"])): ?>
                        <p class="cart-message cart-success" role="status">
                            The jersey was added to your shopping cart.
                            <a href="shoppingCart.php">View shopping cart</a>
                        </p>
                    <?php endif; ?>
                    <?php renderProductArticle($singleProduct); ?>

                    <section class="pricing-box">
                        <h2>Kit Customizer &amp; 19% VAT Price Calculator</h2>

                        <p>
                            <label for="custom-player-name">Player Name (+€12.00 net with number):</label>
                            <input type="text" id="custom-player-name" maxlength="15" placeholder="e.g. BABAR">
                        </p>
                        <p>
                            <label for="custom-player-number">Squad Number (1–99):</label>
                            <input type="number" id="custom-player-number" min="1" max="99" placeholder="56">
                        </p>
                        <p>
                            <label>
                                <input type="checkbox" id="official-badge-checkbox">
                                Add Official Tournament Sleeve Badge (+€8.00 net)
                            </label>
                        </p>
                        <p id="jersey-live-preview">Kit Preview: YOUR NAME (#00)</p>

                        <hr>

                        <p>
                            <label for="price-wo-tax">Price Without Tax (€):</label>
                            <input type="number" id="price-wo-tax" step="0.01" min="0" value="<?php echo $netPrice; ?>">
                            <button type="button" id="calc-tax-btn">Calculate Total Price</button>
                        </p>
                        <p>Net Price (excl. VAT): <strong id="display-net-price">€<?php echo $netPrice; ?></strong></p>
                        <p>German VAT (19%): <strong id="display-tax-amount">€<?php echo $vatAmount; ?></strong></p>
                        <p>Total Price (incl. 19% VAT): <strong id="display-total-price">€<?php echo $grossTotal; ?></strong></p>
                    </section>

                    <section id="reviews-section" class="reviews-section" data-pid="<?php echo htmlspecialchars($singleProduct["pid"]); ?>">
                        <h2>Customer Reviews</h2>
                        <div id="reviews-summary" class="reviews-summary">Loading reviews...</div>

                        <?php if (isLoggedIn() && !isAdmin() && !isBlocked()): ?>
                            <form id="review-form" class="review-form">
                                <input type="hidden" name="formToken" value="<?php echo htmlspecialchars($_SESSION["formToken"]); ?>">
                                <input type="hidden" name="pid" value="<?php echo htmlspecialchars($singleProduct["pid"]); ?>">
                                <input type="hidden" id="review-rating-value" name="rating" value="5">

                                <div class="review-form-row">
                                    <span>Your Rating:</span>
                                    <div class="star-picker" role="radiogroup" aria-label="Star rating">
                                        <button type="button" class="star-pick-btn active" data-value="1" aria-label="1 star">★</button>
                                        <button type="button" class="star-pick-btn active" data-value="2" aria-label="2 stars">★</button>
                                        <button type="button" class="star-pick-btn active" data-value="3" aria-label="3 stars">★</button>
                                        <button type="button" class="star-pick-btn active" data-value="4" aria-label="4 stars">★</button>
                                        <button type="button" class="star-pick-btn active" data-value="5" aria-label="5 stars">★</button>
                                    </div>
                                </div>

                                <p>
                                    <label for="review-comment">Your Review (posted as <strong><?php echo htmlspecialchars(currentUser()); ?></strong>):</label><br>
                                    <textarea id="review-comment" name="comment" rows="3" minlength="3" maxlength="500"
                                              placeholder="How is the fit, fabric, and print quality?" required></textarea>
                                </p>

                                <button type="submit">Post Review</button>
                                <p id="review-form-status" class="review-status" role="status"></p>
                            </form>
                        <?php elseif (!isLoggedIn()): ?>
                            <p class="reviews-muted">
                                <a href="login.php">Log in</a> as a customer to write a review. Customers who purchased this jersey receive a <strong>Verified Buyer</strong> badge.
                            </p>
                        <?php endif; ?>

                        <div id="reviews-list" class="reviews-list"></div>
                    </section>
                    <?php
                } else {
                    echo "<p>Product not found for ID: " . htmlspecialchars($_GET["pid"]) . "</p>";
                }
            }

        // CASE 3: Parameter completely missing from URL
        } else {
            echo "<p>Parameter is missing!</p>";
        }
        ?>
    </main>

    <hr>

    <footer>
        <p>&copy; 2026 ProJersey Hub. All rights reserved.</p>
    </footer>
    <script src="display.js"></script>
    <script src="pricing.js" defer></script>
    <script src="cartAjax.js" defer></script>
    <script src="reviewsAjax.js" defer></script>
</body>
</html>