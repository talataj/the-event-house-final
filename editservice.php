<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Service - The Event House</title>
    <link rel="stylesheet" href="style.css?v=15">
</head>
<body class="add-service-page">

<header class="service-page-header">
    <a class="service-brand" href="index.php">The Event House</a>
    <a href="providerdashboard.php">&larr; Back to Dashboard</a>
</header>

<!-- Edit Service: image and form layout -->
<main class="service-editor">
    <img class="service-editor-photo" src="images/event-hero.png"
         alt="Garden reception decorated with ivory flowers and candles">

    <div class="service-editor-content">
        <h1>Edit Service</h1>
        <p class="service-editor-intro">Update your service information.</p>

<form class="service-form" aria-describedby="service-save-note">
    <div class="service-field">
    <label for="service-name">Service Name</label>
    <input type="text" id="service-name" name="service_name" value="Wedding Photography" required>
    </div>

    <div class="service-field">
    <label for="service-type">Service Type</label>
    <select id="service-type" name="service_type" required>
        <option value="">Choose a service type</option>
        <option value="photography" selected>Photography</option>
        <option value="music">DJ &amp; Music</option>
        <option value="decoration">Decoration</option>
        <option value="catering">Catering</option>
        <option value="planning">Event Planning</option>
    </select>
    </div>

    <div class="service-field service-field-wide">
    <label for="service-description">Description</label>
    <textarea id="service-description" name="description"
              rows="4" required>Photography for weddings and events.</textarea>
    </div>

    <div class="service-field">
    <label for="service-price">Price (ILS)</label>
    <input type="number" id="service-price" name="price"
           min="0" step="0.01" value="2500" required>
    </div>

    <div class="service-field">
        <label for="service-image">Service Image</label>
        <input type="file" id="service-image" name="service_image" accept="image/*">
    </div>

    <div class="service-form-actions service-field-wide">
        <button type="button" disabled>Save Changes</button>
        <a href="providerdashboard.php">Cancel</a>
        <p id="service-save-note">Sample service preview. Changes are not saved yet.</p>
    </div>
</form>
    </div>
</main>

</body>
</html>
