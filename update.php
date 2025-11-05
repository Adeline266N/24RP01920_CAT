<?php
include 'db.php';

// Check if ID is provided
if(!isset($_GET['id'])){
    header("Location: borrow_form.php"); // redirect to borrow form if no ID
    exit();
}

$id = $_GET['id'];

// Fetch existing borrowed record
$result = $conn->query("SELECT * FROM borrowed_books WHERE id='$id'");
if($result->num_rows == 0){
    echo "Borrowed record not found!";
    exit();
}
$borrow = $result->fetch_assoc();

// Update logic
if(isset($_POST['update'])){
    $student_name = $_POST['student_name'];
    $book_title = $_POST['book_title'];
    $student_id = $_POST['student_id'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $status = $_POST['status'];

    // Update the borrowed_books table
    $update = $conn->query("UPDATE borrowed_books SET 
        student_name='$student_name', 
        book_title='$book_title', 
        student_id='$student_id', 
        phone='$phone', 
        email='$email', 
        status='$status' 
        WHERE id='$id'");

    if($update){
        echo "<script>alert('Record updated successfully!'); window.location='borrow_form.php';</script>";
        exit();
    } else {
        $error = "Update failed!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Borrowed Record</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #1f4037, #99f2c8);
    height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
}
.update-card {
    width: 100%;
    max-width: 500px;
    background: #ffffffcc;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.3);
}
.update-card .card-header {
    background: linear-gradient(to right, #0d6efd, #00c6ff);
    color: white;
    font-weight: bold;
    text-align: center;
    border-radius: 10px 10px 0 0;
    font-size: 1.5rem;
}
.update-card input, .update-card select {
    border-radius: 10px;
    padding: 12px;
    margin-bottom: 15px;
}
.update-card button {
    border-radius: 50px;
    font-weight: bold;
}
.alert { text-align:center; color:red; font-weight:bold; }
</style>
</head>
<body>

<div class="update-card card shadow-lg">
    <div class="card-header">Update Borrowed Record</div>
    <div class="card-body">
        <?php if(isset($error)) echo "<div class='alert'>$error</div>"; ?>
        <form method="POST">
            <input type="text" name="student_name" placeholder="Student Name" class="form-control" value="<?php echo $borrow['student_name']; ?>" required>
            <input type="text" name="book_title" placeholder="Book Title" class="form-control" value="<?php echo $borrow['book_title']; ?>" required>
            <input type="text" name="student_id" placeholder="Student ID" class="form-control" value="<?php echo $borrow['student_id']; ?>" required>
            <input type="text" name="phone" placeholder="Phone" class="form-control" value="<?php echo $borrow['phone']; ?>" required>
            <input type="email" name="email" placeholder="Email" class="form-control" value="<?php echo $borrow['email']; ?>" required>
            <select name="status" class="form-control" required>
                <option value="Borrowed" <?php if($borrow['status']=='Borrowed') echo 'selected'; ?>>Borrowed</option>
                <option value="Returned" <?php if($borrow['status']=='Returned') echo 'selected'; ?>>Returned</option>
            </select>
            <button type="submit" name="update" class="btn btn-primary w-100">Update Record</button>
        </form>
    </div>
    <div class="card-footer text-center">
        <a href="borrow_form.php">Back to Borrow Form</a>
    </div>
</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
