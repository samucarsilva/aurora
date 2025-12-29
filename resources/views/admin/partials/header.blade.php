@php
    $user = auth()->user();
@endphp

    <header class="aurora-header">

        <nav class="aurora-navbar">

            <div class="aurora-logo">

                <a class="aurora-logo" 
                   href="{{ localizedRoute('admin.dashboard') }}"> ADMIN </a>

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
                               href="{{ localizedRoute('admin.aurora.edit') }}">
                                {{ $config['site_name'] }}
                            </a>
                        </li>

                        <li>
                            <a class="nav-link" 
                               href="{{ localizedRoute('admin.dashboard') }}">
                                {{ trans('navigation.dashboard') }}
                            </a>
                        </li>

                        <li>
                            <a class="nav-link" 
                               href="{{ localizedRoute('admin.courses.index') }}">
                                {{ trans('navigation.courses') }}
                            </a>
                        </li>

                        <li>
                            <a class="nav-link" 
                               href="{{ localizedRoute('admin.users.index') }}">
                                {{ trans('navigation.users') }}
                            </a>
                        </li>

                        @auth

                            <li class="dropdown-container">
                                
                                <a id="user-menu-toggle" 
                                   role="button">
                                    <img class="profile-thumbnail" 
                                         src="{{ $user->profile_picture_url }}" 
                                         alt="{{ trans('pages.profile.profile-picture-alt', ['user' => $user]) }}">
                                </a>
                                
                                <ul class="dropdown-menu" 
                                    id="user-menu">

                                    <li>
                                        <a class="dropdown-item aurora-text-warning font-semibold" 
                                           href="{{ localizedRoute('admin.dashboard') }}">
                                            <span class="bi bi-shield-lock-fill" 
                                                  aria-hidden="true"> </span>
                                            {{ trans('navigation.admin') }}
                                        </a>
                                    </li>

                                    <li>
                                        <a class="dropdown-item" 
                                           href="{{ localizedRoute('user.dashboard', ['user' => $user->username]) }}">
                                            <span class="bi bi-layout-wtf" 
                                                  aria-hidden="true"> </span>
                                            {{ trans('navigation.dashboard') }}
                                        </a>
                                    </li>

                                    <li>
                                        <a class="dropdown-item" 
                                           href="{{ localizedRoute('profile.edit') }}">
                                            <span class="bi bi-person-circle"
                                                  aria-hidden="true"> </span>
                                            {{ trans('navigation.profile') }}
                                        </a>
                                    </li>

                                        <hr class="dropdown-divider">

                                    <li>

                                        <form class="display-block" 
                                              action="{{ localizedRoute('logout') }}" 
                                              method="POST">
                                            @csrf

                                            <button class="dropdown-item width-full text-start" 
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