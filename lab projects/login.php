<?php 
session_start();
include("php/config.php");

$error_message = "";

if(isset($_POST['submit'])){
  $email = mysqli_real_escape_string($con, $_POST['email']);
  $password = $_POST['password'];

  $result = mysqli_query($con, "SELECT * FROM users WHERE Email='$email'") or die("Select Error");
  $row = mysqli_fetch_assoc($result);

  if($row){
      // hashed password check
      if(password_get_info($row['Password'])['algo'] != 0){
          if(password_verify($password, $row['Password'])){
              $_SESSION['valid'] = $row['Email'];
              $_SESSION['username'] = $row['Username'];
              $_SESSION['age'] = $row['Age'];
              $_SESSION['id'] = $row['Id'];
              $_SESSION['role'] = $row['role']; // ✅ admin fix

              header("Location: index.php");
              exit();
          } else {
              $error_message = "Wrong Username or Password";
          }
      } 
      // plain password (old users)
      else {
          if($password === $row['Password']){
              $_SESSION['valid'] = $row['Email'];
              $_SESSION['username'] = $row['Username'];
              $_SESSION['age'] = $row['Age'];
              $_SESSION['id'] = $row['Id'];
              $_SESSION['role'] = $row['role']; // ✅ admin fix

              header("Location: index.php");
              exit();
          } else {
              $error_message = "Wrong Username or Password";
          }
      }
  } else {
      $error_message = "Wrong Username or Password";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Login - MK Bank</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

<?php include 'navbar.php'; ?>

<div class="flex justify-center items-center min-h-screen -mt-20">
  <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-md">

    <?php if(!empty($error_message)): ?>
      <div class="text-red-600 text-center mb-4 font-semibold">
        <?= $error_message ?>
      </div>
    <?php endif; ?>

    <h2 class="text-2xl font-bold text-blue-900 text-center mb-6">
      Login
    </h2>

    <form action="" method="post" class="space-y-5">

      <div>
        <label for="email" class="block text-sm font-semibold mb-1">
          Email
        </label>
        <input
          type="email"
          id="email"
          name="email"
          required
          class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
        />
      </div>

      <div>
        <label for="password" class="block text-sm font-semibold mb-1">
          Password
        </label>
        <input
          type="password"
          id="password"
          name="password"
          required
          class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
        />
      </div>

      <button
        type="submit"
        name="submit"
        class="w-full bg-blue-900 hover:bg-blue-800 text-white py-2 rounded-lg font-bold transition"
      >
        Login
      </button>

      <p class="text-center text-sm">
        Don't have an account?
        <a href="register.php" class="text-blue-700 font-semibold hover:underline">
          Sign Up Now
        </a>
      </p>

    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
