<?php
// Database Connection
$conn = new mysqli("localhost", "root", "", "fittrack_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Form data-va vaangurom
$name = isset($_POST['name']) ? trim($_POST['name']) : 'User';
$age = isset($_POST['age']) ? $_POST['age'] : 0;
$gender = isset($_POST['gender']) ? $_POST['gender'] : 'Not Specified';

// 1. Security Check: Special characters block
if (!preg_match('/^[a-zA-Z0-9\s._-]+$/', $name)) {
    echo "<script>
            alert('Security Alert: Invalid characters in name!');
            window.location.href = 'profile.html';
          </script>";
    exit();
}

// 2. Database Duplicate Check
$check_duplicate = "SELECT * FROM users WHERE user_name = '$name'";
$result = $conn->query($check_duplicate);

if ($result && $result->num_rows > 0) {
    echo "<script>
            alert('Error: This Player Name already exists! Please choose a unique name.');
            window.location.href = 'profile.html';
          </script>";
    $conn->close();
    exit(); 
}

// 3. Insert into Database
$sql = "INSERT INTO users (user_name, user_age, user_gender) VALUES ('$name', '$age', '$gender')";
$conn->query($sql);
$conn->close();

// 🔥 Fresh User Initializer: Clear old ticks and initialize clean state
echo "<script>
        const activeUser = " . json_encode($name) . ";
        localStorage.setItem('userName', activeUser);
        
        // Reset old workout cache so new user starts completely fresh (0%)
        localStorage.removeItem('completedWorkouts_' + activeUser);
        localStorage.removeItem('completedWorkoutsList');
        localStorage.setItem('workoutProgress', '0');
        localStorage.removeItem('userBmi');
        localStorage.removeItem('userBmiStatus');
        
        window.location.href = 'workout.html';
      </script>";
exit();
?>