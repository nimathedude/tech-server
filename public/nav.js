function currentPage() {
  return location.pathname.split("/").pop() || "index.html";
}

function navLink(href, label) {
  const active = currentPage() === href ? " active" : "";
  return `<a class="nav-link${active}" href="${href}">${label}</a>`;
}

function renderNav() {
  const nav = document.getElementById("nav");
  if (!nav) return;

  const token = getToken();
  const userType = localStorage.getItem("user_type") || "customer";

  let links = token
    ? [
        ["products.html", "Products"],
        ["cart.html", "Cart"],
        ["profile.html", "Profile"],
        ["wallet.html", "Wallet"],
        ["transactions.html", "Transactions"],
        ["service_request.html", "Service Request"],
        ["my_orders.html", "Orders"],
        ["my_requests.html", "Requests"],
        ["review.html", "Review"]
      ]
    : [
        ["login.html", "Login"],
        ["register.html", "Register"],
        ["products.html", "Browse Store"]
      ];

  if (userType === "specialist" && token) {
    links = links.concat([
      ["available_requests.html", "Available Jobs"],
      ["specialist_skills.html", "Skills"],
      ["availability.html", "Availability"]
    ]);
  }

  if (userType === "admin" && token) {
    links = links.concat([
      ["admin.html", "Admin"],
      ["admin_products.html", "Manage Products"]
    ]);
  }

  nav.innerHTML = `
    <header class="topbar">
      <div class="topbar-inner">
        <a class="brandmark" href="products.html">
          <span class="brandmark-badge">SC</span>
          <span class="brandmark-text">
            <span>Smart Care</span>
            <small>Store, wallet and service desk</small>
          </span>
        </a>
        <div class="nav-panel">
          <nav class="nav-links">
            ${links.map(([href, label]) => navLink(href, label)).join("")}
          </nav>
          ${token ? '<button type="button" onclick="logout()">Logout</button>' : ""}
        </div>
      </div>
    </header>
  `;
}

function logout() {
  localStorage.removeItem("token");
  localStorage.removeItem("cart");
  localStorage.removeItem("user_type");
  location.href = "login.html";
}
