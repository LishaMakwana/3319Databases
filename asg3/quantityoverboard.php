<?php
// Programmer Name: 82
// quantityoverboard.php Purpose: - List all the customer names who bought more than a given quantity of a given product.
include 'connectdb.php';
$products = mysqli_query($connection, "SELECT prodID, description FROM product ORDER BY description");
$results = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prodid = $_POST['prodID'] ?? '';
    $threshold = intval($_POST['threshold'] ?? 0);

    if ($prodid !== '') {
        $qstmt = mysqli_prepare($connection, "
            SELECT c.cusID, c.firstname, c.lastname, pu.quantity
            FROM purchases pu
            JOIN customer c ON c.cusID = pu.cusID
            WHERE pu.prodID = ? AND pu.quantity > ?
            ORDER BY pu.quantity DESC
        ");
        mysqli_stmt_bind_param($qstmt, "si", $prodid, $threshold);
        mysqli_stmt_execute($qstmt);
        $resdata = mysqli_stmt_get_result($qstmt);
        $results = mysqli_fetch_all($resdata, MYSQLI_ASSOC);
        mysqli_stmt_close($qstmt);
    }
}

?>

<!doctype html>
<html>
<head><meta charset="utf-8"><title>Quantity Overboard</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
  <h1>Find customers who bought more than the given quantity of a given product</h1>

  <form method="post">
    <label>Product:
      <select name="prodID">
        <option value="">--Select--</option>
        <?php while ($p = mysqli_fetch_assoc($products)): ?>
          <option value="<?=htmlspecialchars($p['prodID'])?>"><?=htmlspecialchars($p['description'])?></option>
        <?php endwhile; ?>
      </select>
    </label>

    <label>Threshold:
      <input name="threshold" type="number" min="0" value="0">
    </label>

    <button class="btn" type="submit">Find</button>
  </form>

  <?php if ($results): ?>
    <h2>Results</h2>
    <table><thead><tr><th>Customer</th><th>Quantity</th></tr></thead><tbody>
    <?php foreach ($results as $r): ?>
      <tr>
        <td><?=htmlspecialchars($r['lastname'].', '.$r['firstname'].' ('.$r['cusID'].')')?></td>
        <td><?=intval($r['quantity'])?></td>
      </tr>
    <?php endforeach; ?>
    </tbody></table>
  <?php endif; ?>

  <?php echo '<a href="mainmenu.php" class="menu-button-yellow">Back to Menu</a>'; ?>
  <?php include 'disconnectdb.php'; ?>
</div>
</body>
</html>
