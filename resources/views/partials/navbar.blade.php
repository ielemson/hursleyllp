  <header class="fixed-top scroll-change bg-transparent menu-transparent" data-menu-anima="fade-bottom">
        <div class="navbar navbar-default mega-menu-fullwidth navbar-fixed-top" role="navigation">
            <div class="navbar navbar-main">
                <div class="container">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle">
                            <i class="fa fa-bars"></i>
                        </button>
                        <a class="navbar-brand" href="{{route("home")}}">
                            <img class="scroll-hide" src="assets/images/logo-white.png" alt="logo" />
                            <img class=" scroll-show" src="assets/images/logo.png" alt="logo" />
                        </a>
                    </div>
                    <div class="collapse navbar-collapse">
                        <div class="nav navbar-nav navbar-right">
                           
                          <ul class="nav navbar-nav">

    <li>
        <a href="{{route("home")}}">Home</a>
    </li>

    <li class="dropdown">
        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button">
            About <span class="caret"></span>
        </a>
        <ul class="dropdown-menu multi-level">
            <li><a href="{{ route("about") }}">Company</a></li>
            <li><a href="history.html">Approach</a></li>
            <li><a href="partners.html">Partners</a></li>
            <li><a href="team.html">Team</a></li>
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

<div class="custom-area">
    <a href="{{route("contact")}}" class="btn btn-border btn-sm">Get Started</a>
</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>