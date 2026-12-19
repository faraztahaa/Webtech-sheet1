// Task 4 (Freestyle): AJAX Add-to-Cart with flying jersey, cart bounce, and toast animations.
document.addEventListener("DOMContentLoaded", () => {
    const forms = document.querySelectorAll('form[action="addToCart.php"]');
    if (forms.length === 0) {
        return;
    }

    // Create a shared toast container in the bottom-right corner.
    let toastContainer = document.getElementById("cart-toast-container");
    if (!toastContainer) {
        toastContainer = document.createElement("div");
        toastContainer.id = "cart-toast-container";
        toastContainer.setAttribute("aria-live", "polite");
        document.body.appendChild(toastContainer);
    }

    // Exact filled-cart SVG markup from nav.php so empty -> filled works live.
    function updateCartBadge(count) {
        const cartLink = document.querySelector(".cart-link");
        if (!cartLink) {
            return;
        }

        cartLink.classList.add("cart-link-filled");
        cartLink.setAttribute("aria-label", `Shopping cart, ${count} items`);
        cartLink.setAttribute("title", "Open your shopping cart");
        cartLink.innerHTML = `
            <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="8.5" y="1.5" width="4.5" height="4.5" fill="currentColor"></rect>
                <rect x="15" y="0.5" width="4.5" height="5.5" fill="currentColor"></rect>
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                <path d="M6 6H23L21.4 14.39a2 2 0 0 1-2 1.61H9.68a2 2 0 0 1-2-1.61Z" fill="currentColor"></path>
            </svg>
            <span class="cart-count">${count}</span>
        `;

        // Restart CSS bounce animation on every add.
        cartLink.classList.remove("cart-pop-animate");
        void cartLink.offsetWidth;
        cartLink.classList.add("cart-pop-animate");
    }

    // Fly a mini copy of the product image into the header cart icon.
    function flyImageToCart(sourceImg, onLand) {
        const cartLink = document.querySelector(".cart-link");
        if (!sourceImg || !cartLink) {
            onLand();
            return;
        }

        const start = sourceImg.getBoundingClientRect();
        const end = cartLink.getBoundingClientRect();

        const flyer = document.createElement("img");
        flyer.src = sourceImg.src;
        flyer.alt = "";
        flyer.className = "flying-jersey";
        flyer.style.left = `${start.left}px`;
        flyer.style.top = `${start.top}px`;
        flyer.style.width = `${start.width}px`;
        flyer.style.height = `${start.height}px`;
        document.body.appendChild(flyer);

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                flyer.style.left = `${end.left + end.width / 2 - 16}px`;
                flyer.style.top = `${end.top + end.height / 2 - 16}px`;
                flyer.style.width = "32px";
                flyer.style.height = "32px";
                flyer.style.opacity = "0.25";
                flyer.style.transform = "rotate(18deg) scale(0.5)";
            });
        });

        setTimeout(() => {
            flyer.remove();
            onLand();
        }, 600);
    }

    // Show a slide-in toast notification with product details and View Cart button.
    function showCartToast(item, count, cartTotalFormatted) {
        const toast = document.createElement("div");
        toast.className = "cart-toast";
        toast.innerHTML = `
            <img class="cart-toast-img" src="${item.imagepath}" alt="">
            <div class="cart-toast-body">
                <strong class="cart-toast-title">Added to Cart</strong>
                <p class="cart-toast-meta">${item.quantity} &times; ${item.name} (${item.sizeLabel})</p>
                <div class="cart-toast-footer">
                    <span>Cart (${count}): <strong>${cartTotalFormatted}</strong></span>
                    <a href="shoppingCart.php" class="cart-toast-link">View Cart &rarr;</a>
                </div>
            </div>
            <button type="button" class="cart-toast-close" aria-label="Close notification">&times;</button>
            <div class="cart-toast-progress"></div>
        `;

        const dismiss = () => {
            toast.classList.add("cart-toast-exit");
            setTimeout(() => toast.remove(), 300);
        };

        toast.querySelector(".cart-toast-close").addEventListener("click", dismiss);
        toastContainer.appendChild(toast);

        setTimeout(dismiss, 4200);
    }

    forms.forEach((form) => {
        form.addEventListener("submit", async (event) => {
            event.preventDefault();

            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn ? submitBtn.textContent : "Add to Shopping Cart";
            const article = form.closest("article");
            const productImg = article ? article.querySelector("img") : null;

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = "Adding...";
            }

            try {
                const formData = new FormData(form);
                formData.append("action", "add");

                const response = await fetch("cartApi.php", {
                    method: "POST",
                    body: formData
                });
                const data = await response.json();

                if (!response.ok || !data.ok) {
                    throw new Error(data.error || "Could not add item to cart.");
                }

                if (submitBtn) {
                    submitBtn.classList.add("btn-added-success");
                    submitBtn.textContent = "✓ Added to Cart!";
                }

                flyImageToCart(productImg, () => {
                    updateCartBadge(data.count);
                });

                showCartToast(data.item, data.count, data.cartTotalFormatted);

                setTimeout(() => {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.classList.remove("btn-added-success");
                        submitBtn.textContent = originalText;
                    }
                }, 1400);
            } catch (err) {
                // Fallback: submit normally if anything unexpected happens.
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
                form.submit();
            }
        });
    });
});