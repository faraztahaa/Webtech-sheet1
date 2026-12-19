<?php
// Main navigation + shopping cart symbol.

$cartItemCount = cartCount();
?>
<nav aria-label="Main Navigation">
    <ul>
        <li><a href="index.php">Home</a></li>
        <?php if (isLoggedIn()): ?>
            <?php if (isAdmin()): ?>
                <li><a href="admin.php">Manage orders</a></li>
            <?php else: ?>
                <li><a href="customer.php">My orders</a></li>
            <?php endif; ?>
            <li><a href="logout.php">Logout (<?= htmlspecialchars(currentUser()) ?>)</a></li>
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
        <?php endif; ?>
        <li><a href="about.php">About the Seller</a></li>
    </ul>
</nav>

<?php if ($cartItemCount === 0): ?>
    <!-- Symbol 1: empty cart -->
    <a class="cart-link" href="shoppingCart.php" aria-label="Shopping cart, empty" title="Your shopping cart is empty">
        <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
        </svg>
    </a>
<?php else: ?>
    <!-- Symbol 2: cart with items (filled basket, boxes inside, number of items) -->
    <a class="cart-link cart-link-filled" href="shoppingCart.php" aria-label="Shopping cart, <?= $cartItemCount ?> items" title="Open your shopping cart">
        <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="8.5" y="1.5" width="4.5" height="4.5" fill="currentColor"></rect>
            <rect x="15" y="0.5" width="4.5" height="5.5" fill="currentColor"></rect>
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
            <path d="M6 6H23L21.4 14.39a2 2 0 0 1-2 1.61H9.68a2 2 0 0 1-2-1.61Z" fill="currentColor"></path>
        </svg>
        <span class="cart-count"><?= $cartItemCount ?></span>
    </a>
<?php endif; ?>