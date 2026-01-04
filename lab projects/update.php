<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "MK_BANK";

// Connect
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$payment = null;

// Fetch Payment Data
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT PaymentId, UserId, Amount, Status, PaidAt FROM payments WHERE PaymentId=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $payment = $result->fetch_assoc();
    $stmt->close();
}

// Update Form Submission
if (isset($_POST['update'])) {
    $paymentId = intval($_POST['id']);
    $amount = floatval(str_replace(',', '', $_POST['amount']));
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE payments SET Amount=?, Status=? WHERE PaymentId=?");
    $stmt->bind_param("dsi", $amount, $status, $paymentId);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit;
}

$conn->close();
?>

<!-- HTML Form -->
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Payment</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
<div class="max-w-md mx-auto mt-10 bg-white p-6 rounded shadow-md">
    <h2 class="text-xl font-bold mb-4">Edit Payment</h2>
    <form method="post">
        <input type="hidden" name="id" value="<?php echo $payment['PaymentId']; ?>">

        <label class="block mb-1">Amount:</label>
        <input type="text" name="amount" value="<?php echo number_format($payment['Amount'], 2); ?>" 
               class="border p-2 w-full mb-4" required>

        <label class="block mb-1">Status:</label>
        <select name="status" class="border p-2 w-full mb-4">
            <option value="Successful" <?php if($payment['Status']=='Successful') echo 'selected'; ?>>Successful</option>
            <option value="Pending" <?php if($payment['Status']=='Pending') echo 'selected'; ?>>Pending</option>
            <option value="Failed" <?php if($payment['Status']=='Failed') echo 'selected'; ?>>Failed</option>
        </select>

        <button type="submit" name="update" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Update Payment
        </button>
    </form>
</div>
</body>
</html>
