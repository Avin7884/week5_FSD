<?php
// upload.php
require_once 'header.php';
require_once 'functions.php';

$message = '';
$messageType = '';
$uploadResult = null;

// Process file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['portfolio_file'])) {
    $uploadResult = uploadPortfolioFile($_FILES['portfolio_file']);
    
    if ($uploadResult['success']) {
        $message = "File uploaded successfully!<br>";
        $message .= "<strong>Original name:</strong> " . htmlspecialchars($uploadResult['original_name']) . "<br>";
        $message .= "<strong>Saved as:</strong> " . htmlspecialchars($uploadResult['filename']) . "<br>";
        $message .= "<strong>File type:</strong> " . htmlspecialchars($uploadResult['filetype']);
        $messageType = "success";
    } else {
        $message = "Upload failed: " . $uploadResult['message'];
        $messageType = "error";
    }
}
?>

<div class="card">
    <h2><i class="fas fa-file-upload"></i> Upload Portfolio File</h2>
    
    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label for="portfolio_file"><i class="fas fa-file"></i> Select Portfolio File:</label>
            <input type="file" id="portfolio_file" name="portfolio_file" class="form-control" required accept=".pdf,.jpg,.jpeg,.png">
            <small style="color: #666;">Allowed formats: PDF, JPG, PNG | Max size: 2MB</small>
        </div>
        
        <button type="submit" class="btn"><i class="fas fa-upload"></i> Upload File</button>
        <a href="index.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
    </form>
    
    <div class="upload-info">
        <h4><i class="fas fa-info-circle"></i> Upload Requirements:</h4>
        <ul>
            <li><strong>File types allowed:</strong> PDF, JPG, PNG</li>
            <li><strong>Maximum file size:</strong> 2MB</li>
            <li><strong>Storage location:</strong> <code>/uploads/</code> directory</li>
            <li><strong>File renaming:</strong> Files are automatically renamed with timestamp to avoid conflicts</li>
            <li><strong>Validation:</strong> File type and size are validated before upload</li>
        </ul>
    </div>
    
    <?php
    // List uploaded files
    $uploadedFiles = [];
    if (is_dir(UPLOAD_DIR)) {
        $files = scandir(UPLOAD_DIR);
        $uploadedFiles = array_diff($files, ['.', '..']);
    }
    
    if (!empty($uploadedFiles)): ?>
    <div style="margin-top: 30px;">
        <h3><i class="fas fa-folder-open"></i> Uploaded Files</h3>
        <ul style="list-style-type: none; margin-top: 10px;">
            <?php foreach ($uploadedFiles as $file): 
                $filepath = UPLOAD_DIR . $file;
                $filetype = mime_content_type($filepath);
                $filesize = filesize($filepath);
                $formattedSize = round($filesize / 1024, 2) . ' KB';
            ?>
            <li style="padding: 8px 0; border-bottom: 1px solid #eee;">
                <i class="fas fa-file"></i> 
                <strong><?php echo htmlspecialchars($file); ?></strong> 
                <span style="color: #666; font-size: 0.9em;">
                    (<?php echo $formattedSize; ?>, <?php echo $filetype; ?>)
                </span>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
</div>

<?php
require_once 'footer.php';
?>