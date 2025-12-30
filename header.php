<?php
// header.php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portfolio Manager</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1><i class="fas fa-user-graduate"></i> Student Portfolio Manager</h1>
            <p>Manage student information and portfolio files efficiently</p>
        </header>
        
        <nav class="nav-menu">
            <a href="index.php" class="nav-btn"><i class="fas fa-home"></i> Home</a>
            <a href="add_student.php" class="nav-btn"><i class="fas fa-user-plus"></i> Add Student</a>
            <a href="upload.php" class="nav-btn"><i class="fas fa-file-upload"></i> Upload Portfolio</a>
            <a href="students.php" class="nav-btn"><i class="fas fa-users"></i> View Students</a>
        </nav>
        
        <main>