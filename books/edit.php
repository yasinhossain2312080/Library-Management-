
<?php
session_start();

require_once "../config/database.php";

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Get Book ID
$id = $_GET['id'];

// Find book information
$sql = "SELECT * FROM books WHERE BookID = $id";
$result = $conn->query($sql);
$book = $result->fetch_assoc();

// Get publisher list
$publisher_sql = "SELECT * FROM publishers";
$publisher_result = $conn->query($publisher_sql);

// Update book information
if (isset($_POST['update'])) {

    $title = $_POST['title'];
    $isbn = $_POST['isbn'];
    $year = $_POST['year'];
    $category = $_POST['category'];
    $edition = $_POST['edition'];
    $status = $_POST['status'];
    $publisher = $_POST['publisher'];

    $sql = "UPDATE books SET
            Title = '$title',
            ISBN = '$isbn',
            PublicationYear = '$year',
            Category = '$category',
            Edition = '$edition',
            AvailabilityStatus = '$status',
            PublisherID = '$publisher'
            WHERE BookID = $id";

    if ($conn->query($sql) === TRUE) {

        header("Location: index.php");
        exit();

    } else {
        echo "Book update failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

    <h2>Edit Book</h2>

    <form method="POST">

        <label>Book Title</label>
        <input type="text" name="title"
        value="<?php echo htmlspecialchars($book['Title']); ?>" required>

        <label>ISBN</label>
        <input type="text" name="isbn"
        value="<?php echo htmlspecialchars($book['ISBN']); ?>" required>

        <label>Publication Year</label>
        <input type="number" name="year"
        value="<?php echo $book['PublicationYear']; ?>" required>

        <label>Category</label>
        <input type="text" name="category"
        value="<?php echo htmlspecialchars($book['Category']); ?>" required>

        <label>Edition</label>
        <input type="text" name="edition"
        value="<?php echo htmlspecialchars($book['Edition']); ?>" required>

        <label>Availability Status</label>

        <select name="status">
            <option value="Available"
            <?php if ($book['AvailabilityStatus'] == 'Available') echo 'selected'; ?>>
                Available
            </option>

            <option value="Unavailable"
            <?php if ($book['AvailabilityStatus'] == 'Unavailable') echo 'selected'; ?>>
                Unavailable
            </option>
        </select>

        <label>Publisher</label>

        <select name="publisher">

            <?php while ($row = $publisher_result->fetch_assoc()) { ?>

                <option value="<?php echo $row['PublisherID']; ?>"
                <?php if ($book['PublisherID'] == $row['PublisherID']) echo 'selected'; ?>>

                    <?php echo htmlspecialchars($row['PublisherName']); ?>

                </option>

            <?php } ?>

        </select>

        <button type="submit" name="update">Update Book</button>

    </form>

    <p>
        <a href="index.php">Back to Book List</a>
    </p>

</div>

</body>
</html>
