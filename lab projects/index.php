<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MK BANK - Home</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
</head>

<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

<!-- Navbar -->
<?php include 'navbar.php'; ?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-800 to-blue-600 text-white py-24">
  <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center gap-12">
    
    <!-- Left Content -->
    <div class="flex-1">
      <h1 class="text-4xl md:text-5xl font-bold leading-tight">
        Manage Your <span class="text-orange-400">Money</span> Smarter
      </h1>

      <p class="mt-4 text-lg max-w-xl">
        A secure digital wallet to manage your balance, transfer funds, pay bills,
        recharge mobile, and access banking services — all in one place.
      </p>

      <div class="mt-6 flex gap-4">
        <a href="login.php"
           class="bg-orange-500 hover:bg-orange-600 px-6 py-3 rounded-lg font-semibold">
          Get Started
        </a>

        <a href="product.php"
           class="border border-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-700 transition">
          View Services
        </a>
      </div>
    </div>

    <!-- Right Image -->
    <div class="flex-1 flex justify-center">
      <img
        src="https://thumbs.dreamstime.com/b/online-banking-e-wallet-credit-card-flat-vector-illustration-smiling-woman-going-out-smartphone-red-pointing-to-278963551.jpg"
        alt="Digital Wallet"
        class="max-w-md rounded-2xl shadow-2xl"
      />
    </div>

  </div>
</section>

<!-- Payment Services -->
<section class="bg-gray-100 py-8">
  <div class="max-w-7xl mx-auto px-6">
    
    <h2 class="text-lg font-semibold mb-5">Payment Services</h2>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
      
    <a href="fund_transfer.php" class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition text-center block">
    <i class="fa-solid fa-money-bill-transfer text-2xl text-orange-500 mb-2"></i>
    <p class="text-sm font-medium">Fund Transfer</p>
  </a>

      <div class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition text-center">
        <i class="fa-solid fa-mobile-screen text-2xl text-blue-500 mb-2"></i>
        <p class="text-sm font-medium">Mobile Recharge</p>
      </div>

      <div class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition text-center">
        <i class="fa-solid fa-file-invoice-dollar text-2xl text-yellow-500 mb-2"></i>
        <p class="text-sm font-medium">Bill Payment</p>
      </div>

      <div class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition text-center">
        <i class="fa-solid fa-cart-shopping text-2xl text-green-500 mb-2"></i>
        <p class="text-sm font-medium">Merchant Pay</p>
      </div>

    </div>
  </div>
</section>



<!-- Banking Services -->
<section class="bg-white py-8">
  <div class="max-w-7xl mx-auto px-6">

    <h2 class="text-lg font-semibold mb-5">Banking Services</h2>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">

      <div class="bg-gray-50 rounded-xl p-4 shadow-sm hover:shadow-md transition text-center">
        <i class="fa-solid fa-user text-2xl text-orange-400 mb-2"></i>
        <p class="text-sm font-medium">Accounts</p>
      </div>

      <div class="bg-gray-50 rounded-xl p-4 shadow-sm hover:shadow-md transition text-center">
        <i class="fa-solid fa-piggy-bank text-2xl text-pink-500 mb-2"></i>
        <p class="text-sm font-medium">FDR</p>
      </div>

      <div class="bg-gray-50 rounded-xl p-4 shadow-sm hover:shadow-md transition text-center">
        <i class="fa-solid fa-clock text-2xl text-blue-500 mb-2"></i>
        <p class="text-sm font-medium">DPS</p>
      </div>

      <div class="bg-gray-50 rounded-xl p-4 shadow-sm hover:shadow-md transition text-center">
        <i class="fa-solid fa-file-signature text-2xl text-indigo-500 mb-2"></i>
        <p class="text-sm font-medium">Cheque</p>
      </div>

    </div>
  </div>
</section>



<!-- Loan Services -->
<section class="py-16">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-10">
      <h2 class="text-3xl font-bold text-blue-900">Our Loan Services</h2>
      <p class="text-gray-600 mt-2">Find the loan that fits your financial needs</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
      <!-- Personal -->
      <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <img src="./images/loan.jpeg" class="h-48 w-full object-cover">
        <div class="p-4">
          <h3 class="font-bold text-xl">Personal Loan</h3>
          <p class="text-gray-600 mt-2">Low interest & fast approval.</p>
          <a href="productinfo.php" class="block mt-4 bg-blue-900 text-white text-center py-2 rounded-lg">
            Apply Now
          </a>
        </div>
      </div>

      <!-- Business -->
      <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <img src="./images/business loan.jpg" class="h-48 w-full object-cover">
        <div class="p-4">
          <h3 class="font-bold text-xl">Business Loan</h3>
          <p class="text-gray-600 mt-2">Grow your business securely.</p>
          <a href="productinfo.php" class="block mt-4 bg-blue-900 text-white text-center py-2 rounded-lg">
            Apply Now
          </a>
        </div>
      </div>

      <!-- Education -->
      <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <img src="https://img.freepik.com/free-vector/books-with-money-loans-scholarships_603843-826.jpg"
             class="h-48 w-full object-cover">
        <div class="p-4">
          <h3 class="font-bold text-xl">Education Loan</h3>
          <p class="text-gray-600 mt-2">Easy repayment plans.</p>
          <a href="productinfo.php" class="block mt-4 bg-blue-900 text-white text-center py-2 rounded-lg">
            Apply Now
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<?php include 'footer.php'; ?>

</body>
</html>
