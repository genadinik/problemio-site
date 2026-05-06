<?php
include("../global.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML+RDFa 1.0//EN"
    "http://www.w3.org/MarkUp/DTD/xhtml-rdfa-1.dtd">
<html>
<head>
<?php
printGoogleAnalytics();
?>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="../css/style.css">
    <link rel="shortcut icon" type="image/x-icon" href="../img/ui/favicon.jpg" />

    <meta name="description" content="Support page for the Altcoin Finder app by Problemio." />
    <title>Altcoin Finder Support | Problemio</title>

    <style>
        .support-page {
            max-width: 980px;
            margin: 0 auto;
            padding: 40px 20px 70px;
        }

        .support-hero {
            background: linear-gradient(135deg, #111827 0%, #1f2a44 100%);
            color: #fff;
            border-radius: 18px;
            padding: 42px 32px;
            margin-bottom: 28px;
        }

        .support-hero h1 {
            margin: 0 0 14px;
            font-size: 40px;
            font-weight: 700;
        }

        .support-hero p {
            font-size: 20px;
            opacity: 0.9;
        }

        .support-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
            margin-bottom: 22px;
        }

        .support-card {
            background: #fff;
            border: 1px solid #e9edf3;
            border-radius: 16px;
            padding: 26px;
        }

        .support-card h2 {
            margin-top: 0;
            font-size: 24px;
        }

        .support-card p,
        .support-card li {
            font-size: 17px;
            line-height: 1.6;
        }

        .support-card ul {
            padding-left: 20px;
        }

        .support-card a {
            color: #1fb6c9;
            font-weight: 600;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .support-note {
            background: #f8fbfd;
            border-left: 4px solid #1fb6c9;
            padding: 15px;
            margin-top: 15px;
        }

        @media (max-width: 767px) {
            .support-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<?php include("../divs/header_new.php"); ?>

<section class="banner text-center">
    <div class="container">
        <h1>Altcoin Finder Support</h1>
    </div>
</section>

<div class="support-page">

    <div class="support-hero">
        <h1>Support for Altcoin Finder</h1>
        <p>
            Discover rising cryptocurrencies, track whale activity, and spot unusual market movements in real time.
        </p>
    </div>

    <div class="support-grid">

        <div class="support-card">
            <h2>Contact Support</h2>
            <p>
                Email us at:
                <a href="mailto:alex@problemio.com">alex@problemio.com</a>
            </p>
            <p>
                We typically respond within 1–2 business days.
            </p>
        </div>

        <div class="support-card">
            <h2>About the App</h2>
            <p>
                Altcoin Finder helps users identify trending cryptocurrencies, unusual spikes in activity,
                and potential market opportunities.
            </p>
        </div>

        <div class="support-card full-width">
            <h2>Frequently Asked Questions</h2>

            <h3>What does this app do?</h3>
            <p>
                It helps you discover cryptocurrencies that are gaining momentum or showing unusual activity.
            </p>

            <h3>Does this app provide financial advice?</h3>
            <p>
                No. This app provides data and insights only. It does not offer financial or investment advice.
            </p>

            <h3>Why is data sometimes different from other apps?</h3>
            <p>
                Crypto data can vary across sources and updates frequently.
            </p>

            <h3>The app is not loading — what should I do?</h3>
            <ul>
                <li>Restart the app</li>
                <li>Check your internet connection</li>
                <li>Update to the latest version</li>
                <li>Restart your device</li>
            </ul>

            <h3>How do I report a bug?</h3>
            <p>
                Email us at <a href="mailto:alex@problemio.com">alex@problemio.com</a> with details.
            </p>
        </div>

        <div class="support-card full-width">
            <h2>Disclaimer</h2>
            <div class="support-note">
                This app is for informational purposes only. Cryptocurrency markets are volatile and involve risk.
            </div>
        </div>

    </div>

</div>

<?php include("../divs/footer_new.php"); ?>

</body>
</html>