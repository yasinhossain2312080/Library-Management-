
<?php
session_start();

require_once "../config/database.php";

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Get all books
$sql = "SELECT * FROM books";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="book-container">

    <h2>Book Management</h2>

    <table class="book-table">

        <tr>
            <th>Book ID</th>
            <th>Title</th>
            <th>ISBN</th>
            <th>Category</th>
            <th>Publication Year</th>
            <th>Edition</th>
            <th>Availability Status</th>
            <th>Action</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {

            while ($book = $result->fetch_assoc()) {
        ?>

        <tr>
            <td><?php echo $book['BookID']; ?></td>
            <td><?php echo $book['Title']; ?></td>
            <td><?php echo $book['ISBN']; ?></td>
            <td><?php echo $book['Category']; ?></td>
            <td><?php echo $book['PublicationYear']; ?></td>
            <td><?php echo $book['Edition']; ?></td>
            <td><?php echo $book['AvailabilityStatus']; ?></td>

            <td>
                <a href="edit.php?id=<?php echo $book['BookID']; ?>" class="edit-btn">
                    Edit
                </a>

                <a href="delete.php?id=<?php echo $book['BookID']; ?>"
                   class="delete-btn"
                   onclick="return confirm('Are you sure you want to delete this book?')">
                    Delete
                </a>
            </td>
        </tr>

        <?php
            }

        } else {
            echo "<tr><td colspan='8'>No books found</td></tr>";
        }
        ?>

    </table>

    <br>

    <a href="add.php" class="add-btn">Add New Book</a>

    <a href="../auth/logout.php" class="back-btn">Logout</a>

</div>

</body>
</html>