<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Connect to database
$conn = new mysqli("localhost", "root", "", "library_system");
if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

// Handle deletion
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM borrowed_books WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: borrow.php");
    exit();
}

// Handle update
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $department = $_POST['department'];

    $stmt = $conn->prepare("UPDATE borrowed_books SET name=?, phone=?, email=?, department=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $phone, $email, $department, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: borrow.php");
    exit();
}

// Fetch borrowed books with book info
$sql = "SELECT b.id as borrow_id, b.name, bk.title, b.phone, b.email, b.department, b.borrow_date
        FROM borrowed_books b
        JOIN books bk ON b.book_id = bk.id
        WHERE b.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Borrowed Books - Library System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
.table-wrapper { padding: 50px; }
.card { margin-bottom: 20px; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">📚 Karongi Library System</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="books.php">Books</a></li>
        <li class="nav-item"><a class="nav-link active" href="borrowed.php">Borrowed Books</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container table-wrapper">
    <h2 class="mb-4">My Borrowed Books</h2>
    <table class="table table-bordered table-striped bg-white shadow-sm">
        <thead>
            <tr>
                <th>Student Name</th>
                <th>Book Title</th>
                <th>Borrow Date</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Department</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <form method="POST">
                        <td><input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($row['name']); ?>"></td>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo $row['borrow_date']; ?></td>
                        <td><input type="tel" class="form-control" name="phone" value="<?php echo htmlspecialchars($row['phone']); ?>"></td>
                        <td><input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($row['email']); ?>"></td>
                        <td><input type="text" class="form-control" name="department" value="<?php echo htmlspecialchars($row['department']); ?>"></td>
                        <td>
                            <input type="hidden" name="id" value="<?php echo $row['borrow_id']; ?>">
                            <button type="submit" name="update" class="btn btn-sm btn-primary mb-1">Update</button>
                            <a href="borrow.php?delete=<?php echo $row['borrow_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
                        </td>
                    </form>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center">No borrowed books found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
