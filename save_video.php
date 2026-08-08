<?php
include 'db_connect.php';

// Check if the file is too huge (XAMPP empties POST if it exceeds the limit)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && empty($_POST) && $_SERVER['CONTENT_LENGTH'] > 0) {
    die("<div style='font-family:sans-serif; padding:20px; color:#721c24; background:#f8d7da; border:1px solid #f5c6cb; border-radius:5px; margin:20px; text-align:center;'>
            <strong>Upload Error:</strong> The file is too huge! <br> 
            The maximum size allowed is 40MB. Please use a smaller clip.
            <br><br><a href='add_video.php' style='color:#721c24; font-weight:bold;'>← Go Back</a>
         </div>");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $youtube_url = $conn->real_escape_string($_POST['youtube_url']);
    
    // Get the original name and sanitize it (remove spaces and special characters)
    $original_name = $_FILES['video_file']['name'];
    $clean_name = preg_replace("/[^a-zA-Z0-9._]/", "_", $original_name);
    
    // Add a unique timestamp to prevent file overwriting
    $video_name = time() . "_" . $clean_name;
    $target = "videos/" . $video_name;

    if (move_uploaded_file($_FILES['video_file']['tmp_name'], $target)) {
        // Updated INSERT to include youtube_url
        $sql = "INSERT INTO latest_videos (title, video_file, youtube_url) 
                VALUES ('$title', '$video_name', '$youtube_url')";
        
        if ($conn->query($sql) === TRUE) {
            header("Location: manage_videos.php");
            exit();
        } else {
            echo "Database Error: " . $conn->error;
        }
    } else {
        echo "File Upload Failed. Check if the 'videos' folder exists and is writable.";
    }
}
?>