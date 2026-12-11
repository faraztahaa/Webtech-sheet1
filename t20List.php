<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="mystyle.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProJersey Hub - T20 Edition Jerseys</title>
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
            <h2>T20 Edition Jerseys (Cricket)</h2>
            <p>Browse our collection of authentic T20 match kits.</p>
<div class="catalog-filter-bar">
    <label for="catalog-search-input">Search Jerseys:</label>
    <input type="text" id="catalog-search-input" placeholder="e.g. Pakistan, 2026...">

    <label for="catalog-max-price">Max Price (€):</label>
    <input type="number" id="catalog-max-price" min="0" step="5" placeholder="e.g. 80">

    <span id="catalog-result-count"></span>
</div>


            <!-- Sequential list of products for Task 9 -->
            <ul>
                <!-- Product 1: The example product that links to Task 10 -->
                <li>
                    <article>
                        <!-- Small picture as suggested in Task 9 -->
                        <img src="assets/pakt20jersey.jpg" alt="Pakistan 2026 T20 Jersey Thumbnail" width="150"
                            height="150">
                        <h3>Pakistan 2026 T20 Jersey</h3>
                        <p>Official player-edition T20 match kit featuring breathable mesh panels.</p>
                        <p><strong>Price:</strong> €75.00</p>

                        <!-- MANDATORY: Link to the detailed product page -->
                        <a href="pakT20Jersey2026.php">View Details</a>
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

                <!-- Product 2: Placeholder for a second item -->
                <li>
                    <article>
                        <img src="assets/ausT20Jersey.jpg" alt="Australia T20 Jersey Thumbnail" width="150"
                            height="150">

                        <h3>Australia T20 Jersey</h3>
                        <p>Classic yellow and green T20 edition replica kit.</p>
                        <p><strong>Price:</strong> €70.00</p>

                        <!-- Links to a placeholder page -->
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