-- USE the given database
USE assign2db;

-- -----------------------------------------
-- Part 1: SQL updates.
-- -----------------------------------------

-- Show customer data
SELECT * FROM customer;

-- Write the command to change the first and last name of the Super Man customer to be Wonder Woman.
UPDATE customer SET firstname = 'Wonder', lastname = 'Woman' WHERE firstname = 'Super' AND lastname = 'Man';

-- Show purchases data
SELECT * FROM purchases;

-- Change the data so that in every product that Sideshow purchase was a quantity of 5; you must do this by referencing both the firstname of "Sideshow", NOT the Customer ID.
UPDATE purchases SET quantity = 5 WHERE cusID = (SELECT cusID FROM customer WHERE firstname = 'Sideshow');

-- Change the data so that every customer that agent Regis deals is now a customer that comes from the city of Boston; you must do this command using the first name of "Regis", not his agent id
UPDATE customer SET city = 'Boston' WHERE agentID = (SELECT agentID FROM agent WHERE firstname = 'Regis');

-- showing the data for customer and purchases table to prove UPDATE commands have worked.
SELECT * FROM customer;
SELECT * FROM purchases;

-- -----------------------------------------
-- Part 2: SQL inserts.
-- -----------------------------------------

-- Insert your favourite TV character into the agent table. Make up the agent number and use your favourite city and enter a made up commission amount between 1 and 100.
INSERT INTO agent VALUES ('20', 'Nick', 'Wilde', 'Zootopia', '10');

-- Insert a piece of sporting equipment from your favourite sport. Make up the product id , price and amount on hand.
INSERT INTO product VALUES ('20', 'RAcket', '10.00', '50');

-- Insert another TV character from the  same TV show you used for agent into the customer table. Pick the same city as you did for your agent and have your agent be the agent dealing with this new customer. Make up all the other data for this new customer.
INSERT INTO customer VALUES ('18', 'Judy', 'Hopps', 'Zootopia', '1111111111', '20');

--  Insert a new purchase where your new customer purchases 10 items of your new sporting product. 
INSERT INTO purchases VALUES ('18', '20', '10');

-- showing the data for customer and purchases table to prove INSERT commands have worked.
SELECT * FROM agent;
SELECT * FROM product;
SELECT * FROM customer;
SELECT * FROM purchases;

-- -----------------------------------------
-- Part 3: SQL Queries.
-- -----------------------------------------

-- Query 1
SELECT description FROM product;

-- Query 2
SELECT DISTINCT city FROM customer;

-- Query 3
SELECT * FROM agent ORDER BY city ASC;

-- Query 4
SELECT firstname, lastname FROM customer WHERE city = 'Springfield';

-- Query 5
SELECT lastname FROM customer WHERE agentID = (SELECT agentID FROM agent WHERE firstname = 'Hugh');

-- Query 6
SELECT description FROM product WHERE description LIKE '%pad%';

-- Query 7
SELECT customer.firstname, customer.lastname, product.description, purchases.quantity FROM customer JOIN purchases ON customer.cusID = purchases.cusID JOIN product ON purchases.prodID = product.prodID;

-- Query 8
SELECT SUM(quantity) AS "Homer's Total Purchases" 
FROM purchases WHERE cusID = (SELECT cusID FROM customer WHERE firstname = 'Homer');

-- Query 9
SELECT customer.firstname, customer.lastname, SUM(purchases.quantity) AS totalPurchase FROM customer
JOIN purchases ON customer.cusID = purchases.cusID GROUP BY customer.cusID, customer.firstname, customer.lastname;

-- Query 10
SELECT prodID, description, quantityonhand FROM product WHERE prodID NOT IN (SELECT DISTINCT prodID FROM purchases);

-- Query 11
SELECT agent.firstname AS agentFirstname, agent.lastname AS agentLastname, customer.firstname AS customerFirstname, customer.lastname AS customerLastname, agent.city AS sameCity
FROM agent JOIN customer ON agent.agentID = customer.agentID WHERE agent.city = customer.city;

-- Query 12
SELECT (SELECT SUM(quantity) FROM purchases WHERE prodID = '78') AS "Total Knee Pads Purchased", (SELECT quantityonhand FROM product WHERE prodID = '78') AS "In Stock";

-- Query 13
SELECT product.prodID, product.description, COUNT(DISTINCT purchases.cusID) AS numberOfCustomers FROM product
JOIN purchases ON product.prodID = purchases.prodID GROUP BY product.prodID, product.description HAVING COUNT(DISTINCT purchases.cusID) >= 2;

-- Query 14
SELECT agent.firstname, agent.lastname, CONCAT('$', FORMAT(SUM(product.cost * purchases.quantity) * agent.commission / 100, 2)) AS `Highest Commission Payment`
FROM agent JOIN customer ON agent.agentID = customer.agentID JOIN purchases ON customer.cusID = purchases.cusID JOIN product ON purchases.prodID = product.prodID
GROUP BY agent.agentID, agent.firstname, agent.lastname ORDER BY SUM(product.cost * purchases.quantity * agent.commission / 100) DESC LIMIT 1;

-- Query 15-My Query - Display the first and last names of customers who have purchased but in ascending order of their last names.
SELECT customer.firstname, customer.lastname FROM customer JOIN purchases ON customer.cusID = purchases.cusID
GROUP BY customer.cusID, customer.firstname, customer.lastname ORDER BY customer.lastname ASC;

-- -----------------------------------------
-- Part 4: SQL Views/Deletes.
-- -----------------------------------------

-- Create a view  (give it a name of your choice) that shows the customer first name and last name, the description of the products they have bought, the quantity of the products they have bought, the price of the product and a total cost to purchase that many items of each product. 
CREATE VIEW viewCustomerPurchases AS SELECT customer.firstname, customer.lastname, product.description, purchases.quantity, product.cost, (purchases.quantity * product.cost) AS totalCcost
FROM customer JOIN purchases ON customer.cusID = purchases.cusID JOIN product ON purchases.prodID = product.prodID;

-- Prove that your view works by selecting all the rows from it.
SELECT * FROM viewCustomerPurchases;

-- select only the rows from the view (all columns from the view) where customers spent more than 100 dollars on the total items of a product.
SELECT * FROM viewCustomerPurchases WHERE totalCost > 100;

-- Write a query to show everything currently in the product table.
SELECT * FROM product;

-- Delete the product with the product ID of 44.
DELETE FROM product WHERE prodID = '44';

-- Prove that the delete worked.
SELECT * FROM product;

-- Write a query to show all the data about every agent.
SELECT * FROM agent;

-- Delete all agents who are from Ottawa.
DELETE FROM agent WHERE city = 'Ottawa';

-- Prove that your delete worked
SELECT * FROM agent;

-- Delete all the agents who are from Bedrock 
DELETE FROM agent WHERE city = 'Bedrock';

-- the row for agents in Bedrock was not deleted because there is still a reference present in the customer table and that constraint prevents the agents from Bedrock to be deleted.

