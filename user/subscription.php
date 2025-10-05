<?php
session_start();
include('db_connection.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$userId = $_SESSION['user_id'];
$query = "SELECT username, mobile FROM users WHERE user_id='$userId'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

$username = $user['username'];
$usermobile = $user['mobile'];

$razorpay_key_id = "rzp_test_lDVYcco2RkED4j"; // Replace with live key
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Buy Subscription - BookHives</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(to right, #fdfbfb, #ebedee);
            font-family: 'Poppins', sans-serif;
            padding: 40px 15px;
        }

        .plan-card {
            border-radius: 20px;
            padding: 30px;
            background: #fff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            border: 3px solid transparent;
        }

        .plan-card:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .plan-card.active {
            border-color: #28a745;
            box-shadow: 0 12px 40px rgba(40, 167, 69, 0.2);
        }

        .btn-subscribe {
            background: linear-gradient(to right, #ff416c, #ff4b2b);
            color: white;
            border: none;
            border-radius: 8px;
        }

        .btn-subscribe:hover {
            box-shadow: 0 8px 16px rgba(255, 65, 108, 0.3);
        }

        .payment-methods {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        }

        .fa-check-circle {
            color: #28a745;
        }

        .modal-content {
            border-radius: 15px;
        }

        h2 {
            font-weight: 700;
            color: #333;
        }

        .btn-danger {
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-5">✨ Choose Your Subscription Plan</h2>
    <div class="row justify-content-center g-4" id="plans">
        <div class="col-md-4">
            <div class="plan-card text-center" onclick="selectPlan(49, 15, this)">
                <h4 class="fw-bold">🌱 Basic Plan</h4>
                <p class="mb-1">₹49 / 15 Days</p>
                <p><i class="fa fa-check-circle me-2"></i>Access limited features</p>
                <button class="btn btn-subscribe mt-3">Select Plan</button>
            </div>
        </div>
        <div class="col-md-4">
            <div class="plan-card text-center" onclick="selectPlan(99, 35, this)">
                <h4 class="fw-bold">📘 Monthly Plan</h4>
                <p class="mb-1">₹99 / 35 Days</p>
                <p><i class="fa fa-check-circle me-2"></i>Ideal for regular readers</p>
                <button class="btn btn-subscribe mt-3">Select Plan</button>
            </div>
        </div>
        <div class="col-md-4">
            <div class="plan-card text-center" onclick="selectPlan(199, 75, this)">
                <h4 class="fw-bold">🔥 Premium Plan</h4>
                <p class="mb-1">₹199 / 75 Days</p>
                <p><i class="fa fa-check-circle me-2"></i>Extra Days For regular readers </p>
                <button class="btn btn-subscribe mt-3">Select Plan</button>
            </div>
        </div>
    </div>

    <div class="payment-methods mt-5">
        <h5 class="mb-3"><i class="fas fa-credit-card me-2"></i>Choose Payment Method</h5>
        <form id="paymentForm">
            <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="payment" id="upi" value="upi" checked>
                <label class="form-check-label" for="upi"><i class="fas fa-mobile-alt me-2 text-primary"></i>UPI</label>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="radio" name="payment" id="card" value="card">
                <label class="form-check-label" for="card"><i class="fas fa-credit-card me-2 text-warning"></i>Credit/Debit Card</label>
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="termsCheck" required>
                <label class="form-check-label" for="termsCheck">
                    I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Terms & Conditions</a>
                </label>
            </div>

            <input type="hidden" id="amountInput" name="amount">
            <input type="hidden" id="daysInput" name="days">

            <button type="submit" class="btn btn-subscribe w-100 mb-3">💳 Proceed to Pay</button>
            <a href="index.php" class="btn btn-danger w-100">⬅️ Back</a>
        </form>
    </div>
</div>

<!-- Terms & Conditions Modal -->
<div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="termsModalLabel">Terms & Conditions</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p><strong>1. Subscription Usage:</strong> Access to selected features for the chosen duration.</p>
        <p><strong>2. Refund Policy:</strong> Payments are non-refundable unless otherwise noted.</p>
        <p><strong>3. Auto-Renewal:</strong> No automatic renewals; users must renew manually.</p>
        <p><strong>4. Account Security:</strong> Sharing accounts may lead to suspension.</p>
        <p><strong>5. Changes:</strong> BookHives may update plan details or pricing at any time.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-subscribe" data-bs-dismiss="modal">I Agree</button>
      </div>
    </div>
  </div>
</div>

<script>
    let selectedCard = null;

    function selectPlan(amount, days, element) {
        document.getElementById('amountInput').value = amount;
        document.getElementById('daysInput').value = days;

        if (selectedCard) {
            selectedCard.classList.remove('active');
        }
        selectedCard = element;
        selectedCard.classList.add('active');
    }

    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        e.preventDefault();

        if (!document.getElementById('amountInput').value) {
            alert("Please select a subscription plan before proceeding.");
            return;
        }

        const amount = document.getElementById('amountInput').value * 100; // in paise
        const username = <?= json_encode($username) ?>;
        const mobile = <?= json_encode($usermobile) ?>;
        const days = document.getElementById('daysInput').value;

        var options = {
            "key": "<?= $razorpay_key_id ?>",
            "amount": amount,
            "currency": "INR",
            "name": "BookHives Subscription",
            "description": "Subscription Payment",
            "handler": function (response){
                const paymentId = response.razorpay_payment_id;

                fetch('subscription_success.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `payment_id=${paymentId}&amount=${amount/100}&days=${days}`
                })
                .then(res => res.text())
                .then(data => {
                    if (data.trim() === "success") {
                        alert("Payment successfully Done.");

                        window.location.href = 'book_explorer.php';
                    } else {
                        alert("Error: " + data);
                    }
                });
            },
            "prefill": {
                "name": username,
                "contact": mobile
            },
            "theme": {
                "color": "#ff4b2b"
            }
        };

        var rzp = new Razorpay(options);
        rzp.open();
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</body>
</html>
