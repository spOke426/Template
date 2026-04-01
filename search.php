<?php
include 'conn.php';

$prompt      = "";
$promptColor = "blue";
$isbn = $title = $copyright = $edition = $price = $quantity = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action    = $_POST['action'] ?? '';
    $isbn      = trim($_POST['isbn'] ?? '');
    $title     = trim($_POST['title'] ?? '');
    $copyright = trim($_POST['copyright'] ?? '');
    $edition   = trim($_POST['edition'] ?? '');
    $price     = trim($_POST['price'] ?? '');
    $quantity  = trim($_POST['quantity'] ?? '');

    // SEARCH
    if ($action === 'search') {
        if (empty($isbn)) {
            $prompt = "NO ISBN TO SEARCH";
            $promptColor = "red";
        } else {
            $stmt = $conn->prepare("SELECT * FROM books WHERE isbn = ?");
            $stmt->bind_param("i", $isbn);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                $title = $row['title']; $copyright = $row['copyright'];
                $edition = $row['edition']; $price = $row['price'];
                $quantity = $row['quantity'];
                $prompt = "ITEM IS FOUND"; $promptColor = "blue";
            } else {
                $title = $copyright = $edition = $price = $quantity = "";
                $prompt = "ITEM NOT FOUND"; $promptColor = "red";
            }
        }
    }
}
?>

<form method="POST">

        <!-- ISBN -->
          <label>ISBN #</label>
          <input type="number" name="isbn" value="<?= htmlspecialchars($isbn) ?>"
            placeholder="Enter ISBN">

        <!-- Title -->
          <label>Title</label>
          <input type="text" name="title" value="<?= htmlspecialchars($title) ?>"
            placeholder="Book title">

        <!-- Copyright -->
          <label>Copyright</label>
          <input type="number" name="copyright" value="<?= htmlspecialchars($copyright) ?>"
            placeholder="Year">

        <!-- Edition -->
          <label>Edition</label>
          <input type="text" name="edition" value="<?= htmlspecialchars($edition) ?>"
            placeholder="e.g. 1st">

        <!-- Price -->
          <label>Price</label>
          <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($price) ?>"
            placeholder="0.00">

        <!-- Quantity -->
          <label>Quantity</label>
          <input type="number" name="quantity" value="<?= htmlspecialchars($quantity) ?>"
            placeholder="0">

            <button type="submit" name="action" value="search">Search</button>