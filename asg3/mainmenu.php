<?php
// Programmer Name: 82
// mainmenu.php purpose: You can think of this file as the main page where everything starts.
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Assignment 3 - Main Menu</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="mainmenu-wrapper">
    <h1>Assignment 3 - Main Menu</h1>

    <div class="menu-container mainmenu-buttons">
      <a class="menu-button mainmenu-button" href="customers.php">List All Customers</a>
      <a class="menu-button mainmenu-button" href="listproducts.php">List Products Either by Description/Price</a>
      <a class="menu-button mainmenu-button" href="insertpurchase.php">Insert a Purchase</a>
      <a class="menu-button mainmenu-button" href="insertcustomer.php">Insert a Customer</a>
      <a class="menu-button mainmenu-button" href="deletecustomer.php">Delete a Customer</a>
      <a class="menu-button mainmenu-button" href="quantityoverboard.php">Customers Who Bought More Than the Given Quantity</a>
      <a class="menu-button mainmenu-button" href="unsoldproducts.php">Products That Have Never Been Purchased</a>
    </div>
  </div>

</body>
</html>
