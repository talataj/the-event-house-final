<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Review - The Event House</title>
</head>
<body>

<h1>Write a Review</h1>
<a href="clientdashboard.php">Back to Dashboard</a>

<!-- Review form: sample completed booking -->
<form>
    <label for="booking">Booking</label>
    <select id="booking" name="booking" required>
        <option value="">Choose a completed booking</option>
        <option value="sample-booking">Arkan Photography — Wedding Photography</option>
    </select>
    <br><br>

    <label for="rating">Rating</label>
    <select id="rating" name="rating" required>
        <option value="">Choose a rating</option>
        <option value="1">1 / 5</option>
        <option value="2">2 / 5</option>
        <option value="3">3 / 5</option>
        <option value="4">4 / 5</option>
        <option value="5">5 / 5</option>
    </select>
    <br><br>

    <label for="comment">Your Comment</label>
    <textarea id="comment" name="comment"
              rows="4" placeholder="Tell us about your experience"
              required></textarea>
    <br><br>

    <button type="button" disabled>Submit Review</button>
    <p>Preview only. Reviews are not saved yet.</p>
</form>

</body>
</html>
