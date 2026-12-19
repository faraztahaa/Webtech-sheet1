const collection = new Map();
const table = document.getElementById("collection-table");
const rows = document.getElementById("collection-rows");
const statusMessage = document.getElementById("collection-status");

function showCollection() {
    rows.replaceChildren();

    for (const [jerseyName, quantity] of collection) {
        const row = rows.insertRow();
        row.insertCell().textContent = jerseyName;
        row.insertCell().textContent = quantity;
    }

    table.hidden = false;
}

function addToCollection(event) {
    event.preventDefault();

    const form = event.currentTarget;
    const card = form.closest("article");
    const jerseyName = card.querySelector("h3").textContent.trim();
    const quantity = form.elements.quantity.valueAsNumber;

    const previousQuantity = collection.get(jerseyName) || 0;
    const newQuantity = previousQuantity + quantity;

    if (!Number.isSafeInteger(quantity) || quantity < 1 ||
        !Number.isSafeInteger(newQuantity)) {
        statusMessage.textContent = "Please enter a positive whole number within range.";
        return;
    }

    collection.set(jerseyName, newQuantity);
    showCollection();
    statusMessage.textContent = `${jerseyName}: ${newQuantity} in your collection.`;
}

for (const form of document.querySelectorAll(".collection-form")) {
    form.addEventListener("submit", addToCollection);
}