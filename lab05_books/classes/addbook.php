<?php
require_once "../books/book.php";   
$bookObj = new Book();

$book = ["title"=>"", "author"=>"", "year"=>""];
$errors = ["title"=>"", "author"=>"", "year"=>""];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $book["title"]  = trim(htmlspecialchars($_POST["title"]));
    $book["author"] = trim(htmlspecialchars($_POST["author"]));
    $book["year"]   = trim(htmlspecialchars($_POST["year"]));

    if (empty($book["title"])) {
        $errors["title"] = "Book title is required";
    }

    if (empty($book["author"])) {
        $errors["author"] = "Author is required";
    }

    if (empty($book["year"])) {
        $errors["year"] = "Year is required";
    } elseif (!is_numeric($book["year"]) || $book["year"] < 0) {
        $errors["year"] = "Year must be a valid number";
    }

    if (empty(array_filter($errors))) {
        $bookObj->title  = $book["title"];
        $bookObj->author = $book["author"];
        $bookObj->year   = $book["year"];

        if ($bookObj->addBook()) {
            header("Location: viewbook.php");
            exit;  
        } else {
            echo "Error saving book.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book</title>
    <style>
        label{ display: block; }
        span{ color: red; }
        p.error{ color: red; margin: 0; }
    </style>
</head>
<body>
    <h1>Add Book</h1>
    <form action="" method="post">
        <label for="title">Title <span>*</span></label>
        <input type="text" name="title" id="title" value="<?= $book["title"] ?>">
        <p class="error"><?= $errors["title"] ?></p>

        <label for="author">Author <span>*</span></label>
        <input type="text" name="author" id="author" value="<?= $book["author"] ?>">
        <p class="error"><?= $errors["author"] ?></p>

        <label for="year">Year <span>*</span></label>
        <input type="text" name="year" id="year" value="<?= $book["year"] ?>">
        <p class="error"><?= $errors["year"] ?></p>

        <br><br>
        <input type="submit" value="Save Book">
    </form>
</body>
</html>
