<?php
include 'adminheader.php';
include 'db_connection.php';

$sql = "SELECT books.*, book_images.image_path 
        FROM books 
        LEFT JOIN book_images ON books.book_id = book_images.book_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin | Manage Books</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #515C6D;
      color: white;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .admin-container {
      margin-left: 250px; 
      padding: 40px 20px;
    }

    .table-responsive {
      max-height: 100%;
      overflow-y: auto;
    }

    .table td{
      vertical-align: middle;
      text-align: center;
      background-color: #515C6D;
      color: white;
    }
    .table th{
      vertical-align: middle;
      text-align: center;
    }

   
   
    

    .btn-outline-danger {
      color: #dc3545;
      border-color: #dc3545;
    }

    .btn-outline-danger:hover {
      background-color: #dc3545;
      color: white;
    }

    .card-title {
      padding: 10px 15px;
      color: #fff;
      border-radius: 10px 10px 0 0;
      font-weight: bold;
      font-size: 1.1rem;
      margin-bottom: 0;
      background-color: white;
    }
    .tablecolor{
      background-color:  #000 ;
    }


  </style>
</head>
<body>

<div class="admin-container">
  

  <div class="table-responsive  p-4 rounded shadow">
    <table class="table table-bordered align-middle">
      <thead >
        <tr class="table-dark">
          <th>Image</th>
          <th>Book Name</th>
          <th>Price</th>
          <th>Category</th>
          <th>Format</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr >
          <td>
            <img src="../images/<?php echo $row['image_path']?>" 
                 width="60" height="80" style="object-fit: cover; border-radius: 6px;" alt="Book Image">
          </td>
          <td class="text-capitalize"><?php echo htmlspecialchars($row['name']); ?></td>
          <td><span class="">₹<?php echo $row['price']; ?></span></td>
          <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['category']); ?></span></td>
          <td><span class="badge bg-info text-dark"><?php echo htmlspecialchars($row['format']); ?></span></td>
          <td>
            <a href="delete_book.php?book_id=<?php echo $row['book_id']; ?>" 
               class="btn btn-md btn-danger"
               onclick="return confirm('Are you sure you want to delete this book?')">
              Delete
            </a>
          </td>
        </tr>
        <?php endwhile; ?>
        <?php if ($result->num_rows === 0): ?>
        <tr>
          <td colspan="6">No books found.</td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>

<?php $conn->close(); ?>
