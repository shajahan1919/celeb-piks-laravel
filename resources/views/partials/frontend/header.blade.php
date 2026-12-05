<header class="header header1 sticky-on">

    <div id="sticky-placeholder"></div>

    <div id="navbar-wrap" class="navbar-wrap">

        <div class="container">

            <div class="d-flex align-items-center justify-content-between">

                <div class="d-md-block d-none">

                    <a
                        href="{{ route('home') }}"
                        class="link-wrap desktop-logo img-height-100"
                        aria-label="Site Logo"
                    >
                        <img
                            width="131"
                            height="47"
                            src="{{ asset('assets/media/logo-dark.svg') }}"
                            alt="CELEBPIKS"
                        >
                    </a>

                </div>

                <div class="d-md-none d-block">

                    <a
                        href="{{ route('home') }}"
                        class="link-wrap mobile-logo img-height-100"
                        aria-label="Site Logo"
                    >
                        <img
                            width="86"
                            height="31"
                            src="{{ asset('assets/media/mobile-logo.svg') }}"
                            alt="CELEBPIKS"
                        >
                    </a>

                </div>

                <div
                    id="mobilemenu-popup"
                    class="offcanvas mobile-menu-wrap"
                >

                    <div class="mobile-logo-wrap d-lg-none d-block">

                        <div class="logo-holder">

                            <a
                                href="{{ route('home') }}"
                                class="link-wrap single-logo light-mode img-height-100"
                                aria-label="Site Logo"
                            >
                                <img
                                    width="131"
                                    height="47"
                                    src="{{ asset('assets/media/logo-dark.svg') }}"
                                    alt="CELEBPIKS"
                                >
                            </a>

                            <a
                                href="{{ route('home') }}"
                                class="link-wrap single-logo dark-mode img-height-100"
                                aria-label="Site Logo"
                            >
                                <img
                                    width="131"
                                    height="47"
                                    src="{{ asset('assets/media/logo-light.svg') }}"
                                    alt="CELEBPIKS"
                                >
                            </a>

                        </div>

                        <button
                            aria-label="Close menu"
                            type="button"
                            class="mobile-close"
                            data-bs-dismiss="offcanvas"
                        >
                            <i class="regular-multiply-circle"></i>
                        </button>

                    </div>

                    <nav
                        id="dropdown"
                        class="template-main-menu"
                    >

                        <ul class="menu">
    @forelse($navigationCategories ?? collect() as $category)

        @php
            $children = $category->subcategories ?? collect();
        @endphp

        <li class="menu-item {{ $children->isNotEmpty() ? 'menu-item-has-children' : '' }}">

            <a href="{{ route('category.show', ['category' => $category->slug]) }}">
                {{ strtoupper($category->name) }}
            </a>

            @if($children->isNotEmpty())
                <ul class="sub-menu">

                    @foreach($children as $subcategory)

                        <li class="menu-item">
                            <a href="{{ route('category.show', [
                                'category' => $category->slug,
                                'subcategory' => $subcategory->slug,
                            ]) }}">
                                {{ $subcategory->name }}
                            </a>
                        </li>

                    @endforeach

                </ul>
            @endif

        </li>

    @empty

        <li class="menu-item">
            <a href="{{ route('category.show', ['category' => 'news-and-gossip']) }}">
                NEWS & GOSSIP
            </a>
        </li>

    @endforelse
</ul>

                    </nav>

                </div>

                <div class="d-flex align-items-center gap-3">

                    <div class="d-lg-none d-block">

                        <div class="my_switcher">

                            <ul>

                                <li title="Light Mode">

                                    <button
                                        type="button"
                                        aria-label="Light"
                                        class="setColor light"
                                        data-theme="light"
                                    >
                                        <i class="solid-light-mode"></i>
                                    </button>

                                </li>

                                <li title="Dark Mode">

                                    <button
                                        type="button"
                                        aria-label="Dark"
                                        class="setColor dark"
                                        data-theme="dark"
                                    >
                                        <i class="solid-half-moon"></i>
                                    </button>

                                </li>

                            </ul>

                        </div>

                    </div>

                    <div class="search-wrap">

                        <a
                            href="#search-trigger"
                            aria-label="Search"
                        >
                            <i class="regular-search-02"></i>
                        </a>

                    </div>

                    <div class="mobile-menu-btn d-lg-none d-block">

                        <button
                            aria-label="Open menu"
                            class="btn-wrap"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#mobilemenu-popup"
                        >
                            <span></span>
                            <span></span>
                            <span></span>
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

</header>