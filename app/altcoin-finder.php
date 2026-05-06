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

    <meta name="description" content="Altcoin Finder helps you discover rising cryptocurrencies, track whale activity, spot unusual spikes, and explore trending altcoins." />
    <title>Altcoin Finder | Discover Rising Cryptocurrencies</title>

    <style>
        .marketing-page {
            max-width: 1020px;
            margin: 0 auto;
            padding: 40px 20px 70px;
        }

        .marketing-hero {
            background: linear-gradient(135deg, #111827 0%, #1f2a44 100%);
            color: #fff;
            border-radius: 18px;
            padding: 46px 34px;
            margin-bottom: 28px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.10);
        }

        .marketing-hero h1 {
            margin: 0 0 16px;
            font-size: 42px;
            line-height: 1.15;
            font-weight: 700;
            color: #fff;
        }

        .marketing-hero p {
            margin: 0 0 18px;
            font-size: 20px;
            line-height: 1.6;
            color: rgba(255,255,255,0.92);
        }

        .hero-badge {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.18);
            font-size: 14px;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }

        .marketing-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
            margin-bottom: 22px;
        }

        .marketing-card {
            background: #fff;
            border: 1px solid #e9edf3;
            border-radius: 16px;
            padding: 26px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.05);
        }

        .marketing-card h2 {
            margin: 0 0 14px;
            font-size: 26px;
            line-height: 1.25;
            color: #18354a;
        }

        .marketing-card p,
        .marketing-card li {
            font-size: 18px;
            line-height: 1.7;
            color: #334e68;
        }

        .marketing-card ul {
            margin: 0;
            padding-left: 22px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .feature-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-top: 8px;
        }

        .feature-box {
            background: #f8fbfd;
            border: 1px solid #e7eef5;
            border-radius: 14px;
            padding: 20px;
        }

        .feature-box h3 {
            margin: 0 0 10px;
            font-size: 22px;
            color: #18354a;
        }

        .feature-box p {
            margin: 0;
            font-size: 17px;
            line-height: 1.65;
        }

        .cta-box {
            background: linear-gradient(135deg, #1b2942 0%, #243b63 100%);
            color: #fff;
            border-radius: 16px;
            padding: 28px;
        }

        .cta-box h2 {
            color: #fff;
            margin-top: 0;
        }

        .cta-box p {
            color: rgba(255,255,255,0.92);
        }

        .button-link {
            display: inline-block;
            margin-top: 14px;
            padding: 12px 20px;
            border-radius: 10px;
            background: #1fb6c9;
            color: #fff;
            text-decoration: none;
            font-weight: 700;
        }

        .button-link:hover {
            color: #fff;
            text-decoration: none;
            opacity: 0.92;
        }

        .small-note {
            margin-top: 14px;
            font-size: 15px;
            color: #6b7c93;
        }

        @media (max-width: 767px) {
            .marketing-hero {
                padding: 28px 22px;
            }

            .marketing-hero h1 {
                font-size: 30px;
            }

            .marketing-hero p {
                font-size: 18px;
            }

            .marketing-grid,
            .feature-list {
                grid-template-columns: 1fr;
            }

            .marketing-card {
                padding: 22px;
            }

            .marketing-card h2 {
                font-size: 22px;
            }

            .marketing-card p,
            .marketing-card li {
                font-size: 17px;
            }
        }
    </style>
</head>

<body>

<?php
include("../divs/header_new.php");
?>

<section class="banner text-center">
    <div class="container">
        <h1>Altcoin Finder</h1>
    </div>
</section>

<div class="marketing-page">

    <div class="marketing-hero">
        <div class="hero-badge">Crypto Discovery App</div>
        <h1>Discover Rising Cryptocurrencies Before Everyone Else</h1>
        <p>
            Altcoin Finder helps you spot unusual activity, track whale behavior,
            and explore trending cryptocurrencies in a fast and simple interface.
        </p>
    </div>

    <div class="marketing-grid">

        <div class="marketing-card full-width">
            <h2>What Altcoin Finder Does</h2>
            <p>
                Altcoin Finder is built to help users discover crypto opportunities more quickly
                by highlighting coins that are gaining momentum, showing unusual volume patterns,
                or attracting increased investor attention.
            </p>
        </div>

        <div class="marketing-card full-width">
            <h2>Main Features</h2>
            <div class="feature-list">

                <div class="feature-box">
                    <h3>Track Whale Activity</h3>
                    <p>
                        See when larger investors appear to be accumulating tokens quietly,
                        which may signal growing interest before broader market attention.
                    </p>
                </div>

                <div class="feature-box">
                    <h3>Spot Unusual Spikes</h3>
                    <p>
                        Find cryptocurrencies with unusual volume or momentum changes that
                        may indicate sudden movement or emerging opportunities.
                    </p>
                </div>

                <div class="feature-box">
                    <h3>Browse Trending Cryptocurrencies</h3>
                    <p>
                        Explore tokens that are showing momentum, price movement, or increased
                        activity across the market.
                    </p>
                </div>

                <div class="feature-box">
                    <h3>Built for Speed and Simplicity</h3>
                    <p>
                        Clean, intuitive design helps you discover insights quickly without
                        unnecessary complexity.
                    </p>
                </div>

            </div>
        </div>

        <div class="marketing-card">
            <h2>Who It Is For</h2>
            <ul>
                <li>Crypto beginners looking for an easier way to explore the market</li>
                <li>Active traders who want faster discovery tools</li>
                <li>Users interested in tracking momentum and unusual market behavior</li>
                <li>People who want a cleaner way to browse altcoin opportunities</li>
            </ul>
        </div>

        <div class="marketing-card">
            <h2>Why Use It</h2>
            <ul>
                <li>Discover potential opportunities earlier</li>
                <li>Monitor activity that may matter</li>
                <li>Explore trending coins in one place</li>
                <li>Use a simple interface designed for fast decision support</li>
            </ul>
        </div>

        <div class="marketing-card full-width cta-box">
            <h2>Need Help or Have Questions?</h2>
            <p>
                Visit the support page or contact us directly for help with the app.
            </p>
            <a class="button-link" href="https://www.problemio.com/app/support.php">Visit Support Page</a>
            <div class="small-note">
                Altcoin Finder provides informational market tools only and does not provide financial advice.
            </div>
        </div>

    </div>

</div>

<?php
include("../divs/footer_new.php");
?>

</body>
</html>