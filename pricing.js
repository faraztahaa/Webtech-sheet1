/* =========================================================
   TASK 4: Tax Price Calculator & Client-Side Store Features */

/** Required function: calculates the gross price including 19% German VAT.
 * @param {number} priceWOTax
 * @returns {number}
 */
function getTotalPrice(priceWOTax) {
    const taxRate = 0.19;
    return priceWOTax * (1 + taxRate);
}
/** connecting the net price in to gettotalprice(), and displaying the net price, vat amount etc */
function calculateAndDisplayTax() {
    const netInput = document.getElementById("price-wo-tax");
    const netOutput = document.getElementById("display-net-price");
    const taxOutput = document.getElementById("display-tax-amount");
    const grossOutput = document.getElementById("display-total-price");

    if (!netInput || !grossOutput) return;

    const priceWOTax = parseFloat(netInput.value);

    if (isNaN(priceWOTax) || priceWOTax < 0) {
        netOutput.textContent = "Invalid input";
        taxOutput.textContent = "-";
        grossOutput.textContent = "Please enter a valid positive net price.";
        return;
    }

    const totalWithTax = getTotalPrice(priceWOTax);
    const vatAmount = totalWithTax - priceWOTax;

    netOutput.textContent = `€${priceWOTax.toFixed(2)}`;
    taxOutput.textContent = `€${vatAmount.toFixed(2)}`;
    grossOutput.textContent = `€${totalWithTax.toFixed(2)}`;
}
/**
 * 2. Custom Function A : Live Jersey Kit Customizer
 * Dynamically updates the jersey preview banner, player printing surcharge,
 * and final tax-inclusive total on the product detail page.
 */
function applyJerseyCustomizations() {
    const nameInput = document.getElementById("custom-player-name");
    const numberInput = document.getElementById("custom-player-number");
    const badgeCheckbox = document.getElementById("official-badge-checkbox");
    const previewBox = document.getElementById("jersey-live-preview");
    const netInput = document.getElementById("price-wo-tax");

    if (!nameInput || !numberInput || !previewBox) return;

    const baseNetPrice = 65.00;
    let extraFee = 0;

    const playerName = nameInput.value.trim().toUpperCase();
    const squadNumber = numberInput.value.trim();

    if (playerName.length > 0 || squadNumber.length > 0) {
        extraFee += 12.00;
    }

    if (badgeCheckbox && badgeCheckbox.checked) {
        extraFee += 8.00;
    }

    const displayLabel = playerName || "YOUR NAME";
    const displayNum = squadNumber ? `#${squadNumber}` : "#00";
    const badgeStatus = badgeCheckbox && badgeCheckbox.checked
        ? " + Official ICC/FIFA Sleeve Patch"
        : "";

    previewBox.textContent = `Kit Preview: ${displayLabel} (${displayNum})${badgeStatus}`;
    previewBox.style.borderColor = extraFee > 0 ? "#1b8a5a" : "#e5e7eb";

    if (netInput) {
        netInput.value = (baseNetPrice + extraFee).toFixed(2);
        calculateAndDisplayTax();
    }
}
/** custom function b: filters the jersey with categories */
function filterProductCatalog() {
    const searchInput = document.getElementById("catalog-search-input");
    const maxPriceInput = document.getElementById("catalog-max-price");
    const countLabel = document.getElementById("catalog-result-count");
    const productCards = document.querySelectorAll("section > ul > li");

    if (!searchInput || productCards.length === 0) return;

    const query = searchInput.value.trim().toLowerCase();
    const maxBudget = maxPriceInput && maxPriceInput.value.trim() !== ""
        ? parseFloat(maxPriceInput.value)
        : Infinity;

    let visibleCount = 0;

    for (const item of productCards) {
        const title = item.querySelector("h3")?.textContent.toLowerCase() || "";
        const allText = item.textContent.toLowerCase();

        // Extract price from data-price OR directly from "€75.00" inside the card text
        let cardPrice = parseFloat(item.dataset.price);
        if (isNaN(cardPrice)) {
            const priceMatch = item.textContent.match(/€\s*(\d+(?:\.\d+)?)/);
            cardPrice = priceMatch ? parseFloat(priceMatch[1]) : 0;
        }

        const matchesText = title.includes(query) || allText.includes(query);
        const matchesBudget = isNaN(maxBudget) || cardPrice <= maxBudget;

        if (matchesText && matchesBudget) {
            item.style.display = "";
            visibleCount++;
        } else {
            item.style.display = "none";
        }
    }

    if (countLabel) {
        countLabel.textContent = `Showing ${visibleCount} of ${productCards.length} jerseys`;
    }
}
/* =========================================================
   Event Listeners Initialization
   ========================================================= */
document.addEventListener("DOMContentLoaded", function () {
    const calcBtn = document.getElementById("calc-tax-btn");
    const netInput = document.getElementById("price-wo-tax");
    if (calcBtn) calcBtn.addEventListener("click", calculateAndDisplayTax);
    if (netInput) netInput.addEventListener("input", calculateAndDisplayTax);

    const customName = document.getElementById("custom-player-name");
    const customNum = document.getElementById("custom-player-number");
    const badgeCheck = document.getElementById("official-badge-checkbox");
    if (customName) customName.addEventListener("input", applyJerseyCustomizations);
    if (customNum) customNum.addEventListener("input", applyJerseyCustomizations);
    if (badgeCheck) badgeCheck.addEventListener("change", applyJerseyCustomizations);

   const searchInput = document.getElementById("catalog-search-input");
const maxPriceInput = document.getElementById("catalog-max-price");
if (searchInput) {
    searchInput.addEventListener("input", filterProductCatalog);
    filterProductCatalog();
}
if (maxPriceInput) maxPriceInput.addEventListener("input", filterProductCatalog);
});