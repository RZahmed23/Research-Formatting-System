<?php 
include 'db.php'; 

if (isset($_POST['submit_btn'])) {
    $userID = 1; // Hardcoded test user
    $type = $_POST['source_type'];
    $author = $_POST['author'];
    $title = $_POST['title'];
    $year = $_POST['publish_year'];
    
    // Optional/Specific fields (using null coalescing to avoid undefined errors)
    $volume = $_POST['volume_name'] ?? '';
    $city = $_POST['city'] ?? '';
    $publisher = $_POST['publisher'] ?? '';
    $journal = $_POST['journal_name'] ?? '';
    $pages = $_POST['pages'] ?? '';
    $doi = $_POST['doi'] ?? '';
    
    // For Conference, 'book_title' maps to the journal name column for temporary storage, and 'organization' maps to publisher
    if ($type == 'Conference') {
        $journal = $_POST['book_title'] ?? '';
        $publisher = $_POST['organization'] ?? '';
    }

    $insertTemp = "INSERT INTO Temp_Publn_Data 
        (UserID, Source_Type, Author, Title, Publish_Year, Volume_Name, City, Publisher, Journal_Name, Pages, DOI) 
        VALUES 
        ('$userID', '$type', '$author', '$title', '$year', '$volume', '$city', '$publisher', '$journal', '$pages', '$doi')";

    if ($conn->query($insertTemp) === TRUE) {
        echo "<p style='color:green; padding: 10px; border: 1px solid green; max-width: 600px;'><b>Success! Sent to Admin for Validation.</b></p>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Publication - Version 2.0</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .form-container { max-width: 600px; padding: 20px; border: 1px solid #ccc; background-color: #f9f9f9; border-radius: 5px;}
        label { font-weight: bold; display: block; margin-top: 15px; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        button { margin-top: 25px; background-color: #007bff; color: white; border: none; padding: 10px 15px; cursor: pointer; font-size: 16px;}
        button:hover { background-color: #0056b3; }
        .req { color: red; } 
    </style>
</head>
<body>
    <div style="text-align: center; margin-bottom: 30px;">
        <h1 style="color: #004d99; margin-bottom: 5px;">Tezpur University</h1>
        <h3 style="color: #555; margin-top: 0;">Department of Computer Science & Engineering (CSE)</h3>
        <hr style="border: 1px solid #ccc;">
    </div>
    
    <h2>Submit New Publication (Process 2.0)</h2>
    
    <div class="form-container">
        <form action="" method="POST">
            
            <label>Source Type <span class="req">*</span></label>
            <select name="source_type" id="source_type" onchange="toggleFields()" required>
                <option value="">Select Source Type...</option>
                <option value="Book">Book</option>
                <option value="Research">Research</option>
                <option value="Conference">Conference</option>
            </select>

            <label>Author (Last, First) <span class="req">*</span></label>
            <input type="text" name="author" placeholder="e.g., Ahmed, Raihan" required>

            <label>Title <span class="req">*</span></label>
            <input type="text" name="title" required>

            <label>Publish Year <span class="req">*</span></label>
            <input type="number" name="publish_year" placeholder="e.g., 2026" required>

            <div id="book_fields" style="display: none;">
                <label>Volume Name (Optional)</label>
                <input type="text" name="volume_name" placeholder="e.g., Vol 2">

                <label>City (Optional)</label>
                <input type="text" name="city">

                <label>Publisher <span class="req">*</span></label>
                <input type="text" name="publisher" id="book_publisher">
            </div>

            <div id="research_fields" style="display: none;">
                <label>Journal Name <span class="req">*</span></label>
                <input type="text" name="journal_name" id="res_journal">

                <label>Pages (Optional)</label>
                <input type="text" name="pages" placeholder="e.g., 142-158">

                <label>DOI (Optional)</label>
                <input type="text" name="doi" placeholder="e.g., 10.1016/example">
            </div>

            <div id="conference_fields" style="display: none;">
                <label>Conference Name (Booktitle) <span class="req">*</span></label>
                <input type="text" name="book_title" id="conf_booktitle">

                <label>Pages (Optional)</label>
                <input type="text" name="pages" placeholder="e.g., 100-108">

                <label>Organization/Publisher (Optional)</label>
                <input type="text" name="organization" placeholder="e.g., IEEE or ACM">

                <label>DOI (Optional)</label>
                <input type="text" name="doi" placeholder="e.g., 10.1109/example">
            </div>

            <button type="submit" name="submit_btn">Send to Admin for Approval</button>
        </form>
    </div>

    <script>
    function toggleFields() {
        var type = document.getElementById("source_type").value;

        document.getElementById("book_fields").style.display = "none";
        document.getElementById("research_fields").style.display = "none";
        document.getElementById("conference_fields").style.display = "none";

        document.getElementById("book_publisher").required = false; 
        document.getElementById("res_journal").required = false;
        document.getElementById("conf_booktitle").required = false;

        if (type === "Book") {
            document.getElementById("book_fields").style.display = "block";
            document.getElementById("book_publisher").required = true; 
        } 
        else if (type === "Research") {
            document.getElementById("research_fields").style.display = "block";
            document.getElementById("res_journal").required = true;
        } 
        else if (type === "Conference") {
            document.getElementById("conference_fields").style.display = "block";
            document.getElementById("conf_booktitle").required = true;
        }
    }
    </script>
</body>
</html>