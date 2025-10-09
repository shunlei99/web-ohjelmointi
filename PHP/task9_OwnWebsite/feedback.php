<?php include 'header.php'; ?>

<h2>Customer Feedback</h2>

<form action="send_feedback.php" method="post">
    <label for="name">Name:</label><br>
    <input type="text" name="name" id="name" required><br><br>

    <label for="email">Email:</label><br>
    <input type="email" name="email" id="email" required><br><br>

    <label for="rating">Rating:</label><br>
    <select name="rating" id="rating">
        <option value="5">Excellent</option>
        <option value="4">Good</option>
        <option value="3">Average</option>
        <option value="2">Poor</option>
        <option value="1">Terrible</option>
    </select><br><br>

    <label for="feedback">Feedback:</label><br>
    <textarea name="feedback" id="feedback" rows="5" required></textarea><br><br>

    <input type="checkbox" name="subscribe" value="yes"> Subscribe to newsletter<br><br>

    <input type="submit" value="Submit Feedback">
</form>

<?php include 'footer.php'; ?>
