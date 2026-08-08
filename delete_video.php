<?php
include 'db_connect.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // 1. Find the filename first to delete from folder
    $res = $conn->query("SELECT video_file FROM latest_videos WHERE id = $id");
    $video = $res->fetch_assoc();
    
    if ($video) {
        unlink("videos/" . $video['video_file']); // Removes the actual file
    }

    // 2. Delete from database
    $conn->query("DELETE FROM latest_videos WHERE id = $id");
}
header("Location: manage_videos.php");
?>