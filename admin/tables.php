<?php include "adminheader.php"; ?>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "book_hives";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}
?>

<style>
.table-responsive {
  max-height: 400px;
  overflow-y: auto;
}
.table td, .table th {
  vertical-align: middle;
  text-align: center;
  
}
.hov:hover
{
  background-color: #000;
  
}

.card {
  border-radius: 15px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}
.card-title {
  padding: 10px 15px;
  color: #fff;
  border-radius: 10px 10px 0 0;
  font-weight: bold;
  font-size: 1.1rem;
  margin-bottom: 0;
}
.bg-purchase { background: #7F9497; }
.bg-seller { background: #7F9497; }
.bg-user { background: #7F9497; }
.bg-order { background: #7F9497; }
.bg-donate { background: #7F9497; }

.backgroud{
  background-color: #515C6D;
}


</style>

<div class="clearfix"></div>
<div class="content-wrapper">
  <div class="container-fluid">

    <div class="row mt-3">

      <!-- Purchase Table -->
      <div class="col-12">
        <div class="card">
          <div class="card-title bg-purchase">
            <i class="fa fa-shopping-cart"></i> Purchase Table
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped  table-hover table-bordered backgroud">
                <thead class="table-dark ">
                  <tr class="hov">
                    <th>Purchase ID</th>
                    <th>User ID</th>
                    <th>Book ID</th>
                    <th>Quantity</th>
                    <th>Address</th>
                    <th>Total</th>
                    <th>Purchase Date</th>
                    <th>Order Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $stmt = $conn->prepare("SELECT * FROM purchases");
                  $stmt->execute();
                  foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                    echo "<tr>
                      <td>{$row['purchase_id']}</td>
                      <td>{$row['user_id']}</td>
                      <td>{$row['book_id']}</td>
                      <td>{$row['quantity']}</td>
                      <td>{$row['addres']}</td>
                      <td>₹" . number_format($row['total'], 2) . "</td>
                      <td>{$row['purchase_date']}</td>
                      <td>{$row['order_status']}</td>
                    </tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Seller Table -->
      <div class="col-12 mt-3">
        <div class="card">
          <div class="card-title bg-seller">
            <i class="fa fa-user-secret"></i> Seller Table
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped table-hover table-bordered backgroud">
                <thead class="table-dark">
                  <tr class="hov">
                  <th>Image</th>
                    <th>Seller ID</th>
                    <th>Name</th>
                    <th>Password</th>
                    <th>Mobile</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Created At</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $stmt = $conn->prepare("SELECT * FROM sellers");
                  $stmt->execute();
                  foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $seller) {
                    echo "<tr>
                                          <td><img src='../images/" . htmlspecialchars($seller['image']) . "' class='img-thumbnail rounded-circle' width='50' height='50'></td>

                      <td>{$seller['seller_id']}</td>
                      <td>" . htmlspecialchars($seller['sellername']) . "</td>
                      <td>******</td>
                      <td>" . htmlspecialchars($seller['mobile']) . "</td>
                      <td>" . htmlspecialchars($seller['email']) . "</td>
                      <td>" . htmlspecialchars($seller['address']) . "</td>
                      <td>{$seller['created_at']}</td>
                    </tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- User Table -->
      <div class="col-12 mt-3">
        <div class="card">
          <div class="card-title bg-user">
            <i class="fa fa-users"></i> User Table
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped table-hover table-bordered backgroud">
                <thead class="table-dark">
                  <tr class="hov">
                  <th>Image</th>
                    <th>User ID</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Mobile</th>
                    <th>Address</th>
                    <th>Email</th>
                    <th>Created At</th>

                  </tr>
                </thead>
                <tbody>
                  <?php
                  $stmt = $conn->prepare("SELECT user_id, username, mobile, address, email, image,created_at FROM users");
                  $stmt->execute();
                  foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $user) {
                    echo "<tr>
                                          <td><img src='../images/" . htmlspecialchars($user['image']) . "' class='img-thumbnail rounded-circle' width='50' height='50'></td>

                      <td>{$user['user_id']}</td>
                      <td>" . htmlspecialchars($user['username']) . "</td>
                      <td>******</td>
                      <td>" . htmlspecialchars($user['mobile']) . "</td>
                      <td>" . htmlspecialchars($user['address']) . "</td>
                      <td>" . htmlspecialchars($user['email']) . "</td>
                                            <td>{$user['created_at']}</td>

                    </tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" integrity="sha512-dPXYcDub/aeb08c63jRq/k6GaKccl256JQy/AnOq7CAnEZ9FzSL9wSbcZkMp4R26vBsMLFYH4kQ67/bbV8XaCQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

      <!-- Order Table -->
      <div class="col-12 mt-3">
        <div class="card">
          <div class="card-title bg-order">
          <i class="bi bi-bag-fill me-4 hover-icon"></i>
          Order Table
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped table-hover table-bordered backgroud">
                <thead class="table-dark">
                  <tr class="hov">
                    <th>ID</th>
                    <th>User ID</th>
                    <th>Total Amount</th>
                    <th>Order ID</th>
                    <th>Payment ID</th>
                    <th>Created At</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $stmt = $conn->prepare("SELECT * FROM orders");
                  $stmt->execute();
                  foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $order) {
                    echo "<tr>
                      <td>{$order['id']}</td>
                      <td>{$order['user_id']}</td>
                      <td>₹" . number_format($order['total_amount'], 2) . "</td>
                      <td>{$order['order_id']}</td>
                      <td>{$order['payment_id']}</td>
                      <td>{$order['created_at']}</td>
                    </tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Donate Books Table -->
      <div class="col-12 mt-3">
        <div class="card">
          <div class="card-title bg-donate">
          <img src="../images/book (1).png" class="me-4" height="23px" width="25px" alt="">
          Donate Books Table
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped table-hover table-bordered backgroud">
                <thead class="table-dark">
                  <tr class="hov">
                    <th>ID</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Phone No</th>
                    <th>Medium</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $stmt = $conn->prepare("SELECT * FROM donate_books");
                  $stmt->execute();
                  foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $donor) 
                  {
                    
                    echo "<tr>
                      <td>{$donor['id']}</td>
                      <td>" . htmlspecialchars($donor['name']) . "</td>
                      <td>" . htmlspecialchars($donor['address']) . "</td>
                      <td>" . htmlspecialchars($donor['mobile']) . "</td>
                      <td>" . htmlspecialchars($donor['medium']) . "</td>
                    </tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- Back To Top Button -->
    <a href="javascript:void(0);" class="back-to-top"><i class="fa fa-angle-double-up"></i></a>

<?php include "adfooter.php"; ?>
