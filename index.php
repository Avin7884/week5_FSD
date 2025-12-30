<?php
// index.php
require_once 'header.php';
?>

<div class="card">
    <h2><i class="fas fa-home"></i> Welcome to Student Portfolio Manager</h2>
    
    <p>This application allows you to manage student information and their portfolio files efficiently.</p>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 30px;">
        <div class="card" style="background-color: #f0f7ff;">
            <h3 style="color: #2575fc;"><i class="fas fa-user-plus"></i> Add Student</h3>
            <p>Add new student information including name, email, and skills.</p>
            <a href="add_student.php" class="btn" style="margin-top: 15px; display: inline-block;">Go to Add Student</a>
        </div>
        
        <div class="card" style="background-color: #f0fff4;">
            <h3 style="color: #28a745;"><i class="fas fa-file-upload"></i> Upload Portfolio</h3>
            <p>Upload student portfolio files (PDF, JPG, PNG, max 2MB).</p>
            <a href="upload.php" class="btn" style="margin-top: 15px; display: inline-block; background-color: #28a745;">Go to Upload</a>
        </div>
        
        <div class="card" style="background-color: #fff8f0;">
            <h3 style="color: #fd7e14;"><i class="fas fa-users"></i> View Students</h3>
            <p>View all registered students and their skills.</p>
            <a href="students.php" class="btn" style="margin-top: 15px; display: inline-block; background-color: #fd7e14;">Go to View Students</a>
        </div>
    </div>
    
    <div class="upload-info" style="margin-top: 30px;">
        <h4><i class="fas fa-info-circle"></i> Application Features:</h4>
        <ul style="margin-top: 10px; padding-left: 20px;">
            <li>Add student information with validation</li>
            <li>Upload portfolio files with size and type restrictions</li>
            <li>View all students in a clean, organized list</li>
            <li>Error handling for all operations</li>
            <li>Responsive design for mobile devices</li>
            <li>File handling with proper directory management</li>
        </ul>
    </div>
</div>

<?php
require_once 'footer.php';
?>