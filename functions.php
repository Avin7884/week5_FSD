<?php
// functions.php
require_once 'config.php';

/**
 * Format student name (capitalize first letters)
 */
function formatName($name) {
    $name = trim($name);
    $name = ucwords(strtolower($name));
    return $name;
}

/**
 * Validate email address
 */
function validateEmail($email) {
    $email = trim($email);
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return $email;
    }
    return false;
}

/**
 * Clean and format skills string
 */
function cleanSkills($string) {
    $string = trim($string);
    $string = preg_replace('/\s*,\s*/', ',', $string); // Remove spaces around commas
    return $string;
}

/**
 * Save student data to file
 */
function saveStudent($name, $email, $skillsArray) {
    try {
        if (empty($name) || empty($email) || empty($skillsArray)) {
            throw new Exception("All fields are required");
        }
        
        $formattedName = formatName($name);
        $validatedEmail = validateEmail($email);
        
        if (!$validatedEmail) {
            throw new Exception("Invalid email address");
        }
        
        $skillsString = implode(", ", $skillsArray);
        $studentData = [
            'name' => $formattedName,
            'email' => $validatedEmail,
            'skills' => $skillsString,
            'date' => date('Y-m-d H:i:s')
        ];
        
        $dataLine = json_encode($studentData) . PHP_EOL;
        
        $result = file_put_contents(STUDENTS_FILE, $dataLine, FILE_APPEND | LOCK_EX);
        
        if ($result === false) {
            throw new Exception("Failed to save student data");
        }
        
        return true;
        
    } catch (Exception $e) {
        throw new Exception("Error saving student: " . $e->getMessage());
    }
}

/**
 * Upload portfolio file with validation
 */
function uploadPortfolioFile($file) {
    try {
        // Check if file was uploaded without errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("File upload error: " . $file['error']);
        }
        
        // Check file size (max 2MB)
        $maxSize = 2 * 1024 * 1024; // 2MB in bytes
        if ($file['size'] > $maxSize) {
            throw new Exception("File size exceeds 2MB limit");
        }
        
        // Check file type
        $allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
        $fileType = mime_content_type($file['tmp_name']);
        
        if (!in_array($fileType, $allowedTypes)) {
            throw new Exception("Only JPG, PNG, and PDF files are allowed");
        }
        
        // Get file extension
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        
        // Generate unique filename using string functions
        $originalName = pathinfo($file['name'], PATHINFO_FILENAME);
        $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $originalName);
        $timestamp = time();
        $newFilename = $safeName . '_' . $timestamp . '.' . strtolower($ext);
        
        // Move file to uploads directory
        $destination = UPLOAD_DIR . $newFilename;
        
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new Exception("Failed to move uploaded file");
        }
        
        return [
            'success' => true,
            'filename' => $newFilename,
            'original_name' => $file['name'],
            'filepath' => $destination,
            'filetype' => $fileType
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}

/**
 * Get all students from file
 */
function getAllStudents() {
    $students = [];
    
    if (!file_exists(STUDENTS_FILE) || filesize(STUDENTS_FILE) == 0) {
        return $students;
    }
    
    $lines = file(STUDENTS_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    foreach ($lines as $line) {
        $studentData = json_decode($line, true);
        if ($studentData) {
            $students[] = $studentData;
        }
    }
    
    return $students;
}
?>