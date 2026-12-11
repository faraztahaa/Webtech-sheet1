<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="mystyle.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProJersey Hub - Pakistan 2026 T20 Jersey</title>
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
        <!-- Breadcrumb link to go back to the subcategory -->
        <nav aria-label="Breadcrumb navigation">
            <p><a href="t20List.php">&larr; Back to T20 Edition Jerseys</a></p>
        </nav>

        <article>
            <h2>Pakistan 2026 T20 Jersey</h2>
            
            <!-- High-resolution product image -->
            <img src="assets/pakT20Jersey.jpg" alt="Detailed view of the Pakistan 2026 T20 Jersey" width="300" height="300">
            
            <!-- Core Product Information -->
            <p><strong>Price:</strong> €75.00</p>
            <p><strong>Availability:</strong> In Stock</p>
            
            <h3>Product Description</h3>
            <p>Show your support with the official player-edition Pakistan T20 match kit for the 2026 season. Engineered with lightweight, moisture-wicking fabric to keep you cool during high-intensity matches. The jersey features the iconic star emblem embroidered on the chest and contrasting mesh panels for maximum breathability.</p>

            <h3>Specifications</h3>

            <!-- Displaying the jersey specifications in a table -->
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

            <!-- Add to Cart Form fulfilling the exact Task 10 requirement -->
            <form action="#" method="get">
                <label for="size">Select Size:</label>
                <select id="size" name="size">
                    <option value="s">Small</option>
                    <option value="m">Medium</option>
                    <option value="l">Large</option>
                    <option value="xl">Extra Large</option>
                </select>
                
                <br><br>
                
                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" value="1" min="1" max="10">
                
                <br><br>
                
                <!-- This button fulfills the Task 10 "Add to shopping cart" requirement -->
                <button type="submit">Add to Shopping Cart</button>
            </form>
        </article>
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
        <input type="number" id="price-wo-tax" step="0.01" min="0" value="65.00">
        <button type="button" id="calc-tax-btn">Calculate Total Price</button>
    </p>
    <p>Net Price (excl. VAT): <strong id="display-net-price">€65.00</strong></p>
    <p>German VAT (19%): <strong id="display-tax-amount">€12.35</strong></p>
    <p>Total Price (incl. 19% VAT): <strong id="display-total-price">€77.35</strong></p>
</section>
    </main>

    <hr>

    <footer>
        <p>&copy; 2026 ProJersey Hub. All rights reserved.</p>
    </footer>
    <script src="display.js"></script>
    <script src="pricing.js" defer></script>
</body>
</html>