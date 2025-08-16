<?php

include("header.php");


// Initialize variables
$name = $email = $subject = $message = '';
$errors = [];
$success = '';

// Form submission handling
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    // Validate inputs
    if (empty($name)) {
        $errors['name'] = 'Name is required';
    }
    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format';
    }
    if (empty($subject)) {
        $errors['subject'] = 'Subject is required';
    }
    if (empty($message)) {
        $errors['message'] = 'Message is required';
    }

    // If no errors, process the form
    if (empty($errors)) {
        // Save to database (optional)
        // Example: Insert into a `contacts` table

        include('db_connect.php');
        $sql = "INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        if ($stmt->execute()) {
            $success = 'Your message has been sent successfully!';
        } else {
            $errors['database'] = 'Failed to save your message. Please try again.';
        }
        $stmt->close();
        $conn->close();


        // Send email (optional)
        // $to = 'biileprinceyennuyar5@gmail.com'; // Replace with your email
        // $headers = "From: $email\r\n";
        // $headers .= "Reply-To: $email\r\n";
        // $emailBody = "Name: $name\nEmail: $email\nSubject: $subject\nMessage: $message";
        // if (mail($to, $subject, $emailBody, $headers)) {
        //     $success = 'Your message has been sent successfully!';
        // } else {
        //     $errors['email'] = 'Failed to send your message. Please try again.';
        // }

        // Clear form fields after successful submission
        if ($success) {
            $name = $email = $subject = $message = '';
        }
    }
}

?>

<!-- Main Content -->
<main class="content">
    <h1>Contact Us</h1>

    <!-- Display Success Message -->
    <?php if ($success): ?>
        <div class="alert success">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <!-- Display Errors -->
    <?php if (!empty($errors)): ?>
        <div class="alert error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="contact-container">
        <!-- Contact Information -->
        <div class="contact-info">
            <h2>Get in Touch</h2>
            <div class="info-item">
                <h3>Headquarters</h3>
                <p>Tech Innovators Plaza</p>
                <p>123 Innovation Drive</p>
                <p>Cape Coast, CA 94025</p>
                <p>Ghana</p>
            </div>

            <div class="info-item">
                <h3>Contact Details</h3>
                <p><strong>Phone:</strong> +233 555 902 675</p>
                <p><strong>Email:</strong> contact@techinnovators.com</p>
                <p><strong>Support:</strong> support@techinnovators.com</p>
            </div>

            <div class="info-item">
                <h3>Business Hours</h3>
                <p>Monday - Friday: 9:00 AM - 6:00 PM PST</p>
                <p>Saturday: 10:00 AM - 4:00 PM PST</p>
                <p>Sunday: Closed</p>
            </div>
        </div>

        <!-- Contact Form -->
        <form class="contact-form" method="POST" action="contact.php">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="<?php echo $name; ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?php echo $email; ?>" required>
            </div>

            <div class="form-group">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" value="<?php echo $subject; ?>" required>
            </div>

            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" required><?php echo $message; ?></textarea>
            </div>

            <button type="submit" class="submit-btn">Send Message</button>
        </form>
    </div>

    <!-- Map Section -->
    <div class="map-container">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m26!1m12!1m3!1d15895.797124840225!2d-1.2907075187141621!3d5.11187749034701!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m11!3e6!4m3!3m2!1d5.1031642!2d-1.2687036!4m5!1s0xfddfed6fc798569%3A0x7531c2a02fe48636!2sUniversity%20Of%20Cape%20Coast%2C%20New%20Administration%20Block%2C%20Cape%20Coast!3m2!1d5.1154645!2d-1.2908544!5e0!3m2!1sen!2sgh!4v1738598858809!5m2!1sen!2sgh"
            width="100%"
            height="400"
            style="border:0;"
            allowfullscreen=""
            loading="lazy">
        </iframe>

    </div>
</main>

<?php
include('footer.php') ?>