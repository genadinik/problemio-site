<?php include("global.php"); ?>
<!DOCTYPE html>
<html>
<head>
<?php printGoogleAnalytics(); ?>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Excellence Path — Find Your Ideal Path To Your Goals</title>
<meta name="description" content="Excellence Path Widget by Alex Genadinik. Answer 6 questions and get a personalized AI action plan for your professional goals.">

<link rel="shortcut icon" href="/img/ui/favicon.jpg">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<link rel="stylesheet" href="css/font-awesome.css">
<link rel="stylesheet" href="fonts/icomoon/style.css">
<link rel="stylesheet" href="css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

<?php printGoogleSiteVerification(); ?>

<style>
/* ── Page base ───────────────────────────────────── */
.ep-page {
  font-family: Inter, Arial, sans-serif;
  background: #f5fbfb;
  color: #12313b;
}
.ep-page a { color: #008c9a; font-weight: 700; }

/* ── Hero ────────────────────────────────────────── */
.ep-hero {
  background: linear-gradient(rgba(0,35,45,.60), rgba(0,35,45,.72)),
              url('/img/office-hours-skyline-bg.png') center/cover no-repeat;
  color: white;
  text-align: center;
  padding: 80px 20px 80px;
}
.ep-hero .eyebrow {
  letter-spacing: 5px;
  font-weight: 700;
  font-size: 13px;
  text-transform: uppercase;
  opacity: .75;
  margin-bottom: 18px;
}
.ep-hero h1 {
  font-size: 56px;
  line-height: 1.1;
  font-weight: 800;
  margin: 0 auto;
  max-width: 980px;
}
.ep-hero .hero-sub {
  font-size: 20px;
  opacity: .82;
  max-width: 580px;
  margin: 0 auto;
  line-height: 1.6;
}

/* ── Widget section ──────────────────────────────── */
.ep-widget-band {
  background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
  padding: 0 20px 70px;
}

.ep-widget-intro {
  text-align: center;
  padding: 50px 20px 38px;
  max-width: 600px;
  margin: 0 auto;
}
.ep-widget-intro .badge-label {
  display: inline-block;
  background: linear-gradient(90deg, #f7971e, #ffd200);
  color: #0f0c29;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: .12em;
  text-transform: uppercase;
  padding: 5px 16px;
  border-radius: 100px;
  margin-bottom: 16px;
}
.ep-widget-intro h2 {
  color: white;
  font-size: 30px;
  font-weight: 800;
  margin: 0 0 12px;
  line-height: 1.2;
}
.ep-widget-intro p {
  color: rgba(255,255,255,.65);
  font-size: 16px;
  line-height: 1.65;
  margin: 0;
}

.ep-widget-holder {
  max-width: 640px;
  margin: 0 auto;
}

/* ── Content wrap ────────────────────────────────── */
.ep-wrap {
  max-width: 1100px;
  margin: 0 auto;
  padding: 60px 20px 60px;
}

/* ── Value props (3 columns) ─────────────────────── */
.ep-value-row {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
  margin-bottom: 60px;
}
.ep-value-card {
  background: white;
  border-radius: 16px;
  border: 1px solid #d8eeee;
  box-shadow: 0 8px 24px rgba(15,74,82,.08);
  padding: 28px 26px;
  text-align: center;
}
.ep-value-card .icon {
  font-size: 36px;
  margin-bottom: 14px;
  display: block;
}
.ep-value-card h3 {
  color: #05656b;
  font-size: 17px;
  font-weight: 700;
  margin: 0 0 10px;
}
.ep-value-card p {
  color: #45646b;
  font-size: 15px;
  line-height: 1.6;
  margin: 0;
}

/* ── About section ───────────────────────────────── */
.ep-about {
  display: grid;
  grid-template-columns: 340px 1fr;
  gap: 36px;
  align-items: start;
  margin-bottom: 60px;
}
.ep-profile-card {
  background: white;
  border-radius: 18px;
  box-shadow: 0 10px 28px rgba(15,74,82,.10);
  border: 1px solid #d8eeee;
  overflow: hidden;
}
.ep-profile-card img {
  width: 100%;
  display: block;
}
.ep-profile-bio {
  background: linear-gradient(135deg, #05706e, #034f5b);
  color: white;
  padding: 26px 28px;
}
.ep-profile-bio h3 {
  margin: 0 0 12px;
  font-size: 19px;
  font-weight: 700;
  line-height: 1.3;
}
.ep-profile-bio p {
  margin: 0;
  opacity: .88;
  font-size: 15px;
  line-height: 1.65;
}

.ep-about-content {
  background: white;
  border-radius: 18px;
  box-shadow: 0 10px 28px rgba(15,74,82,.10);
  border: 1px solid #d8eeee;
  padding: 36px;
}
.ep-about-content h2 {
  color: #05656b;
  font-size: 26px;
  font-weight: 800;
  margin: 0 0 8px;
}
.ep-about-content .sub {
  color: #45646b;
  font-size: 16px;
  margin: 0 0 28px;
  line-height: 1.6;
}
.ep-check-list {
  list-style: none;
  padding: 0;
  margin: 0;
}
.ep-check-list li {
  display: flex;
  gap: 14px;
  align-items: flex-start;
  padding: 14px 0;
  border-bottom: 1px solid #ecf7f7;
  font-size: 16px;
  line-height: 1.55;
}
.ep-check-list li:last-child { border-bottom: none; }
.ep-check-list .chk {
  width: 26px; height: 26px;
  background: #eaf7f7;
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  color: #05906b;
  font-size: 14px;
  flex-shrink: 0;
  margin-top: 1px;
}

/* ── Projects section ────────────────────────────── */
.ep-projects {
  background: white;
  border-radius: 18px;
  box-shadow: 0 10px 28px rgba(15,74,82,.10);
  border: 1px solid #d8eeee;
  padding: 40px;
  margin-bottom: 36px;
  text-align: center;
}
.ep-projects h2 {
  color: #05656b;
  font-size: 26px;
  font-weight: 800;
  margin: 0 0 8px;
}
.ep-projects .sub {
  color: #45646b;
  margin: 0 0 30px;
  font-size: 16px;
}
.ep-projects-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 22px;
  text-align: left;
}
.ep-project-card {
  border: 1px solid #dceeee;
  border-radius: 16px;
  padding: 24px;
  box-shadow: 0 6px 18px rgba(15,74,82,.07);
}
.ep-project-card img {
  width: 64px;
  height: 64px;
  border-radius: 16px;
  margin-bottom: 14px;
  object-fit: cover;
}
.ep-project-card h3 {
  color: #12313b;
  font-size: 17px;
  font-weight: 700;
  margin: 0 0 10px;
  line-height: 1.3;
}
.ep-project-card p {
  color: #45646b;
  line-height: 1.6;
  font-size: 14px;
  margin-bottom: 16px;
}
.ep-project-card a {
  display: inline-block;
  border: 2px solid #008c9a;
  border-radius: 999px;
  padding: 8px 16px;
  text-decoration: none;
  font-size: 13px;
  margin-right: 6px;
  margin-bottom: 6px;
}

/* ── Closing ─────────────────────────────────────── */
.ep-closing {
  background: linear-gradient(135deg, #eaf7f7, #ffffff);
  border: 1px solid #d8eeee;
  border-radius: 18px;
  padding: 26px 36px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
  box-shadow: 0 8px 24px rgba(15,74,82,.08);
  font-size: 17px;
}
.ep-closing strong { color: #05656b; }

/* ── Responsive ──────────────────────────────────── */
@media (max-width: 900px) {
  .ep-hero h1 { font-size: 36px; }
  .ep-value-row,
  .ep-about,
  .ep-projects-grid { grid-template-columns: 1fr; }
  .ep-closing { flex-direction: column; text-align: center; }
}
</style>
</head>

<body>
<div class="content_page container-fluid padding_null">

<?php include("divs/header_new.php"); ?>

<div class="ep-page">

  <!-- ── HERO ──────────────────────────────────── -->
  <section class="ep-hero">
    <h1>Find Your Path To Excellence: Based On Experience Of 1,000,000+ Students And Coaching Clients</h1>
  </section>

  <!-- ── WIDGET ────────────────────────────────── -->
  <section class="ep-widget-band">
    <div class="ep-widget-holder" style="padding-top:50px;">
      <div id="excellence-path-widget"></div>
      <script src="https://embeddable-widget.replit.app/api/widget.js"></script>
    </div>
  </section>

  <!-- ── MAIN CONTENT ───────────────────────────── -->
  <main class="ep-wrap">

    <!-- About Alex -->
    <div class="ep-about">
      <aside class="ep-profile-card">
        <img src="https://www.problemio.com/img/headshotnew.png" alt="Alex Genadinik">
        <div class="ep-profile-bio">
          <h3>Experience from 1,000,000+ students and coaching clients</h3>
          <p>Avoid pitfalls like poor work habits, time management problems, procrastination, or the wrong business strategy.</p>
        </div>
      </aside>

      <section class="ep-about-content">
        <h2>Some Ways In Which I Can Help</h2>
        <ul class="ep-check-list">
          <li>
            <span class="chk">✓</span>
            <span><strong>Business coaching</strong> — get an optimal strategy and execution plan to create and grow your business</span>
          </li>
          <li>
            <span class="chk">✓</span>
            <span><strong>AI coaching</strong> — change your career or improve at your existing job with a comprehensive AI coaching program, and get a job in this cutting edge field</span>
          </li>
          <li>
            <span class="chk">✓</span>
            <span><strong>Explore business ideas</strong> — discover which ideas match your skills and market opportunities</span>
          </li>
          <li>
            <span class="chk">✓</span>
            <span><strong>Promote a business</strong> — get a focused marketing and growth strategy tailored to your stage</span>
          </li>
          <li>
            <span class="chk">✓</span>
            <span><strong>Work on your idea better</strong> — identify what's slowing you down and how to break through it</span>
          </li>
        </ul>
      </section>
    </div>

    <!-- Projects -->
    <section class="ep-projects">
      <h2>Projects I'm Working On</h2>
      <p class="sub">Things I'm building and exploring — in case you're curious</p>

      <div class="ep-projects-grid">
        <div class="ep-project-card">
          <img src="/img/music.png" alt="Music project">
          <h3>My Hobby — I Write Songs</h3>
          <p>I create and share original music on my YouTube channel.</p>
          <a href="https://www.youtube.com/@touchedbyasong">Visit my YouTube channel</a>
        </div>

        <div class="ep-project-card">
          <img src="/img/sprk.png" alt="SPRK token">
          <h3>SPRK Token — Help Creators Raise Money</h3>
          <p>A cryptocurrency token focused on innovation, creators, and community.</p>
          <a href="https://www.sprktoken.com">Learn about SPRK Token</a>
        </div>

        <div class="ep-project-card">
          <img src="/img/rising-crypto-app.png" alt="Rising cryptocurrency app">
          <h3>Mobile App — Rising Crypto Finder</h3>
          <p>Find spiking cryptocurrencies and research altcoins on the go.</p>
          <a href="https://play.google.com/store/apps/details?id=com.semantic.altcoin">Download on Android</a>
          <a href="https://apps.apple.com/app/id6762012445">Download on iOS</a>
        </div>
      </div>
    </section>

    <!-- Closing -->
    <section class="ep-closing">
      <div>
        <strong>Ready to find your path?</strong><br>
        Scroll back up and take the free assessment — it only takes 2 minutes.
      </div>
      <div style="color:#45646b; font-style:italic;">— Alex</div>
    </section>

  </main>

</div>

<?php include("divs/footer_new.php"); ?>

</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="js/owl-carousel/owl.carousel.js"></script>
<script src="js/script.js"></script>

</body>
</html>
