<?php
    function functionA() {
        return "SELECT p.name AS \"Name\", p.price AS Price FROM products AS p;"; // Selects all columns in the products table
    }

    function functionB() {
        return "SELECT concat(c.last_name , \", \", c.first_name) AS Customer, ct.order_count AS Orders, ct.total_spent AS \"Total Spent\"
        FROM customers AS c
        JOIN customer_totals AS ct ON c.id = ct.customer_id;"; // selects the first and last names from the customers table, and also the order count and total spent from the customer_totals table based on the customer ID
    }
?>