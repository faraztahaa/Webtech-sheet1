<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="mystyle.css">
    <title>ProJersey Hub - Football Away Kits</title>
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
            <h2>Football Away Kits</h2>
            <p>Browse our collection of authentic club away jerseys for the current season.</p>
            <div class="catalog-filter-bar">
    <label for="catalog-search-input">Search Jerseys:</label>
    <input type="text" id="catalog-search-input" placeholder="e.g. Pakistan, 2026...">

    <label for="catalog-max-price">Max Price (€):</label>
    <input type="number" id="catalog-max-price" min="0" step="5" placeholder="e.g. 80">

    <span id="catalog-result-count"></span>
</div>


            <!-- Sequential list of products for Task 9 -->
            <ul>
                <!-- Product 1 -->
                <li>
                    <article>
                        <img src="assets/barcelonaAway.jpg" alt="Barcelona Away Jersey Thumbnail" width="150"
                            height="150">

                        <h3>Barcelona 2026 Away Kit</h3>
                        <p>Striking black away jersey featuring neon accents and lightweight breathable mesh.</p>
                        <p><strong>Price:</strong> €90.00</p>

                        <!-- Links to a placeholder product page -->
                        <a href="#">View Details</a>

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

                <!-- Product 2 -->
                <li>
                    <article>
                        <img src="assets/arsenalAway.jpg" alt="Arsenal Away Jersey Thumbnail" width="150" height="150">

                        <h3>Arsenal 2026 Away Kit</h3>
                        <p>Vibrant yellow away shirt with classic navy trim and embroidered club crest.</p>
                        <p><strong>Price:</strong> €85.00</p>

                        <!-- Links to a placeholder product page -->
                        <a href="#">View Details</a>

                        <form class="collection-form">
                            <label>
                                Quantity
                                <input type="number" name="quantity" min="1" step="1" value="1" required>
                            </label>
                            <button type="submit">Add to collection list</button>
                        </form>

                    </article>
                </li>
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