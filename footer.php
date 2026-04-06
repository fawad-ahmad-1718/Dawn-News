<?php
// PHP: current year auto-updates — never manually change "© 2026" again
$currentYear = date("Y");
?>
 
<!-- ════════════════════════════════════════════════
     DAWN NEWS FOOTER  (footer.php)
     Bootstrap 5 dark footer — included on all pages
     ════════════════════════════════════════════════ -->
 
<style>
    /* Footer-specific styles */
    .site-footer {
        background-color: #0d0d0d;
        color: rgba(255,255,255,0.75);
        font-family: 'Source Sans 3', sans-serif;
        border-top: 4px solid var(--dawn-red);
        margin-top: 60px;
    }
    .site-footer .footer-brand {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 900;
        color: var(--dawn-red);
        text-decoration: none;
        line-height: 1;
    }
    .site-footer .footer-tagline {
        font-size: 0.75rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: rgba(255,255,255,0.4);
        margin-top: 4px;
    }
    .site-footer h6 {
        color: #fff;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        margin-bottom: 16px;
        padding-bottom: 8px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .site-footer ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .site-footer ul li {
        margin-bottom: 7px;
    }
    .site-footer ul li a {
        color: rgba(255,255,255,0.6);
        text-decoration: none;
        font-size: 0.875rem;
        transition: color 0.2s;
    }
    .site-footer ul li a:hover {
        color: var(--dawn-red);
    }
    .footer-divider {
        border-color: rgba(255,255,255,0.08);
        margin: 0;
    }
    .footer-bottom {
        background: #080808;
        padding: 16px 0;
        font-size: 0.8rem;
        color: rgba(255,255,255,0.4);
    }
    .footer-bottom a {
        color: rgba(255,255,255,0.55);
        text-decoration: none;
        margin: 0 8px;
        transition: color 0.2s;
    }
    .footer-bottom a:hover { color: var(--dawn-red); }
    .footer-social a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,0.15);
        color: rgba(255,255,255,0.6);
        font-size: 0.9rem;
        margin-right: 6px;
        text-decoration: none;
        transition: background 0.2s, color 0.2s, border-color 0.2s;
    }
    .footer-social a:hover {
        background: var(--dawn-red);
        border-color: var(--dawn-red);
        color: #fff;
    }
    .newsletter-input {
        background: rgba(255,255,255,0.07);
        border: 1px solid rgba(255,255,255,0.15);
        color: #fff;
        border-radius: 2px 0 0 2px;
        font-size: 0.83rem;
        padding: 8px 12px;
        width: 100%;
    }
    .newsletter-input::placeholder { color: rgba(255,255,255,0.35); }
    .newsletter-input:focus {
        outline: none;
        border-color: var(--dawn-red);
        background: rgba(255,255,255,0.1);
    }
    .newsletter-btn {
        background: var(--dawn-red);
        border: none;
        color: #fff;
        padding: 8px 16px;
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 0 2px 2px 0;
        white-space: nowrap;
        cursor: pointer;
        transition: background 0.2s;
    }
    .newsletter-btn:hover { background: #a00d24; }
</style>
 
<footer class="site-footer pt-5">
    <div class="container">
        <div class="row g-4 pb-4">
 
            <!-- Col 1: Brand & About -->
            <div class="col-lg-4 col-md-6">
                <a href="index.php" class="footer-brand">Dawn</a>
                <div class="footer-tagline">Est. 1947 · Pakistan's Premier English Daily</div>
                <p class="mt-3" style="font-size:0.875rem; line-height:1.7; color:rgba(255,255,255,0.5);">
                    Dawn is Pakistan's largest English-language newspaper, providing trusted,
                    independent journalism since independence. We are committed to accuracy,
                    fairness, and the public interest.
                </p>
                <!-- Social Icons -->
                <div class="footer-social mt-3">
                    <a href="#" title="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" title="Twitter/X"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" title="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" title="YouTube"><i class="bi bi-youtube"></i></a>
                    <a href="#" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
 
            <!-- Col 2: Sections -->
            <div class="col-lg-2 col-md-3 col-6">
                <h6>Sections</h6>
                <ul>
                    <li><a href="#">Pakistan</a></li>
                    <li><a href="#">World</a></li>
                    <li><a href="#">Business</a></li>
                    <li><a href="#">Sports</a></li>
                    <li><a href="#">Technology</a></li>
                    <li><a href="#">Entertainment</a></li>
                    <li><a href="#">Health</a></li>
                    <li><a href="#">Opinion</a></li>
                </ul>
            </div>
 
            <!-- Col 3: Company -->
            <div class="col-lg-2 col-md-3 col-6">
                <h6>Company</h6>
                <ul>
                    <li><a href="#">About Dawn</a></li>
                    <li><a href="#">Editorial Team</a></li>
                    <li><a href="#">Advertise</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Dawn Events</a></li>
                    <li><a href="#">Archives</a></li>
                </ul>
            </div>
 
            <!-- Col 4: Newsletter -->
            <div class="col-lg-4 col-md-6">
                <h6>Newsletter</h6>
                <p style="font-size:0.85rem; color:rgba(255,255,255,0.5); margin-bottom:14px;">
                    Get the top stories delivered to your inbox every morning.
                </p>
                <div class="d-flex">
                    <input type="email" class="newsletter-input" placeholder="Your email address">
                    <button class="newsletter-btn">Subscribe</button>
                </div>
 
                <!-- App Download Badges -->
                <div class="mt-4">
                    <p style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.1em; color:rgba(255,255,255,0.35); margin-bottom:10px;">Download the App</p>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="#" style="background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.12); border-radius:4px; padding:7px 14px; text-decoration:none; color:rgba(255,255,255,0.7); font-size:0.78rem; display:flex; align-items:center; gap:6px;">
                            <i class="bi bi-apple" style="font-size:1rem;"></i> App Store
                        </a>
                        <a href="#" style="background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.12); border-radius:4px; padding:7px 14px; text-decoration:none; color:rgba(255,255,255,0.7); font-size:0.78rem; display:flex; align-items:center; gap:6px;">
                            <i class="bi bi-google-play" style="font-size:1rem;"></i> Google Play
                        </a>
                    </div>
                </div>
            </div>
 
        </div><!-- /row -->
    </div>
 
    <hr class="footer-divider">
 
    <!-- ── Copyright Bar — PHP auto-updates the year ── -->
    <div class="footer-bottom">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <!-- PHP date("Y") means the year NEVER goes stale -->
                &copy; <?php echo $currentYear; ?> Dawn Media Group. All rights reserved.
            </div>
            <div>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Use</a>
                <a href="#">Cookie Policy</a>
                <a href="#">Accessibility</a>
            </div>
        </div>
    </div>
 
</footer>
 
<!-- Bootstrap 5 JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 
</body>
</html>
<!-- END footer.php -->