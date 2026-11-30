<?php
// Database-oda connect pandrom
$conn = new mysqli("localhost", "root", "", "fittrack_db");

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed"]));
}

// 1. Kadaisiya ulla vandha User Peru (Dashboard main greeting-kaga)
$userQuery = "SELECT user_name FROM users ORDER BY id DESC LIMIT 1";
$userResult = $conn->query($userQuery);
$userName = "Player"; 
if ($userResult && $userResult->num_rows > 0) {
    $row = $userResult->fetch_assoc();
    $userName = $row['user_name'];
}

// 2. 🔥 ALL USERS HISTORY: Database-la irundhu ella user history-aiyum line-a edukkurom! 🔥
$allUsersQuery = "SELECT user_name, user_gender FROM users ORDER BY id DESC";
$allUsersResult = $conn->query($allUsersQuery);

$historyLogs = [];

if ($allUsersResult && $allUsersResult->num_rows > 0) {
    while ($row = $allUsersResult->fetch_assoc()) {
        $name = $row['user_name'];
        $gender = $row['user_gender'];

        // Male/Female poruthu icon matrum color automatic-a maarum
        $icon = ($gender == "Female") ? "👩‍🚀" : "👨‍🚀";
        $color = ($gender == "Female") ? "#f43f5e" : "#38bdf8";

        $historyLogs[] = [
            "icon" => $icon,
            "title" => $name,
            "desc" => "Profile Initialized ($gender)",
            "time" => "Registered",
            "color" => $color
        ];
    }
} else {
    // Database empty-ah irundha fallback
    $historyLogs[] = [
        "icon" => "⚡",
        "title" => "No History",
        "desc" => "Database empty",
        "time" => "0s",
        "color" => "#cbd5e1"
    ];
}

// Data-va JSON format-la HTML-kku anuppurom
echo json_encode([
    "userName" => $userName,
    "logs" => $historyLogs
]);

$conn->close();
?>