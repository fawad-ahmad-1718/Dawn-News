<?php
/*
 * ════════════════════════════════════════════════════
 *  index.php  —  Dawn News Portal Homepage
 * ════════════════════════════════════════════════════
 *
 *  DRY PRINCIPLE IN ACTION:
 *  Instead of copy-pasting <nav> and <footer> into
 *  500 files, we use require_once to pull them in.
 *  Change header.php ONCE → all 500 pages update.
 *
 *  require_once is preferred over include because it
 *  throws a fatal error if the file is missing,
 *  preventing a broken page from ever being served.
 * ════════════════════════════════════════════════════
 */
 
// ── Stitch the header (contains <html>, <head>, <nav>) ──
require_once 'header.php';
?>
 
<!-- ════════════════════════════════════════════════
     PAGE-SPECIFIC CONTENT STARTS HERE
     (Everything between header & footer is unique
      to this page — the nav/footer are shared)
     ════════════════════════════════════════════════ -->
 
<style>
    /* ── Page-level styles ─────────────────────── */
    .breaking-ticker {
        background: var(--dawn-red);
        color: #fff;
        font-size: 0.82rem;
        font-weight: 600;
        letter-spacing: 0.05em;
        padding: 8px 0;
        overflow: hidden;
    }
    .breaking-ticker .label {
        background: #fff;
        color: var(--dawn-red);
        padding: 1px 10px;
        margin-right: 12px;
        font-weight: 700;
        font-size: 0.75rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        border-radius: 2px;
        white-space: nowrap;
    }
    .ticker-text { white-space: nowrap; }
 
    /* ── Section heading ───────────────────────── */
    .section-label {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: var(--dawn-red);
        margin-bottom: 6px;
    }
    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dawn-dark);
        border-bottom: 2px solid var(--dawn-red);
        padding-bottom: 8px;
        margin-bottom: 20px;
    }
 
    /* ── Hero card ─────────────────────────────── */
    .hero-card {
        position: relative;
        border-radius: 4px;
        overflow: hidden;
        background: var(--dawn-dark);
        height: 460px;
    }
    .hero-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.65;
        transition: opacity 0.4s;
    }
    .hero-card:hover img { opacity: 0.55; }
    .hero-card .hero-overlay {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.92) 0%, transparent 100%);
        padding: 30px 24px 24px;
    }
    .hero-card .category-tag {
        display: inline-block;
        background: var(--dawn-red);
        color: #fff;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        padding: 3px 9px;
        border-radius: 2px;
        margin-bottom: 10px;
    }
    .hero-card .hero-headline {
        font-family: 'Playfair Display', serif;
        font-size: 1.7rem;
        font-weight: 700;
        color: #fff;
        line-height: 1.25;
        margin-bottom: 10px;
        text-decoration: none;
        display: block;
    }
    .hero-card .hero-headline:hover { color: #f0d0d0; }
    .hero-card .hero-meta {
        font-size: 0.78rem;
        color: rgba(255,255,255,0.6);
    }
 
    /* ── Article card ──────────────────────────── */
    .article-card {
        display: flex;
        gap: 14px;
        padding: 14px 0;
        border-bottom: 1px solid rgba(0,0,0,0.08);
        text-decoration: none;
        color: inherit;
    }
    .article-card:last-child { border-bottom: none; }
    .article-card img {
        width: 90px;
        height: 68px;
        object-fit: cover;
        border-radius: 3px;
        flex-shrink: 0;
    }
    .article-card .card-cat {
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--dawn-red);
        margin-bottom: 4px;
    }
    .article-card .card-title {
        font-family: 'Playfair Display', serif;
        font-size: 0.95rem;
        font-weight: 700;
        line-height: 1.35;
        color: var(--dawn-dark);
        transition: color 0.2s;
    }
    .article-card:hover .card-title { color: var(--dawn-red); }
    .article-card .card-time {
        font-size: 0.72rem;
        color: #999;
        margin-top: 4px;
    }
 
    /* ── Opinion card ──────────────────────────── */
    .opinion-card {
        background: #fff;
        border-radius: 4px;
        padding: 20px;
        border-left: 3px solid var(--dawn-red);
        margin-bottom: 16px;
        transition: box-shadow 0.2s;
    }
    .opinion-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.09); }
    .opinion-card .author {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }
    .opinion-card .author-avatar {
        width: 40px; height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--dawn-red);
    }
    .opinion-card .author-name {
        font-weight: 700;
        font-size: 0.85rem;
        color: var(--dawn-dark);
    }
    .opinion-card .author-role {
        font-size: 0.72rem;
        color: #888;
    }
    .opinion-card .op-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.05rem;
        font-weight: 700;
        line-height: 1.4;
        color: var(--dawn-dark);
        margin-bottom: 6px;
    }
    .opinion-card .op-excerpt {
        font-size: 0.83rem;
        color: #666;
        line-height: 1.6;
    }
 
    /* ── Weather widget ────────────────────────── */
    .weather-widget {
        background: linear-gradient(135deg, #1a3a6b 0%, #0d1f3c 100%);
        border-radius: 4px;
        color: #fff;
        padding: 20px;
        margin-bottom: 20px;
    }
    .weather-widget .city { font-size: 0.8rem; opacity: 0.7; letter-spacing: 0.08em; }
    .weather-widget .temp { font-size: 2.4rem; font-weight: 700; line-height: 1; }
    .weather-widget .condition { font-size: 0.85rem; opacity: 0.8; }
 
    /* ── Sidebar ad placeholder ────────────────── */
    .ad-placeholder {
        background: #e8e3dc;
        border: 1px dashed #bbb;
        border-radius: 4px;
        height: 250px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        color: #aaa;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        margin-bottom: 20px;
    }
</style>
 
<!-- ── Breaking News Ticker ─────────────────────────── -->
<div class="breaking-ticker">
    <div class="container d-flex align-items-center">
        <span class="label">Breaking</span>
        <span class="ticker-text">
            Pakistan PM concludes two-day state visit to Saudi Arabia &nbsp;|&nbsp;
            KSE-100 crosses 80,000 points for first time in history &nbsp;|&nbsp;
            PDM government announces new energy policy for 2026 &nbsp;|&nbsp;
            T20 World Cup: Pakistan beats India by 6 wickets &nbsp;|&nbsp;
            Supreme Court reserves verdict in NAB amendment case
        </span>
    </div>
</div>
 
<!-- ════════════════════════════════════════════════
     MAIN CONTENT GRID
     ════════════════════════════════════════════════ -->
<main class="container my-4">
    <div class="row g-4">
 
        <!-- ── LEFT: Top Stories ───────────────── -->
        <div class="col-lg-8">
 
            <!-- Hero Article -->
            <div class="hero-card mb-4">
                <img src="https://images.unsplash.com/photo-1529107386315-e1a2ed48a620?w=900&q=80" alt="Parliament building">
                <div class="hero-overlay">
                    <span class="category-tag">Pakistan</span>
                    <a href="#" class="hero-headline">
                        National Assembly Passes Historic Constitutional Amendment on Electoral Reforms
                    </a>
                    <div class="hero-meta">
                        <i class="bi bi-person-fill"></i> By Imran Aslam &nbsp;·&nbsp;
                        <i class="bi bi-clock"></i> 2 hours ago &nbsp;·&nbsp;
                        <i class="bi bi-chat-dots"></i> 148 comments
                    </div>
                </div>
            </div>
 
            <!-- Top Stories List -->
            <div class="section-title">Top Stories</div>
 
            <a href="#" class="article-card">
                <img src="https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?w=200&q=80" alt="Markets">
                <div>
                    <div class="card-cat">Business</div>
                    <div class="card-title">KSE-100 Index Surges Past 80,000 Points Amid Foreign Investment Optimism</div>
                    <div class="card-time"><i class="bi bi-clock"></i> 45 min ago</div>
                </div>
            </a>
 
            <a href="#" class="article-card">
                <img src="https://images.unsplash.com/photo-1540747913346-19212a4b423a?w=200&q=80" alt="Cricket">
                <div>
                    <div class="card-cat">Sports</div>
                    <div class="card-title">Pakistan Stun India in T20 World Cup Thriller — Babar Scores Blistering 94</div>
                    <div class="card-time"><i class="bi bi-clock"></i> 1 hour ago</div>
                </div>
            </a>
 
            <a href="#" class="article-card">
                <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=200&q=80" alt="Tech">
                <div>
                    <div class="card-cat">Technology</div>
                    <div class="card-title">Pakistan Launches National AI Policy Framework to Drive Digital Economy Growth</div>
                    <div class="card-time"><i class="bi bi-clock"></i> 3 hours ago</div>
                </div>
            </a>
 
            <a href="#" class="article-card">
                <img src="https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?w=200&q=80" alt="World">
                <div>
                    <div class="card-cat">World</div>
                    <div class="card-title">UN Security Council Calls Emergency Session Over Gaza Humanitarian Crisis</div>
                    <div class="card-time"><i class="bi bi-clock"></i> 4 hours ago</div>
                </div>
            </a>
 
            <a href="#" class="article-card">
                <img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=200&q=80" alt="Health">
                <div>
                    <div class="card-cat">Health</div>
                    <div class="card-title">WHO Approves New Dengue Vaccine; Pakistan Among First Recipients</div>
                    <div class="card-time"><i class="bi bi-clock"></i> 5 hours ago</div>
                </div>
            </a>
 
        </div><!-- /col-lg-8 -->
 
        <!-- ── RIGHT: Sidebar ──────────────────── -->
        <div class="col-lg-4">
 
            <!-- Weather Widget -->
            <div class="weather-widget">
                <div class="city"><i class="bi bi-geo-alt-fill"></i> LAHORE, PAKISTAN</div>
                <div class="temp">34°C</div>
                <div class="condition"><i class="bi bi-sun-fill" style="color:#ffd700;"></i> Sunny &nbsp;·&nbsp; Feels like 37°C</div>
                <div class="d-flex justify-content-between mt-3" style="font-size:0.8rem; opacity:0.75;">
                    <span>Mon <br><strong>33°</strong></span>
                    <span>Tue <br><strong>30°</strong></span>
                    <span>Wed <br><strong>28°</strong></span>
                    <span>Thu <br><strong>26°</strong></span>
                    <span>Fri <br><strong>29°</strong></span>
                </div>
            </div>
 
            <!-- Ad Placeholder -->
            <div class="ad-placeholder">Advertisement · 300×250</div>
 
            <!-- Opinion Section -->
            <div class="section-title" style="font-size:1.2rem;">Opinion</div>
 
            <div class="opinion-card">
                <div class="author">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" class="author-avatar" alt="Author">
                    <div>
                        <div class="author-name">Cyril Almeida</div>
                        <div class="author-role">Senior Columnist</div>
                    </div>
                </div>
                <div class="op-title">The Price of Political Amnesia in Pakistan</div>
                <div class="op-excerpt">Our leaders forget too quickly. Institutions suffer long after the deal-makers have moved on to the next crisis...</div>
            </div>
 
            <div class="opinion-card">
                <div class="author">
                    <img src="https://randomuser.me/api/portraits/women/45.jpg" class="author-avatar" alt="Author">
                    <div>
                        <div class="author-name">Aisha Siddiqa</div>
                        <div class="author-role">Defence Analyst</div>
                    </div>
                </div>
                <div class="op-title">Civil-Military Relations: A Delicate Balance Shifts</div>
                <div class="op-excerpt">The new institutional arrangements reveal a subtle but profound reordering of power in Islamabad's corridors...</div>
            </div>
 
        </div><!-- /col-lg-4 -->
 
    </div><!-- /row -->
 
    <!-- ── PHP DRY Concept Box ── (Educational note for learners) -->
    <div class="alert mt-4" style="background:#fff8f0; border:1px solid #f4c87a; border-left:4px solid var(--dawn-gold); border-radius:4px;">
        <h6 style="font-family:'Playfair Display',serif; color:var(--dawn-dark); margin-bottom:8px;">
            <i class="bi bi-lightbulb-fill" style="color:var(--dawn-gold);"></i>
            DRY Principle — How This Page Works
        </h6>
        <p style="font-size:0.875rem; margin:0; color:#555; line-height:1.7;">
            This page uses <code>require_once 'header.php'</code> at the top and
            <code>require_once 'footer.php'</code> at the bottom.<br>
            The server reads <strong>3 files</strong>, stitches them together, and sends
            one complete HTML page to the browser.<br>
            Want to add a <strong>"Sports"</strong> link to the navbar?
            Edit <code>header.php</code> once → all 500 pages update <em>instantly</em>.
        </p>
        <div class="mt-2" style="font-size:0.8rem; font-family:monospace; background:#f0ece4; padding:10px 14px; border-radius:3px; color:#444;">
            &lt;?php require_once 'header.php'; ?&gt; &nbsp;&nbsp;← injects nav<br>
            &lt;!-- your unique page content here --&gt;<br>
            &lt;?php require_once 'footer.php'; ?&gt; &nbsp;&nbsp;← injects footer
        </div>
    </div>
 
</main>
 
<!-- ════════════════════════════════════════════════
     PAGE-SPECIFIC CONTENT ENDS HERE
     ════════════════════════════════════════════════ -->
 
<?php
// ── Stitch the footer (contains <footer>, Bootstrap JS, </body>, </html>) ──
require_once 'footer.php';
?>