<?php
session_start();
// Redirect to login if not authenticated
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HIRAYA - Career Resources</title>
    <style>
        :root {
            --hiraya-green: #00a68a;
            --hiraya-dark: #004d40;
            --text-gray: #555;
            --bg-soft: #f8faf9;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--bg-soft);
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .hero-banner {
            background: linear-gradient(135deg, var(--hiraya-dark), var(--hiraya-green));
            color: white;
            padding: 60px 20px;
            text-align: center;
            border-radius: 15px;
            margin-bottom: 40px;
        }

        .hero-banner h1 { margin: 0; font-size: 2.5rem; }
        .hero-banner p { opacity: 0.9; font-size: 1.1rem; margin-top: 10px; }

        .resource-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
        }

        .resource-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: 0.3s;
            border-top: 5px solid var(--hiraya-green);
        }

        .resource-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .card-content {
            padding: 25px;
        }

        .category-tag {
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: bold;
            color: var(--hiraya-green);
            letter-spacing: 1px;
        }

        .resource-card h3 {
            margin: 10px 0;
            color: var(--hiraya-dark);
        }

        .resource-card p {
            font-size: 0.95rem;
            color: var(--text-gray);
            line-height: 1.6;
        }

        .action-link {
            display: inline-block;
            margin-top: 15px;
            color: var(--hiraya-green);
            text-decoration: none;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .action-link:hover {
            text-decoration: underline;
        }

        /* Icon styling placeholder */
        .icon-box {
            font-size: 2rem;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="hero-banner">
        <h1>Career Toolkit</h1>
        <p>Everything you need to navigate your career journey with confidence.</p>
    </div>

    <div class="resource-section">
        <div class="resource-card">
            <div class="card-content">
                <div class="icon-box">📄</div>
                <div class="category-tag">Preparation</div>
                <h3>Resume Builder Guide</h3>
                <p>Learn how to craft a professional resume that passes through Applicant Tracking Systems (ATS) and gets noticed by recruiters.</p>
                <a href="#" class="action-link">Read Guide →</a>
            </div>
        </div>

        <div class="resource-card">
            <div class="card-content">
                <div class="icon-box">🤝</div>
                <div class="category-tag">Interviews</div>
                <h3>Mastering the Interview</h3>
                <p>Top 10 questions asked by hiring managers and how to answer them using the STAR method (Situation, Task, Action, Result).</p>
                <a href="#" class="action-link">View Tips →</a>
            </div>
        </div>

        <div class="resource-card">
            <div class="card-content">
                <div class="icon-box">💡</div>
                <div class="category-tag">Skill Up</div>
                <h3>Soft Skills for the Modern Workplace</h3>
                <p>Technical skills get you the interview; soft skills get you the job. Explore guides on communication, teamwork, and adaptability.</p>
                <a href="#" class="action-link">Explore Skills →</a>
            </div>
        </div>

        <div class="resource-card" style="border-top-color: #ff9800;">
            <div class="card-content">
                <div class="icon-box">⚖️</div>
                <div class="category-tag">Employee Rights</div>
                <h3>Understanding Decent Work</h3>
                <p>A deep dive into your rights as a worker under SDG 8.3, ensuring inclusive employment and fair wages for all.</p>
                <a href="#" class="action-link">Know Your Rights →</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>