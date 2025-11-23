<?php
// Programmer Name: 82
// customers.php Purpose: list all customers and this file also shows purchases for a selected customer
include 'connectdb.php';
$selectedcustomer = isset($_GET['cusID']) ? mysqli_real_escape_string($connection, $_GET['cusID']) : '';

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>
    <?= $selectedcustomer ? "Purchases for $selectedcustomer" : "All Customers" ?>
  </title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

<?php if ($selectedcustomer === ''): ?>
  <h1>All Customers (by last name)</h1>
  <?php
  $customerquery = "SELECT cusID, firstname, lastname, city, phonenumber, agentID FROM customer ORDER BY lastname ASC, firstname ASC";
  $customerlist = mysqli_query($connection, $customerquery);
  if (!$customerlist) { 
      echo "<div class='error'>Query failed: " . mysqli_error($connection) . "</div>"; 
  } else {
      echo "<table><thead><tr><th>ID</th><th>First</th><th>Last</th><th>City</th><th>Phone</th><th>Agent</th><th>Details</th></tr></thead><tbody>";
      while ($customer = mysqli_fetch_assoc($customerlist)) {
          $customerid = htmlspecialchars($customer['cusID']);
          echo "<tr>";
          echo "<td>{$customerid}</td>";
          echo "<td>" . htmlspecialchars($customer['firstname']) . "</td>";
          echo "<td>" . htmlspecialchars($customer['lastname']) . "</td>";
          echo "<td>" . htmlspecialchars($customer['city']) . "</td>";
          echo "<td>" . htmlspecialchars($customer['phonenumber']) . "</td>";
          echo "<td>" . htmlspecialchars($customer['agentID']) . "</td>";
          echo "<td><a href='?cusID={$customerid}'>View Purchases</a></td>";
          echo "</tr>";
      }
      echo "</tbody></table>";
      // [adding a back to the main menu button that can be found at the end of the results table]
      echo '<a href="mainmenu.php" class="menu-button-yellow">Back to Menu</a>';
      mysqli_free_result($customerlist);
  }
  ?>
<?php else: ?>
  <h1>Purchases for <?=htmlspecialchars($selectedcustomer)?></h1>

  <?php
  // [this is for getting the name details about the customer]
  $query = mysqli_prepare($connection, "SELECT firstname, lastname FROM customer WHERE cusID = ?");
  mysqli_stmt_bind_param($query, "s", $selectedcustomer);
  mysqli_stmt_execute($query);
  mysqli_stmt_bind_result($query, $firstname, $lastname);
  if (mysqli_stmt_fetch($query)) {
      echo "<h2>" . htmlspecialchars($firstname) . " " . htmlspecialchars($lastname) . "</h2>";
  } else {
      echo "<p>Customer not found.</p>";
      include 'disconnectdb.php';
      exit;
  }
  mysqli_stmt_close($query);

  // [this is for getting the purchase query]
  $purchasequery = "SELECT p.description, p.cost, pu.quantity, (p.cost * pu.quantity) AS subtotal
                    FROM purchases pu
                    JOIN product p ON p.prodID = pu.prodID
                    WHERE pu.cusID = ?";
  $query = mysqli_prepare($connection, $purchasequery);
  mysqli_stmt_bind_param($query, "s", $selectedcustomer);
  mysqli_stmt_execute($query);
  mysqli_stmt_bind_result($query, $productname, $unitprice, $amount, $linetotal);

  // [we format it and present the result table]
  echo "<table><thead><tr><th>Description</th><th>Price</th><th>Quantity</th><th>Subtotal</th></tr></thead><tbody>";
  $grandtotal = 0.0;
  while (mysqli_stmt_fetch($query)) {
      echo "<tr>";
      echo "<td>" . htmlspecialchars($productname) . "</td>";
      echo "<td>" . number_format($unitprice,2) . "</td>";
      echo "<td>" . intval($amount) . "</td>";
      echo "<td>" . number_format($linetotal,2) . "</td>";
      echo "</tr>";
      $grandtotal += $linetotal;
  }
  echo "</tbody></table>";
  echo "<h3>Total spent: $" . number_format($grandtotal,2) . "</h3>";
  echo '<a href="customers.php" class="menu-button-yellow">Back to Customer List</a>';
  mysqli_stmt_close($query);
  ?>

<?php endif; ?>

<?php include 'disconnectdb.php'; ?>
</div>
</body>
</html>
