@php
    $user = auth()->user();
@endphp

    <header class="aurora-header">

        <nav class="aurora-navbar">

            <div class="aurora-logo">

                <a href="{{ localizedRoute('home') }}">

                    @if(!empty($config['logo_path']))
                        <img class="aurora-logo" 
                             src="{{ asset('storage/' . $config['logo_path']) }}" 
                             alt="{{ $config['site_name'] }} Logo"
                             width="64"
                             height="64">
                    @else
                        <img class="aurora-logo" 
                             src="{{ asset('images/web/aurora-logo-white.png') }}" 
                             alt="{{ trans('aurora.platform.name') }} Logo"
                             width="64"
                             height="64">
                    @endif
                    
                </a>

            </div>

            @if(!in_array($page ?? null,
                    ['register', 'login', 'forgot', 'reset']))

                <div class="aurora-menu">

                    <div class="menu-icon" 
                         id="menu-icon">

                        <span class="bi bi-list" 
                              aria-hidden="true"> </span>

                    </div>

                    <ul class="navbar-menu" 
                        id="navbar-menu">

                        <li>
                            <a class="nav-link" 
                               href="{{ localizedRoute('about') }}">
                               {{ trans('navigation.about') }}
                            </a>
                        </li>

                        <li>
                            <a class="nav-link" 
                               href="{{ localizedRoute('home') }}">
                                {{ trans('navigation.home') }}
                            </a>
                        </li>

                        <li>
                            <a class="nav-link" 
                               href="{{ localizedRoute('courses.index') }}">
                                {{ trans('navigation.courses') }}
                            </a>
                        </li>

                            @guest

                                <li>
                                    <a class="nav-link" 
                                       href="{{ localizedRoute('login.create') }}">
                                       {{ trans('navigation.login') }}
                                    </a>
                                </li>

                                <li>
                                    <a class="nav-link" 
                                       href="{{ localizedRoute('register.create') }}">
                                       {{ trans('navigation.register') }}
                                    </a>
                                </li>
                            
                            @endguest

                        @auth

                            <li class="dropdown-container">
                                
                                <a id="user-menu-toggle" 
                                   role="button">
                                    <img class="profile-thumbnail" 
                                         src="{{ $user->profile_picture_url }}" 
                                         alt="{{ trans('pages.profile.profile-picture-alt', ['user' => $user]) }}"
                                         width="32"
                                         height="32">
                                </a>
                                
                                <ul class="dropdown-menu" 
                                    id="user-menu">

                                    @can('access-admin-panel')

                                        <li class="nav-link">
                                            <a class="dropdown-item aurora-text-warning font-semibold" 
                                               href="{{ localizedRoute('admin.dashboard') }}">
                                                <span class="bi bi-shield-lock-fill" 
                                                      aria-hidden="true"> </span>
                                                {{ trans('navigation.admin') }}
                                            </a>
                                        </li>

                                    @endcan

                                    <li class="nav-link">
                                        <a class="dropdown-item" 
                                           href="{{ localizedRoute('user.dashboard', ['user' => $user->username]) }}">
                                            <span class="bi bi-layout-wtf" 
                                                  aria-hidden="true"> </span>
                                            {{ trans('navigation.dashboard') }}
                                        </a>
                                    </li>

                                    <li class="nav-link">
                                        <a class="dropdown-item" 
                                           href="{{ localizedRoute('profile.edit') }}">
                                            <span class="bi bi-person-circle" 
                                                  aria-hidden="true"> </span>
                                            {{ trans('navigation.profile') }}
                                        </a>
                                    </li>

                                    <hr class="dropdown-divider">

                                    <li class="nav-link">

                                        <form class="display-block" 
                                              action="{{ localizedRoute('logout') }}" 
                                              method="POST">
                                            @csrf

                                            <button class="dropdown-item" 
                                                    type="submit">

                                                <span class="bi bi-box-arrow-right" 
                                                      aria-hidden="true"> </span>

                                                {{ trans('navigation.logout') }}

                                            </button>

                                        </form>

                                    </li>

                                </ul>

                            </li>

                        @endauth

                    </ul>

                </div>

            @endif

        </nav>

    </header>