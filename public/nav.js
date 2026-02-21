function renderNav(){
  const nav = document.getElementById("nav");
  if(!nav) return;

  const token = getToken();

  if(!token){
    nav.innerHTML = `
      <div style="padding:10px;border:1px solid #ddd;margin-bottom:10px;">
        <a href="login.html">Login</a> |
        <a href="register.html">Register</a>
      </div>
    `;
    return;
  }

  const userType = localStorage.getItem("user_type") || "customer";

  let specialistLinks = "";
  if(userType === "specialist"){
    specialistLinks = `
      | <a href="available_requests.html">Accept Requests</a>
      | <a href="specialist_skills.html">My Skills</a>
      | <a href="availability.html">Availability</a>
    `;
  }

 let adminLinks = "";
if(userType === "admin"){
  adminLinks = `
    | <a href="admin.html">Admin</a>
    | <a href="admin_products.html">Admin Products</a>
  `;
}


  nav.innerHTML = `
    <div style="padding:10px;border:1px solid #ddd;margin-bottom:10px;">
      <a href="profile.html">Profile</a> |
      <a href="products.html">Products</a> |
      <a href="cart.html">Cart</a> |
      <a href="wallet.html">Wallet</a> |
      <a href="transactions.html">Transactions</a> |
      <a href="service_request.html">Service Request</a> |
      <a href="my_orders.html">My Orders</a> |
      <a href="my_requests.html">My Requests</a> |
      <a href="review.html">Review</a>
      ${specialistLinks}
      ${adminLinks}
      <button onclick="logout()" style="float:right;">Logout</button>
    </div>
  `;
}

function logout(){
  localStorage.removeItem("token");
  localStorage.removeItem("cart");
  localStorage.removeItem("user_type");
  location.href = "login.html";
}
