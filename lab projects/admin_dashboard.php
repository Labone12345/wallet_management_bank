<?php
session_start();
include "php/config.php";

// admin check
if (!isset($_SESSION['valid']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// analytics
$totalLoans     = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) total FROM loans"))['total'];
$pendingLoans   = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) total FROM loans WHERE Status='Pending'"))['total'];
$approvedLoans  = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) total FROM loans WHERE Status='Approved'"))['total'];
$rejectedLoans  = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) total FROM loans WHERE Status='Rejected'"))['total'];

// fetch loans + documents
$sql = "SELECT l.*, u.Username, d.nid_file, d.income_file, d.bank_file
        FROM loans l
        JOIN users u ON u.Id = l.UserId
        LEFT JOIN loan_documents d ON d.loan_id = l.LoanId
        ORDER BY l.CreatedAt DESC";

$result = mysqli_query($con,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Loan Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

<!-- Sidebar -->
<aside class="w-64 bg-white shadow p-5">
  <h2 class="text-xl font-bold text-blue-600 mb-4">Admin Panel</h2>
  <a href="admin_dashboard.php" class="block bg-blue-600 text-white px-4 py-2 rounded mb-2">Loan Requests</a>
  <a href="/index.php" class="block text-blue-600 px-4 py-2">Home</a>
  <a href="php/logout.php" class="block text-red-600 px-4 py-2">Logout</a>
</aside>

<!-- Main -->
<main class="flex-1 p-8">

<!-- Header -->
<div class="bg-blue-600 text-white p-5 rounded-xl mb-6 text-center">
  <h1 class="text-2xl font-bold">📊 Admin Loan Dashboard</h1>
</div>

<!-- Analytics -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
  <div class="bg-white p-6 rounded shadow text-center">
    <p>Total Loans</p><h2 class="text-3xl font-bold text-blue-600"><?= $totalLoans ?></h2>
  </div>
  <div class="bg-white p-6 rounded shadow text-center">
    <p>Pending</p><h2 class="text-3xl font-bold text-yellow-500"><?= $pendingLoans ?></h2>
  </div>
  <div class="bg-white p-6 rounded shadow text-center">
    <p>Approved</p><h2 class="text-3xl font-bold text-green-600"><?= $approvedLoans ?></h2>
  </div>
  <div class="bg-white p-6 rounded shadow text-center">
    <p>Rejected</p><h2 class="text-3xl font-bold text-red-600"><?= $rejectedLoans ?></h2>
  </div>
</div>

<!-- Table -->
<div class="bg-white p-6 rounded shadow">
<table class="w-full">
<thead class="bg-purple-600 text-white">
<tr>
<th class="p-3">Loan ID</th>
<th>User</th>
<th>Amount</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>
<tbody>

<?php while($row=mysqli_fetch_assoc($result)): ?>
<tr class="border-b text-center">
<td><?= $row['LoanId'] ?></td>
<td><?= htmlspecialchars($row['Username']) ?></td>
<td>৳ <?= number_format($row['Amount'],2) ?></td>
<td>
<span class="px-3 py-1 rounded text-white
<?= $row['Status']=='Pending'?'bg-yellow-500':($row['Status']=='Approved'?'bg-green-500':'bg-red-500') ?>">
<?= $row['Status'] ?>
</span>
</td>

<td class="space-x-2">

<!-- VIEW DOCS -->
<button onclick="openModal(
'<?= $row['nid_file'] ?>',
'<?= $row['income_file'] ?>',
'<?= $row['bank_file'] ?>'
)"
class="bg-blue-500 text-white px-3 py-1 rounded">View Docs</button>

<?php if($row['Status']=='Pending'): ?>
<a href="update_loan_status.php?id=<?= $row['LoanId'] ?>&action=approve"
class="bg-green-500 text-white px-3 py-1 rounded">Approve</a>

<a href="update_loan_status.php?id=<?= $row['LoanId'] ?>&action=reject"
class="bg-red-500 text-white px-3 py-1 rounded">Reject</a>
<?php endif; ?>

<a href="delete_loan.php?id=<?= $row['LoanId'] ?>"
onclick="return confirm('Delete loan?')"
class="bg-gray-800 text-white px-3 py-1 rounded">Delete</a>

</td>
</tr>
<?php endwhile; ?>

</tbody>
</table>
</div>

</main>
</div>

<!-- MODAL -->
<div id="docModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
<div class="bg-white p-6 rounded w-96">
<h2 class="text-xl font-bold mb-4">📄 Loan Documents</h2>

<ul class="space-y-2">
<li><a id="nidLink" target="_blank" class="text-blue-600 underline">NID / Passport</a></li>
<li><a id="incomeLink" target="_blank" class="text-blue-600 underline">Income Proof</a></li>
<li><a id="bankLink" target="_blank" class="text-blue-600 underline">Bank Statement</a></li>
</ul>

<button onclick="closeModal()" class="mt-4 bg-red-500 text-white px-4 py-2 rounded w-full">Close</button>
</div>
</div>

<script>
function openModal(nid,income,bank){
 document.getElementById('nidLink').href = nid;
 document.getElementById('incomeLink').href = income;
 document.getElementById('bankLink').href = bank;
 document.getElementById('docModal').classList.remove('hidden');
}

function closeModal(){
 document.getElementById('docModal').classList.add('hidden');
}

</script>

</body>
</html>
