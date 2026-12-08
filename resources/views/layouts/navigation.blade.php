<nav class="navbar navbar-expand-xl nova-navbar">
    <div class="container-fluid p-0">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}" aria-label="NovaCV - {{ __('messages.home') }}">
            <span class="brand-mark" aria-hidden="true">N</span>
            <span>NovaCV</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="{{ __('messages.toggle_navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav nova-main-nav">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>
                        {{ __('messages.home') }}
                    </a>
                </li>
                <li class="nav-item">
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <a class="nav-link {{ request()->routeIs('cvs.index', 'cvs.show') ? 'active' : '' }}" href="{{ route('cvs.index') }}" @if(request()->routeIs('cvs.index', 'cvs.show')) aria-current="page" @endif>
                                {{ __('messages.all_cvs') }}
                            </a>
                        @else
                            <a class="nav-link {{ request()->routeIs('cvs.my') ? 'active' : '' }}" href="{{ route('cvs.my') }}" @if(request()->routeIs('cvs.my')) aria-current="page" @endif>
                                {{ __('messages.my_cvs') }}
                            </a>
                        @endif
                    @else
                        <a class="nav-link" href="{{ route('home') }}#home-features-title">
                            {{ __('messages.discover') }}
                        </a>
                    @endauth
                </li>

                @auth
                    @if(Auth::user()->role === 'admin')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('dashboard', 'admin.*', 'cvs.procedure', 'logs.index', 'cvs.xml.tools') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" @if(request()->routeIs('dashboard', 'admin.*', 'cvs.procedure', 'logs.index', 'cvs.xml.tools')) aria-current="page" @endif>
                                {{ __('messages.admin_menu') }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">{{ __('messages.admin_dashboard') }}</a></li>
                                <li><a class="dropdown-item {{ request()->routeIs('admin.graphs') ? 'active' : '' }}" href="{{ route('admin.graphs') }}">{{ __('messages.admin_graphs_title') }}</a></li>
                                <li><a class="dropdown-item {{ request()->routeIs('cvs.procedure') ? 'active' : '' }}" href="{{ route('cvs.procedure') }}">{{ __('messages.procedure') }}</a></li>
                                <li><a class="dropdown-item {{ request()->routeIs('cvs.xml.tools') ? 'active' : '' }}" href="{{ route('cvs.xml.tools') }}">{{ __('messages.xml_tools') }}</a></li>
                                <li><a class="dropdown-item {{ request()->routeIs('logs.index') ? 'active' : '' }}" href="{{ route('logs.index') }}">{{ __('messages.history') }}</a></li>
                            </ul>
                        </li>
                    @endif

                    <li class="nav-item nova-create-link">
                        <a class="btn btn-primary btn-sm" href="{{ route('cvs.create') }}">{{ __('messages.create_cv') }} <span aria-hidden="true">+</span></a>
                    </li>
                @else
                    <li class="nav-item nova-create-link">
                        <a class="btn btn-primary btn-sm" href="{{ route('register') }}">{{ __('messages.create_cv') }} <span aria-hidden="true">+</span></a>
                    </li>
                @endauth
            </ul>

            <ul class="navbar-nav nova-actions">
                <li class="nav-item dropdown">
                    <a class="btn btn-outline-secondary btn-sm dropdown-toggle nova-language-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ __('messages.change_language') }}">
                        {{ strtoupper(app()->getLocale()) }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('language.switch', ['locale' => 'fr']) }}">{{ __('messages.language_fr') }}</a></li>
                        <li><a class="dropdown-item" href="{{ route('language.switch', ['locale' => 'en']) }}">{{ __('messages.language_en') }}</a></li>
                    </ul>
                </li>

                @guest
                    <li class="nav-item">
                        <a class="btn btn-link btn-sm nova-login-link" href="{{ route('login') }}">{{ __('messages.login') }}</a>
                    </li>
                @endguest

                @auth
                    <li class="nav-item dropdown">
                        <a class="btn btn-account dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="nova-account-avatar" aria-hidden="true">{{ mb_substr(Auth::user()->prenom ?: Auth::user()->nom, 0, 1) }}</span>
                            <span class="nova-account-name">{{ Auth::user()->prenom ?: Auth::user()->nom }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text small text-secondary">{{ Auth::user()->email }}</span></li>
                            <li><span class="dropdown-item-text"><span class="nova-role-badge {{ Auth::user()->role === 'admin' ? 'nova-role-admin' : 'nova-role-user' }}">{{ Auth::user()->role === 'admin' ? __('messages.admin_role') : __('messages.user_role') }}</span></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}" href="{{ route('profile.edit') }}">{{ __('messages.profile_menu') }}</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item nova-logout-item">{{ __('messages.logout') }}</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
