<?php require_once 'core/dbConfig.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rock Concert Attendance System</title>
</head>
<body>

    <h3>Section: fetchAll() Result Set</h3>
    <?php
    $stmt = $pdo->prepare("SELECT * FROM concert_attendance");
    if ($stmt->execute()) {
        $allResults = $stmt->fetchAll();
        echo "<pre>";
        print_r($allResults); // Displaying all fetched rows [cite: 14]
        echo "</pre>";
    }
    ?>

    <hr>

    <h3>Section: fetch() Result Set (Single Record)</h3>
    <?php
    $stmt = $pdo->prepare("SELECT * FROM concert_attendance WHERE id = 1");
    if ($stmt->execute()) {
        $singleRow = $stmt->fetch(); // Fetching a single record [cite: 15]
        echo "<pre>";
        print_r($singleRow); 
        echo "</pre>";
    }
    ?>

    <hr>

    <h3>Section: Database Insertion Query</h3>
    <?php
    $insertQuery = "INSERT INTO concert_attendance (fan_name, band_name, venue_name, ticket_price, concert_date) 
                    VALUES (?, ?, ?, ?, ?)";
    $stmtInsert = $pdo->prepare($insertQuery);
    
    // Example execution code[cite: 16]:
    // $stmtInsert->execute(["Eddie Vedder", "Pearl Jam", "Seattle Arena", 150.00, "2024-09-20"]);
    
    echo "<em>SQL code for insertion is active in the source.</em>";
    ?>

    <hr>

    <h3>Section: Database Deletion Query</h3>
    <?php
    $deleteQuery = "DELETE FROM concert_attendance WHERE id = ?";
    $stmtDelete = $pdo->prepare($deleteQuery);
    
    // Example execution code for ID 3[cite: 17]:
    // $stmtDelete->execute([3]);
    
    echo "<em>SQL code for deletion is active in the source.</em>";
    ?>

    <hr>

    <h3>Section: Database Update Query</h3>
    <?php
    $updateQuery = "UPDATE concert_attendance SET fan_name = ?, is_vip = ? WHERE id = ?";
    $stmtUpdate = $pdo->prepare($updateQuery);
    
    // Example execution code for ID 1[cite: 18]:
    // $stmtUpdate->execute(["Alice Cooper Updated", 1, 1]);
    
    echo "<em>SQL code for update is active in the source.</em>";
    ?>

    <hr>

    <h3>Rock Concert Attendance Records Table</h3>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>Fan Name</th>
                <th>Band</th>
                <th>Venue</th>
                <th>Price</th>
                <th>VIP Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetching data for the HTML Table 
            $stmtTable = $pdo->prepare("SELECT * FROM concert_attendance");
            $stmtTable->execute();
            $attendees = $stmtTable->fetchAll();

            foreach ($attendees as $row) {
                echo "<tr>";
                echo "<td>" . $row['fan_name'] . "</td>";
                echo "<td>" . $row['band_name'] . "</td>";
                echo "<td>" . $row['venue_name'] . "</td>";
                echo "<td>" . number_format($row['ticket_price'], 2) . "</td>";
                echo "<td>" . ($row['is_vip'] ? 'Yes' : 'No') . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>