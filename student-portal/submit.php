<?php
// Database configuration - FOR INFINITYFREE
$host = 'sql100.infinityfree.com';          // Your InfinityFree host
$dbname = 'if0_40774825_vishi_db';          // Your database name
$username = 'if0_40774825';                 // Your database username
$password = 'Tarshi237';                    // Your vPanel password

try {
    // Create connection
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Validate and sanitize inputs
        $first_name = trim($_POST['first_name']);
        $last_name = trim($_POST['last_name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $program_of_study = trim($_POST['program_of_study']);
        $level = trim($_POST['level']);
        
        // Basic validation
        if (empty($first_name) || empty($last_name) || empty($email) || empty($phone) || empty($program_of_study) || empty($level)) {
            header("Location: index.php?error=All fields are required");
            exit();
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header("Location: index.php?error=Invalid email format");
            exit();
        }
        
        // Prepare SQL statement to prevent SQL injection
        $sql = "INSERT INTO students (first_name, last_name, email, phone, program_of_study, level) 
                VALUES (:first_name, :last_name, :email, :phone, :program_of_study, :level)";
        
        $stmt = $conn->prepare($sql);
        
        // Bind parameters
        $stmt->bindParam(':first_name', $first_name);
        $stmt->bindParam(':last_name', $last_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':program_of_study', $program_of_study);
        $stmt->bindParam(':level', $level);
        
        // Execute query
        if ($stmt->execute()) {
            header("Location: index.php?success=true");
            exit();
        } else {
            header("Location: index.php?error=Registration failed. Please try again.");
            exit();
        }
   }
} catch(PDOException $e) {
    // Handle database connection errors
    $error_message = "Connection failed: " . $e->getMessage();
    header("Location: index.php?error=" . urlencode($error_message));
    exit();
}

// Close connection
$conn = null;
?>