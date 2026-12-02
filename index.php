<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BuzzCut Barber POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        charcoal: '#18181b',
                        gold: '#d4af37'
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100">
    <nav class="sticky top-0 z-40 border-b border-zinc-800 bg-zinc-950/95 backdrop-blur">
        <div class="mx-auto flex max-w-[1600px] items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
            <a href="index.php" class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl border border-amber-500/30 bg-amber-500/10 text-lg text-amber-400">B</span>
                <div>
                    <p class="text-sm font-semibold tracking-wide text-white">BuzzCut</p>
                    <p class="text-xs text-zinc-500">Barber POS</p>
                </div>
            </a>
            <div class="flex items-center gap-1 rounded-xl border border-zinc-800 bg-zinc-900 p-1">
                <a href="index.php" class="rounded-lg bg-amber-500 px-3 py-2 text-xs font-semibold text-zinc-950 sm:px-4">POS</a>
                <a href="stock.php" class="rounded-lg px-3 py-2 text-xs font-medium text-zinc-400 hover:bg-zinc-800 hover:text-white sm:px-4">Stock</a>
                <a href="Realisation.php" class="rounded-lg px-3 py-2 text-xs font-medium text-zinc-400 hover:bg-zinc-800 hover:text-white sm:px-4">Sales</a>
            </div>
        </div>
    </nav>

    <main class="mx-auto grid max-w-[1600px] gap-4 px-4 py-4 sm:px-6 lg:grid-cols-[minmax(0,1fr)_380px] lg:px-8 lg:py-6">
        <section class="min-w-0">
            <div class="mb-4 grid gap-3 sm:grid-cols-2">
                <label class="relative block">
                    <span class="sr-only">Search products and services</span>
                    <input id="catalogSearch" type="search" placeholder="Search products or services"
                        class="h-12 w-full rounded-xl border border-zinc-800 bg-zinc-900 px-4 text-sm text-white outline-none placeholder:text-zinc-500 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20">
                </label>
                <label class="relative block">
                    <span class="sr-only">Scan barcode</span>
                    <input type="text" id="barcodeInput" placeholder="Scan barcode"
                        class="h-12 w-full rounded-xl border border-zinc-800 bg-zinc-900 px-4 text-sm text-white outline-none placeholder:text-zinc-500 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20">
                </label>
            </div>

            <div class="mb-3 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-500">Catalog</p>
                    <h1 class="mt-1 text-xl font-semibold text-white">Products & Services</h1>
                </div>
                <span id="catalogCount" class="rounded-full border border-zinc-800 bg-zinc-900 px-3 py-1 text-xs text-zinc-400">4 items</span>
            </div>

            <div id="catalog" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                <button type="button" data-catalog-item data-name="Qethje" class="catalog-card group rounded-2xl border border-zinc-800 bg-zinc-900 p-4 text-left transition hover:-translate-y-0.5 hover:border-amber-500/60 hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-amber-500"
                    onclick="addService('Qethje', 3.00)">
                    <span class="mb-5 block text-xs font-semibold uppercase tracking-wider text-amber-500">Service</span>
                    <span class="block text-base font-semibold text-white">Qethje</span>
                    <span class="mt-2 block text-lg font-bold text-amber-400">$3.00</span>
                </button>
                <button type="button" data-catalog-item data-name="Qethje me rroje" class="catalog-card group rounded-2xl border border-zinc-800 bg-zinc-900 p-4 text-left transition hover:-translate-y-0.5 hover:border-amber-500/60 hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-amber-500"
                    onclick="addService('Qethje me rroje', 4.00)">
                    <span class="mb-5 block text-xs font-semibold uppercase tracking-wider text-amber-500">Service</span>
                    <span class="block text-base font-semibold text-white">Qethje me rroje</span>
                    <span class="mt-2 block text-lg font-bold text-amber-400">$4.00</span>
                </button>
                <button type="button" data-catalog-item data-name="Larje Flokve" class="catalog-card group rounded-2xl border border-zinc-800 bg-zinc-900 p-4 text-left transition hover:-translate-y-0.5 hover:border-amber-500/60 hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-amber-500"
                    onclick="addService('Larje Flokve', 1.00)">
                    <span class="mb-5 block text-xs font-semibold uppercase tracking-wider text-amber-500">Service</span>
                    <span class="block text-base font-semibold text-white">Larje Flokve</span>
                    <span class="mt-2 block text-lg font-bold text-amber-400">$1.00</span>
                </button>
                <button type="button" data-catalog-item data-name="Pastrimi Ftyres me Dyll" class="catalog-card group rounded-2xl border border-zinc-800 bg-zinc-900 p-4 text-left transition hover:-translate-y-0.5 hover:border-amber-500/60 hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-amber-500"
                    onclick="addService('Pastrimi Ftyres me Dyll', 2.00)">
                    <span class="mb-5 block text-xs font-semibold uppercase tracking-wider text-amber-500">Service</span>
                    <span class="block text-base font-semibold text-white">Pastrimi Ftyres me Dyll</span>
                    <span class="mt-2 block text-lg font-bold text-amber-400">$2.00</span>
                </button>
            </div>
        </section>

        <aside class="lg:sticky lg:top-[88px] lg:h-[calc(100vh-112px)]">
            <div class="flex h-full min-h-[420px] flex-col rounded-2xl border border-zinc-800 bg-zinc-900">
                <div class="flex items-center justify-between border-b border-zinc-800 px-5 py-4">
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-zinc-500">Current sale</p>
                        <h2 class="mt-1 font-semibold text-white">Digital Receipt</h2>
                    </div>
                    <button type="button" onclick="clearCart()" class="text-xs font-medium text-zinc-500 hover:text-red-400 focus:outline-none focus:ring-2 focus:ring-amber-500">Clear</button>
                </div>
                <div id="cart" class="min-h-0 flex-1 overflow-y-auto px-5 py-4"></div>
                <div class="border-t border-zinc-800 p-5">
                    <div id="totalAmount" class="mb-4 flex items-end justify-between text-zinc-400">
                        <span>Total</span>
                        <strong class="text-2xl text-amber-400">$0.00</strong>
                    </div>
                    <button type="button" id="checkoutBtn" class="h-12 w-full rounded-xl bg-amber-500 font-semibold text-zinc-950 transition hover:bg-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 focus:ring-offset-zinc-900">
                        Complete Checkout
                    </button>
                </div>
            </div>
        </aside>
    </main>

    <div id="checkoutModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4">
        <div class="modal-content w-full max-w-md rounded-2xl border border-zinc-700 bg-zinc-900 p-6 shadow-2xl">
            <div class="flex items-start justify-between">
                <h2 class="text-lg font-semibold text-white">Checkout Summary</h2>
                <button type="button" class="close text-2xl leading-none text-zinc-500 hover:text-white" aria-label="Close">&times;</button>
            </div>
            <p id="checkoutDetails" class="my-5 text-sm leading-7 text-zinc-300"></p>
            <button type="button" id="confirmCheckout" class="h-11 w-full rounded-xl bg-amber-500 font-semibold text-zinc-950 hover:bg-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-300">Confirm Checkout</button>
        </div>
    </div>

    <div id="emptyCartModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4">
        <div class="modal-content w-full max-w-md rounded-2xl border border-zinc-700 bg-zinc-900 p-6 text-center shadow-2xl">
            <div class="flex justify-end">
                <button type="button" class="close text-2xl leading-none text-zinc-500 hover:text-white" aria-label="Close">&times;</button>
            </div>
            <h2 class="text-lg font-semibold text-white">Shporta Bosh</h2>
            <p class="mt-3 text-sm text-zinc-400">Shporta eshte bosh! te lutem mbushe per te perfunduar realizimin.</p>
            <button type="button" id="closeEmptyCart" class="mt-5 h-11 w-full rounded-xl bg-amber-500 font-semibold text-zinc-950 hover:bg-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-300">Close</button>
        </div>
    </div>

<script>
let cart = [];

document.getElementById("barcodeInput").addEventListener("keydown", function (e) {
    if (e.key === "Enter") {
        const barcode = e.target.value.trim();
        if (!barcode) return;

        fetch("backend/get-product.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ barcode })
        })
        .then(res => res.json())
        .then(product => {
            if (product.error) {
                alert(product.error);
            } else {
                addToCart({
                    product_id: product.id,
                    name: product.name,
                    quantity: 1,
                    price: product.price
                });
            }
            e.target.value = "";
        })
        .catch(() => alert("Nuk u gjend produkti"));
    }
});

function addService(name, price) {
    addToCart({
        product_id: name,
        name: name,
        quantity: 1,
        price: price
    });
}

function addToCart(item) {
    const index = cart.findIndex(i => i.product_id === item.product_id);
    if (index !== -1) {
        cart[index].quantity += 1;
    } else {
        cart.push(item);
        addProductCard(item);
    }
    renderCart();
}

function addProductCard(item) {
    if (typeof item.product_id !== "number") return;
    const existing = document.querySelector(`[data-product-id="${item.product_id}"]`);
    if (existing) return;

    const card = document.createElement("button");
    card.type = "button";
    card.dataset.catalogItem = "";
    card.dataset.name = item.name;
    card.dataset.productId = item.product_id;
    card.className = "catalog-card group rounded-2xl border border-zinc-800 bg-zinc-900 p-4 text-left transition hover:-translate-y-0.5 hover:border-amber-500/60 hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-amber-500";
    card.innerHTML = `<span class="mb-5 block text-xs font-semibold uppercase tracking-wider text-zinc-500">Product</span>
        <span class="block text-base font-semibold text-white">${escapeHtml(item.name)}</span>
        <span class="mt-2 block text-lg font-bold text-amber-400">$${Number(item.price).toFixed(2)}</span>`;
    card.onclick = () => addToCart({ product_id: item.product_id, name: item.name, quantity: 1, price: item.price });
    document.getElementById("catalog").appendChild(card);
    updateCatalogCount();
}

function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value;
    return div.innerHTML;
}

function changeQuantity(index, change) {
    cart[index].quantity += change;
    if (cart[index].quantity <= 0) cart.splice(index, 1);
    renderCart();
}

function removeFromCart(index) {
    cart.splice(index, 1);
    renderCart();
}

function clearCart() {
    cart = [];
    renderCart();
}

function renderCart() {
    const cartDiv = document.getElementById("cart");
    cartDiv.innerHTML = "";
    if (cart.length === 0) {
        cartDiv.innerHTML = `<div class="grid h-full place-items-center text-center">
            <div><p class="font-medium text-zinc-300">Shporta Bosh</p><p class="mt-1 text-xs text-zinc-500">Scan or select an item</p></div>
        </div>`;
    } else {
        cart.forEach((item, index) => {
            const line = document.createElement("div");
            line.className = "mb-3 rounded-xl border border-zinc-800 bg-zinc-950 p-3";
            line.innerHTML = `<div class="flex items-start justify-between gap-3">
                <div class="min-w-0"><p class="truncate text-sm font-medium text-white">${escapeHtml(item.name)}</p>
                <p class="mt-1 text-xs text-zinc-500">$${Number(item.price).toFixed(2)} each</p></div>
                <button type="button" class="text-xs text-zinc-500 hover:text-red-400 focus:outline-none focus:ring-2 focus:ring-amber-500" aria-label="Remove ${escapeHtml(item.name)}" onclick="removeFromCart(${index})">Remove</button>
            </div>
            <div class="mt-3 flex items-center justify-between">
                <div class="flex items-center rounded-lg border border-zinc-800">
                    <button type="button" class="h-8 w-8 text-zinc-400 hover:text-white focus:outline-none focus:ring-2 focus:ring-inset focus:ring-amber-500" aria-label="Decrease ${escapeHtml(item.name)}" onclick="changeQuantity(${index}, -1)">-</button>
                    <span class="w-8 text-center text-sm text-white">${item.quantity}</span>
                    <button type="button" class="h-8 w-8 text-zinc-400 hover:text-white focus:outline-none focus:ring-2 focus:ring-inset focus:ring-amber-500" aria-label="Increase ${escapeHtml(item.name)}" onclick="changeQuantity(${index}, 1)">+</button>
                </div>
                <strong class="text-sm text-amber-400">$${(item.price * item.quantity).toFixed(2)}</strong>
            </div>`;
            cartDiv.appendChild(line);
        });
    }
    const total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0).toFixed(2);
    document.getElementById("totalAmount").innerHTML = `<span>Total</span><strong class="text-2xl text-amber-400">$${total}</strong>`;
}

document.getElementById("checkoutBtn").addEventListener("click", function () {
    if (cart.length === 0) {
        document.getElementById("emptyCartModal").classList.remove("hidden");
        document.getElementById("emptyCartModal").classList.add("flex");
        return;
    }

    let checkoutDetails = cart.map(item => `${item.name} x${item.quantity} - $${(item.price * item.quantity).toFixed(2)}`).join("<br>");
    let total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0).toFixed(2);
    document.getElementById("checkoutDetails").innerHTML = checkoutDetails + `<br><strong class="text-amber-400">Total: $${total}</strong>`;
    document.getElementById("checkoutModal").classList.remove("hidden");
    document.getElementById("checkoutModal").classList.add("flex");
});

document.querySelectorAll(".close").forEach(closeBtn => {
    closeBtn.onclick = function() {
        const modal = this.closest("#checkoutModal, #emptyCartModal");
        modal.classList.add("hidden");
        modal.classList.remove("flex");
    };
});

window.onclick = function(event) {
    if (event.target.classList.contains("modal-content")) return;
    if (event.target.id === "checkoutModal" || event.target.id === "emptyCartModal") {
        event.target.classList.add("hidden");
        event.target.classList.remove("flex");
    }
};

document.getElementById("closeEmptyCart").addEventListener("click", function () {
    document.getElementById("emptyCartModal").classList.add("hidden");
    document.getElementById("emptyCartModal").classList.remove("flex");
});

document.getElementById("confirmCheckout").addEventListener("click", function () {
    if (cart.length === 0) {
        document.getElementById("emptyCartModal").classList.remove("hidden");
        document.getElementById("emptyCartModal").classList.add("flex");
        return;
    }

    fetch("backend/api.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(cart)
    })
    .then(res => res.json())
    .then(data => {
        if (data.error) {
            alert(data.error);
        } else {
            cart = [];
            renderCart();
            document.getElementById("checkoutModal").classList.add("hidden");
            document.getElementById("checkoutModal").classList.remove("flex");
        }
    })
    .catch(() => alert("Error ne perfundimin e shitjes"));
});

function updateCatalogCount() {
    const count = document.querySelectorAll("[data-catalog-item]:not([hidden])").length;
    document.getElementById("catalogCount").textContent = `${count} item${count === 1 ? "" : "s"}`;
}

document.getElementById("catalogSearch").addEventListener("input", function () {
    const query = this.value.trim().toLowerCase();
    document.querySelectorAll("[data-catalog-item]").forEach(card => {
        card.hidden = !card.dataset.name.toLowerCase().includes(query);
    });
    updateCatalogCount();
});

renderCart();
</script>
</body>
</html>
