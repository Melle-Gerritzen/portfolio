<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=5.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document @yield("titleEng")</title>
    @vite(['resources/css/style.css'])
</head>
<body>
<div class="container">
    <div class="center-top">
        <div class="title-picture">
            <img class="picMelle" src="/image/IMG_9894.jpg" alt="Melle Gerritzen">
            <h1>Melle Gerritzen</h1>
        </div>
        <div class="title">
            <a href="https://twitter.com/mellegerritzen"><img width="40" height="40" src="/image/icons8-twitter-64.png" alt="twitter"/></a>
            <a href="https://www.facebook.com/profile.php?id=61552208679567"><img width="40" height="40" src="/image/icons8-facebook-64.png" alt="facebook"/></a>
            <a href="https://www.linkedin.com/in/melle-gerritzen-44b774294/"><img width="40" height="40" src="/image/icons8-linked-in-64.png" alt="linkedin"/></a>
        </div>
    </div>
    <nav>
    <a href="indexEng1"><img src="/image/icons8-house-40.png" alt="home-icon">home</a>
    <a href="aboutme"><img src="/image/icons8-male-user-48.png" alt="person"/>about me</a>
    <a href="resumeeng"><img src="/image/icons8-paper-48.png" alt="paper"/>cv</a>
    <a href="portfolioeng"><img src="/image/icons8-open-book-48.png" alt="book"/>portfolio</a>
    <a href="contactEng"><img src="image/icons8-mail-48.png" alt="mail"/>contact</a>
    </nav>
        <div class="language">
        <a class="language" href="index">NL</a>
        <a class="language" href="indexEng1">ENG</a>
    </div>
    <footer>
        <img width="20" height="20" src="/image/icons8-copyright-40.png" alt="copyright"/>copyrights: Melle Gerritzen
    </footer>
</div>
@yield("content")
</body>
</html>
