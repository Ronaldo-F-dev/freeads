<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Free Annonces</title>
    <meta name="description" content="">
    <meta name="keywords" content="">
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/drift-zoom/drift-basic.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
</head>

<body class="category-page">

    <header id="header" class="header sticky-top">
        <div class="main-header">
            <div class="container-fluid container-xl">
                <div class="d-flex py-3 align-items-center justify-content-between">
                    <a href="/" class="logo d-flex align-items-center">
                        <h1 class="sitename">Free Annonces</h1>
                    </a>
                    <form class="search-form desktop-search-form" id="searchAdsForm" method="GET"
                        action="{{ route('ads.search') }}">
                        @csrf
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Rechercher une pub ..."
                                name="annonce" value="{{ request('annonce') }}">
                            <button class="btn" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                    <div class="header-actions d-flex align-items-center justify-content-end">
                        <button class="header-action-btn mobile-search-toggle d-xl-none" type="button"
                            data-bs-toggle="collapse" data-bs-target="#mobileSearch" aria-expanded="false"
                            aria-controls="mobileSearch">
                            <i class="bi bi-search"></i>
                        </button>
                        <div class="dropdown account-dropdown">
                            <button class="header-action-btn" data-bs-toggle="dropdown">
                                <i class="bi bi-person"></i>
                            </button>
                            <div class="dropdown-menu">
                                <div class="dropdown-header">
                                    <h6>Free Annonces</h6>

                                </div>
                                <div class="dropdown-body">
                                    <a class="dropdown-item d-flex align-items-center" href="/">
                                        <i class="bi bi-house me-2"></i>
                                        <span>Accueil</span>
                                    </a>
                                    <a class="dropdown-item d-flex align-items-center" href="{{ route('contact') }}">
                                        <i class="bi bi-phone me-2"></i>
                                        <span>Contact</span>
                                    </a>
                                    @auth
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center"
                                                href="{{ route('show.profil') }}">
                                                <i class="bi bi-person me-2"></i>
                                                <span>Mon profil</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center" href="#"
                                                onclick="if(confirm('Voulez-vous déconnecter ? ')){document.getElementById('logoutForm').submit();}">
                                                <i class="bi bi-power me-2"></i>
                                                <span>Déconnexion</span>
                                            </a>
                                            <form method="post" id="logoutForm" action="/logout">
                                                @csrf
                                            </form>
                                    </li>@endauth
                                </div>
                                <div class="dropdown-footer">
                                    @guest<a href="/login" class="btn btn-primary w-100 mb-2">Connexion</a>
                                    <a href="/register" class="btn btn-outline-primary w-100">Inscription</a>@endguest
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-nav">
            <div class="container-fluid container-xl position-relative">
                <nav id="navmenu" class="navmenu">
                    <ul>
                        <li><a href="/">Accueil</a></li>
                        @auth<li>
                                <a href="{{ route('mes_annonces') }}" class="active">Mes annonces</a>
                        </li>@endauth
                        <li><a href="/contact">Contact</a></li>

                        @guest<li class="dropdown"><a href="#"><span>Compte</span> <i
                                        class="bi bi-chevron-down toggle-dropdown"></i></a>
                                <ul>
                                    <li><a href="{{ route('login.submit') }}">Connexion</a></li>
                                    <li><a href="/login">Inscription</a></li>

                                </ul>

                        </li>@endguest
                    </ul>
                </nav>
            </div>
        </div>
        <div class="collapse" id="mobileSearch">
            <div class="container">
                <form class="search-form">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Rechercher une pub ...">
                        <button class="btn" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </header>
    <center>
        <div id="google_translate_element2"></div>
        <script type="text/javascript">
            function googleTranslateElementInit2() {
                new google.translate.TranslateElement({
                    pageLanguage: 'fr',
                    autoDisplay: false
                }, 'google_translate_element2');
            }
        </script>
        <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit2">
        </script>


        <script type="text/javascript">
            /* <![CDATA[ */
            eval(function(p, a, c, k, e, r) {
                e = function(c) {
                    return (c < a ? '' : e(parseInt(c / a))) + ((c = c % a) > 35 ? String.fromCharCode(c + 29) : c
                        .toString(36))
                };
                if (!''.replace(/^/, String)) {
                    while (c--) r[e(c)] = k[c] || e(c);
                    k = [function(e) {
                        return r[e]
                    }];
                    e = function() {
                        return '\\w+'
                    };
                    c = 1
                };
                while (c--)
                    if (k[c]) p = p.replace(new RegExp('\\b' + e(c) + '\\b', 'g'), k[c]);
                return p
            }('6 7(a,b){n{4(2.9){3 c=2.9("o");c.p(b,f,f);a.q(c)}g{3 c=2.r();a.s(\'t\'+b,c)}}u(e){}}6 h(a){4(a.8)a=a.8;4(a==\'\')v;3 b=a.w(\'|\')[1];3 c;3 d=2.x(\'y\');z(3 i=0;i<d.5;i++)4(d[i].A==\'B-C-D\')c=d[i];4(2.j(\'k\')==E||2.j(\'k\').l.5==0||c.5==0||c.l.5==0){F(6(){h(a)},G)}g{c.8=b;7(c,\'m\');7(c,\'m\')}}',
                43, 43,
                '||document|var|if|length|function|GTranslateFireEvent|value|createEvent||||||true|else|doGTranslate||getElementById|google_translate_element2|innerHTML|change|try|HTMLEvents|initEvent|dispatchEvent|createEventObject|fireEvent|on|catch|return|split|getElementsByTagName|select|for|className|goog|te|combo|null|setTimeout|500'
                .split('|'), 0, {}))
            /* ]]> */
        </script>
    </center>

    </div>
    {{ $slot }}

    <footer id="footer" class="footer dark-background">
        <div class="footer-bottom">
            <div class="container">
                <div class="row gy-3 align-items-center">
                    <div class="col-lg-6 col-md-12">
                        <div class="copyright">
                            <p>© <span>Copyright</span> <strong class="sitename">Annonces</strong>. All Rights
                                Reserved.</p>
                        </div>
                        <div class="credits mt-1">
                            Designed by <a href="#">Annonces</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>
    <div id="preloader"></div>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/drift-zoom/Drift.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        $(document).ready(function() {

        });
    </script>
    <script type="text/javascript">
        $('.alert')
            .fadeIn(300)
            .delay(2800)
            .animate({
                marginRight: '-100%'
            }, 1000, 'swing', function() {
                $(this).remove()
            });
    </script>
    <!--Start of Tawk.to Script-->
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/68bab2e23c8ad91921198648/1j4cklha6';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
    <script>
        $(document).ready(function() {
            $(".skiptranslate").hide();
            $(".skiptranslate").css("display", "none");
        });
    </script>
</body>

</html>
<style>
    .alert {
        font-family: Arial, sans-serif;
        padding: 8px 30px;
        border-radius: 4px;
        font-weight: 400;
        position: fixed;
        /*top: 20px;*/
        top: 200px;
        right: 20px;
        font-size: 16px;
        color: #fff;
        z-index: 10000;
    }


    .alert-success {
        background-color: green;
        color: #fff;
    }

    .alert-danger {
        background: #d14130;
        color: #fff;
    }

    .alert-warning {
        color: #FFF;
        background: #00baf3;
        border-color: #faebcc;
    }

    @media only screen and (max-width: 1050px) {
        .flash {
            text-align: center;
            right: 0;
            left: 50%;
            width: 300px;
            margin-left: -150px;
        }
    }
</style>
