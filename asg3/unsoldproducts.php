<?php
// Programmer Name: 82
// unsoldproducts.php Purpose: List the description and quantity on hand of any product that has never been purchased.
include 'connectdb.php';
$sqlquery = "SELECT prodID, description, quantityonhand FROM product p WHERE NOT EXISTS (SELECT 1 FROM purchases pu WHERE pu.prodID = p.prodID)";
$resultset = mysqli_query($connection, $sqlquery);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Unsold Products</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
  <h1>Products never purchased</h1>

  <?php
  if (!$resultset) {
    echo "<div class='error'>Query failed: " . mysqli_error($connection) . "</div>";
  } else {
    echo "<table><thead><tr><th>ID</th><th>Description</th><th>Quantity on hand</th></tr></thead><tbody>";
    while ($row = mysqli_fetch_assoc($resultset)) {
      echo "<tr><td>" . htmlspecialchars($row['prodID']) . "</td><td>" . htmlspecialchars($row['description']) . "</td><td>" . intval($row['quantityonhand']) . "</td></tr>";
    }
    echo "</tbody></table>";
    echo '<a href="mainmenu.php" class="menu-button-yellow">Back to Menu</a>';
    mysqli_free_result($resultset);
  }
  include 'disconnectdb.php';
  ?>
</div>
</body>
</html>
