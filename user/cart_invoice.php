<?php
require('db_connection.php');
require_once __DIR__ . '/tcpdf/tcpdf.php'; // Ensure TCPDF is installed
session_start();

// Validate session data
if (!isset($_SESSION['invoice_details']) || empty($_SESSION['invoice_details'])) {
    die("Error: No invoice data available.");
}

$invoice_data = $_SESSION['invoice_details'];

$order_id = htmlspecialchars($invoice_data['order_id']);
$user_id = htmlspecialchars($invoice_data['user_id']);
$address = htmlspecialchars($invoice_data['address']);
$mobile = htmlspecialchars($invoice_data['mobile']);
$total_price = htmlspecialchars($invoice_data['total_price']);
$order_status = htmlspecialchars($invoice_data['order_status']);
$payment_id = htmlspecialchars($invoice_data['payment_id']);
$books = $invoice_data['books'];

// Create PDF
$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('BookHives.com');
$pdf->SetTitle('Invoice - Order #' . $order_id);
$pdf->SetMargins(15, 15, 15);
$pdf->AddPage();
$pdf->SetFont('dejavusans', '', 10);

// Invoice Header
$html = '
<table width="100%" border="0" cellpadding="8">
    <tr>
        <td>
            <h1 style="color:#3498db;">BookHives.com</h1>
            <p>123, Book Street, Knowledge City, India</p>
            <p>Email: support@bookhives.com | Phone: +91 9876543210</p>
        </td>
        <td align="right">
            <img src="https://via.placeholder.com/120x60?text=BookHives" width="120">
        </td>
    </tr>
</table>
<hr>';

// Order Details
$html .= '
<h3 style="text-align:center;">Invoice</h3>
<table width="100%" border="0" cellpadding="6">
    <tr>
        <td><strong>Order ID:</strong> #' . $order_id . '</td>
        <td align="right"><strong>Date:</strong> ' . date("d/m/Y") . '</td>
    </tr>
</table>
<hr>';

// Customer Information
$html .= '
<h4>Customer Details</h4>
<p><strong>Mobile:</strong> ' . $mobile . '</p>
<p><strong>Address:</strong> ' . $address . '</p>
<hr>';

// Order Summary
$html .= '<h4>Order Summary</h4>
<table width="100%" border="1" cellpadding="8">
    <tr style="background:#ecf0f1;">
        <th>Book Title</th>
        <th>Quantity</th>
        <th>Price (₹)</th>
        <th>Total (₹)</th>
    </tr>';

foreach ($books as $book) {
    $html .= '<tr>
        <td>' . htmlspecialchars($book['title']) . '</td>
        <td align="center">' . $book['quantity'] . '</td>
        <td align="right">₹ ' . number_format($book['price'], 2) . '</td>
        <td align="right">₹ ' . number_format($book['total'], 2) . '</td>
    </tr>';
}

$html .= '<tr style="background:#ecf0f1;">
        <td colspan="3" align="right"><strong>Grand Total:</strong></td>
        <td align="right"><strong>₹ ' . number_format($total_price, 2) . '</strong></td>
    </tr>
</table>
<hr>';

// Payment Details
$html .= '<h4>Payment Information</h4>
<p><strong>Payment Status:</strong> ' . ucfirst($order_status) . '</p>';

if ($order_status === 'completed') {
    $html .= '<p><strong>Payment ID:</strong> ' . $payment_id . '</p>';
}

$html .= '<hr><p style="text-align:center;">Thank you for shopping with BookHives.com!</p>';

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('Invoice_' . $order_id . '.pdf', 'D');
exit;
