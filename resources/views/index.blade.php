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
            padding-left: 48px;
            padding-right: 48px;
            font-size: 14px;
            line-height: 20px;
        }
        @media (min-width: 1280px) {
            h1 { font-size: 64px; }
            .coach h4 { font-size: 32px; }
            .hero { width: 905px; margin-left: 168px; padding-left: 0; padding-right: 0; }
            .coach { padding-left: 0; padding-right: 0; }
            .coach article { width: 1091px; margin-left: 75px; }
            .coach p { width: 1060px; margin-left: 15px; margin-right: 0; }
            .foot-nav { transform: translateX(-11px); }
            .social { margin-right: 41px; }
            .copy { padding-left: 80px; padding-right: 0; }
        }
        @media (max-width: 1024px) {
            .site-header { min-height: 88px; padding: 0 16px; }
            .hero { width: auto; margin-left: auto; margin-right: auto; padding: 50px 24px 60px; }
            .coach { padding: 0 24px 24px; }
            .coach article { width: auto; max-width: 1091px; margin: 0 auto; padding-left: 0; padding-right: 0; }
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
            .foot-row { display: flex; flex-direction: column; align-items: center; gap: 12px; width: auto; margin: 0 auto; padding: 0 24px; }
            .social { justify-content: center; margin-right: 0; }
            .copy { width: auto; margin: 18px auto 0; padding-left: 24px; padding-right: 24px; text-align: center; }
        }
    /* mw-menu-close */
.site-header:has(#primary-nav.is-open) .nav-toggle { position: relative; }
.site-header:has(#primary-nav.is-open) .nav-toggle span { visibility: hidden; }
.site-header:has(#primary-nav.is-open) .nav-toggle::before {
    content: "\00d7";
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
    font-size: 32px;
    line-height: 1;
    font-weight: 300;
    pointer-events: none;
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
                <a href="https://facebook.com/" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="rgb(255, 0, 110)" d="M12 2.04C6.5 2.04 2 6.53 2 12.06C2 17.06 5.66 21.21 10.44 21.96V14.96H7.9V12.06H10.44V9.85C10.44 7.34 11.93 5.96 14.22 5.96C15.31 5.96 16.45 6.15 16.45 6.15V8.62H15.19C13.95 8.62 13.56 9.39 13.56 10.18V12.06H16.34L15.89 14.96H13.56V21.96A10 10 0 0 0 22 12.06C22 6.53 17.5 2.04 12 2.04Z"/></svg></a>
                <a href="https://twitter.com/" target="_blank" rel="noopener" aria-label="Twitter"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="rgb(255, 0, 110)" d="M22.46,6C21.69,6.35 20.86,6.58 20,6.69C20.88,6.16 21.56,5.32 21.88,4.31C21.05,4.81 20.13,5.16 19.16,5.36C18.37,4.5 17.26,4 16,4C13.65,4 11.73,5.92 11.73,8.29C11.73,8.63 11.77,8.96 11.84,9.27C8.28,9.09 5.11,7.38 3,4.79C2.63,5.42 2.42,6.16 2.42,6.94C2.42,8.43 3.17,9.75 4.33,10.5C3.62,10.5 2.96,10.3 2.38,10C2.38,10 2.38,10 2.38,10.03C2.38,12.11 3.86,13.85 5.82,14.24C5.46,14.34 5.08,14.39 4.69,14.39C4.42,14.39 4.15,14.36 3.89,14.31C4.43,16 6,17.26 7.89,17.29C6.43,18.45 4.58,19.13 2.56,19.13C2.22,19.13 1.88,19.11 1.54,19.07C3.44,20.29 5.7,21 8.12,21C16,21 20.33,14.46 20.33,8.79C20.33,8.6 20.33,8.42 20.32,8.23C21.16,7.63 21.88,6.87 22.46,6Z"/></svg></a>
                <a href="https://linkedin.com/in/" target="_blank" rel="noopener" aria-label="LinkedIn"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="rgb(255, 0, 110)" d="M19 3A2 2 0 0 1 21 5V19A2 2 0 0 1 19 21H5A2 2 0 0 1 3 19V5A2 2 0 0 1 5 3H19M18.5 18.5V13.2A3.26 3.26 0 0 0 15.24 9.94C14.39 9.94 13.4 10.46 12.92 11.24V10.13H10.13V18.5H12.92V13.57C12.92 12.8 13.54 12.17 14.31 12.17A1.4 1.4 0 0 1 15.71 13.57V18.5H18.5M6.88 8.56A1.68 1.68 0 0 0 8.56 6.88C8.56 5.95 7.81 5.19 6.88 5.19A1.69 1.69 0 0 0 5.19 6.88C5.19 7.81 5.95 8.56 6.88 8.56M8.27 18.5V10.13H5.5V18.5H8.27Z"/></svg></a>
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
<script>
/* mw-menu-close */
(function () {
    var root = document.querySelector('.site-header');
    var btn = document.querySelector('.nav-toggle');
    var nav = document.querySelector('#primary-nav');
    if (!root || !nav) return;
    function isOpen() { return nav.classList.contains('is-open'); }
    function closeMenu() {
        nav.classList.remove('is-open');
        if (btn) {
            btn.setAttribute('aria-expanded', 'false');
            btn.setAttribute('aria-label', 'Menu');
        }
    }
    root.addEventListener('click', function (event) {
        if (event.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });
    document.addEventListener('click', function (event) {
        if (!isOpen()) return;
        if (root.contains(event.target)) return;
        closeMenu();
    });
    if (btn) {
        btn.addEventListener('click', function () {
            var open = isOpen();
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            btn.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
        });
    }
})();
</script>

</body>
</html>
