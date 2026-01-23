<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Booking confirmed</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito+Sans:400,400i,700,900&display=swap" rel="stylesheet">
</head>
<style>
    .confirm {
        text-align: center;
        padding: 225px 15px;
    }

    body {
        text-align: center;
        background: rgba(255, 255, 255, 0.95);
        font-family: Arial, sans-serif;
    }
    h1 {
        color: #2e7d32;
        font-family: "Nunito Sans", "Helvetica Neue", sans-serif;
        font-weight: 900;
        font-size: 40px;
        margin-bottom: 10px;
    }
    p {
        color: #2f4f3a;
        font-family: "Nunito Sans", "Helvetica Neue", sans-serif;
        font-size: 20px;
        margin: 0;
    }
    i {
        color: #2e7d32;
        font-size: 100px;
        line-height: 200px;
        margin-left: -15px;
    }
    .card {
        background: white;
        padding: 60px;
        display: inline-block;
        margin: 0 auto;
        border-radius: 8px;
        box-shadow: 0 8px 25px rgba(46, 125, 50, 0.15);
    }
    .home-button {
        display: inline-block;
        background-color: #27ae60;
        color: white;
        padding: 15px 30px;
        text-decoration: none;
        border-radius: 5px;
        font-size: 1.1rem;
        transition: background 0.3s;
        border: none;
        cursor: pointer;
        margin-top: 10px;
    }

    .home-button:hover {
        background-color: #2ecc71;
    }
</style>
<body>

<section class="confirm">
    <div class="card">
        <div style="border-radius:200px; height:200px; width:200px; background: #e8f5e9; margin:0 auto;">
            <i class="checkmark">✓</i>
        </div>
        <h1>Thank You!</h1>
        <p>Your package was successfully booked<br/>Please be patient while our system approves your request.</p>
        <a href="?page=clientDashboard" class="home-button">Dashboard</a>
    </div>
</section>
</body>
</html>