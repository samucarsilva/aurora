    <footer class="aurora-footer">

        <div class="footer-container">

            <div class="footer-main">

                <nav>

                    <ul class="aurora-menu">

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

                    </ul>

                </nav>

                <div class="footer-right">

                    <a class="nav-link" 
                       href="https://github.com/samucarsilva/aurora" 
                       target="_blank" 
                       rel="noopener noreferrer">
                        <span class="bi bi-github social-icon" 
                              aria-hidden="true"> </span>
                    </a>

                </div>

            </div>

            <div class="footer-bottom">

                <div class="copyright-section">
                    <p>
                        {!! trans('aurora.platform.copyright', ['year' => date('Y')]) !!}
                    </p>
                </div>

                <a class="nav-link" 
                   href="{{ localizedRoute('certificate.show') }}">
                    {{ trans('navigation.verify') }}
                </a>

            </div>

        </div>

    </footer>