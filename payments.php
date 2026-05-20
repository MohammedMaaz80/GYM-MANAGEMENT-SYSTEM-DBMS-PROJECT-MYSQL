<?php
include 'config/db.php';

if(isset($_GET['delete'])){
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    mysqli_query($conn,"DELETE FROM payments WHERE id='$id'");
    header('Location: payments.php');
}

if(isset($_POST['update'])){
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $member_name = mysqli_real_escape_string($conn, $_POST['member_name']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $payment_date = mysqli_real_escape_string($conn, $_POST['payment_date']);
    mysqli_query($conn,"UPDATE payments SET member_name='$member_name', amount='$amount', payment_date='$payment_date' WHERE id='$id'");
    header('Location: payments.php');
}

if(isset($_POST['save'])){
    $member_name = mysqli_real_escape_string($conn, $_POST['member_name']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $payment_date = mysqli_real_escape_string($conn, $_POST['payment_date']);
    mysqli_query($conn,"INSERT INTO payments(member_name,amount,payment_date) VALUES('$member_name','$amount','$payment_date')");
    header('Location: payments.php');
}

$edit_payment = null;
if(isset($_GET['edit'])){
    $id = mysqli_real_escape_string($conn, $_GET['edit']);
    $edit_payment = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM payments WHERE id='$id'"));
}

$page_title = "Payments";
$result = mysqli_query($conn,"SELECT * FROM payments ORDER BY payment_date DESC, id DESC");
$revenue_row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(amount),0) AS total FROM payments"));
$revenue = $revenue_row['total'];
$payment_count = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM payments"));
include 'includes/header.php';
?>

<section class="page-hero">
    <div>
        <p class="eyebrow">Payments Module</p>
        <h1>Revenue and transactions</h1>
        <p class="page-subtitle">Manage payment records, transaction status, invoice actions, and revenue analytics.</p>
    </div>
</section>

<section class="stats-grid">
    <div class="stat-card"><span class="stat-label">Total Revenue</span><span class="stat-value"><?php echo number_format($revenue); ?></span><span class="trend">INR collected</span></div>
    <div class="stat-card"><span class="stat-label">Transactions</span><span class="stat-value"><?php echo $payment_count; ?></span><span class="trend">All records</span></div>
    <div class="stat-card"><span class="stat-label">Success Rate</span><span class="stat-value">98%</span><span class="trend">Payment health</span></div>
    <div class="stat-card"><span class="stat-label">Due Alerts</span><span class="stat-value">4</span><span class="trend warn">Send reminder</span></div>
</section>

<form method="POST">
<?php if($edit_payment){ ?>
    <input type="hidden" name="id" value="<?php echo $edit_payment['id']; ?>">
    <input type="text" name="member_name" value="<?php echo $edit_payment['member_name']; ?>" placeholder="Member Name" required>
    <input type="number" name="amount" value="<?php echo $edit_payment['amount']; ?>" placeholder="Amount" min="0" step="0.01" required>
    <input type="date" name="payment_date" value="<?php echo $edit_payment['payment_date']; ?>" required>
    <button type="submit" name="update">Update Payment</button>
    <a class="btn secondary" href="payments.php">Cancel</a>
<?php }else{ ?>
    <input type="text" name="member_name" placeholder="Member Name" required>
    <input type="number" name="amount" placeholder="Amount" min="0" step="0.01" required>
    <input type="date" name="payment_date" required>
    <button type="submit" name="save">Save Payment</button>
<?php } ?>
</form>

<div class="table-wrap">
<table>
<tr>
<th>ID</th>
<th>Member Name</th>
<th>Amount</th>
<th>Payment Date</th>
<th>Status</th>
<th>Invoice</th>
<th>Actions</th>
</tr>
<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr data-search-row>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['member_name']; ?></td>
<td>INR <?php echo $row['amount']; ?></td>
<td><?php echo $row['payment_date']; ?></td>
<td><span class="badge success">Paid</span></td>
<td><a class="action-link" href="#" data-toast="Invoice download concept for DBMS demo">Download</a></td>
<td>
    <a class="action-link" href="payments.php?edit=<?php echo $row['id']; ?>">Edit</a>
    <a class="action-link danger" href="payments.php?delete=<?php echo $row['id']; ?>" data-confirm="Delete this payment?">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>

<?php include 'includes/footer.php'; ?>
