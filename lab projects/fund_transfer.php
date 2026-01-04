<?php
include "php/config.php";
include "navbar.php";

// login check
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$sender_id = $_SESSION['id'];

if (isset($_POST['transfer'])) {

    $receiver_email = trim($_POST['receiver_email']);
    $amount = floatval($_POST['amount']);

    if ($amount <= 0) {
        $message = "<p class='text-red-600'>Invalid amount</p>";
    } else {

        // sender balance
        $stmt = $con->prepare("SELECT balance FROM users WHERE Id = ?");
        $stmt->bind_param("i", $sender_id);
        $stmt->execute();
        $sender = $stmt->get_result()->fetch_assoc();

        // receiver by email
        $stmt2 = $con->prepare("SELECT Id FROM users WHERE Email = ?");
        $stmt2->bind_param("s", $receiver_email);
        $stmt2->execute();
        $receiver = $stmt2->get_result()->fetch_assoc();

        if (!$receiver) {
            $message = "<p class='text-red-600'>Receiver email not found</p>";
        } elseif ($sender['balance'] < $amount) {
            $message = "<p class='text-red-600'>Insufficient balance</p>";
        } else {

            $receiver_id = $receiver['Id'];

            // DB TRANSACTION
            $con->begin_transaction();

            try {
                // deduct sender
                $q1 = $con->prepare(
                    "UPDATE users SET balance = balance - ? WHERE Id = ?"
                );
                $q1->bind_param("di", $amount, $sender_id);
                $q1->execute();

                // add receiver
                $q2 = $con->prepare(
                    "UPDATE users SET balance = balance + ? WHERE Id = ?"
                );
                $q2->bind_param("di", $amount, $receiver_id);
                $q2->execute();

                // insert payment history
                $q3 = $con->prepare(
                    "INSERT INTO payments (UserId, Amount, Status)
                     VALUES (?, ?, 'Successful')"
                );
                $q3->bind_param("id", $sender_id, $amount);
                $q3->execute();

                $con->commit();
                $message = "<p class='text-green-600'>Fund transfer successful</p>";

            } catch (Exception $e) {
                $con->rollback();
                $message = "<p class='text-red-600'>Transaction failed</p>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Fund Transfer</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-md mx-auto mt-16 bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4 text-center">Fund Transfer</h2>

    <?= $message ?>

    <form method="POST" class="space-y-4">

        <input type="email" name="receiver_email"
               placeholder="Receiver Email"
               required class="w-full p-2 border rounded">

        <input type="number" step="0.01" name="amount"
               placeholder="Amount"
               required class="w-full p-2 border rounded">

        <button name="transfer"
                class="bg-blue-900 text-white w-full py-2 rounded">
            Transfer
        </button>
    </form>
</div>

<?php include "footer.php"; ?>
</body>
</html>
