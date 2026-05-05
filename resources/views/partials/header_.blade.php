  <div id="side-bar" class="side-bar header-two">
      <button class="close-icon-menu" aria-label="Close menu">
          <i class="far fa-times"></i>
      </button>

      <!-- inner menu area desktop start -->
      <div class="inner-main-wrapper-desk">
          {{-- <div class="thumbnail">
            <img src="assets/images/banner/04.jpg" alt="Clean energy project finance">
        </div> --}}

          <div class="inner-content">
              <h4 class="title">Financing the Future of Clean Energy.</h4>

              <p class="disc">
                  GNG Finance is the renewable energy financing platform of Green Energy Finance (UK) Ltd.
                  We finance clean energy projects.
              </p>

              <div class="footer">
                  <h4 class="title">Got a project in mind?</h4>
                  <a href="{{ url('/contact') }}" class="rts-btn btn-primary">Discuss Your Project</a>
              </div>
          </div>
      </div>
      <!-- inner menu area desktop end -->

      <!-- mobile menu area start -->
      <div class="mobile-menu-main">
          <nav class="nav-main mainmenu-nav mt--30" aria-label="Mobile menu">
              <ul class="mainmenu metismenu" id="mobile-menu-active">

                  <!-- Home -->
                  <li>
                      <a href="{{ url('/') }}" class="main">Home</a>
                  </li>

                  <!-- About -->
                  <li class="">
                      <a href="{{ url('/about') }}" class="main">About</a>
                  </li>

                  <!-- Services -->
                  <li class="">
                      <a href="{{ url('/services') }}" class="main">Services</a>
                  </li>

                  <!-- Sectors -->
                  <li class="has-droupdown">
                      <a href="#" class="main">Solutions</a>
                      <ul class="submenu mm-collapse">
                          @php
                              use App\Models\Service;

                              $services = Service::where('is_active', 1)->orderBy('sort_order')->get();
                          @endphp

                          @foreach ($services as $item)
                              <li>
                                  <a href="{{ route('services.show', $item->slug) }}"
                                      class="{{ isset($service) && $service->slug === $item->slug ? 'active' : '' }}">
                                      {{ $item->title }}
                                  </a>
                              </li>
                          @endforeach

                      </ul>
                  </li>
                  <!-- Contact -->
                  <li class="has-droupdown">
                      <a href="#" class="main">Contact</a>
                      <ul class="submenu mm-collapse">
                          <li><a class="mobile-menu-link" href="{{ url('/contact') }}">Contact Us</a></li>
                          <li><a class="mobile-menu-link" href="mailto:info@gngfinance.com">Email:
                                  info@gngfinance.com</a></li>
                      </ul>
                  </li>

              </ul>
          </nav>

      </div>
      <!-- mobile menu area end -->
  </div>
