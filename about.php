<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="./css/form-pages.css?v=20261212c" />
    <style>
        body {
            background: #f3f4f6;
            margin: 0;
            min-height: 100vh;
        }
        .about-page-wrap {
            padding: 1.5rem 0 2rem;
        }
        .back-link {
            display: inline-block;
            margin: 1rem 0 0 1.25rem;
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <a href="./index.html" class="back-link">&larr; Back</a>

    <div class="about-page-wrap">
      <section id="about" class="about-section" aria-label="About Us">
        <div class="about-section-inner">
          <img
            src="./images/about-hero.jpg"
            alt="Reviewing final expense insurance options"
            class="about-section-img"
          />
          <div class="about-section-copy">
            <h2>About Us</h2>
            <p>
              This site is owned and operated by
              <strong>Echopoint Group LLC</strong>, an independent performance
              marketing company. We help U.S. consumers explore final expense
              and burial insurance options and connect them with licensed
              insurance agents. We are not an insurance company and do not issue
              policies.
            </p>
          </div>
        </div>
      </section>
    </div>

    <footer class="bg-gray-100 border-t border-t-1 border-t-gray-200 mt-8">
        <div
            class="mx-auto max-w-7xl overflow-hidden px-6 py-8 lg:px-8 text-sm sm:text-md leading-5 sm:leading-6 text-gray-500"
            style="display: flex; justify-content: space-evenly; align-items: center;"
        >
            <p>@2026 Echopoint Group LLC. All rights Reserved.</p>
            <p class="text-center text-blue-400">
                <span>
                    <a href="./about.php">About Us</a> |
                    <a href="./privacy.php" target="_blank">Privacy Policy</a> |
                    <a href="./terms.php" target="_blank">Terms &amp; Conditions</a> |
                    <a href="./contact.php" target="_blank">Contact Us</a>
                </span>
            </p>
        </div>
    </footer>
</body>

</html>
