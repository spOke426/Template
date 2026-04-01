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

if ($action === 'edit') {
        if (empty($isbn) && empty($title)) {
            $prompt = "NO RECORD TO EDIT"; $promptColor = "red";
        } else {
            $check = $conn->prepare("SELECT isbn FROM books WHERE isbn = ?");
            $check->bind_param("i", $isbn); $check->execute(); $check->store_result();
            if ($check->num_rows === 0) {
                $prompt = "ISBN# IS NOT FOUND"; $promptColor = "red";
            } else {
                $stmt = $conn->prepare("UPDATE books SET title=?, copyright=?, edition=?, price=?, quantity=? WHERE isbn=?");
                $stmt->bind_param("sisidi", $title, $copyright, $edition, $price, $quantity, $isbn);
                $stmt->execute();
                $prompt = "RECORD SUCCESSFULLY UPDATED"; $promptColor = "yellow";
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

        <button type="submit" name="action" value="edit">Update</button>