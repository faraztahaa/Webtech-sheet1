<?php
// Read and parse products.json
$jsonContent = file_get_contents("products.json");
$data = json_decode($jsonContent, true);
$allProducts = $data["product"] ?? [];

// Filter for this page's subcategory
$targetSubcategory = "odi";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="mystyle.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProJersey Hub - ODI Edition Jerseys</title>
</head>

<body>
    <header>
        <h1>ProJersey Hub</h1>
        <p>Premium Cricket and Football Kits</p>

        <nav aria-label="Main Navigation">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="login.php">Customer Login</a></li>
                <li><a href="about.php">About the Seller</a></li>
            </ul>
        </nav>
    </header>

    <hr>

    <main>
        <section>
            <h2>ODI Edition Jerseys (Cricket)</h2>
            <p>Browse our collection of authentic One Day International match kits.</p>
            <div class="catalog-filter-bar">
                <label for="catalog-search-input">Search Jerseys:</label>
                <input type="text" id="catalog-search-input" placeholder="e.g. Pakistan, 2026...">

                <label for="catalog-max-price">Max Price (€):</label>
                <input type="number" id="catalog-max-price" min="0" step="5" placeholder="e.g. 80">

                <span id="catalog-result-count"></span>
            </div>

            <!-- Sequential list of products generated dynamically from products.json -->
            <ul>
                <?php foreach ($allProducts as $item): ?>
                    <?php if (strtolower($item["subcategory"]) !== $targetSubcategory) continue; ?>
                    <li>
                        <article>
                            <img src="<?php echo htmlspecialchars($item["imagepath"]); ?>"
                                alt="<?php echo htmlspecialchars($item["name"]); ?> Thumbnail" width="150"
                                height="150">

                            <h3><?php echo htmlspecialchars($item["name"]); ?></h3>
                            <p><?php echo htmlspecialchars($item["description"]); ?></p>
                            <p><strong>Price:</strong> €<?php echo number_format((float)$item["price"], 2); ?></p>

                            <!-- Dynamic link to the product detail page -->
                            <a href="product.php?pid=<?php echo urlencode($item["pid"]); ?>">View Details</a>
                            <form class="collection-form">
                                <label>
                                    Quantity
                                    <input type="number" name="quantity" min="1" step="1" value="1" required>
                                </label>
                                <button type="submit">Add to collection list</button>
                            </form>
                        </article>
                    </li>

                    <br>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="collection-section">
            <h2>Your collection</h2>
            <p id="collection-status" role="status">Your collection is empty.</p>

            <table id="collection-table" hidden>
                <thead>
                    <tr>
                        <th scope="col">Jersey</th>
                        <th scope="col">Quantity</th>
                    </tr>
                </thead>
                <tbody id="collection-rows"></tbody>
            </table>
        </section>
    </main>

    <hr>

    <footer>
        <p>&copy; 2026 ProJersey Hub. All rights reserved.</p>
    </footer>
    <script src="display.js"></script>
    <script src="collection.js"></script>
    <script src="pricing.js" defer></script>
</body>

</html>