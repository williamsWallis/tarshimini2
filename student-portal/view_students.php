<?php
// Database configuration - FOR INFINITYFREE
$host = 'sql100.infinityfree.com';          // Your InfinityFree host
$dbname = 'if0_40774825_vishi_db';          // Your database name
$username = 'if0_40774825';                 // Your database username
$password = 'Tarshi237';                    // Your vPanel password

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Handle search functionality
    $search = '';
    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $_GET['search'];
        $sql = "SELECT * FROM students 
                WHERE first_name LIKE :search 
               OR last_name LIKE :search 
                OR email LIKE :search 
                OR program_of_study LIKE :search 
                OR level LIKE :search 
                ORDER BY registration_date DESC";
        $stmt = $conn->prepare($sql);
        $search_term = "%$search%";
        $stmt->bindParam(':search', $search_term);
    } else { 
        $sql = "SELECT * FROM students ORDER BY registration_date DESC";
        $stmt = $conn->prepare($sql);
    }
    
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    $error_message = "Connection failed: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vishi Higher Institute - Student Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        .table-responsive {
           max-height: 500px;
            overflow-y: auto;
        }
    </style>
</head>
<body class="gradient-bg">
    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-lg">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h2 class="mb-0">Student Records</h2>
                        <a href="index.php" class="btn btn-success">Back to Registration</a>
                   </div>
                    <div class="card-body">
                        <!-- Search Form -->
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <form method="GET" action="view_students.php">
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="search" 
                                               placeholder="Search by name, email, or program..." 
                                               value="<?php echo htmlspecialchars($search); ?>">
                                        <button class="btn btn-outline-success" type="submit">Search</button>
                                        <?php if(!empty($search)): ?>
                                            <a href="view_students.php" class="btn btn-outline-secondary">Clear</a>
                                        <?php endif; ?>
                                   </div>
                                </form>
                            </div>
                            <div class="col-md-4 text-md-end mt-2 mt-md-0">
                                <span class="badge bg-success fs-6">
                                    Total Students: <?php echo count($students); ?>
                                </span>
                            </div>
                        </div>
                        
                        <!-- Students Table -->
                       <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                       <th>Program of Study</th>
                                       <th>Level</th>
                                        <th>Registration Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(count($students) > 0): ?>
                                        <?php foreach($students as $student): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($student['id']); ?></td>
                                                <td><?php echo htmlspecialchars($student['first_name']); ?></td>
                                                <td><?php echo htmlspecialchars($student['last_name']); ?></td>
                                                <td><?php echo htmlspecialchars($student['email']); ?></td>
                                                <td><?php echo htmlspecialchars($student['phone']); ?></td>
                                               <td>
                                                    <span class="badge bg-success">
                                                        <?php echo htmlspecialchars($student['program_of_study']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-secondary">
                                                        <?php echo htmlspecialchars($student['level']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php 
                                                        $date = new DateTime($student['registration_date']);
                                                        echo $date->format('M d, Y h:i A');
                                                    ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center">
                                                <?php if(!empty($search)): ?>
                                                    No students found matching "<?php echo htmlspecialchars($search); ?>"
                                                <?php else: ?>
                                                    No students registered yet.
                                                <?php endif; ?>
                                            </td>
                                       </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-center">
                        <small class="text-muted">
                            Showing <?php echo count($students); ?> record(s)
                            <?php if(!empty($search)): ?>
                                for search: "<?php echo htmlspecialchars($search); ?>"
                            <?php endif; ?>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Close connection
if(isset($conn)) {
    $conn = null;
}
?>