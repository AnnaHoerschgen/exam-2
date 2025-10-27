<?php
    require "functions.php";

    // helper to display queries in HTML
    function displayQuery($pdo, $query, $tableTitle)
    {
        $stmt = $pdo->query($query);

        if ($stmt && $stmt->rowCount() > 0) {
            echo ("<h2>$tableTitle</h2>");
            echo ("<table>");
            echo ("<tr>");
            for ($i = 0; $i < $stmt->columnCount(); $i++) {
                $col = $stmt->getColumnMeta($i);
                echo ("<th>" . htmlspecialchars($col['name']) . "</th>");
            }
            echo ("</tr>");

            if ($stmt->rowCount() > 0) {
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo ("<tr>");
                    foreach ($row as $value) {
                        echo ("<td>" . htmlspecialchars($value) . "</td>");
                    }
                    echo ("</tr>");
                }
            }
        } else {
            echo ("<tr><td>No reasults.</td></tr>");
        }
        echo("<br>");
    }


    $dbSuccess = false;

    $DB_HOST = "localhost";
    $DB_NAME = "exam2";
    $DB_USER = "root";
    $DB_PASS = "";

    $dsn = "mysql:host=$DB_HOST; dbname=$DB_NAME";

    $pdo;

    try {
        global $pdo;
        $pdo = new PDO($dsn, $DB_USER, $DB_PASS);

        $dbSuccess = true;
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam 2</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>

<body>
    <h1>Exam 2</h1>
    <br>

    <?php
        if ($dbSuccess) {
            displayQuery($pdo, functionA(), "Products");
            displayQuery($pdo, functionB(), "Order Summary");
        } else {
            echo ("<p>Something went wrong. Please try again.");
        }

        require "components/footer.php"
    ?>

</body>

</html>