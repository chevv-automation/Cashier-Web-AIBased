document.addEventListener("DOMContentLoaded", () => {
  const productList = document.getElementById("productList");
  const cartItems = document.getElementById("cartItems");

  let cart = [];
  let products = [];

  // fetch produk dari DB
  fetch("products.php")
    .then(res => res.json())
    .then(data => {
      products = data;
      renderProducts();
    });

productList.addEventListener("click", e => {
  if(e.target.classList.contains("addBtn")){
    const id = parseInt(e.target.dataset.id);
    addToCart(id);
  }
});


  function renderProducts() {
    productList.innerHTML = "";
    products.forEach(p => {
      const div = document.createElement("div");
      div.className = "product-item";
      div.innerHTML = `
        <h4>${p.name}</h4>
        <p>Rp ${parseInt(p.price).toLocaleString()}</p>
        <button class="addBtn" data-id="${p.id}">Tambah</button>
      `;
      productList.appendChild(div);
    });
  }

  // event delegation: tombol Tambah pasti bisa diklik
  productList.addEventListener("click", e => {
    if(e.target.classList.contains("addBtn")) {
      const id = parseInt(e.target.dataset.id);
      addToCart(id);
    }
  });

  function addToCart(id) {
    const product = products.find(p => p.id === id);
    if(!product) return;

    const item = cart.find(i => i.id === id);
    if(item) item.qty++;
    else cart.push({...product, qty:1});

    console.log(cart); // cek di console kalau tombol berhasil klik
  }
});

