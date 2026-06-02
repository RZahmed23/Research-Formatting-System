<?php 
include 'db.php'; 

// --- REJECT LOGIC ---
if (isset($_POST['reject_id'])) {
    $reject_id = $_POST['reject_id'];
    if ($conn->query("DELETE FROM Temp_Publn_Data WHERE PubID = $reject_id") === TRUE) {
        echo "<p style='color: #856404; background-color: #fff3cd; padding: 10px; border: 1px solid #ffeeba; max-width: 800px;'><b>Submission Rejected and Permanently Deleted.</b></p>";
    }
}

// --- APPROVE & FORMAT LOGIC ---
if (isset($_POST['approve_id'])) {
    $id = $_POST['approve_id'];

    $result = $conn->query("SELECT * FROM Temp_Publn_Data WHERE PubID = $id");
    $row = $result->fetch_assoc();

    $apaText = "";
    if ($row['Source_Type'] == 'Book') {
        $apaText = $row['Author'] . ". (" . $row['Publish_Year'] . "). <i>" . $row['Title'] . "</i> (" . $row['Volume_Name'] . "). " . $row['City'] . ": " . $row['Publisher'] . ".";
    } else if ($row['Source_Type'] == 'Research') {
        $apaText = $row['Author'] . ". (" . $row['Publish_Year'] . "). " . $row['Title'] . ". <i>" . $row['Journal_Name'] . "</i>, " . $row['Pages'] . ". " . $row['DOI'] . ".";
    } else if ($row['Source_Type'] == 'Conference') {
        $apaText = $row['Author'] . ". (" . $row['Publish_Year'] . "). " . $row['Title'] . ". In <i>" . $row['Journal_Name'] . "</i> (pp. " . $row['Pages'] . "). " . $row['Publisher'] . ". " . $row['DOI'] . ".";
    }

    $userID = $row['UserID'];
    $year = $row['Publish_Year'];

    $authorLastName = explode(',', $row['Author'])[0]; 
    $citeKey = strtolower(trim($authorLastName)) . "_" . $row['Publish_Year'];
    
    $bibtexText = "";
    if ($row['Source_Type'] == 'Book') {
        $bibtexText = "@book{{$citeKey},\n  author = {{$row['Author']}},\n  title = {{$row['Title']}},\n  year = {{$row['Publish_Year']}},\n  publisher = {{$row['Publisher']}}\n}";
    } 
    else if ($row['Source_Type'] == 'Research') {
        $bibtexText = "@article{{$citeKey},\n  author = {{$row['Author']}},\n  title = {{$row['Title']}},\n  journal = {{$row['Journal_Name']}},\n  year = {{$row['Publish_Year']}},\n  volume = {{$row['Volume_Name']}},\n  doi = {{$row['DOI']}}\n}";
    } 
    else if ($row['Source_Type'] == 'Conference') {
        $bibtexText = "@inproceedings{{$citeKey},\n  author = {{$row['Author']}},\n  title = {{$row['Title']}},\n  booktitle = {{$row['Journal_Name']}},\n  year = {{$row['Publish_Year']}},\n  organization = {{$row['Publisher']}},\n  pages = {{$row['Pages']}},\n  doi = {{$row['DOI']}}\n}";
    }

    $insertFinal = "INSERT INTO APA_Formatted_Data (UserID, APA_Text, Publish_Year, BibTeX_Text) VALUES ('$userID', '$apaText', '$year', '$bibtexText')";
    
    if ($conn->query($insertFinal) === TRUE) {
        $conn->query("DELETE FROM Temp_Publn_Data WHERE PubID = $id");
        echo "<p style='color:green; padding: 10px; border: 1px solid green; max-width: 800px;'><b>Success! Record Approved, Formatted to APA & BibTeX, and Saved!</b></p>";
    } else {
        echo "<p style='color:red;'>Error saving data: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Version 2.0</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        table { border-collapse: collapse; width: 100%; max-width: 900px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .header { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div style="text-align: center; margin-bottom: 30px;">
        <h1 style="color: #004d99; margin-bottom: 5px;">Tezpur University</h1>
        <h3 style="color: #555; margin-top: 0;">Department of Computer Science & Engineering (CSE)</h3>
        <hr style="border: 1px solid #ccc;">
    </div>
    
    <div class="header">
        <h2>Admin Validation Panel (Process 3.0 & 4.0)</h2>
        <a href="my_citations.php" style="text-decoration: none;"><button style="background-color: #007bff; color: white; border: none; padding: 8px 12px; cursor: pointer;">View All Approved Citations</button></a>
    </div>

    <h3>Pending Submissions</h3>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Type</th>
            <th>Author</th>
            <th>Title</th>
            <th>Action</th>
        </tr>
        
        <?php
        $pending = $conn->query("SELECT * FROM Temp_Publn_Data");
        
        if ($pending->num_rows > 0) {
            while($row = $pending->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['PubID'] . "</td>";
                echo "<td>" . $row['Source_Type'] . "</td>";
                echo "<td>" . $row['Author'] . "</td>";
                echo "<td>" . $row['Title'] . "</td>";
                echo "<td>
                        <div style='display: flex; gap: 5px;'>
                            <form method='POST' style='margin:0;'>
                                <input type='hidden' name='approve_id' value='" . $row['PubID'] . "'>
                                <button type='submit' style='background-color: #28a745; color: white; padding: 6px 12px; border: none; cursor: pointer; border-radius: 3px;'>Approve</button>
                            </form>
                            <form method='POST' style='margin:0;'>
                                <input type='hidden' name='reject_id' value='" . $row['PubID'] . "'>
                                <button type='submit' style='background-color: #dc3545; color: white; padding: 6px 12px; border: none; cursor: pointer; border-radius: 3px;'>Reject</button>
                            </form>
                        </div>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5' style='text-align: center; color: #555;'>No pending submissions. All caught up!</td></tr>";
        }
        ?>
    </table>
</body>
</html>