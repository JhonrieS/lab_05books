<?php
require_once "../books/book.php";
$bookObj = new Book();

// Handle search
$books = [];
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $books = $bookObj->searchBooks($_GET['search']);
} else {
    $books = $bookObj->viewBooks();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Books</title>
</head>
<body>
    <h1>Book List</h1>
    <button><a href="addbook.php">Add Book</a></button>

    <!-- 🔍 Search Form -->
    <form method="get" action="">
        <input type="text" name="search" placeholder="Search by title, author, or year" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
        <button type="submit">Search</button>
    </form>

    <table border="1">
        <tr>
            <th>No.</th>
            <th>Title</th>
            <th>Author</th>
            <th>Year</th>
            <th>Action</th>
        </tr>
        <?php
        $no = 1;
        foreach ($books as $book) {
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($book["title"]) ?></td>
            <td><?= htmlspecialchars($book["author"]) ?></td>
            <td><?= htmlspecialchars($book["year"]) ?></td>
            <td>
                <a href="editbook.php?id=<?= $book['id'] ?>">Edit</a> | 
                <a href="deletebook.php?id=<?= $book['id'] ?>" onclick="return confirm('Are you sure you want to delete this book?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
