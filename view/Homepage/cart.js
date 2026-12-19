// Cart / wishlist are kept in the browser; orders are also saved to the database.

const CART_KEY = "your_choice_cart";
const WISHLIST_KEY = "your_choice_wishlist";
const ORDERS_KEY = "your_choice_orders";

function readWishlist() {
    try { return JSON.parse(localStorage.getItem(WISHLIST_KEY)) || []; } catch (e) { return []; }
}
function writeWishlist(items) {
    localStorage.setItem(WISHLIST_KEY, JSON.stringify(items));
    updateWishlistCount();
    renderWishlist();
}
function updateWishlistCount() {
    const n = readWishlist().length;
    document.querySelectorAll(".wishlist-count").forEach(function (el) { el.textContent = n; });
}
function readOrders() {
    try { return JSON.parse(localStorage.getItem(ORDERS_KEY)) || []; } catch (e) { return []; }
}
function writeOrders(items) {
    localStorage.setItem(ORDERS_KEY, JSON.stringify(items));
    renderOrders();
}

/* Save order changes to the database through the order controller. */
function postOrderAction(payload) {
    return fetch("/clothingstore/Control/order_control.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(payload)
    })
        .then(function (response) { return response.json(); })
        .catch(function () { return { ok: false, message: "Database unavailable" }; });
}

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
    updateWishlistCount();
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
    const scope = button.closest(".type-option") || button.closest(".product-card");

    if (!scope) {
        return;
    }

    const valueEl = scope.querySelector(".qty-value");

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
    const placeOrderBtn = document.getElementById("placeOrder");

    if (!itemsEl || !summaryEl) {
        return;
    }

    const cart = readCart();
    itemsEl.innerHTML = "";
    summaryEl.innerHTML = "";

    emptyEl.style.display = cart.length === 0 ? "block" : "none";
    clearBtn.style.display = cart.length === 0 ? "none" : "inline-block";
    if (placeOrderBtn) {
        placeOrderBtn.style.display = cart.length === 0 ? "none" : "inline-block";
    }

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

function renderOrderSummary()
{
    const el = document.getElementById("orderSummary");

    if (!el) {
        return;
    }

    let order = null;

    try {
        order = JSON.parse(localStorage.getItem("your_choice_last_order"));
    } catch (error) {
        order = null;
    }

    if (!order || !order.items || order.items.length === 0) {
        el.innerHTML = "<p class=\"section-text\">No recent order found.</p>";
        return;
    }

    const table = document.createElement("table");
    table.className = "cart-table";

    const thead = document.createElement("thead");
    const headRow = document.createElement("tr");
    ["Item", "Price", "Qty", "Total"].forEach(function (label) {
        const th = document.createElement("th");
        th.textContent = label;
        headRow.appendChild(th);
    });
    thead.appendChild(headRow);
    table.appendChild(thead);

    const tbody = document.createElement("tbody");
    order.items.forEach(function (item) {
        const row = document.createElement("tr");
        row.appendChild(makeCell(item.name));
        row.appendChild(makeCell(money(item.price)));
        row.appendChild(makeCell(String(item.qty)));
        row.appendChild(makeCell(money(item.price * item.qty)));
        tbody.appendChild(row);
    });
    table.appendChild(tbody);
    el.appendChild(table);

    const summary = document.createElement("div");
    summary.className = "cart-summary";
    [
        ["Subtotal", money(order.subtotal)],
        ["Discount", "- " + money(order.discount)],
        ["Delivery Fee", order.delivery === 0 ? "Free" : money(order.delivery)],
        ["Total Bill", money(order.total)]
    ].forEach(function (pair, index, arr) {
        const line = document.createElement("div");
        line.className = index === arr.length - 1 ? "summary-row total-row" : "summary-row";
        const label = document.createElement("span");
        label.textContent = pair[0];
        const value = document.createElement("strong");
        value.textContent = pair[1];
        line.appendChild(label);
        line.appendChild(value);
        summary.appendChild(line);
    });
    el.appendChild(summary);

    if (order.date) {
        const date = document.createElement("p");
        date.className = "section-text";
        date.textContent = "Order placed: " + order.date;
        el.appendChild(date);
    }
}

document.addEventListener("DOMContentLoaded", function () {

    updateCartCount();
    renderCart();
    renderOrderSummary();
    renderWishlist();
    renderOrders();
    renderProfile();

    document.querySelectorAll(".view-types-btn").forEach(function (button) {
        button.addEventListener("click", function () {
            const card = button.closest(".product-card");
            const panel = card ? card.querySelector(".types-panel") : null;

            if (!panel) {
                return;
            }

            const isOpen = panel.classList.toggle("open");
            button.textContent = isOpen ? "Hide Types" : "View Types";
        });
    });
    // Wishlist buttons (product pages)
    document.querySelectorAll(".type-option").forEach(function (option) {
        const addBtn = option.querySelector(".add-to-cart");
        if (!addBtn || option.querySelector(".wishlist-btn")) { return; }
        const name = addBtn.dataset.name;
        const price = Number(addBtn.dataset.price);
        const btn = document.createElement("button");
        btn.type = "button";
        btn.className = "wishlist-btn";
        const inList = readWishlist().some(function (i) { return i.name === name; });
        btn.textContent = inList ? "♥ Saved" : "♡ Wishlist";
        if (inList) { btn.classList.add("saved"); }
        btn.addEventListener("click", function () {
            const list = readWishlist();
            const idx = list.findIndex(function (i) { return i.name === name; });
            if (idx >= 0) {
                list.splice(idx, 1);
                btn.textContent = "♡ Wishlist";
                btn.classList.remove("saved");
                showCartToast(name + " removed from wishlist");
            } else {
                list.push({ name: name, price: price });
                btn.textContent = "♥ Saved";
                btn.classList.add("saved");
                showCartToast(name + " saved to wishlist");
            }
            writeWishlist(list);
        });
        const actions = option.querySelector(".type-actions");
        if (actions) { actions.appendChild(btn); }
    });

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

    const placeOrderBtn = document.getElementById("placeOrder");

    if (placeOrderBtn) {
        placeOrderBtn.addEventListener("click", async function () {
            const cart = readCart();

            if (cart.length === 0) {
                showCartToast("Your cart is empty");
                return;
            }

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

            const order = {
                id: "YC" + Date.now(),
                customer: (document.body.dataset.customer || "Customer"),
                items: cart,
                subtotal: subtotal,
                discount: discount,
                delivery: delivery,
                total: total,
                date: new Date().toLocaleString(),
                status: "Pending"
            };

            await postOrderAction({ action: "place_order", order: order });

            const orders = readOrders();
            orders.unshift(order);
            writeOrders(orders);

            localStorage.setItem("your_choice_last_order", JSON.stringify(order));
            localStorage.removeItem(CART_KEY);
            updateCartCount();
            window.location.href = "thankyou.php";
        });
    }
});






function renderWishlist() {
    const el = document.getElementById("wishlistItems");
    if (!el) { return; }
    const items = readWishlist();
    el.innerHTML = "";
    if (items.length === 0) {
        el.innerHTML = "<p class=\"section-text\">Your wishlist is empty.</p>";
        return;
    }
    const table = document.createElement("table");
    table.className = "cart-table";
    table.innerHTML = "<thead><tr><th>Product</th><th>Price</th><th>Action</th></tr></thead>";
    const tbody = document.createElement("tbody");
    items.forEach(function (item) {
        const tr = document.createElement("tr");
        tr.innerHTML = "<td></td><td></td><td></td>";
        tr.children[0].textContent = item.name;
        tr.children[1].textContent = money(item.price);
        const add = makeButton("Add to Cart", "register-btn small-btn");
        add.addEventListener("click", function () {
            const cart = readCart();
            const ex = cart.find(function (c) { return c.name === item.name; });
            if (ex) { ex.qty += 1; } else { cart.push({ name: item.name, price: item.price, qty: 1 }); }
            writeCart(cart);
            showCartToast(item.name + " added to cart");
        });
        const rem = makeButton("Remove", "danger-btn");
        rem.style.marginLeft = "6px";
        rem.addEventListener("click", function () {
            writeWishlist(readWishlist().filter(function (i) { return i.name !== item.name; }));
        });
        tr.children[2].appendChild(add);
        tr.children[2].appendChild(rem);
        tbody.appendChild(tr);
    });
    table.appendChild(tbody);
    el.appendChild(table);
}

function renderOrders() {
    const el = document.getElementById("ordersList");
    if (!el) { return; }
    const orders = readOrders();
    el.innerHTML = "";
    if (orders.length === 0) {
        el.innerHTML = "<p class=\"section-text\">No orders yet.</p>";
        return;
    }
    orders.forEach(function (order) {
        const box = document.createElement("div");
        box.className = "order-box";
        const head = document.createElement("div");
        head.className = "order-head";
        const title = document.createElement("div");
        title.innerHTML = "<strong>Order " + (order.id || "") + "</strong><div class=\"muted\">" + (order.date || "") + "</div>";
        const status = document.createElement("span");
        status.className = "status-badge " + ((order.status || "Pending").toLowerCase().replace(/ /g,"-"));
        status.textContent = order.status || "Pending";
        head.appendChild(title);
        head.appendChild(status);
        box.appendChild(head);

        const items = document.createElement("p");
        items.className = "section-text";
        items.style.textAlign = "left";
        items.textContent = "Items: " + (order.items || []).map(function(i){ return i.name + " x" + i.qty; }).join(", ");
        box.appendChild(items);

        const total = document.createElement("p");
        total.style.fontWeight = "bold";
        total.style.color = "#0f2a4a";
        total.textContent = "Total: " + money(order.total || 0);
        box.appendChild(total);

        const actions = document.createElement("div");
        actions.style.marginTop = "10px";

        if ((order.status || "Pending") === "Pending") {
            const cancel = makeButton("Cancel Order", "danger-btn");
            cancel.addEventListener("click", async function () {
                if (!confirm("Cancel this order?")) { return; }
                await postOrderAction({ action: "cancel_order", order_code: order.id });
                const all = readOrders();
                const found = all.find(function (o) { return o.id === order.id; });
                if (found) { found.status = "Cancelled by Customer"; found.cancelledAt = new Date().toLocaleString(); }
                writeOrders(all);
                showCartToast("Order cancelled");
            });
            actions.appendChild(cancel);

            const mark = makeButton("Mark Delivered (demo)", "register-btn small-btn");
            mark.style.marginLeft = "8px";
            mark.addEventListener("click", async function () {
                await postOrderAction({ action: "mark_delivered", order_code: order.id });
                const all = readOrders();
                const found = all.find(function (o) { return o.id === order.id; });
                if (found) { found.status = "Delivered"; found.deliveredAt = new Date().toLocaleString(); }
                writeOrders(all);
                showCartToast("Order marked as delivered (demo)");
            });
            actions.appendChild(mark);
        } else if (order.status === "Delivered") {
            const ret = makeButton("Request Return", "danger-btn");
            ret.addEventListener("click", async function () {
                const reason = prompt("Reason for return (optional):", "");
                if (reason === null) { return; }
                await postOrderAction({ action: "return_request", order_code: order.id, reason: reason });
                const all = readOrders();
                const found = all.find(function (o) { return o.id === order.id; });
                if (found) { found.status = "Return Requested"; found.returnReason = reason; found.returnRequestedAt = new Date().toLocaleString(); }
                writeOrders(all);
                showCartToast("Return requested");
            });
            actions.appendChild(ret);
        } else if (order.status === "Cancelled by Customer") {
            const note = document.createElement("p");
            note.className = "muted";
            note.textContent = "You cancelled this order.";
            actions.appendChild(note);
        } else if (order.status === "Return Requested") {
            const note = document.createElement("p");
            note.className = "muted";
            note.textContent = "Return requested" + (order.returnReason ? ": " + order.returnReason : "") + ".";
            actions.appendChild(note);
        }
        if (actions.children.length > 0) { box.appendChild(actions); }
        el.appendChild(box);
    });
}

function renderProfile() {
    const form = document.getElementById("profileForm");
    if (!form) { return; }
    // load from session-rendered data attributes
    const name = form.dataset.name || "";
    const phone = form.dataset.phone || "";
    const address = form.dataset.address || "";
    const email = form.dataset.email || "";
    const setVal = function(id, v){ const el=document.getElementById(id); if(el && !el.value) el.value=v; };
    setVal("pname", name); setVal("pphone", phone); setVal("paddress", address); setVal("pemail", email);

    form.addEventListener("submit", function (e) {
        // allow normal POST to PHP (server validates/saves to session; DB later)
    });
}



