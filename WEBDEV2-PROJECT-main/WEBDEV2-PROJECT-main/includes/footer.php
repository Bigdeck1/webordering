    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-info">
                <h3>Pastil-<span style="color: var(--green-light)">an</span></h3>
                <p>Authentic Filipino comfort food served with love and tradition. Since 2025.</p>
            </div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <a href="index.php">Home</a>
                <a href="menu.php">Menu</a>
                <a href="#story">Our Story</a>
            </div>
            <div class="footer-contact" id="contact">
                <h4>Connect With Us</h4>
                <p>📍 Matina, Davao City, Philippines</p>
                <p>📞 +63 912 345 6789</p>
                <p>📧 hello@pastilan.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2025 Pastil-an. All rights reserved. Built with ❤️ in Davao.
        </div>
    </footer>

    <style>
    .footer {
        background: var(--green-dark);
        color: var(--white);
        padding: 80px 5% 40px;
        margin-top: 100px;
    }
    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 40px;
    }
    .footer h3 { font-size: 1.8rem; margin-bottom: 20px; color: var(--white); }
    .footer h4 { color: var(--yellow); margin-bottom: 20px; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem; }
    .footer p, .footer a { color: rgba(255, 255, 255, 0.7); font-size: 0.95rem; line-height: 1.8; margin-bottom: 10px; display: block; }
    .footer a:hover { color: var(--yellow); }
    .footer-bottom {
        text-align: center; margin-top: 60px; padding-top: 30px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 0.85rem; color: rgba(255, 255, 255, 0.5);
    }
    </style>

    <!-- Global JS -->
    <script src="assets/js/main.js"></script>
    <?php if (isset($extraJS)): ?>
        <script src="assets/js/<?php echo $extraJS; ?>"></script>
    <?php endif; ?>
</body>
</html>
