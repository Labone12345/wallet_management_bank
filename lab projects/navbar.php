<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "php/config.php";

$balance = "0.00";

if (isset($_SESSION['id'])) {
    $uid = $_SESSION['id'];
    $stmt = $con->prepare("SELECT balance FROM users WHERE Id = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $balance = number_format($row['balance'], 2);
    }
}
?>

<nav class="bg-blue-900 text-white shadow-md sticky top-0 z-50 w-full">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

    <!-- Logo -->
    <a href="index.php" class="text-2xl font-bold">
      Banking Wallet system
    </a>

    <!-- Menu -->
    <ul class="flex space-x-4 items-center">
      <li><a href="index.php" class="hover:text-orange-400">Home</a></li>
      <li><a href="about.php" class="hover:text-orange-400">About</a></li>
      <li><a href="contact.php" class="hover:text-orange-400">Contact</a></li>
      <li><a href="product.php" class="hover:text-orange-400">Services</a></li>

      <?php if (isset($_SESSION['valid'])): ?>
        <li><a href="fund_transfer.php" class="hover:text-orange-400">Fund Transfer</a></li>
        <li>
          <a href="<?= ($_SESSION['role']==='admin')?'admin_dashboard.php':'dashboard.php'; ?>"
             class="hover:text-orange-400">Dashboard</a>
        </li>
      <?php endif; ?>
    </ul>

    <!-- Right Side -->
    <div class="flex items-center gap-4">

      <?php if (isset($_SESSION['valid'])): ?>

        <!-- BALANCE (BLUR DEFAULT) -->
        <div class="flex items-center gap-2 bg-white px-3 py-1 rounded-lg">
          <span id="balanceText"
                class="text-blue-900 font-semibold blur-sm select-none transition">
            ৳ <?= $balance ?>
          </span>

          <button onclick="toggleBalance()"
                  id="toggleBtn"
                  class="text-sm text-blue-700 font-bold">
            Show
          </button>
        </div>

        <!-- Avatar -->
        <div class="w-10 h-10 rounded-full bg-orange-500 flex items-center justify-center font-bold uppercase">
          <?= strtoupper(substr($_SESSION['username'], 0, 1)); ?>
        </div>

        <!-- Username -->
        <span class="font-semibold">
          <?= htmlspecialchars($_SESSION['username']); ?>
        </span>

        <!-- Logout -->
        <a href="php/logout.php">
          <button class="bg-red-500 px-4 py-2 rounded-lg hover:bg-red-600 font-semibold">
            Logout
          </button>
        </a>

      <?php else: ?>

        <a href="login.php">
          <button class="bg-green-500 px-4 py-2 rounded-lg hover:bg-green-600 font-semibold">
            Login
          </button>
        </a>

      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- TOGGLE SCRIPT -->
<script>
function toggleBalance() {
    const balance = document.getElementById('balanceText');
    const btn = document.getElementById('toggleBtn');

    if (balance.classList.contains('blur-sm')) {
        balance.classList.remove('blur-sm');
        btn.innerText = 'Hide';
    } else {
        balance.classList.add('blur-sm');
        btn.innerText = 'Show';
    }
}
</script>
