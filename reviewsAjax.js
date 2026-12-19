// Task 4 (Freestyle): Interactive star ratings & AJAX customer reviews.
document.addEventListener("DOMContentLoaded", () => {
    const section = document.getElementById("reviews-section");
    if (!section) {
        return;
    }

    const pid = section.dataset.pid;
    const summaryEl = document.getElementById("reviews-summary");
    const listEl = document.getElementById("reviews-list");
    const form = document.getElementById("review-form");
    const statusEl = document.getElementById("review-form-status");
    const ratingInput = document.getElementById("review-rating-value");
    const starButtons = document.querySelectorAll(".star-pick-btn");

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#39;");
    }

    function renderStars(rating) {
        const filled = Math.max(0, Math.min(5, Math.round(rating)));
        return "★".repeat(filled) + "☆".repeat(5 - filled);
    }

    function updateSummary(average, count) {
        if (!summaryEl) {
            return;
        }
        if (count === 0) {
            summaryEl.innerHTML = `<span class="reviews-muted">No reviews yet. Be the first customer to rate this jersey!</span>`;
            return;
        }
        summaryEl.innerHTML = `
            <span class="review-stars-display" aria-label="${average} out of 5 stars">${renderStars(average)}</span>
            <strong>${Number(average).toFixed(1)} / 5</strong>
            <span class="reviews-muted">(${count} ${count === 1 ? "review" : "reviews"})</span>
        `;
    }

    function buildReviewCard(review, isNew = false) {
        const card = document.createElement("article");
        card.className = isNew ? "review-card review-card-new" : "review-card";

        const badge = review.verified
            ? `<span class="verified-badge">✓ Verified Buyer</span>`
            : "";

        card.innerHTML = `
            <div class="review-card-header">
                <div class="review-author-wrap">
                    <strong>${escapeHtml(review.username)}</strong>
                    ${badge}
                </div>
                <span class="review-date">${escapeHtml(review.date)}</span>
            </div>
            <div class="review-stars-display" aria-label="${review.rating} out of 5 stars">
                ${renderStars(review.rating)}
            </div>
            <p class="review-comment">${escapeHtml(review.comment)}</p>
        `;
        return card;
    }

    async function loadReviews() {
        try {
            const response = await fetch(`reviewsApi.php?pid=${encodeURIComponent(pid)}`);
            const data = await response.json();
            if (!response.ok || !data.ok) {
                throw new Error(data.error || "Could not load reviews.");
            }

            updateSummary(data.average, data.count);
            listEl.innerHTML = "";
            data.reviews.forEach((rev) => {
                listEl.appendChild(buildReviewCard(rev, false));
            });
        } catch (err) {
            if (summaryEl) {
                summaryEl.textContent = "Reviews could not be loaded right now.";
            }
        }
    }

    // Interactive star picker
    function paintStars(value) {
        starButtons.forEach((btn) => {
            const starVal = Number(btn.dataset.value);
            btn.classList.toggle("active", starVal <= value);
        });
    }

    if (starButtons.length > 0 && ratingInput) {
        paintStars(Number(ratingInput.value) || 5);

        starButtons.forEach((btn) => {
            btn.addEventListener("mouseenter", () => paintStars(Number(btn.dataset.value)));
            btn.addEventListener("click", () => {
                ratingInput.value = btn.dataset.value;
                paintStars(Number(btn.dataset.value));
            });
        });

        const picker = document.querySelector(".star-picker");
        if (picker) {
            picker.addEventListener("mouseleave", () => paintStars(Number(ratingInput.value) || 5));
        }
    }

    // AJAX form submit
    if (form) {
        form.addEventListener("submit", async (event) => {
            event.preventDefault();
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = "Posting...";
            }
            if (statusEl) {
                statusEl.textContent = "";
                statusEl.className = "review-status";
            }

            try {
                const response = await fetch("reviewsApi.php", {
                    method: "POST",
                    body: new FormData(form)
                });
                const data = await response.json();

                if (!response.ok || !data.ok) {
                    throw new Error(data.error || "Could not post review.");
                }

                updateSummary(data.average, data.count);
                listEl.prepend(buildReviewCard(data.review, true));
                form.reset();
                if (ratingInput) {
                    ratingInput.value = "5";
                    paintStars(5);
                }

                if (statusEl) {
                    statusEl.textContent = data.review.verified
                        ? "Review posted with your Verified Buyer badge!"
                        : "Thanks! Your review has been posted.";
                    statusEl.className = "review-status review-status-ok";
                }
            } catch (err) {
                if (statusEl) {
                    statusEl.textContent = err.message;
                    statusEl.className = "review-status review-status-err";
                }
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = "Post Review";
                }
            }
        });
    }

    loadReviews();
});