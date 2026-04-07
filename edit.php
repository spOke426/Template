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

    // SEARCH
    elseif ($action === 'search') {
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

// Fetch all books
$allBooks = $conn->query("SELECT *, (price * quantity) AS total FROM books ORDER BY isbn");
$rows = []; $grandTotal = 0; $totalQty = 0;
while ($row = $allBooks->fetch_assoc()) {
    $rows[] = $row;
    $grandTotal += $row['total'];
    $totalQty   += $row['quantity'];
}

// Prompt color classes
$promptClasses = [
    'blue'   => 'bg-blue-900 border-blue-400 text-blue-300',
    'green'  => 'bg-green-900 border-green-400 text-green-300',
    'red'    => 'bg-red-900 border-red-400 text-red-300',
    'yellow' => 'bg-yellow-900 border-yellow-400 text-yellow-300',
];
$pc = $promptClasses[$promptColor] ?? $promptClasses['blue'];

?>

<head>
     <link rel="stylesheet" href="style.css">
</head>

<div class="container">

<!-- PROMPT -->
    <div class=" <?= $pc ?>" style="margin-bottom:5px;">
      <?= htmlspecialchars($prompt ?: 'Ready.') ?>
    </div>

<form method="POST" class="form-grid">

    <div class="form-group">
      <label>ISBN #</label>
      <input type="number" name="isbn" value="<?= htmlspecialchars($isbn) ?>" placeholder="Enter ISBN">
    </div>

    <div class="form-group">
      <label>Title</label>
      <input type="text" name="title" value="<?= htmlspecialchars($title) ?>" placeholder="Book title">
    </div>

    <div class="form-group">
      <label>Copyright</label>
      <input type="number" name="copyright" value="<?= htmlspecialchars($copyright) ?>" placeholder="Year">
    </div>

    <div class="form-group">
      <label>Edition</label>
      <input type="text" name="edition" value="<?= htmlspecialchars($edition) ?>" placeholder="e.g. 1st">
    </div>

    <div class="form-group">
      <label>Price</label>
      <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($price) ?>" placeholder="0.00">
    </div>

    <div class="form-group">
      <label>Quantity</label>
      <input type="number" name="quantity" value="<?= htmlspecialchars($quantity) ?>" placeholder="0">
    </div>

    <div class="form-grid full-width">
    <div class="form-group">
      <button type="submit" name="action" value="search">Search</button>
      <button type="submit" name="action" value="delete">Delete</button>
    </div>
    <div class="form-group">
      <button type="submit" name="action" value="add">Add</button>
      <button type="submit" name="action" value="edit">Edit</button>
    </div>
    </div>

  </form>

  <!-- TABLE -->
  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>ISBN</th>
          <th>Title</th>
          <th>Copyright</th>
          <th>Edition</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Total</th>
        </tr>
      </thead>

      <tbody>
        <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= $r['isbn'] ?></td>
          <td><?= htmlspecialchars($r['title']) ?></td>
          <td><?= $r['copyright'] ?></td>
          <td><?= htmlspecialchars($r['edition']) ?></td>
          <td><?= number_format($r['price'], 2) ?></td>
          <td><?= $r['quantity'] ?></td>
          <td class="highlight"><?= number_format($r['total'], 2) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>

      <tfoot>
        <tr>
          <td colspan="5"></td>
          <td><?= $totalQty ?></td>
          <td><?= number_format($grandTotal, 2) ?></td>
        </tr>
      </tfoot>
    </table>

    <!--<div class="summary">
      Total Books: <strong><?= count($rows) ?></strong> |
      Grand Total: <strong><?= number_format($grandTotal, 2) ?></strong>
    </div>
  </div>-->

</div>