<?php
session_start();
include "php/config.php";

// login check
if (!isset($_SESSION['valid'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['id'];

// fetch ONLY this user's loans
$sql = "SELECT LoanId, LoanType, Amount, Status, CreatedAt 
        FROM loans 
        WHERE UserId = ?
        ORDER BY CreatedAt DESC";

$stmt = $con->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Loan Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg p-5">
        <h3 class="text-lg font-semibold text-blue-600 mb-4">Menu</h3>
        <nav class="flex flex-col space-y-2">
            <a href="index.php" class="px-3 py-2 rounded-lg hover:bg-blue-600 hover:text-white">🏠 Home</a>
            <a href="dashboard.php" class="px-3 py-2 rounded-lg bg-blue-600 text-white">📊 Dashboard</a>
            <a href="php/logout.php" class="px-3 py-2 rounded-lg hover:bg-red-600 hover:text-white">🚪 Logout</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8">

        <header class="bg-blue-600 text-white p-5 text-center shadow-lg mb-6 rounded-2xl">
            <h1 class="text-2xl font-bold">📊 My Loan History</h1>
        </header>

        <div class="bg-white p-6 rounded-2xl shadow-md">
            <h2 class="text-xl font-bold text-green-600 mb-3">Loan Requests</h2>

            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-200 rounded-lg">
                    <thead class="bg-purple-600 text-white">
                        <tr>
                            <th class="py-3 px-4 text-left">Loan ID</th>
                            <th class="py-3 px-4 text-left">Loan Type</th>
                            <th class="py-3 px-4 text-left">Amount</th>
                            <th class="py-3 px-4 text-left">Status</th>
                            <th class="py-3 px-4 text-left">Requested At</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr class="border-b hover:bg-gray-100">
                                <td class="py-3 px-4"><?php echo $row['LoanId']; ?></td>

                                <td class="py-3 px-4">
                                    <?php echo htmlspecialchars($row['LoanType'] ?? 'Not specified'); ?>
                                </td>

                                <td class="py-3 px-4">৳ <?php echo number_format($row['Amount'], 2); ?></td>

                                <td class="py-3 px-4">
                                    <?php if ($row['Status'] === 'Approved'): ?>
                                        <span class="px-3 py-1 rounded-full bg-green-500 text-white text-sm">
                                            Approved
                                        </span>
                                    <?php elseif ($row['Status'] === 'Rejected'): ?>
                                        <span class="px-3 py-1 rounded-full bg-red-500 text-white text-sm">
                                            Rejected
                                        </span>
                                    <?php else: ?>
                                        <span class="px-3 py-1 rounded-full bg-yellow-400 text-white text-sm">
                                            Pending
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="py-3 px-4"><?php echo $row['CreatedAt']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="py-4 text-center text-gray-500">
                                No loan requests found.
                            </td>
                        </tr>
                    <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>

        <?php include 'footer.php'; ?>
    </main>
</div>

</body>
</html>
