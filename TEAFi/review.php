<!DOCTYPE html>
<html>
<head>
    <title>Customer Reviews</title>
    <link rel="stylesheet" href="review.css"> 
</head>
<body class="container">
    <h1>💬 Customer Reviews</h1>

     <div class="review-form">
    <form action="review_submit.php" method="POST">
        <label for="name">Your name:</label>
        <textarea name="name" placeholder="Write your name.." required></textarea>
        
        <label for="review">Your Review:</label>
        <textarea name="review" placeholder="Write your review..." required></textarea>
        <br>

        <label for="stars">Rate us (1–5):</label><br>
        <select name="stars" id="stars" required>
            <option value="">Select</option>
            <option value="5">5 - Excellent</option>
            <option value="4">4 - Very Good</option>
            <option value="3">3 - Good</option>
            <option value="2">2 - Fair</option>
            <option value="1">1 - Poor</option>
        </select><br>
        <button type="submit">Submit Review</button>
    </form>
</div>

<footer>
        <a href="index.php" class="back-link">Back to Home</a>
</footer>
    <hr>

 
    <div id="review-section">
        <?php include 'review_show.php'; ?>
    </div>
</body>
</html>
