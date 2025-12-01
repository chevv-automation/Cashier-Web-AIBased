// assets/js/ui.js
document.addEventListener("DOMContentLoaded", () => {
  const USER_ID = parseInt(document.body.dataset.user);
  const productList = document.getElementById("productList");
  const cartItems = document.getElementById("cartItems");
  const subtotalEl = document.getElementById("subtotal");
  const totalEl = document.getElementById("total");
  const discountInput = document.getElementById("discount");
  const taxInput = document.getElementById("tax");
  const paidInput = document.getElementById("paid");
  const checkoutBtn = document.getElementById("checkoutBtn");

  if (!productList || !cartItems || !checkoutBtn) return;

  let cart = [];
  let products = [];

  // 1️⃣ Fetch produk dari DB
  fetch("api/products_api.php")
    .then(res => res.json())
    .then(data => {
      products = data;
      renderProducts();
    })
    .catch(err => console.error("Fetch produk error:", err));

  // 2️⃣ Render produk
  function renderProducts() {
  productList.innerHTML = "";
  products.forEach(p => {
    const div = document.createElement("div");
    div.className = "product-card";
    div.innerHTML = `
      <img src="${p.image || 'assets/img/default.png'}" alt="${p.name}">
      <h4>${p.name}</h4>
      <div class="price">Rp ${parseInt(p.price).toLocaleString()}</div>
      <div class="stock">Stock: ${p.stock}</div>
      <button class="addBtn" data-id="${p.id}">Tambah</button>
    `;
    productList.appendChild(div);
  });
}


  // 3️⃣ Tambah produk ke cart
  productList.addEventListener("click", e => {
    if (!e.target.classList.contains("addBtn")) return;
    const id = parseInt(e.target.dataset.id);
    const product = products.find(p => p.id === id);
    if (!product) return;
    const item = cart.find(i => i.id === id);
    if (item) item.qty++;
    else cart.push({ ...product, qty: 1 });
    renderCart();
  });

  // 4️⃣ Render cart
  function renderCart() {
    cartItems.innerHTML = "";
    if (cart.length === 0) {
      cartItems.innerHTML = "<li>Keranjang kosong</li>";
      subtotalEl.textContent = "Rp 0";
      totalEl.textContent = "Rp 0";
      return;
    }

    let subtotal = 0;
    cart.forEach(item => {
      subtotal += item.price * item.qty;
      const li = document.createElement("li");
      li.innerHTML = `
        ${item.name} x ${item.qty} = Rp ${(item.price * item.qty).toLocaleString()}
        <button class="removeBtn" data-id="${item.id}">Hapus</button>
      `;
      cartItems.appendChild(li);
    });

    subtotalEl.textContent = "Rp " + subtotal.toLocaleString();
    const discount = parseFloat(discountInput.value) || 0;
    const tax = parseFloat(taxInput.value) || 0;
    const total = subtotal - discount + subtotal * (tax / 100);
    totalEl.textContent = "Rp " + total.toLocaleString();
  }

  // 5️⃣ Hapus item dari cart
  cartItems.addEventListener("click", e => {
    if (!e.target.classList.contains("removeBtn")) return;
    const id = parseInt(e.target.dataset.id);
    cart = cart.filter(i => i.id !== id);
    renderCart();
  });
  
  // 6️⃣ Checkout
  checkoutBtn.addEventListener("click", () => {
    if (cart.length === 0) { alert("Keranjang kosong!"); return; }

    const subtotal = cart.reduce((a,b) => a + b.price*b.qty, 0);
    const discount = parseFloat(discountInput.value) || 0;
    const tax = parseFloat(taxInput.value) || 0;
    const paid = parseFloat(paidInput.value) || 0;
    const total = subtotal - discount + subtotal*(tax/100);

    if (paid < total) { alert("Uang kurang!"); return; }

    fetch("api/transactions.php", {
      method: "POST",
      headers: {"Content-Type":"application/json"},
      body: JSON.stringify({ user_id: USER_ID, subtotal, discount, tax, total, paid, items: cart })
    })
    .then(res => res.json())
    .then(data => {
        if(data.success){
            window.open("print_receipt.php?id="+data.transaction_id, "_blank");
            cart = [];
            renderCart();
        } else alert(data.message || "Checkout gagal");
    })
    .catch(err => {
        console.error("Fetch error:", err);
        alert("Terjadi error server");
    });
  });
});