<?php
// Programmer Name: 82
// insertpurchase.php Purpose: this file allows the user to insert/update a new purchase
include 'connectdb.php';
$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerid = trim($_POST['cusID'] ?? '');
    $productid = trim($_POST['prodID'] ?? '');
    $quantityamount = intval($_POST['quantity'] ?? 0);

    if ($customerid === '' || $productid === '' || $quantityamount <= 0) {
        $errors[] = "Please pick an appropriate response for customer and product. As well as, enter a valid quantity.";
    } else {
        // [this validates if customer exists]
        $stmt = mysqli_prepare($connection, "SELECT 1 FROM customer WHERE cusID = ?");
        mysqli_stmt_bind_param($stmt, "s", $customerid);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) === 0) $errors[] = "Invalid customer ID.";
        mysqli_stmt_close($stmt);

        // [this validates if product exists]
        $stmt = mysqli_prepare($connection, "SELECT 1 FROM product WHERE prodID = ?");
        mysqli_stmt_bind_param($stmt, "s", $productid);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) === 0) $errors[] = "Invalid product ID.";
        mysqli_stmt_close($stmt);
    }

    if (empty($errors)) {
        // [this checks the existing purchases]
        $stmt = mysqli_prepare($connection, "SELECT quantity FROM purchases WHERE cusID = ? AND prodID = ?");
        mysqli_stmt_bind_param($stmt, "ss", $customerid, $productid);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $existingquantity);

        if (mysqli_stmt_fetch($stmt)) {
            mysqli_stmt_close($stmt);
            $newquantity = $existingquantity + $quantityamount;

            $updatestmt = mysqli_prepare($connection, "UPDATE purchases SET quantity = ? WHERE cusID = ? AND prodID = ?");
            mysqli_stmt_bind_param($updatestmt, "iss", $newquantity, $customerid, $productid);
            mysqli_stmt_execute($updatestmt);

            $success = "Purchase updated. New quantity: $newquantity";
            echo '<a href="mainmenu.php" class="menu-button-yellow">Back to Menu</a>';

            mysqli_stmt_close($updatestmt);

        } else {
            mysqli_stmt_close($stmt);

            $insertstmt = mysqli_prepare($connection, "INSERT INTO purchases (cusID, prodID, quantity) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($insertstmt, "ssi", $customerid, $productid, $quantityamount);
            mysqli_stmt_execute($insertstmt);

            if (mysqli_stmt_affected_rows($insertstmt) > 0) {
                $success = "Purchase inserted.";
            } else {
                $errors[] = "Insert failed: " . mysqli_error($connection);
            }

            echo '<a href="mainmenu.php" class="menu-button-yellow">Back to Menu</a>';
            mysqli_stmt_close($insertstmt);
        }
    }
}

// [this does get the customers and products for selects]
$customerlist = mysqli_query($connection, "SELECT cusID, firstname, lastname FROM customer ORDER BY lastname, firstname");
$productlist = mysqli_query($connection, "SELECT prodID, description FROM product ORDER BY description");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Insert Purchase</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h1>Insert Purchase</h1>

<?php if (!empty($errors)): ?>
  <div class="error"><?=implode('<br>', array_map('htmlspecialchars',$errors))?></div>

<?php endif; ?>
<?php if ($success): ?>
  <div class="success"><?=htmlspecialchars($success)?></div>
<?php endif; ?>

  <form method="post">
    <div class="form-row">
      <label>Customer:
        <select name="cusID" required>
          <option value="">--Select--</option>
          <?php while($c = mysqli_fetch_assoc($customerlist)): ?>
            <option value="<?=htmlspecialchars($c['cusID'])?>"><?=htmlspecialchars($c['lastname'].', '.$c['firstname'].' ('.$c['cusID'].')')?></option>
          <?php endwhile; ?>
        </select>
      </label>
    </div>

    <div class="form-row">
      <label>Product:
        <select name="prodID" required>
          <option value="">--Select--</option>
          <?php while($p = mysqli_fetch_assoc($productlist)): ?>
            <option value="<?=htmlspecialchars($p['prodID'])?>"><?=htmlspecialchars($p['description'].' ('.$p['prodID'].')')?></option>
          <?php endwhile; ?>
        </select>
      </label>
    </div>

    <div class="form-row">
      <label>Quantity: <input type="number" name="quantity" min="1" required></label>
    </div>

    <button class="btn" type="submit">Submit</button>
  </form>

<?php include 'disconnectdb.php'; ?>
</div>
</body>
</html>


