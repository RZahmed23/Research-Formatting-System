<?php
include 'db.php';
$userID = 1; // Our hardcoded test user
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Approved Citations</title>
    <style>
        body { font-family: Arial; margin: 40px; max-width: 800px; margin-left: auto; margin-right: auto; }
        .citation-box { margin-bottom: 25px; padding: 15px; border: 1px solid #ccc; border-radius: 5px; box-shadow: 2px 2px 5px rgba(0,0,0,0.05); }
        button { background-color: #007bff; color: white; border: none; padding: 10px 15px; cursor: pointer; font-size: 14px; border-radius: 3px; }
        button:hover { background-color: #0056b3; }
        pre { background-color: #f4f4f4; padding: 10px; border-radius: 5px; overflow-x: auto; font-family: monospace; border: 1px solid #e0e0e0; }
    </style>
</head>
<body>

    <div style="text-align: center; margin-bottom: 30px;">
        <h1 style="color: #004d99; margin-bottom: 5px;">Tezpur University</h1>
        <h3 style="color: #555; margin-top: 0;">Department of Computer Science & Engineering (CSE)</h3>
        <hr style="border: 1px solid #ccc;">
    </div>

    <h2>My Approved Citations (Process 4.0 Output)</h2>
    <a href="dashboard.php"><button>+ Submit Another Publication</button></a><br><br>

    <?php
    $result = $conn->query("SELECT * FROM APA_Formatted_Data WHERE UserID = $userID ORDER BY Publish_Year DESC");

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<div class='citation-box'>";
            
            // Show APA format
            echo "<strong style='color: #004d99; font-size: 1.1em;'>APA Format:</strong><br>";
            echo "<p style='line-height: 1.5;'>" . $row['APA_Text'] . "</p>"; 
            
            // Show BibTeX format
            echo "<strong style='color: #004d99; font-size: 1.1em;'>BibTeX Format:</strong><br>";
            echo "<pre>";
            echo htmlspecialchars($row['BibTeX_Text']);
            echo "</pre>";
            
            echo "</div>";
        }
    } else {
        echo "<p style='color: #666; font-style: italic;'>You do not have any approved citations yet. Submit one from the dashboard!</p>";
    }
    ?>

</body>
</html>