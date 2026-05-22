<?php
include "_db.php"; // database connection

// Add Event
if (isset($_POST['addEvent'])) {
    $title = trim($_POST['eventTitle']);
    $event_date = trim($_POST['eventDate']);
    $description = trim($_POST['eventDescription']);

    if ($title && $event_date && $description) {
        $stmt = $conn->prepare("INSERT INTO events 
        (eventTitle, eventDate, eventDescription)
         VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $event_date, $description );
        $stmt->execute();
        header("Location: admin-dashboard.php?success=1");
        exit;
    }
    
}

// Approve Event
// if (isset($_GET['approve'])) {
//     $id = intval($_GET['approve']);
//     $conn->query("UPDATE events SET Status='approved' WHERE id=$id");
//     header("Location: admin-dashboard.php?approved=1");
//     exit;
// }

