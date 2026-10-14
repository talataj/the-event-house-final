<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - The Event House</title>
    <link rel="stylesheet" href="style.css?v=14">
</head>
<body class="add-service-page">

<h1>Edit Profile</h1>
<a href="providerdashboard.php">Back to Dashboard</a>

<!-- Edit professional profile: sample data -->
<form>
    <label for="business-name">Business Name</label>
    <input type="text" id="business-name" name="business_name"
           value="Arkan Photography" required>
    <br><br>

    <label for="description">Description</label>
    <textarea id="description" name="description"
              rows="4" required>Photography for weddings and events.</textarea>

    <br><br>

    <label for="profile-image">Profile Image</label>
    <input type="file" id="profile-image" name="profile_image"
           accept="image/*">
    <br><br>

    <button type="button" disabled>Save Changes</button>
</form>

</body>
</html>
