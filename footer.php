<!-- footer-->
<footer class="main-footer">
    <div class="footer-container">
        <!-- Company Info -->
        <div class="footer-section">
            <h3 class="footer-heading">Tech Innovators</h3>
            <p class="footer-text">Pioneering tomorrow's technology today. Committed to excellence in software solutions and digital transformation.</p>
            <div class="company-info">
                <p><i class="fas fa-award"></i> ISO 9001 Certified</p>
                <p><i class="fas fa-shield-alt"></i> Secure & Reliable</p>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="footer-section">
            <h4 class="footer-subheading">Quick Links</h4>
            <ul class="footer-links">
                <li><a href="about.php">About Us</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="/portfolio">Portfolio</a></li>
                <li><a href="/blog">Blog</a></li>
                <li><a href="/careers">Careers</a></li>
                <li><a href="/contact">Contact</a></li>
            </ul>
        </div>

        <!-- Contact Info -->
        <div class="footer-section">
            <h4 class="footer-subheading">Contact Us</h4>
            <div class="contact-info foot">
                <p><i class="fas fa-map-marker-alt"></i> 123 Tech Valley, Silicon City, CA 94025</p>
                <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                <p><i class="fas fa-envelope"></i> contact@techinnovators.com</p>
            </div>
            <div class="newsletter">
                <input type="email" placeholder="Enter your email">
                <button class="newsletter-btn">Subscribe</button>
            </div>
        </div>

        <!-- Social Media -->
        <div class="footer-section">
            <h4 class="footer-subheading">Follow Us</h4>
            <div class="social-links">
                <a href="#" class="social-icon"><i class="fab fa-linkedin"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-github"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
            </div>
            <div class="legal-links">
                <a href="/privacy">Privacy Policy</a>
                <a href="/terms">Terms of Service</a>
                <a href="/cookies">Cookie Policy</a>
            </div>
        </div>
    </div>

    <!-- Copyright -->
    <div class="copyright">
        <p>&copy; 2023 Tech Innovators. All rights reserved. | Registered in England No. 12345678</p>
        <div class="payment-methods">
            <i class="fab fa-cc-visa"></i>
            <i class="fab fa-cc-mastercard"></i>
            <i class="fab fa-cc-paypal"></i>
            <i class="fab fa-cc-apple-pay"></i>
        </div>
    </div>
</footer>

<script>
    // Built-in alert popup
    function showAlert() {
        alert("This is an alert message!");
    }
    // Built-in confirm popup; display the response in the result area.
    function showConfirm() {
        var res = confirm("Do you confirm this action?");
        document.getElementById("result").innerText = res ? "User clicked OK." : "User clicked Cancel.";
    }
    // Built-in prompt popup; display the entered value in the result area.
    function showPrompt() {
        var name = prompt("Please enter your name:");
        if (name === null) {
            document.getElementById("result").innerText = "Prompt cancelled.";
        } else if (name.trim() === "") {
            document.getElementById("result").innerText = "No name entered.";
        } else {
            document.getElementById("result").innerText = "Hello, " + name + "!";
        }
    }
</script>

<!-- Add Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script src="script.js"></script>
</body>

</html>