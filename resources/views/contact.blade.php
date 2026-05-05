<!DOCTYPE html>
<!--[if lt IE 10]> <html  lang="en" class="iex"> <![endif]-->
<!--[if (gt IE 10)|!(IE)]><!-->
<html lang="en">
<!--<![endif]-->

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Contact | Hursley Hospitality</title>

<meta name="description" content="Hursley Hospitality delivers strategic hospitality investment, development partnerships, and advisory services across high-value hotel and real estate assets.">

<meta name="keywords" content="hospitality investment, hotel development, project financing, real estate investment, hospitality advisory, Hursley">

<meta name="author" content="Hursley Hospitality">

<meta name="robots" content="index, follow">

<link rel="icon" type="image/x-icon" href="{{ asset('assets/images/favicon.ico') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon-16x16.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicon-180x180.png') }}">

<link rel="canonical" href="https://hursleyllp.co.uk">

<meta property="og:type" content="website">
<meta property="og:title" content="Hursley Hospitality | Premium Hospitality Investment & Development">
<meta property="og:description" content="Strategic investment, development partnerships, and advisory services in hospitality and real estate.">
<meta property="og:url" content="https://yourdomain.com/">
<meta property="og:site_name" content="Hursley Hospitality">
<meta property="og:image" content="{{ asset("assets/images/logo.png") }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Hursley Hospitality - Investment & Development">
    <link rel="stylesheet" href="{{ asset('assets/scripts/bootstrap/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/content-box.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/scripts/flexslider/flexslider.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/scripts/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animations.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/scripts/php/contact-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/skin.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
 
</head>

<body>
    <div id="preloader"></div>
    <header class="fixed-top scroll-change logo-left" data-menu-height="139">
        <div class="navbar navbar-default navbar-fixed-top" role="navigation">
            <div class="navbar-main navbar-middle">
                <div class="container">
                    <div class="scroll-hide">
                        <div class="container">
                            <a class="navbar-brand center" href="#">
                                <img src="{{ asset("assets/images/logo.png") }}" alt="logo" />
                            </a>
                        </div>
                    </div>
                    <div class="navbar-header">
                        <a class="navbar-brand" href="{{ route("home") }}"><img src="{{ asset("assets/images/logo.png") }}"
                                alt="logo" /></a>
                        <button type="button" class="navbar-toggle">
                            <i class="fa fa-bars"></i>
                        </button>
                    </div>
                    <div class="collapse navbar-collapse">
                        <ul class="nav navbar-nav">

                            <li>
                                <a href="{{route("home")}}">Home</a>
                            </li>

                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button">
                                    About <span class="caret"></span>
                                </a>
                                <ul class="dropdown-menu multi-level">
                                    <li><a href="{{route("about")}}">Company</a></li>
                                </ul>
                            </li>

                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button">
                                    Services <span class="caret"></span>
                                </a>
                                <ul class="dropdown-menu multi-level">
                                  @forelse($services as $service)
        <li>
            <a href="{{ route('services.show', $service->slug) }}">
                {{ $service->title }}
            </a>
        </li>
    @empty
        <li><a href="#">No services available</a></li>
    @endforelse
                                </ul>
                            </li>

                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button">
                                    Focus <span class="caret"></span>
                                </a>
                                <ul class="dropdown-menu multi-level">
                                  <li><a href="javascript:;">Hotels</a></li>
                                    <li><a href="javascript:;">Resorts</a></li>
                                    <li><a href="javascript:;">Leisure</a></li>
                                    <li><a href="javascript:;">Real Estate</a></li>
                                </ul>
                            </li>


                            <li>
                                <a href="{{route("contact")}}">Contact</a>
                            </li>

                        </ul>
                        <div class="nav navbar-nav navbar-right">
                            <div class="custom-area">
                                <a href="#" class="btn btn-sm">Get in touch</a>
                            </div>
                            <form class="navbar-form" role="search">
                                <div class="search-box-menu">
                                    <div class="search-box scrolldown">
                                        <input type="text" class="form-control" placeholder="Search for...">
                                    </div>
                                    <button type="button" class="btn btn-default btn-search">
                                        <span class="fa fa-search"></span>
                                    </button>
                                </div>
                            </form>
                            <ul class="nav navbar-nav lan-menu">
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown"
                                        role="button">EN</a>
                                    <ul class="dropdown-menu">
                                        <li><a>IT</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
   <div class="header-base">
    <div class="container">
        <div class="row">

            <div class="col-md-9">
                <div class="title-base text-left">
                    <h1>Contact</h1>
                    <p>
                        Connect with us to explore investment opportunities, partnerships, and hospitality financing solutions.
                    </p>
                </div>
            </div>

            <div class="col-md-3">
                <ol class="breadcrumb b white">
                    <li><a href="#">Home</a></li>
                    <li class="active">Contact</li>
                </ol>
            </div>

        </div>
    </div>
</div>
<div class="section-empty">
    <div class="container content">

        <div class="row">

            <div class="col-md-4">
                <div class="advs-box advs-box-top-icon boxed-inverse text-left">
                    <i class="fa-solid fa-handshake icon circle"></i>
                    <h3>Investment</h3>
                    <p>
                        Engage with us on hospitality investment opportunities and strategic partnerships.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="advs-box advs-box-top-icon boxed-inverse text-left">
                    <i class="fa-solid fa-headset icon circle"></i>
                    <h3>Support</h3>
                    <p>
                        Reach our team for inquiries on projects, partnerships, and ongoing engagements.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="advs-box advs-box-top-icon boxed-inverse text-left">
                    <i class="fa-solid fa-file-signature icon circle"></i>
                    <h3>Proposals</h3>
                    <p>
                        Submit project proposals and explore tailored financing and advisory solutions.
                    </p>
                </div>
            </div>

        </div>

        <hr class="space l" />

        <div class="row proporzional-row">

            <div class="col-md-6 boxed-inverse">
                <h2>Get in touch</h2>

                <hr class="space m" />

                <form action="#" class="form-box" method="post">
                    <div class="row">

                        <div class="col-md-4">
                            <p>Name</p>
                            <input name="name" type="text" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <p>Email</p>
                            <input name="email" type="email" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <p>Phone</p>
                            <input name="phone" type="text" class="form-control">
                        </div>

                    </div>

                    <hr class="space xs" />

                    <p>Message</p>
                    <textarea name="message" class="form-control" required></textarea>

                    <hr class="space s" />

                    <button class="btn-xs btn">Send message</button>

                </form>
            </div>

            <div class="col-md-6 boxed-inverse no-paddings">
                <div class="google-map x"
                     data-marker-pos-top="25"
                     data-zoom="12"
                     data-coords="51.5074,-0.1278"
                     data-skin="gray">
                </div>
            </div>

        </div>

    </div>
</div>
   <footer class="footer-base bg-white">
    <div class="container content">
        <div class="row">

            <div class="col-md-4">
                <img class="logo" src="{{ asset("assets/images/logo.png") }}" alt="Hursley Hospitality LLP" />
                <hr class="space s" />
                <p class="text-s">
                    Strategic investment, financing, and advisory solutions for hotels, resorts, and hospitality assets.
                </p>
                <hr class="space s" />

            </div>

            <div class="col-md-4">
                <h3 class="text-black text-uppercase">Contact</h3>
                <hr class="space space-30" />
                <ul class="fa-ul text-s ul-squares">
                    <li>London, United Kingdom</li>
                    <li>info@hursleyllp.co.uk</li>
                    <li>+44 (0) XXX XXX XXXX</li>
                </ul>
            </div>

            <div class="col-md-4">
                <h3 class="text-black text-uppercase">Quick Links</h3>
                <hr class="space space-30" />
                <div class="footer-menu text-s">
                    <a href="{{ route("home") }}">HOME</a>
                    <a href="{{ route("about") }}">ABOUT</a>
                    <a href="{{ route("contact") }}">CONTACT</a>
                </div>
            </div>

        </div>

        <hr class="space hidden-sm" />

        <div class="row copy-row">
            <div class="col-md-12 copy-text">
                © {{ date('Y') }} Hursley Hospitality LLP. All rights reserved.
            </div>
        </div>
    </div>
</footer>
    {{-- Scripts --}}
    <script src="{{ asset('assets/scripts/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/scripts/parallax.min.js') }}"></script>
    <script src="{{ asset('assets/scripts/script.js') }}"></script>
    <script src="{{ asset('assets/scripts/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/scripts/imagesloaded.min.js') }}"></script>
    <script src="{{ asset('assets/scripts/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/scripts/flexslider/jquery.flexslider-min.js') }}"></script>
    <script src="{{ asset('assets/scripts/jquery.tab-accordion.js') }}"></script>
    <script src="{{ asset('assets/scripts/isotope.min.js') }}"></script>
    <script src="{{ asset('assets/scripts/social.stream.min.js') }}"></script>
    <script src="{{ asset('assets/scripts/bootstrap/js/bootstrap.popover.min.js') }}"></script>
    <script src="{{ asset('assets/scripts/php/contact-form.js') }}"></script>
    <script src="{{ asset('assets/scripts/jquery.progress-counter.js') }}"></script>
    {{-- Styles --}}
    <link rel="stylesheet" href="{{ asset('assets/scripts/iconsmind/line-icons.min.css') }}">

</body>

</html>
