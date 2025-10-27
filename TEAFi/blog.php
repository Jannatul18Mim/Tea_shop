<!DOCTYPE html>
<html>
<head>
    <title>Tea Blog</title>
    <link rel="stylesheet" href="blog.css">
</head>
<body class="container">
    <h1>🫖 Tea Lovers Blog</h1>

    <!-- Blog Submission Form -->
     <div class="form">
    <form action="blog_submit.php" method="POST">
        <label for="upload">Blog:</label>
        <textarea name="upload" placeholder="Write your tea blog here..." required></textarea>
        <br>
        <button type="submit">Submit</button>
    </form>
</div>

   
<footer>
        <a href="index.php" class="back-link">Back to Home</a>
</footer>
 <hr>
    <!-- Blog Display Section -->
    <div id="blog-section">
        <?php include 'blog_show.php'; ?>
    </div>

</body>
</html>
