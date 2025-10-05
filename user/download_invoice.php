<?php
session_start();
require('db_connection.php');
require('tcpdf/tcpdf.php'); // Ensure TCPDF is installed

if (!isset($_SESSION['user_id']) || !isset($_GET['order_id'])) {
    die("Unauthorized access.");
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['order_id'];

// Fetch user details
$query = "SELECT username, mobile, address FROM users WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Fetch order details
$order_query = "SELECT total_amount, status, payment_id FROM orders WHERE order_id = ? AND user_id = ?";
$order_stmt = mysqli_prepare($conn, $order_query);
mysqli_stmt_bind_param($order_stmt, "si", $order_id, $user_id);
mysqli_stmt_execute($order_stmt);
$order_result = mysqli_stmt_get_result($order_stmt);
$order = mysqli_fetch_assoc($order_result);

if (!$user || !$order) {
    die("Order details not found.");
}

// Create a new PDF document
$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('BookHives.com');
$pdf->SetTitle('Invoice - Order #' . $order_id);
$pdf->SetMargins(15, 15, 15); // Increased margins for better spacing
$pdf->AddPage();

// Set font that supports ₹ symbol
$pdf->SetFont('dejavusans', '', 10);

// BookHives.com Header
$html = '
<table width="100%" border="0" cellpadding="8">
    <tr>
        <td align="left">
            <h1 style="color: #3498db; margin-bottom: 5px;">BookHives.com</h1>
            <p style="font-size:12px; margin: 2px 0;">123, Book Street, Knowledge City, India</p>
            <p style="font-size:12px; margin: 2px 0;">Email: support@bookhives.com | Phone: +91 9876543210</p>
        </td>
        <td align="right">
            <img src="https://via.placeholder.com/120x60?text=BookHives" width="120">
        </td>
    </tr>
</table>
<hr style="border-top: 2px solid #3498db; margin: 10px 0;">';

// Invoice Details
$html .= '
<h3 style="text-align:center; background-color:#f8f9fa; padding:8px; border-radius:5px; margin-top:10px;">Invoice</h3>
<table width="100%" border="0" cellpadding="6">
    <tr>
        <td><strong>Order ID:</strong> #' . $order_id . '</td>
        <td align="right"><strong>Date:</strong> ' . date("d/m/Y") . '</td>
    </tr>
</table>
<hr style="margin: 10px 0;">';

// Customer Information
$html .= '
<h4 style="background-color:#f8f9fa; padding:6px; border-radius:5px; margin-top:10px;">Customer Details</h4>
<table width="100%" border="0" cellpadding="6">
    <tr>
        <td><strong>Name:</strong> ' . htmlspecialchars($user['username']) . '</td>
        <td><strong>Mobile:</strong> ' . htmlspecialchars($user['mobile']) . '</td>
    </tr>
    <tr>
        <td colspan="2"><strong>Address:</strong> ' . htmlspecialchars($user['address']) . '</td>
    </tr>
</table>
<hr style="margin: 10px 0;">';

// Order Summary
$html .= '
<h4 style="background-color:#f8f9fa; padding:6px; border-radius:5px; margin-top:10px;">Order Summary</h4>
<table width="100%" border="1" cellpadding="8" style="border-collapse: collapse;">
    <tr style="background-color:#ecf0f1;">
        <th align="center"><strong>Item</strong></th>
        <th align="center"><strong>Price (₹)</strong></th>
    </tr>
    <tr>
        <td align="center">Books Purchased</td>
        <td align="right"><strong>₹ ' . number_format($order['total_amount'], 2) . '</strong></td>
    </tr>
</table>
<hr style="margin: 10px 0;">';

// Payment Details
$html .= '
<h4 style="background-color:#f8f9fa; padding:6px; border-radius:5px; margin-top:10px;">Payment Information</h4>
<table width="100%" border="0" cellpadding="6">
    <tr>
        <td><strong>Payment Status:</strong> <span style="color:#27ae60;">' . ucfirst($order['status']) . '</span></td>
        <td align="right"><strong>Total Paid:</strong> ₹ ' . number_format($order['total_amount'], 2) . '</td>
    </tr>';

if ($order['status'] === 'completed') {
    $html .= '
    <tr>
        <td colspan="2"><strong>Payment ID:</strong> ' . $order['payment_id'] . '</td>
    </tr>';
}

$html .= '</table>
<hr style="margin: 10px 0;">
<p style="text-align:center; font-size:14px; color:#27ae60;">
    <strong>Thank you for shopping with BookHives.com!</strong>
</p>';

// Add content to PDF
$pdf->writeHTML($html, true, false, true, false, '');

// Output as a downloadable file
$pdf->Output('Invoice_' . $order_id . '.pdf', 'D');

exit;
?>
    