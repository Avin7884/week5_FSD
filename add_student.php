<?php
// add_student.php
require_once 'header.php';
require_once 'functions.php';

$message = '';
$messageType = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Get form data
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $skills = $_POST['skills'] ?? '';
        
        // Clean skills string
        $cleanedSkills = cleanSkills($skills);
        
        // Convert skills to array
        $skillsArray = explode(',', $cleanedSkills);
        
        // Trim each skill
        $skillsArray = array_map('trim', $skillsArray);
        
        // Remove empty values
        $skillsArray = array_filter($skillsArray);
        
        // Save student
        saveStudent($name, $email, $skillsArray);
        
        $message = "Student information saved successfully!";
        $messageType = "success";
        
        // Clear form
        $_POST = [];
        
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
        $messageType = "error";
    }
}
?>

<div class="card">
    <h2><i class="fas fa-user-plus"></i> Add Student Information</h2>
    
    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="name"><i class="fas fa-user"></i> Full Name:</label>
            <input type="text" id="name" name="name" class="form-control" 
                   value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" 
                   required placeholder="Enter student's full name">
        </div>
        
        <div class="form-group">
            <label for="email"><i class="fas fa-envelope"></i> Email Address:</label>
            <input type="email" id="email" name="email" class="form-control" 
                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                   required placeholder="student@example.com">
        </div>
        
        <div class="form-group">
            <label for="skills"><i class="fas fa-code"></i> Skills (comma-separated):</label>
            <textarea id="skills" name="skills" class="form-control" 
                      required placeholder="PHP, HTML, CSS, JavaScript, MySQL"><?php echo htmlspecialchars($_POST['skills'] ?? ''); ?></textarea>
            <small style="color: #666;">Separate multiple skills with commas</small>
        </div>
        
        <button type="submit" class="btn"><i class="fas fa-save"></i> Save Student</button>
        <a href="index.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
    </form>
    
    <div class="upload-info">
        <h4><i class="fas fa-lightbulb"></i> Tips:</h4>
        <ul>
            <li>Names will be automatically formatted (e.g., "john doe" becomes "John Doe")</li>
            <li>Email addresses are validated for correct format</li>
            <li>Skills can be entered with or without spaces around commas</li>
            <li>All data is saved to <code>students.txt</code> file</li>
        </ul>
    </div>
</div>

<?php
require_once 'footer.php';
?>