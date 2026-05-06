<?php include("global.php"); ?>
<!DOCTYPE html>
<html>
<head>
<?php printGoogleAnalytics(); ?>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Alex Genadinik's Office Hours</title>
<meta name="description" content="Office hours with instructor Alex Genadinik. Ask questions, meet students, and explore current projects.">

<link rel="shortcut icon" href="/img/ui/favicon.jpg">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<link rel="stylesheet" href="css/font-awesome.css">
<link rel="stylesheet" href="fonts/icomoon/style.css">
<link rel="stylesheet" href="css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

<?php printGoogleSiteVerification(); ?>

<style>
.office-hours-page {
  font-family: Inter, Arial, sans-serif;
  background: #f5fbfb;
  color: #12313b;
}

.office-hours-page a {
  color: #008c9a;
  font-weight: 700;
}

.office-hero {
  background: linear-gradient(rgba(0,35,45,.55), rgba(0,35,45,.65)), url('/img/office-hours-skyline-bg.png') bottom/cover no-repeat;
  color: white;
  text-align: center;
  padding: 90px 20px 75px;
}

.office-hero .eyebrow {
  letter-spacing: 5px;
  font-weight: 700;
  font-size: 16px;
}

.office-hero h1 {
  font-size: 72px;
  line-height: 1;
  margin: 18px 0 10px;
  font-weight: 800;
}

.office-hero h2 {
  margin: 0;
  color: #5df2e6;
  letter-spacing: 4px;
  font-size: 28px;
}

.office-wrap {
  max-width: 1120px;
  margin: -35px auto 60px;
  padding: 0 20px;
}


.office-grid {
  display: grid;
  grid-template-columns: 390px 1fr;
  gap: 32px;
  align-items: start;
}

.profile-card, .info-card, .projects-section, .closing-card {
  background: white;
  border-radius: 18px;
  box-shadow: 0 10px 28px rgba(15,74,82,.10);
  border: 1px solid #d8eeee;
}

.profile-card {
  overflow: hidden;
}

.profile-card img {
  width: 100%;
  display: block;
}

.help-box {
  background: linear-gradient(135deg, #05706e, #034f5b);
  color: white;
  padding: 28px;
}

.help-box h3 {
  margin: 0 0 14px;
  font-size: 22px;
}

.help-list {
  background: #eefafa;
  padding: 24px 28px;
}

.help-list div {
  margin: 14px 0;
  font-weight: 700;
}

.info-card {
  padding: 34px;
}

.info-item {
  display: grid;
  grid-template-columns: 70px 1fr;
  gap: 22px;
  padding: 24px 0;
  border-bottom: 1px solid #dceeee;
}

.info-item:first-child {
  padding-top: 0;
}

.info-item:last-child {
  border-bottom: none;
}

.icon-circle {
  width: 62px;
  height: 62px;
  background: #eaf7f7;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #06636c;
  font-size: 26px;
}

.info-item h3 {
  margin: 0 0 10px;
  color: #05656b;
  text-transform: uppercase;
  font-size: 20px;
  letter-spacing: .5px;
}

.info-item p {
  margin: 0;
  line-height: 1.65;
  font-size: 19px;
}

.projects-section {
  margin-top: 38px;
  padding: 34px;
  text-align: center;
}

.projects-section h2 {
  color: #05656b;
  margin: 0;
  font-size: 28px;
}

.projects-subtitle {
  margin: 8px 0 28px;
  color: #45646b;
}

.projects-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 22px;
}

.project-card {
  background: white;
  border: 1px solid #dceeee;
  border-radius: 16px;
  padding: 24px;
  text-align: left;
  box-shadow: 0 8px 20px rgba(15,74,82,.07);
}

.project-card img {
  width: 72px;
  height: 72px;
  border-radius: 18px;
  margin-bottom: 14px;
}

.project-card h3 {
  margin: 0 0 10px;
  color: #12313b;
  font-size: 20px;
}

.project-card p {
  line-height: 1.55;
  margin-bottom: 18px;
}

.project-card a {
  display: inline-block;
  border: 2px solid #008c9a;
  border-radius: 999px;
  padding: 10px 16px;
  text-decoration: none;
  font-size: 14px;
}

.closing-card {
  margin-top: 22px;
  padding: 24px 34px;
  display: flex;
  justify-content: space-between;
  gap: 20px;
  background: linear-gradient(135deg, #eaf7f7, #ffffff);
}

@media (max-width: 900px) {
  .office-hero h1 { font-size: 48px; }
  .office-grid, .projects-grid { grid-template-columns: 1fr; }
}
</style>
</head>

<body>
<div class="content_page container-fluid padding_null">

<?php include("divs/header_new.php"); ?>

<div class="office-hours-page">

<section class="office-hero">
  <h1>ALEX GENADINIK'S OFFICE HOURS</h1>
  <h2>Let's connect, learn, and grow together.</h2>
</section>

<main class="office-wrap">

  <section class="office-grid">
    <aside class="profile-card">
      <img src="https://www.problemio.com/img/headshotnew.png" alt="Alex Genadinik">
      <div class="help-box">
        <h3>I’m here to help!</h3>
        <p>Office hours are a chance for us to connect in person. Ask questions, meet fellow students, and network in a friendly, supportive environment.</p>
      </div>
    </aside>

    <section class="info-card">
      <div class="info-item">
        <div class="icon-circle">📅</div>
        <div>
          <h3>Next office hours</h3>
          <p>Saturday, May 23rd at 8pm US Eastern. I’ll have the link closer to the date.</p>
        </div>
      </div>

      <div class="info-item">
        <div class="icon-circle">⏱</div>
        <div>
          <h3>Duration</h3>
          <p>1 hour</p>
        </div>
      </div>

      <div class="info-item">
        <div class="icon-circle">👥</div>
        <div>
          <h3>What to expect</h3>
          <p>
<ul>
<li>Ask questions in person. </li>
<li>The call is free, and it’s a great way for us to meet and connect. </li>
<li>Plus, you can meet and network with fellow students. </li>
<li>By the end of each call, the group is usually having fun and the atmosphere is friendly and supportive. All students welcome!</li>
</p>
        </div>
      </div>
    </section>
  </section>

  <section class="projects-section">
    <h2>Projects I’m Working On (If You Are Curious)</h2>
    <p class="projects-subtitle">Things I’m building and exploring</p>

    <div class="projects-grid">
      <div class="project-card">
        <img src="/img/music.png" alt="Music project">
        <h3>My Hobby - I Write Songs</h3>
        <p>I create and share original music on my YouTube channel.</p>
        <a href="https://www.youtube.com/@touchedbyasong">Visit my YouTube channel</a>
      </div>

      <div class="project-card">
        <img src="/img/sprk.png" alt="SPRK token">
        <h3>My Cryptocurrency Token To Help Creators Raise Money - SPRK Token</h3>
        <p>I’m building a cryptocurrency token focused on innovation, creators, and community.</p>
        <a href="https://www.sprktoken.com">Learn about SPRK Token</a>
      </div>

      <div class="project-card">
        <img src="/img/rising-crypto-app.png" alt="Rising cryptocurrency app">
        <h3>Mobile App - Rising Crypto Finder</h3>
        <p>I’m building a mobile app to help people find spiking cryptocurrencies and research altcoins.</p>
        <a href="https://play.google.com/store/apps/details?id=com.semantic.altcoin">Download on Android</a>
<a href="https://apps.apple.com/app/id6762012445">Download on iOS</a>
      </div>
    </div>
  </section>

  <section class="closing-card">
    <div>
      <strong>Looking forward to seeing you!</strong><br>
      Let’s make the most of our time together.
    </div>
    <div>- Alex</div>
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