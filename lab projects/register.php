<?php
include("php/config.php");
session_start();

$message = "";

if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $email    = mysqli_real_escape_string($con, $_POST['email']);
    $age      = mysqli_real_escape_string($con, $_POST['age']);
    $password = $_POST['password'];

    // check if email exists
    $verify_query = mysqli_query($con, "SELECT Email FROM users WHERE Email='$email'");

    if (mysqli_num_rows($verify_query) != 0) {
        $message = "<div class='bg-red-100 text-red-700 p-3 rounded-md mb-4'>
                      <p>This email is already registered!</p>
                    </div>";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        mysqli_query($con, "INSERT INTO users(Username, Email, Age, Password) 
                            VALUES('$username','$email','$age','$hashedPassword')") 
                            or die("Error Occurred");

        $message = "<div class='bg-green-100 text-green-700 p-3 rounded-md mb-4'>
                      <p>Registration successful!</p>
                    </div>
                    <a href='login.php'>
                      <button class='bg-blue-900 text-white px-4 py-2 rounded-md font-semibold hover:bg-blue-800'>Login Now</button>
                    </a>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign Up</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans text-gray-800">

  <?php include 'navbar.php'; ?>

  <div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white shadow-lg rounded-xl p-8">
      
      <?php if(!empty($message)) echo $message; else { ?>
        <h1 class="text-2xl font-bold text-center mb-6">Sign Up</h1>

        <form action="" method="post" class="space-y-4">
          <div>
            <label for="username" class="block text-sm font-medium">Username</label>
            <input type="text" name="username" id="username" required
              class="mt-1 w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>

          <div>
            <label for="email" class="block text-sm font-medium">Email</label>
            <input type="email" name="email" id="email" required
              class="mt-1 w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>

          <div>
            <label for="age" class="block text-sm font-medium">Age</label>
            <input type="number" name="age" id="age" required
              class="mt-1 w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>

          <div>
            <label for="password" class="block text-sm font-medium">Password</label>
            <input type="password" name="password" id="password" required
              class="mt-1 w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>

          <div>
            <input type="submit" name="submit" value="Register"
              class="w-full bg-blue-900 hover:bg-blue-800 text-white font-semibold py-2 rounded-md cursor-pointer">
          </div>

          <div class="text-center text-sm">
            Already a member? <a href="login.php" class="text-blue-600 hover:underline">Sign In</a>
          </div>
        </form>
      <?php } ?>
    </div>
  </div>

  <?php include 'footer.php'; ?>
</body>
</html>
