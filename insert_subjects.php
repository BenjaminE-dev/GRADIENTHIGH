<?php
require_once "_db.php"; // your DB connection

$subjects = [
    // 🏫 PRIMARY SCHOOL
    "English Language",
    "Mathematics",
    "Phonics",
    "Number Work",
    "Health Habits",
    "Social Habits",
    "Nature Study",
    "Environmental Studies",
    "Rhymes and Songs",
    "Handwriting",
    "Drawing",
    "Colouring",
    "Storytelling",
    "Creative Art",
    "Craft",

    // 🧍‍♂️ JUNIOR SECONDARY
    "Physical and Health Education",
    "Religious Studies",
    "Christian Religious Studies",
    "Islamic Religious Studies",
    "Computer Studies",
    "ICT",
    "French",
    "Basic Science",
    "Basic Technology",
    "Social Studies",
    "Civic Education",
    "Cultural and Creative Arts",
    "Agricultural Science",
    "Home Economics",
    "Verbal Reasoning",
    "Quantitative Reasoning",
    "Business Studies",
    "Trade and Entrepreneurship",

    // ⚗️ SCIENCE
    "Physics",
    "Chemistry",
    "Biology",
    "Further Mathematics",
    "Geography",
    "Technical Drawing",

    // 🎭 ARTS
    "Literature in English",
    "Government",
    "History",
    "Fine Arts",
    "Music",
    "Theatre Arts",

    // 💼 COMMERCIAL
    "Economics",
    "Financial Accounting",
    "Commerce",
    "Office Practice",
    "Typewriting",
    "Shorthand",
    "Marketing",
    "Bookkeeping",
    "Business Studies",

    // ⚙️ TECHNICAL & VOCATIONAL
    "Metalwork",
    "Woodwork",
    "Basic Electricity",
    "Electronics",
    "Building Construction",
    "Auto Mechanics",
    "Animal Husbandry",
    "Fisheries",
    "Garment Making",
    "Photography",
    "Painting and Decoration",
    "Printing Craft Practice",
    "Catering and Craft Practice",
    "Carpentry and Joinery",
    "Plumbing and Pipefitting",
    "Electrical Installation and Maintenance"
];

// Define category mapping by keyword
function categorizeSubject($subject) {
    $primary = ["Phonics", "Number Work", "Health Habits", "Social Habits", "Nature Study", "Environmental Studies", "Rhymes", "Handwriting", "Drawing", "Colouring", "Storytelling", "Creative Art", "Craft"];
    $junior = ["Basic", "Home Economics", "Business Studies", "Civic", "Cultural", "Verbal", "Quantitative"];
    $science = ["Physics", "Chemistry", "Biology", "Mathematics", "Further", "Geography", "Technical"];
    $arts = ["Literature", "Government", "History", "Fine", "Music", "Theatre", "Christian", "Islamic", "Religious"];
    $commercial = ["Economics", "Accounting", "Commerce", "Office", "Marketing", "Bookkeeping", "Typewriting", "Shorthand"];
    $vocational = ["Mechanics", "Metalwork", "Woodwork", "Electrical", "Electronics", "Building", "Fisheries", "Garment", "Photography", "Painting", "Printing", "Catering", "Carpentry", "Plumbing"];

    foreach ($primary as $word) if (stripos($subject, $word) !== false) return "Primary";
    foreach ($junior as $word) if (stripos($subject, $word) !== false) return "Junior Secondary";
    foreach ($science as $word) if (stripos($subject, $word) !== false) return "Science";
    foreach ($arts as $word) if (stripos($subject, $word) !== false) return "Arts";
    foreach ($commercial as $word) if (stripos($subject, $word) !== false) return "Commercial";
    foreach ($vocational as $word) if (stripos($subject, $word) !== false) return "Vocational";

    // Default if nothing matches
    return "General";
}

// Prepare insert
$stmt = $conn->prepare("INSERT INTO subjects (subject_name, category) VALUES (?, ?)");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

foreach ($subjects as $subject) {
    $category = categorizeSubject($subject);
    $stmt->bind_param("ss", $subject, $category);

    if ($stmt->execute()) {
        echo "✅ Inserted: $subject → $category<br>";
    } else {
        echo "❌ Error inserting $subject: " . $stmt->error . "<br>";
    }
}

$stmt->close();
$conn->close();

echo "<br>✅ All subjects inserted successfully!";
?>
