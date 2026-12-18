<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;600&display=swap">
    <style>
        * { box-sizing: border-box; }
        html:has(body.Simple),
        body.Simple { overflow-x: hidden; }
        body.Simple {
            margin: 0;
            color: #000;
            background: #fff;
            font-family: Jost, sans-serif;
            font-size: 16px;
            font-weight: 400;
            line-height: 1.5;
        }
        a { color: inherit; text-decoration: none; }
        img { display: block; max-width: 100%; }
        .site-header {
            display: flex;
            align-items: center;
            min-height: 80px;
            padding: 0 72px 0 36px;
            background: #fff;
            position: relative;
        }
        .mark { width: 130px; height: 60px; object-fit: contain; }
        .nav { margin-left: auto; display: flex; align-items: center; }
        .nav a {
            padding: 8px 16px;
            font-size: 20px;
            font-weight: 400;
            line-height: 30px;
            color: #000;
        }
        .nav-toggle {
            display: none;
            width: 25px;
            height: 25px;
            margin-left: auto;
            padding: 4px 0;
            border: 0;
            background: transparent;
            flex-direction: column;
            justify-content: center;
            gap: 4px;
        }
        .nav-toggle span { display: block; height: 2px; background: #000; }
        .hero { padding: 50px 12px 60px; text-align: center; }
        .portrait { width: 260px; height: 260px; margin: 0 auto; }
        h1 {
            margin: 0 0 8px;
            font-size: calc(1.375rem + 1.5vw);
            font-weight: 400;
            line-height: 1.5;
        }
        h1 b { font-weight: 600; }
        .role { margin: 0 0 16px; font-size: 32px; font-weight: 400; line-height: 1.5; }
        .signature { width: 240px; height: 72px; margin: 0 auto; object-fit: contain; }
        .coach { text-align: center; padding: 0 12px 24px; }
        .coach article { width: min(1091px, 100%); margin: 0 auto; padding: 17px 0 8px; }
        .coach h4 {
            margin: 0 0 16px;
            font-size: calc(1.275rem + 0.3vw);
            font-weight: 600;
            line-height: 1.5;
        }
        .coach p { margin: 0 auto; max-width: 1060px; font-size: 20px; line-height: 1.5; }
        .coach b { font-weight: 600; }
        .meet {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 187px;
            height: 58px;
            margin: 18px auto 0;
            padding: 0;
            background: rgb(255, 0, 110);
            color: #fff;
            border-radius: 33px;
            font-size: 16px;
            font-weight: 400;
            font-family: inherit;
        }
        .site-footer { background: #fff; padding: 28px 0 16px; }
        .foot-row {
            width: min(1140px, 100%);
            margin: 0 auto;
            padding: 0 48px;
            display: grid;
            grid-template-columns: 2fr 7fr 3fr;
            align-items: center;
        }
        .foot-mark { width: 100px; height: 47px; object-fit: contain; }
        .foot-nav { display: flex; justify-content: center; flex-wrap: wrap; }
        .foot-nav a { padding: 10px; font-size: 16px; }
        .social { display: flex; justify-content: flex-end; gap: 21px; }
        .social svg { display: block; width: 36px; height: 36px; }
        .copy {
            margin: 18px 0 0;
            padding-left: 80px;
            font-size: 14px;
            line-height: 20px;
        }
        @media (min-width: 1025px) {
            h1 { font-size: 64px; }
            .coach h4 { font-size: 32px; }
            .hero { width: 905px; margin-left: 168px; padding-left: 0; padding-right: 0; }
            .coach { padding-left: 0; padding-right: 0; }
            .coach article { width: 1091px; margin-left: 75px; }
            .coach p { width: 1060px; margin-left: 15px; margin-right: 0; }
            .foot-nav { transform: translateX(-11px); }
            .social { margin-right: 41px; }
        }
        @media (max-width: 1024px) {
            .site-header { min-height: 88px; padding: 0 44px 0 8px; }
            .hero { width: calc(100% - 24px); margin-left: 0; padding: 50px 12px 60px; }
            .coach { padding-left: 0; padding-right: 0; }
            .coach article { width: calc(100% - 24px); margin: 0; padding-left: 12px; padding-right: 12px; }
            .nav { display: none; }
            .nav.is-open {
                display: flex;
                flex-direction: column;
                position: absolute;
                top: 88px;
                left: 0;
                right: 0;
                margin: 0;
                padding: 8px 0 16px;
                background: #fff;
                z-index: 6;
                border-bottom: 1px solid #eee;
            }
            .nav.is-open a { text-align: center; }
            .nav-toggle { display: flex; }
            .foot-row { display: flex; flex-direction: column; align-items: center; gap: 12px; width: calc(100% - 24px); margin: 0; padding: 0; }
            .social { justify-content: center; margin-right: 0; }
            .copy { width: calc(100% - 24px); margin-left: 0; padding-left: 0; text-align: center; }
        }
    </style>
</head>
<body class="Simple">
    <header class="site-header">
        <a href="#top"><img class="mark" src="{{ template_asset('img/infinity.jpg') }}" alt=""></a>
        <nav class="nav" id="primary-nav" aria-label="Primary">
            <a href="#top">Home</a>
            <a href="#coaching">Coaching</a>
            <a href="#coaching">What people says</a>
            <a href="#contact">Contact Me</a>
        </nav>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </header>
    <main id="top">
        <section class="hero">
            <img class="portrait" src="{{ template_asset('img/jana.jpg') }}" alt="">
            <h1><b>Hi, I am Jana</b></h1>
            <p class="role">A professional Psychology and Psychotherapist</p>
            <img class="signature" src="{{ template_asset('img/signature.png') }}" alt="Jana Dark">
        </section>
        <section class="coach" id="coaching">
            <article>
                <h4>How can I help you?</h4>
                <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet.</p>
            </article>
            <article>
                <h4>Who do I see?</h4>
                <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet.</p>
            </article>
            <article>
                <h4>How does this work?</h4>
                <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet.</p>
            </article>
            <article id="contact">
                <h4>How do I make an appointment?</h4>
                <p>You can contact me at phone: <b>00123456</b><br>email: <b>contacts@gmail.com</b></p>
                <a class="meet" href="https://calendly.com/" target="_blank" rel="noopener">Schedule a Meeting</a>
            </article>
        </section>
    </main>
    <footer class="site-footer">
        <div class="foot-row">
            <a href="#top"><img class="foot-mark" src="{{ template_asset('img/infinity.jpg') }}" alt=""></a>
            <nav class="foot-nav" aria-label="Footer">
                <a href="#top">Home</a>
                <a href="#coaching">Coaching</a>
                <a href="#coaching">What people says</a>
                <a href="#contact">Contact us</a>
            </nav>
            <div class="social">
                <a href="https://facebook.com/" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#000" d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1z"/></svg></a>
                <a href="https://twitter.com/" target="_blank" rel="noopener" aria-label="Twitter"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#000" d="M20 7.4c-.6.3-1.2.4-1.9.5.7-.4 1.2-1 1.4-1.8-.6.4-1.3.7-2.1.8A3.3 3.3 0 0 0 12 9.3c0 .3 0 .5.1.8-2.7-.1-5.1-1.4-6.7-3.4-.3.5-.4 1-.4 1.6 0 1.1.6 2.1 1.5 2.7-.5 0-1-.2-1.5-.4 0 1.6 1.1 2.9 2.6 3.2-.3.1-.6.1-.9.1-.2 0-.4 0-.6-.1.4 1.3 1.6 2.2 3 2.3A6.6 6.6 0 0 1 4 17.6 9.3 9.3 0 0 0 9 19c6 0 9.3-5 9.3-9.3v-.4c.6-.5 1.2-1 1.7-1.9z"/></svg></a>
                <a href="https://linkedin.com/in/" target="_blank" rel="noopener" aria-label="LinkedIn"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#000" d="M6.5 9H4V20h2.5V9zM5.2 4C4.3 4 3.6 4.7 3.6 5.6S4.3 7.2 5.2 7.2 6.8 6.5 6.8 5.6 6.1 4 5.2 4zM20 20h-2.5v-5.6c0-1.6-.6-2.6-2-2.6-1 0-1.6.7-1.9 1.4-.1.2-.1.6-.1.9V20H11V9h2.4v1.5c.4-.7 1.3-1.7 3.2-1.7 2.3 0 4 1.5 4 4.8V20z"/></svg></a>
            </div>
        </div>
        <p class="copy">© All Rights Reserved.</p>
    </footer>
    <script>
        (function () {
            var button = document.querySelector('.nav-toggle');
            var nav = document.getElementById('primary-nav');
            if (!button || !nav) return;
            button.addEventListener('click', function () {
                var open = button.getAttribute('aria-expanded') === 'true';
                button.setAttribute('aria-expanded', open ? 'false' : 'true');
                nav.classList.toggle('is-open', !open);
            });
        }());
    </script>
</body>
</html>
