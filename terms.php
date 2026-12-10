<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Terms and Conditions</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            color: #333;
        }

        h1 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }

        h2 {
            color: #34495e;
            margin-top: 30px;
        }

        .date {
            font-style: italic;
            color: #7f8c8d;
            margin-bottom: 20px;
        }

        .contact {
            background-color: #f8f9fa;
            padding: 15px;
            border-left: 4px solid #3498db;
            margin-top: 30px;
        }
    </style>
</head>

<body>
    <h1>Terms & Conditions</h1>
    <div class="date">
        <p>Last updated: January 1, 2025</p>
    </div>

    <p>
        These Terms and Conditions (&ldquo;Terms&rdquo;) govern your use of
        <span class="js-domain-owned">this website owned by Echopoint Group LLC</span>
        and related services operated by
        <strong>Echopoint Group LLC</strong> (&ldquo;we,&rdquo; &ldquo;us,&rdquo; or
        &ldquo;our&rdquo;). Please read these terms carefully before accessing or using our platform.
    </p>

    <div class="contact">
        <p><strong>Echopoint Group LLC</strong></p>
        <p>63 N. Burritt Ave Room 100 East PMB1070, Buffalo, WY 82834</p>
        <p>
            Phone:
            <a href="tel:2252667408">(225) 266-7408</a>
        </p>
        <p>
            Email:
            <a href="mailto:support@echopointgroup.com">support@echopointgroup.com</a>
        </p>
    </div>

    <p>By accessing or using our website, you agree to be bound by these Terms. These Terms apply to all visitors, users, and anyone who accesses or uses our services.</p>

    <p>If you do not agree with any part of these Terms, you may not access or use our services. These Terms constitute a legally binding agreement between you and Echopoint Group LLC.</p>

    <h2>Third-Party Websites and Services</h2>
    <p>Our website may contain links to external websites or services that are not owned or controlled by Echopoint Group LLC.</p>

    <p>We have no control over and assume no responsibility for the content, privacy policies, or practices of any third-party websites or services. You acknowledge and agree that Echopoint Group LLC shall not be responsible or liable, directly or indirectly, for any damage or loss caused or alleged to be caused by or in connection with your use of or reliance on any such content, goods, or services available on or through any such websites or services.</p>

    <p>We strongly recommend that you review the terms and conditions and privacy policies of any third-party websites or services that you visit through links on our site.</p>

    <h2>Applicable Law</h2>
    <p>These Terms shall be interpreted and governed in accordance with the laws of the State of Wyoming, United States, without regard to its conflict of law provisions.</p>

    <p>Our failure to enforce any right or provision of these Terms will not be considered a waiver of those rights. If any provision of these Terms is held to be invalid or unenforceable by a court, the remaining provisions of these Terms will remain in effect. These Terms constitute the entire agreement between you and Echopoint Group LLC regarding our services and supersede and replace any prior agreements we might have regarding the services.</p>

    <h2>Modifications to Terms</h2>
    <p>Echopoint Group LLC reserves the right, at our sole discretion, to modify or replace these Terms at any time. If a revision is material, we will try to provide at least 30 days notice prior to any new terms taking effect. What constitutes a material change will be determined at our sole discretion.</p>

    <p>By continuing to access or use our services after those revisions become effective, you agree to be bound by the revised terms. If you do not agree to the new terms, please discontinue using our services.</p>

    <h2>Contact</h2>
    <p>
        Questions about these Terms can be sent to Echopoint Group LLC at
        <a href="mailto:support@echopointgroup.com">support@echopointgroup.com</a>
        or using the contact details above.
    </p>

    <div class="contact">
        <p>&copy; 2026 Echopoint Group LLC</p>
        <p>63 N. Burritt Ave Room 100 East PMB1070, Buffalo, WY 82834</p>
        <p>Website: <span class="js-domain-owned">this website owned by Echopoint Group LLC</span></p>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const currentDomain = window.location.hostname;
            const websiteName = currentDomain.replace(/^www\./, "") || "this website";
            const label = websiteName + " owned by Echopoint Group LLC";
            document.querySelectorAll(".js-domain-owned").forEach(function (el) {
                el.textContent = label;
            });
        });
    </script>
</body>

</html>
