<?php
// students.php
require_once 'header.php';
require_once 'functions.php';

// Get all students
$students = getAllStudents();
?>

<div class="card">
    <h2><i class="fas fa-users"></i> View All Students</h2>
    
    <?php if (empty($students)): ?>
        <div class="message warning">
            <p>No students found. Please add some students first.</p>
            <a href="add_student.php" class="btn" style="margin-top: 10px;">Add Student</a>
        </div>
    <?php else: ?>
        <p>Total students: <strong><?php echo count($students); ?></strong></p>
        
        <div class="student-list">
            <?php foreach ($students as $index => $student): 
                $skillsArray = explode(', ', $student['skills'] ?? '');
            ?>
            <div class="student-item">
                <div class="student-name">
                    <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($student['name']); ?>
                </div>
                <div class="student-email">
                    <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($student['email']); ?>
                </div>
                
                <?php if (!empty($skillsArray)): ?>
                <div>
                    <strong>Skills:</strong>
                    <div class="skills-list">
                        <?php foreach ($skillsArray as $skill): ?>
                            <span class="skill-tag"><?php echo htmlspecialchars(trim($skill)); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <div style="margin-top: 10px; font-size: 0.85em; color: #888;">
                    <i class="far fa-calendar"></i> Added on: <?php echo htmlspecialchars($student['date'] ?? 'N/A'); ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div style="margin-top: 30px; text-align: center;">
            <a href="add_student.php" class="btn"><i class="fas fa-user-plus"></i> Add Another Student</a>
            <a href="index.php" class="btn btn-secondary"><i class="fas fa-home"></i> Return Home</a>
        </div>
    <?php endif; ?>
</div>

<?php
require_once 'footer.php';
?>