<?php
// =============================================
// FILE: includes/footer.php
// PURPOSE: Shared footer for all pages
// Contains brand info, quick links, support links, newsletter signup, and social media icons
// =============================================
?>

</main>

<footer style="background: #f5ede6; width: 100%; margin-top: 80px; border-top: 1px solid #e2d5cc; padding: 56px 0 32px;">
    <div style="max-width: 1580px; margin: 0 auto; padding: 0 24px;">
        
        <!-- Main Footer Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; margin-bottom: 48px;">
            
            <!-- Brand Column with Gradient Logo -->
            <div>
                <div style="margin-bottom: 20px;">
                    <span style="font-size: 28px; font-weight: 800; letter-spacing: -0.02em; background: linear-gradient(135deg, #872900 0%, #ff6b35 50%, #872900 100%); -webkit-background-clip: text; background-clip: text; color: transparent;">Chopstop</span>
                </div>
                <p style="color: #5a4a3e; font-size: 14px; line-height: 1.6; margin-bottom: 20px;">Authentic Nigerian flavors, delivered with love to your doorstep.</p>
                <!-- Social Media Icons -->
                <div style="display: flex; gap: 16px;">
                    <a href="#" target="_blank" style="color: #872900; text-decoration: none; transition: all 0.2s; display: inline-block;">
                        <img src="https://img.icons8.com/ios-filled/50/872900/instagram-new.png" alt="Instagram" style="width: 22px; height: 22px;">
                    </a>
                    <a href="#" target="_blank" style="color: #872900; text-decoration: none; transition: all 0.2s; display: inline-block;">
                        <img src="https://img.icons8.com/ios-filled/50/872900/twitterx.png" alt="Twitter" style="width: 22px; height: 22px;">
                    </a>
                    <a href="#" target="_blank" style="color: #872900; text-decoration: none; transition: all 0.2s; display: inline-block;">
                        <img src="https://img.icons8.com/ios-filled/50/872900/facebook-new.png" alt="Facebook" style="width: 22px; height: 22px;">
                    </a>
                </div>
            </div>
            
            <!-- Quick Links Column -->
            <div>
                <h4 style="margin-bottom: 20px; font-size: 14px; font-weight: 700; color: #1f1b16; letter-spacing: 0.5px;">QUICK LINKS</h4>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <a href="menu.php" style="color: #5a4a3e; text-decoration: none; font-size: 14px; transition: color 0.2s;">Menu</a>
                    <a href="#" style="color: #5a4a3e; text-decoration: none; font-size: 14px; transition: color 0.2s;">About Us</a>
                    <a href="#" style="color: #5a4a3e; text-decoration: none; font-size: 14px; transition: color 0.2s;">Blog</a>
                    <a href="#" style="color: #5a4a3e; text-decoration: none; font-size: 14px; transition: color 0.2s;">Gift Cards</a>
                </div>
            </div>
            
            <!-- Support Column -->
            <div>
                <h4 style="margin-bottom: 20px; font-size: 14px; font-weight: 700; color: #1f1b16; letter-spacing: 0.5px;">SUPPORT</h4>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <a href="#" style="color: #5a4a3e; text-decoration: none; font-size: 14px; transition: color 0.2s;">Help Center</a>
                    <a href="#" style="color: #5a4a3e; text-decoration: none; font-size: 14px; transition: color 0.2s;">Contact Us</a>
                    <a href="#" style="color: #5a4a3e; text-decoration: none; font-size: 14px; transition: color 0.2s;">Privacy Policy</a>
                    <a href="#" style="color: #5a4a3e; text-decoration: none; font-size: 14px; transition: color 0.2s;">Terms of Service</a>
                </div>
            </div>
            
            <!-- Newsletter Column -->
            <div>
                <h4 style="margin-bottom: 20px; font-size: 14px; font-weight: 700; color: #1f1b16; letter-spacing: 0.5px;">STAY UPDATED</h4>
                <p style="color: #5a4a3e; font-size: 14px; margin-bottom: 16px;">Get the latest offers and updates.</p>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <input type="email" placeholder="Your email" style="flex: 1; padding: 12px 16px; border: 1px solid #e1bfb5; border-radius: 40px; font-size: 14px; background: white;">
                    <button style="background: #872900; color: white; border: none; padding: 12px 20px; border-radius: 40px; font-weight: 600; cursor: pointer; transition: all 0.2s;">Subscribe</button>
                </div>
            </div>
        </div>
        
        <!-- Bottom Bar with Copyright and Legal Links -->
        <div style="border-top: 1px solid #e2d5cc; padding-top: 28px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px;">
            <div style="color: #5a4a3e; font-size: 13px;">
                &copy; 2025 Chopstop. Celebrating West African Heritage through Contemporary Luxury.
            </div>
            <div style="display: flex; gap: 24px;">
                <a href="#" style="color: #5a4a3e; text-decoration: none; font-size: 12px;">Privacy</a>
                <a href="#" style="color: #5a4a3e; text-decoration: none; font-size: 12px;">Terms</a>
                <a href="#" style="color: #5a4a3e; text-decoration: none; font-size: 12px;">Cookies</a>
            </div>
        </div>
        
    </div>
</footer>

<style>
/* Footer link hover effects */
footer a:hover {
    color: #872900 !important;
    text-decoration: underline !important;
}

footer button:hover {
    background: #ff6b35 !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(135,41,0,0.2);
}

/* Social icons hover animation */
footer a img {
    transition: all 0.2s ease;
}
footer a:hover img {
    transform: translateY(-3px);
    opacity: 0.8;
}
</style>

</body>
</html>