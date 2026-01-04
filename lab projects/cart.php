<?php 
session_start();

if(!isset($_SESSION['valid'])){
    header("Location: login.php");
    exit;
}

// User Info
include("php/config.php");
$id = $_SESSION['id'];
$query = mysqli_query($con, "SELECT * FROM users WHERE Id=$id");
$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>MK BANK - Loan Cart</title>

<!-- Tailwind CDN -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- Font Awesome -->
<link rel="stylesheet"
 href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"
 crossorigin="anonymous"/>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">

<!-- Navigation -->
<?php include 'navbar.php'; ?>

<!-- Cart Section -->
<main>
<section class="flex flex-wrap gap-8 p-8 max-w-6xl mx-auto">

  <!-- Left: Items -->
  <div class="flex-1 min-w-[300px] bg-white rounded-xl shadow-md p-6">
    <div class="mb-6 border-b pb-4">
      <h2 class="text-xl font-semibold">Loan Cart</h2>
      <div class="flex justify-between items-center mt-4">
        <label class="flex items-center gap-2">
          <input type="checkbox" id="select-all" class="w-4 h-4"/>
          <span>Select all items</span>
        </label>
        <div class="flex gap-2">
          <button class="bg-blue-900 hover:bg-blue-800 text-white font-bold px-3 py-1 rounded-md"
                  id="delete-selected">
            <i class="fas fa-trash-alt"></i>
          </button>
          <button class="bg-blue-900 hover:bg-blue-800 text-white font-bold px-3 py-1 rounded-md">
            More Service
          </button>
        </div>
      </div>
    </div>

    <!-- Item -->
    <div class="flex items-center justify-between gap-4 border-b py-3" data-price="10000">
      <input type="checkbox" class="item-check w-4 h-4"/>
      <img src="./images/loan.jpeg" class="w-20 h-20 rounded-lg object-cover" alt="Education Loan"/>
      <div class="flex-1">
        <h3 class="font-semibold">Student Loan 10000</h3>
        <p class="text-gray-600">৳ 10,000</p>
        <p class="text-sm text-blue-600">Apply Now</p>
      </div>
      <div class="flex flex-col items-center gap-2">
        <button class="bg-blue-900 hover:bg-blue-800 text-white px-2 py-1 rounded-md btn-delete">
          <i class="fas fa-trash-alt"></i>
        </button>
        <div class="flex items-center gap-2">
          <button class="bg-blue-900 hover:bg-blue-800 text-white px-2 py-1 rounded-md btn-plus">
            <i class="fas fa-plus"></i>
          </button>
          <span class="item-qty">1</span>
          <button class="bg-blue-900 hover:bg-blue-800 text-white px-2 py-1 rounded-md btn-minus">
            <i class="fas fa-minus"></i>
          </button>
        </div>
      </div>
    </div>

  </div>

  <!-- Right: Payment -->
  <div class="flex-1 min-w-[300px] space-y-6">
    <div class="bg-white rounded-xl shadow-md p-6">
      <h2 class="text-xl font-semibold mb-4">Payment Summary</h2>
      <div class="flex justify-between py-2">
        <p>Subtotal:</p>
        <p id="subtotal">৳0</p>
      </div>
      <div class="flex justify-between py-2 border-t font-bold">
        <p>Total:</p>
        <p id="total">৳0</p>
      </div>
      <button
        class="w-full mt-4 bg-blue-900 hover:bg-blue-800 text-white font-bold py-2 rounded-md"
        id="payNow">
        Pay Now
      </button>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
      <h2 class="text-xl font-semibold mb-4">Payment Methods</h2>
      <div class="flex gap-4 flex-wrap text-2xl">
        <i class="fa-brands fa-cc-visa"></i>
        <i class="fa-brands fa-cc-apple-pay"></i>
        <i class="fa-brands fa-cc-amex"></i>
        <i class="fa-brands fa-cc-amazon-pay"></i>
        <i class="fa-brands fa-cc-paypal"></i>
      </div>
    </div>
  </div>

</section>
</main>

<!-- Footer -->
<?php include 'footer.php'; ?>

<script>
// Update totals
function updateTotals() {
  let subtotal = 0;
  document.querySelectorAll("[data-price]").forEach(item=>{
    const price = parseInt(item.getAttribute("data-price"));
    const qty = parseInt(item.querySelector(".item-qty").innerText);
    subtotal += price * qty;
  });
  document.getElementById("subtotal").innerText = "৳ " + subtotal.toLocaleString();
  document.getElementById("total").innerText = "৳ " + subtotal.toLocaleString();
}

// Plus
document.querySelectorAll(".btn-plus").forEach(btn=>{
  btn.addEventListener("click", ()=>{
    const qtyEl = btn.parentElement.querySelector(".item-qty");
    qtyEl.innerText = parseInt(qtyEl.innerText) + 1;
    updateTotals();
  });
});

// Minus
document.querySelectorAll(".btn-minus").forEach(btn=>{
  btn.addEventListener("click", ()=>{
    const qtyEl = btn.parentElement.querySelector(".item-qty");
    let qty = parseInt(qtyEl.innerText);
    if(qty > 1){
      qtyEl.innerText = qty - 1;
      updateTotals();
    }
  });
});

// Delete item
document.querySelectorAll(".btn-delete").forEach(btn=>{
  btn.addEventListener("click", ()=>{
    btn.closest("[data-price]").remove();
    updateTotals();
  });
});

// Select all
document.getElementById("select-all").addEventListener("change",(e)=>{
  document.querySelectorAll(".item-check").forEach(chk=>{
    chk.checked = e.target.checked;
  });
});

// Delete selected
document.getElementById("delete-selected").addEventListener("click",()=>{
  document.querySelectorAll(".item-check:checked").forEach(chk=>{
    chk.closest("[data-price]").remove();
  });
  updateTotals();
});

// ✅ FIXED: Pay Now → payment_form.php
document.getElementById("payNow").addEventListener("click",()=>{
  const amount = document.getElementById("total")
                    .innerText.replace("৳","")
                    .trim();

  window.location.href =
    "payment_form.php?amount=" + encodeURIComponent(amount) +
    "&loan_type=Student Loan";
});

// Init
updateTotals();
</script>

</body>
</html>
