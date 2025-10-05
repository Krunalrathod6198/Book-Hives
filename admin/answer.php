<?php include "adminheader.php"; 
include "db_connection.php";

$result = $conn->query("SELECT * FROM messages");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Email Responses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table-responsive {
            max-height: 400px;
            overflow-y: auto;
        }
        .table td, .table th {
            vertical-align: middle;
            text-align: center;
        }
        .hov:hover {
            background-color: #000;
            color: #fff;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-top: 100px;
            margin-left: 150px;
        }
        .card-title {
            padding: 10px 15px;
            color: #fff;
            border-radius: 10px 10px 0 0;
            font-weight: bold;
            font-size: 1.1rem;
            margin-bottom: 0;
        }
        .bg-purchase, .bg-seller, .bg-user, .bg-order, .bg-donate {
            background: #7F9497;
        }
        .backgroud {
            background-color: #515C6D;
        }
        
    </style>
</head>
<body class="p-4 backgroud text-white">
    <div class="container">
        <div class="card mb-4">
            <div class="card-title bg-purchase">Messages</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped text-dark bg-white">
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Timestamp</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr id="row-<?php echo $row['id']; ?>" class="hov">
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['message']); ?></td>
                                <td><?php echo $row['timestamp']; ?></td>
                                <td>
                                    <?php if (!$row['replied']): ?>
                                        <button class="btn btn-sm btn-primary reply-btn" 
                                            data-id="<?php echo $row['id']; ?>" 
                                            data-email="<?php echo $row['email']; ?>">
                                            Reply
                                        </button>
                                    <?php else: ?>
                                        <span class="text-success">Replied</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Reply Modal -->
    <div class="modal fade" id="replyModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" action="reply.php" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reply to Email</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="msgId">
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" id="msgEmail" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label>Reply</label>
                        <textarea name="reply" class="form col" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Send Reply</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.reply-btn').forEach(button => {
            button.addEventListener('click', () => {
                const modal = new bootstrap.Modal(document.getElementById('replyModal'));
                document.getElementById('msgId').value = button.dataset.id;
                document.getElementById('msgEmail').value = button.dataset.email;
                modal.show();
            });
        });
    </script>
</body>
</html>