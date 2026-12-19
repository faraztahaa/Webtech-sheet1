<?php
// Both pages use this layout. The calling page selects which orders are visible.
if (!isset($visibleOrders)) {
    exit;
}
$admin = isAdmin();
?>
<?php foreach ($visibleOrders as $order): ?>
    <?php
    $id = (int)$order["orderId"];
    $status = $order["status"];
    ?>
    <article class="order-card">
        <div class="order-heading">
            <h3>Order #<?= $id ?></h3>
            <span class="order-status <?= htmlspecialchars($status) ?>"><?= htmlspecialchars(ORDER_LABELS[$status] ?? $status) ?></span>
        </div>
        <p class="order-date">
            <?php if ($admin): ?>
                <strong><?= htmlspecialchars($order["username"]) ?></strong> &middot;
            <?php endif; ?>
            <?= htmlspecialchars($order["date"]) ?>
        </p>

        <?php foreach ($order["items"] as $item): ?>
            <?php $product = getProduct($item["pid"]); ?>
            <div class="order-item">
                <?php if ($product !== null): ?>
                    <img src="<?= htmlspecialchars($product["imagepath"]) ?>" width="52" height="58" alt="">
                <?php endif; ?>
                <div>
                    <strong><?= htmlspecialchars($item["name"]) ?></strong><br>
                    <?= htmlspecialchars(ALLOWED_SIZES[$item["size"]] ?? $item["size"]) ?>
                    &middot; <?= (int)$item["quantity"] ?> &times; <?= formatPrice($item["unitPrice"]) ?>
                </div>
                <strong class="item-price"><?= formatPrice($item["lineTotal"]) ?></strong>
            </div>
        <?php endforeach; ?>
        <div class="order-total">
            <span>
                <?php if (($order["discountPercent"] ?? 0) > 0): ?>
                    Subtotal <?= formatPrice($order["subtotalNet"] ?? $order["net"]) ?>
                    &middot; Discount (<?= (int)$order["discountPercent"] ?>%) -<?= formatPrice($order["discountAmount"] ?? 0) ?>
                    &middot;
                <?php endif; ?>
                Net <?= formatPrice($order["net"]) ?> &middot; VAT <?= formatPrice($order["tax"]) ?>
            </span>
            <strong>Total <?= formatPrice($order["total"]) ?></strong>
        </div>

        <?php if ($status === "rejected"): ?>
            <p class="cart-message cart-error"><strong>Reason for rejection</strong><br><?= htmlspecialchars($order["reason"] ?? "") ?></p>
        <?php endif; ?>

        <?php if (beforeShipping($status) || $status === "shipped"): ?>
            <form method="post" class="order-actions" aria-label="Order #<?= $id ?> actions">
                <input type="hidden" name="formToken" value="<?= $_SESSION["formToken"] ?>">
                <input type="hidden" name="orderId" value="<?= $id ?>">
                <?php if ($admin): ?>
                    <?php if ($status === "shipped"): ?>
                        <button name="action" value="finish">Mark as delivered</button>
                    <?php else: ?>
                        <?php if ($status === "ordered"): ?>
                            <button name="action" value="process">Start processing</button>
                        <?php endif; ?>
                        <button name="action" value="ship">Mark as shipped</button>
                    <?php endif; ?>
                <?php elseif ($status === "shipped"): ?>
                    <button name="action" value="receive">Confirm receipt</button>
                <?php else: ?>
                    <button class="negative" name="action" value="cancel">Cancel order</button>
                <?php endif; ?>
            </form>
        <?php endif; ?>

        <?php if ($admin && beforeShipping($status)): ?>
            <!-- A separate form makes the reason mandatory only for rejection. -->
            <details <?= $error !== "" && ($_POST["orderId"] ?? "") === (string)$id ? "open" : "" ?>>
                <summary>Reject order</summary>
                <form method="post" class="order-actions" aria-label="Reject order #<?= $id ?>">
                    <input type="hidden" name="formToken" value="<?= $_SESSION["formToken"] ?>">
                    <input type="hidden" name="orderId" value="<?= $id ?>">
                    <label for="reason-<?= $id ?>">Reason shown to customer</label>
                    <input type="text" id="reason-<?= $id ?>" name="reason" placeholder="e.g. Medium size is out of stock" required>
                    <button class="negative" name="action" value="reject">Confirm rejection</button>
                </form>
            </details>
        <?php endif; ?>
    </article>
<?php endforeach; ?>