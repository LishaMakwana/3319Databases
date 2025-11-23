<?php
// Programmer Name: 82
// listproducts.php Purpose: This file lists all the products in alphabetical order by description OR in order by price. Allow the user to decide if the order is ascending or descending>
include 'connectdb.php';

$validsortfields = ['description', 'cost'];
$sortfield = (isset($_GET['sort']) && in_array($_GET['sort'], $validsortfields)) ? $_GET['sort'] : 'description';
$sortdirection = (isset($_GET['order']) && strtolower($_GET['order']) === 'desc') ? 'DESC' : 'ASC';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Products</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h1>Products</h1>

<form method="get" class="sort-form">
  <label>Sort by:
    <select name="sort">
      <option value="description" <?= $sortfield=='description' ? 'selected' : '' ?>>Description</option>
      <option value="cost" <?= $sortfield=='cost' ? 'selected' : '' ?>>Price</option>
    </select>
  </label>
  <label>Order:
    <select name="order">
      <option value="asc" <?= $sortdirection=='ASC' ? 'selected' : '' ?>>Ascending</option>
      <option value="desc" <?= $sortdirection=='DESC' ? 'selected' : '' ?>>Descending</option>
    </select>
  </label>
  <button class="btn" type="submit">Apply</button>
</form>

<?php
$querystring = "SELECT prodID, description, cost, quantityonhand FROM product ORDER BY {$sortfield} {$sortdirection}";
$queryresult = mysqli_query($connection, $querystring);

if (!$queryresult) {
  echo "<div class='error'>Query failed: " . mysqli_error($connection) . "</div>";
}
else {
  echo "<table><thead><tr><th>ID</th><th>Description</th><th>Price</th><th>Quantity on hand</th></tr></thead><tbody>";
  while ($productrow = mysqli_fetch_assoc($queryresult)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($productrow['prodID']) . "</td>";
    echo "<td>" . htmlspecialchars($productrow['description']) . "</td>";
    echo "<td>" . number_format($productrow['cost'],2) . "</td>";
    echo "<td>" . intval($productrow['quantityonhand']) . "</td>";
    echo "</tr>";
  }
  echo "</tbody></table>";
  echo '<a href="mainmenu.php" class="menu-button-yellow">Back to Menu</a>';
  mysqli_free_result($queryresult);
}
include 'disconnectdb.php';
?>
</div>
</body>
</html>
