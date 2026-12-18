// Simple Add to Cart - saved in the browser (no database)

const CART_KEY = "your_choice_cart";

function readCart()
{
    try {
        return JSON.parse(localStorage.getItem(CART_KEY)) || [];
    } catch (error) {
        return [];
    }
}

function writeCart(cart)
{
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
    updateCartCount();
    renderCart();
}

function money(amount)
{
    return "BDT " + Number(amount).toLocaleString("en-BD");
}

function updateCartCount()
{
    const total = readCart().reduce(function (sum, item) {
        return sum + item.qty;
    }, 0);

    document.querySelectorAll(".cart-count").forEach(function (el) {
        el.textContent = total;
    });
}

function showCartToast(message)
{
    const toast = document.getElementById("cartToast");

    if (!toast) {
        return;
    }

    toast.textContent = message;
    toast.classList.add("show");

    setTimeout(function () {
        toast.classList.remove("show");
    }, 1800);
}

function changeCardQuantity(button, step)
{
    const card = button.closest(".product-card");

    if (!card) {
        return;
    }

    const valueEl = card.querySelector(".qty-value");

    if (!valueEl) {
        return;
    }

    let value = parseInt(valueEl.textContent, 10) || 1;
    value = Math.max(1, value + step);
    valueEl.textContent = value;
}

function makeCell(text)
{
    const td = document.createElement("td");
    td.textContent = text;
    return td;
}

function makeButton(label, className)
{
    const button = document.createElement("button");
    button.type = "button";
    button.className = className;
    button.textContent = label;
    return button;
}

function renderCart()
{
    const itemsEl = document.getElementById("cartItems");
    const summaryEl = document.getElementById("cartSummary");
    const emptyEl = document.getElementById("cartEmpty");
    const clearBtn = document.getElementById("clearCart");

    if (!itemsEl || !summaryEl) {
        return;
    }

    const cart = readCart();
    itemsEl.innerHTML = "";
    summaryEl.innerHTML = "";

    emptyEl.style.display = cart.length === 0 ? "block" : "none";
    clearBtn.style.display = cart.length === 0 ? "none" : "inline-block";

    if (cart.length === 0) {
        return;
    }

    const table = document.createElement("table");
    table.className = "cart-table";

    const thead = document.createElement("thead");
    const headRow = document.createElement("tr");
    ["Item", "Price", "Quantity", "Line Total", "Action"].forEach(function (label) {
        const th = document.createElement("th");
        th.textContent = label;
        headRow.appendChild(th);
    });
    thead.appendChild(headRow);
    table.appendChild(thead);

    const tbody = document.createElement("tbody");

    cart.forEach(function (item) {
        const row = document.createElement("tr");
        row.dataset.name = item.name;

        row.appendChild(makeCell(item.name));
        row.appendChild(makeCell(money(item.price)));

        const qtyTd = document.createElement("td");
        const picker = document.createElement("div");
        picker.className = "qty-picker cart-qty";

        const minus = makeButton("\u2212", "cart-minus");
        const value = document.createElement("span");
        value.className = "qty-value";
        value.textContent = item.qty;
        const plus = makeButton("+", "cart-plus");

        picker.appendChild(minus);
        picker.appendChild(value);
        picker.appendChild(plus);
        qtyTd.appendChild(picker);
        row.appendChild(qtyTd);

        row.appendChild(makeCell(money(item.price * item.qty)));

        const actionTd = document.createElement("td");
        actionTd.appendChild(makeButton("Remove", "cart-remove"));
        row.appendChild(actionTd);

        tbody.appendChild(row);
    });

    table.appendChild(tbody);
    itemsEl.appendChild(table);

    const subtotal = cart.reduce(function (sum, item) {
        return sum + item.price * item.qty;
    }, 0);

    let discountRate = 0;

    if (subtotal >= 5000) {
        discountRate = 0.20;
    } else if (subtotal >= 3000) {
        discountRate = 0.10;
    }

    const discount = Math.round(subtotal * discountRate);
    const delivery = subtotal >= 2000 ? 0 : 100;
    const total = subtotal - discount + delivery;

    const rows = [
        ["Subtotal", money(subtotal)],
        ["Discount", (discountRate * 100) + "% - " + money(discount)],
        ["Delivery Fee", delivery === 0 ? "Free" : money(delivery)],
        ["Total Bill", money(total)]
    ];

    rows.forEach(function (pair, index) {
        const line = document.createElement("div");
        line.className = index === rows.length - 1 ? "summary-row total-row" : "summary-row";

        const label = document.createElement("span");
        label.textContent = pair[0];
        const value = document.createElement("strong");
        value.textContent = pair[1];

        line.appendChild(label);
        line.appendChild(value);
        summaryEl.appendChild(line);
    });
}

function changeCartQuantity(row, step)
{
    const cart = readCart();
    const name = row.dataset.name;
    const item = cart.find(function (entry) {
        return entry.name === name;
    });

    if (!item) {
        return;
    }

    item.qty = Math.max(1, item.qty + step);
    writeCart(cart);
}

function removeCartItem(row)
{
    const cart = readCart().filter(function (item) {
        return item.name !== row.dataset.name;
    });

    writeCart(cart);
}

document.addEventListener("DOMContentLoaded", function () {

    updateCartCount();
    renderCart();

    document.querySelectorAll(".qty-minus").forEach(function (button) {
        button.addEventListener("click", function () {
            changeCardQuantity(button, -1);
        });
    });

    document.querySelectorAll(".qty-plus").forEach(function (button) {
        button.addEventListener("click", function () {
            changeCardQuantity(button, 1);
        });
    });

    document.querySelectorAll(".add-to-cart").forEach(function (button) {

        button.addEventListener("click", function () {

            const card = button.closest(".product-card");
            const qtyValue = card ? card.querySelector(".qty-value") : null;
            const qty = Math.max(1, parseInt(qtyValue ? qtyValue.textContent : "1", 10) || 1);
            const name = button.dataset.name;
            const price = Number(button.dataset.price);
            const cart = readCart();
            const existing = cart.find(function (item) {
                return item.name === name;
            });

            if (existing) {
                existing.qty += qty;
            } else {
                cart.push({ name: name, price: price, qty: qty });
            }

            writeCart(cart);

            button.textContent = "Added \u2713";
            button.classList.add("added");

            setTimeout(function () {
                button.textContent = "Add to Cart";
                button.classList.remove("added");
            }, 1200);

            showCartToast(qty + " x " + name + " added to cart");
        });
    });

    const cartItems = document.getElementById("cartItems");

    if (cartItems) {
        cartItems.addEventListener("click", function (event) {
            const button = event.target.closest("button");

            if (!button) {
                return;
            }

            const row = button.closest("tr");

            if (button.classList.contains("cart-minus")) {
                changeCartQuantity(row, -1);
            } else if (button.classList.contains("cart-plus")) {
                changeCartQuantity(row, 1);
            } else if (button.classList.contains("cart-remove")) {
                removeCartItem(row);
            }
        });
    }

    const clearBtn = document.getElementById("clearCart");

    if (clearBtn) {
        clearBtn.addEventListener("click", function () {
            writeCart([]);
            showCartToast("Cart cleared");
        });
    }
});
