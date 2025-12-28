<?php
// setup_infinityfree.php - Create database tables on InfinityFree
$host = 'sql100.infinityfree.com';
$dbname = 'if0_40774825_vishi_db';
$username = 'if0_40774825';
$password = 'Tarshi237';

try {
    $conn = new PDO("mysql:host=$host", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Setting up database for InfinityFree...</h2>";
    
    // Create database if not exists (may not work due to permissions)
    try {
        $conn->exec("CREATE DATABASE IF NOT EXISTS $dbname");
        echo "✅ Database check complete<br>";
    } catch(PDOException $e) {
        echo "ℹ️ Database already exists or permissions issue<br>";
    }
    
    // Switch to the database
    $conn->exec("USE $dbname");
    
    // Create students table
    $sql = "CREATE TABLE IF NOT EXISTS students (
        id INT PRIMARY KEY AUTO_INCREMENT,
        first_name VARCHAR(50) NOT NULL,
        last_name VARCHAR(50) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        phone VARCHAR(20) NOT NULL,
        program_of_study VARCHAR(100) NOT NULL,
        level VARCHAR(50) NOT NULL,
        registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $conn->exec($sql);
    echo "✅ Students table created/verified<br>";
    
    // Add sample data
    $check = $conn->query("SELECT COUNT(*) as count FROM students");
    $row = $check->fetch();
    
    if ($row['count'] == 0) {
        $sample_sql = "INSERT INTO students (first_name, last_name, email, phone, program_of_study, level) VALUES
            ('John', 'Doe', 'john.doe@example.com', '1234567890', 'Computer Science', 'Level 200'),
            ('Jane', 'Smith', 'jane.smith@example.com', '0987654321', 'Business Administration', 'Level 100')";
        
        $conn->exec($sample_sql);
        echo "✅ Sample data inserted<br>";
    } else {
        echo "ℹ️ Data already exists in table<br>";
    }
    
    echo "<h3 style='color: green;'>✅ Setup completed successfully!</h3>";
    echo "<p><a href='index.php'>Go to Registration Form</a></p>";
    
} catch(PDOException $e) {
    echo "<h3 style='color: red;'>❌ Error during setup:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<p>Please check your credentials in config.php, submit.php, and view_students.php</p>";
}
?>