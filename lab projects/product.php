<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Commonwealth Bank</title>
  
  <!-- Font Awesome -->jewishtojd
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" crossorigin="anonymous"/>
  
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex flex-col min-h-screen bg-gray-100 text-gray-800">

  <!-- Navbar -->
  <?php include 'navbar.php'; ?>

  <!-- Main Products Section -->
  <main class="flex-grow py-12 px-6">
    <section class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
      
      <!-- Personal Loan -->
      <article class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
        <img src="./images/loan.jpeg" alt="Personal Loan" class="h-48 w-full object-cover">
        <div class="p-4 flex flex-col flex-grow">
          <h3 class="text-xl font-bold mb-2">Personal Loan</h3>
          <p class="text-gray-600 mb-2 flex-grow">Flexible personal loans for your needs. Quick approval and low interest rates.</p>
          <p class="text-gray-500 mb-4">Rating: 4.5/5</p>
          <a href="./productinfo.php">
            <button class="mt-auto bg-blue-900 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-800 transition">Apply Now</button>
          </a>
        </div>
      </article>

      <!-- Business Loan -->
      <article class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
        <img src="./images/business loan.jpg" alt="Business Loan" class="h-48 w-full object-cover">
        <div class="p-4 flex flex-col flex-grow">
          <h3 class="text-xl font-bold mb-2">Business Loan</h3>
          <p class="text-gray-600 mb-2 flex-grow">Empower your business with our tailored loan options. Easy and secure.</p>
          <p class="text-gray-500 mb-4">Rating: 4.2/5</p>
          <a href="./productinfo.html">
            <button class="mt-auto bg-blue-900 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-800 transition">Apply Now</button>
          </a>
        </div>
      </article>
       <!--   home Loan -->
       <article class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
        <img src="./images/business loan.jpg" alt="Business Loan" class="h-48 w-full object-cover">
        <div class="p-4 flex flex-col flex-grow">
          <h3 class="text-xl font-bold mb-2">Home Loan</h3>
          <p class="text-gray-600 mb-2 flex-grow">Empower your business with our tailored loan options. Easy and secure.</p>
          <p class="text-gray-500 mb-4">Rating: 4.2/5</p>
          <a href="./productinfo.php">
            <button class="mt-auto bg-blue-900 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-800 transition">Apply Now</button>
          </a>
        </div>
      </article>

      <!-- Insurance -->
      <article class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
        <img src="./images/insurance.jpg" alt="Insurance" class="h-48 w-full object-cover">
        <div class="p-4 flex flex-col flex-grow">
          <h3 class="text-xl font-bold mb-2">Insurance</h3>
          <p class="text-gray-600 mb-2 flex-grow">Protect what matters. Choose from our wide range of insurance options.</p>
          <p class="text-gray-500 mb-4">Rating: 3.9/5</p>
          <a href="./productinfo.html">
            <button class="mt-auto bg-blue-900 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-800 transition">Explore Plans</button>
          </a>
        </div>
      </article>

    </section>
  </main>

  <!-- Footer -->
  <footer class="bg-blue-900 text-white py-10 mt-12">
    <div class="max-w-6xl mx-auto px-6 text-center space-y-6">
      
      <!-- Newsletter -->
      <div class="flex flex-col sm:flex-row justify-center items-center gap-3">
        <input type="email" placeholder="Your Email Address" class="px-4 py-2 rounded-full w-64 text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-400" />
        <button class="px-5 py-2 bg-white text-blue-900 font-semibold rounded-full hover:bg-gray-200 transition">Subscribe</button>
      </div>

      <!-- Copyright -->
      <p class="text-gray-300">&copy; 2025 Banking wallet system . All rights reserved.</p>

    </div>
  </footer>

</body>
</html>
