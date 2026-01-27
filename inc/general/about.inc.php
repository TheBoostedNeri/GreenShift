<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="about-page">
    <div class="about-card">
        <h1>About GreenShift</h1>

        <p class="about-intro">
            GreenShift is the first driving school in the Netherlands fully focused on
            sustainable and electric driving lessons.
        </p>

        <hr>

        <h3>Our Mission</h3>
        <p>
            Our mission is to prepare students for the future of mobility by offering
            high-quality driving lessons in fully electric vehicles.
            We believe sustainability and safety go hand in hand.
        </p>

        <h3>What Makes Us Different</h3>
        <ul>
            <li>100% electric lesson vehicles</li>
            <li>Flexible lesson scheduling</li>
            <li>Experienced and certified instructors</li>
            <li>Modern online planning system</li>
        </ul>

        <h3>Our Vision</h3>
        <p>
            We aim to lead the transition to sustainable driving education by combining
            technology, innovation, and environmental responsibility.
        </p>
    </div>
</div>
<style>
    /* === ABOUT PAGE === */
    .about-page {
        min-height: 80vh;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding: 60px 20px;
        font-family: Arial, sans-serif;
    }

    .about-card {
        max-width: 800px;
        width: 100%;
        background-color: #ffffff;
        padding: 35px 40px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    }

    .about-card h1 {
        text-align: center;
        margin-bottom: 20px;
    }

    .about-intro {
        text-align: center;
        font-size: 16px;
        margin-bottom: 20px;
    }

    .about-card h3 {
        margin-top: 25px;
        margin-bottom: 10px;
    }

    .about-card p {
        font-size: 15px;
        line-height: 1.6;
    }

    .about-card ul {
        margin-left: 20px;
    }

    .about-card li {
        margin: 6px 0;
    }

    .about-card hr {
        margin: 25px 0;
        border: none;
        border-top: 1px solid #ddd;
    }
</style>
