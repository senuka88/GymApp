<?php
include 'dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);

   
    if (empty(trim($title))) {
        echo "<script>alert('Please enter a blog title.'); window.history.back();</script>";
        exit;
    }

    if (strlen($title) > 100) {
        echo "<script>alert('Title is too long!'); window.history.back();</script>";
        exit;
    }

    if (empty(trim($author))) {
        echo "<script>alert('Please enter the author name.'); window.history.back();</script>";
        exit;
    }

    if (strlen($author) > 50) {
        echo "<script>alert('Author name is too long!'); window.history.back();</script>";
        exit;
    }

    if (empty(trim($content))) {
        echo "<script>alert('Please enter the blog content.'); window.history.back();</script>";
        exit;
    }

    if (strlen($content) > 1000) {
        echo "<script>alert('Content is too long!'); window.history.back();</script>";
        exit;
    }

 
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == UPLOAD_ERR_OK) {
        $img = $_FILES["image"];
        $img_tmp_name = $img['tmp_name'];

        $allowed_mime_types = [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
            'image/bmp'
        ];

    
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $img_tmp_name);
        finfo_close($finfo);

      
        if (!in_array($mime_type, $allowed_mime_types)) {
            echo "<script>alert('Uploaded file is not a valid image. Only JPEG, PNG, GIF, WebP, and BMP are allowed.'); window.history.back();</script>";
            exit;
        }

        $file_extension = strtolower(pathinfo($img['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
        if (!in_array($file_extension, $allowed_extensions)) {
            echo "<script>alert('Invalid image extension. Only JPG, JPEG, PNG, GIF, WebP, and BMP are allowed.'); window.history.back();</script>";
            exit;
        }

       
        $sanitized_title = preg_replace('/[^A-Za-z0-9\-]/', '_', $title);
        $sanitized_author = preg_replace('/[^A-Za-z0-9\-]/', '_', $author);
        $file_path = "images/blogs_image/" . $sanitized_title . "_" . $sanitized_author . "_" . time() . "." . $file_extension;

        // Ensure the directory exists
        $upload_dir = "images/blogs_image/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // Move the uploaded file
        if (move_uploaded_file($img_tmp_name, $file_path)) {
            $sql = "INSERT INTO blogs (title, author, content, image) 
                    VALUES ('$title', '$author', '$content', '$file_path')";

            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('Blog submitted successfully!'); window.location.href='blogs.php';</script>";
            } else {
                echo "Error: " . $conn->error;
            }
        } else {
            echo "<script>alert('Failed to upload the image. Please check directory permissions or file size limits.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('No image uploaded or there was an upload error.'); window.history.back();</script>";
        exit;
    }

    $conn->close();
}
?>
