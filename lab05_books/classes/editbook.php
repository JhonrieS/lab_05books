<?php
require_once "../books/book.php";
$bookObj = new Book();

if (!isset($_GET["id"])) {
    die("Book ID missing.");
}

$id = $_GET["id"];
$book = $bookObj->getBookById($id);

if (!$book) {
    die("Book not found.");
}

$errors = ["title"=>"", "author"=>"", "year"=>""];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title  = trim(htmlspecialchars($_POST["title"]));
    $author = trim(htmlspecialchars($_POST["author"]));
    $year   = trim(htmlspecialchars($_POST["year"]));

    if (empty($title)) $errors["title"] = "Book title is required";
    if (empty($author)) $errors["author"] = "Author is required";
    if (empty($year)) $errors["year"] = "Year is required";
    elseif (!is_numeric($year) || $year < 0) $errors["year"] = "Year must be a valid number";

    if (empty(array_filter($errors))) {
        $bookObj->id = $id;
        $bookObj->title = $title;
        $bookObj->author = $author;
        $bookObj->year = $year;

        if ($bookObj->updateBook()) {
            header("Location: viewbook.php");
            exit;
        } else {
            echo "Error updating book.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Book</title>
</head>
<body>
    <h1>Edit Book</h1>
    <form method="post">
        <label>Title</label>
        <input type="text" name="title" value="<?= $book["title"] ?>">
        <p style="color:red"><?= $errors["title"] ?></p>

        <label>Author</label>
        <input type="text" name="author" value="<?= $book["author"] ?>">
        <p style="color:red"><?= $errors["author"] ?></p>

        <label>Year</label>
        <input type="text" name="year" value="<?= $book["year"] ?>">
        <p style="color:red"><?= $errors["year"] ?></p>

        <br><br>
        <input type="submit" value="Update Book">
    </form>
</body>
</html>
