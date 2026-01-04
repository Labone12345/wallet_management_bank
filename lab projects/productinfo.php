<?php
session_start();
include("php/config.php");

if(!isset($_SESSION['valid'])){
    header("Location: login.php");
}

$id = $_SESSION['id'];
$query = mysqli_query($con,"SELECT * FROM users WHERE Id=$id");

while($result = mysqli_fetch_assoc($query)){
    $res_Uname = $result['Username'];
    $res_Email = $result['Email'];
    $res_Age = $result['Age'];
    $res_id = $result['Id'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Loan Details - MK BANK</title>

<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
</head>
<body class="bg-gray-50 text-gray-800 font-sans flex flex-col min-h-screen">

  <!-- Navbar -->
  <?php include 'navbar.php'; ?>

  <!-- Loan Details Section -->
  <main class="flex-grow max-w-7xl mx-auto px-6 py-12">
    <section class="flex flex-col md:flex-row bg-white rounded-xl shadow-lg overflow-hidden gap-8">
      <!-- Left: Image -->
      <div class="md:w-1/2">
        <img src="./images/loan.jpeg" alt="Loan Service" class="w-full h-full object-cover rounded-l-xl">
      </div>
      <!-- Right: Details -->
      <div class="md:w-1/2 p-6 flex flex-col justify-between">
        <div>
          <h2 class="text-3xl font-bold text-blue-900 mb-4">Our Loan System</h2>
          <p class="text-gray-700 mb-4">
            <strong>Description:</strong> MK Bank offers personal loan services designed to fit your needs. We prioritize fast processing, low interest rates, and flexible repayment options. Whether you're a student or a professional, our loan programs are built to support your financial goals.
          </p>
          <p class="text-gray-700 mb-4">
            Choose from our available plans and take control of your financial journey today.
          </p>
          <div class="flex flex-wrap gap-4 mb-4">
            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-medium">Category: Personal Loan</span>
            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full font-medium">Type: Student Loan</span>
          </div>
        </div>
        <a href="./cart.php" class="mt-4 inline-block w-max bg-orange-500 hover:bg-orange-600 text-white font-semibold px-6 py-3 rounded-lg transition">৳ 10,000 Apply Now</a>
      </div>
      
    </section>
  </main>

  <!-- Footer -->
  <?php include 'footer.php'; ?>

</body>
</html>
