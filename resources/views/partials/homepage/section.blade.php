@php
    $type = $section->section_type;
    $posts = $section->resolved_posts ?? collect();

    $configuration = $section->configuration ?? [];

    $background =
        $section->background_style ?: 'bg-color-light-1';
@endphp

@if($type === 'TRENDING_TOPICS')

    <section
        class="category-wrap-layout-1 space-top-30 {{ $background }} transition-default"
    >

        <div class="container">

            <div class="slider-wrap-1 box-border-dark-1 bg-color-scandal padding-29 px-xs-0 radius-default transition-default">

                <div class="row g-3">

                    <div class="col-lg-3 col-xxl-2">

                        <div class="heading-nav-wrap">

                            <div class="section-heading heading-style-8 color-dark-1-fixed">

                                <h2 class="title h2-small">

                                    {{ $section->title ?: 'Trending Topics' }}

                                </h2>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-9 col-xxl-10">

                        <div
                            id="category-slider-1"
                            class="category-slider-1 gutter-30"
                        >

                            @foreach($posts as $post)

                                <div class="single-slide">

                                    <div class="category-box-layout1">

                                        <div class="figure-holder">

                                            <a
                                                href="{{ $post->url }}"
                                                class="link-wrap img-height-100"
                                            >

                                                <img
                                                    width="150"
                                                    height="150"
                                                    src="{{ media_url($post->featured_image) }}"
                                                    alt="{{ $post->title }}"
                                                    loading="lazy"
                                                >

                                            </a>

                                        </div>

                                        <div class="content-holder">

                                            <div class="entry-category style-1 color-dark-1-fixed">

                                                <ul>
                                                    <li>
                                                        <a href="#">
                                                            {{ $post->category->name }}
                                                        </a>
                                                    </li>
                                                </ul>

                                            </div>

                                            <h3 class="entry-title h3-extra-small color-dark-1-fixed underline-animation">

                                                <a
                                                    href="{{ $post->url }}"
                                                    class="link-wrap"
                                                >
                                                    {{ $post->title }}
                                                </a>

                                            </h3>

                                        </div>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

@elseif($type === 'HERO_FEATURED')

    @if($posts->count())

        @php
            $hero = $posts->first();
            $sidePosts = $posts->slice(1);
        @endphp

        <section class="post-wrap-layout1 space-top-30 bg-color-light-1 transition-default">

            <div class="container">

                <div class="row g-3">

                    <div class="col-lg-7">

                        <div class="post-box-layout1 box-border-dark-1 radius-default figure-scale-animation">

                            <div class="figure-holder radius-default">

                                <a
                                    href="{{ $hero->url }}"
                                    class="link-wrap figure-overlay img-height-100"
                                >

                                    <img
                                        width="810"
                                        height="540"
                                        src="{{ media_url($hero->featured_image) }}"
                                        alt="{{ $hero->title }}"
                                    >

                                </a>

                            </div>

                            <div class="content-holder">

                                <div class="entry-category style-2 color-light-1-fixed">

                                    <ul>
                                        <li>
                                            {{ $hero->category->name }}
                                        </li>
                                    </ul>

                                </div>

                                <h1 class="entry-title h2-large color-light-1-fixed underline-animation">

                                    <a
                                        href="{{ $hero->url }}"
                                        class="link-wrap"
                                    >
                                        {{ $hero->title }}
                                    </a>

                                </h1>

                                @if($hero->excerpt)

                                    <p class="entry-description color-light-1-fixed">

                                        {{ $hero->excerpt }}

                                    </p>

                                @endif

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-5">

                        @foreach($sidePosts as $index => $post)

                            <div class="mb-3">

                                @include(
                                    'partials.frontend.post-card',
                                    [
                                        'post' => $post,
                                        'index' => $index,
                                        'column' => 'col-12'
                                    ]
                                )

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>

        </section>

    @endif

@elseif($type === 'STANDARD_POST_GRID')

    @if($posts->count())

        <section class="post-wrap-layout3 space-top-50 bg-color-light-1 transition-default">

            <div class="container">

                <div class="section-heading heading-style-1">

                    <h2 class="title">
                        {{ $section->title }}
                    </h2>

                </div>

                <div class="row g-3">

                    @foreach($posts as $index => $post)

                        @include(
                            'partials.frontend.post-card',
                            [
                                'post' => $post,
                                'index' => $index
                            ]
                        )

                    @endforeach

                </div>

            </div>

        </section>

    @endif

@elseif($type === 'CELEBRITY_GALLERY')

    @if($posts->count())

        <section class="post-wrap-layout6 space-top-50 bg-color-light-2 transition-default">

            <div class="container">

                <div class="section-heading heading-style-1">

                    <h2 class="title">
                        {{ $section->title }}
                    </h2>

                </div>

                <div
                    id="post-slider-{{ $section->id }}"
                    class="post-slider-3 gutter-30"
                >

                    @foreach($posts as $index => $post)

                        <div class="single-slide">

                            <div class="post-box-layout6 box-border-dark-1 radius-default padding-20 bg-color-scandal">

                                <div class="figure-holder radius-default">

                                    <a
                                        href="{{ $post->url }}"
                                        class="link-wrap img-height-100"
                                    >

                                        <img
                                            width="660"
                                            height="470"
                                            src="{{ media_url($post->featured_image) }}"
                                            alt="{{ $post->title }}"
                                        >

                                    </a>

                                </div>

                                <div class="content-holder">

                                    <div class="entry-category style-2 color-dark-1-fixed">

                                        <ul>

                                            <li>

                                                <a href="#">

                                                    {{ $post->category->name }}

                                                </a>

                                            </li>

                                        </ul>

                                    </div>

                                    <h3 class="entry-title color-dark-1-fixed underline-animation">

                                        <a
                                            href="{{ $post->url }}"
                                            class="link-wrap"
                                        >
                                            {{ $post->title }}
                                        </a>

                                    </h3>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </section>

    @endif

@elseif($type === 'LIFESTYLE_GRID')

    @if($posts->count())

        <section class="post-wrap-layout7 space-top-40 bg-color-light-1 transition-default">

            <div class="container">

                <div class="section-heading heading-style-1">

                    <h2 class="title">
                        {{ $section->title }}
                    </h2>

                </div>

                <div class="row g-3">

                    @foreach($posts as $index => $post)

                        @include(
                            'partials.frontend.post-card',
                            [
                                'post' => $post,
                                'index' => $index
                            ]
                        )

                    @endforeach

                </div>

            </div>

        </section>

    @endif

@elseif($type === 'TECH_MULTI_COLUMN')

    @if($posts->count())

        <section class="post-wrap-layout7 space-top-40 bg-color-light-1 transition-default">

            <div class="container">

                <div class="section-heading heading-style-1">

                    <h2 class="title">
                        {{ $section->title }}
                    </h2>

                </div>

                <div class="row g-3">

                    @foreach($posts as $index => $post)

                        @include(
                            'partials.frontend.post-card',
                            [
                                'post' => $post,
                                'index' => $index
                            ]
                        )

                    @endforeach

                </div>

            </div>

        </section>

    @endif

@elseif($type === 'BANNER')

    @php
        $bannerId = $configuration['banner_id'] ?? null;

        $banner = \App\Models\Banner::query()
            ->where('is_active', true)
            ->when(
                $bannerId,
                fn ($query) => $query->where('id', $bannerId)
            )
            ->where(function ($query) {
                $query
                    ->whereNull('start_date')
                    ->orWhere('start_date', '<=', now());
            })
            ->where(function ($query) {
                $query
                    ->whereNull('end_date')
                    ->orWhere('end_date', '>=', now());
            })
            ->orderBy('sort_order')
            ->first();
    @endphp

    @if($banner)

        <section class="space-top-30 bg-color-light-1">

            <div class="container">

                <div class="banner-figure-holder">

                    <a
                        href="{{ $banner->url ?: '#' }}"
                        target="{{ $banner->target ?: '_self' }}"
                        class="link-wrap img-height-100"
                    >

                        <img
                            src="{{ media_url($banner->image) }}"
                            alt="{{ $banner->alt_text ?: $banner->title }}"
                            class="w-100"
                        >

                    </a>

                </div>

            </div>

        </section>

    @endif

@elseif($type === 'NEWSLETTER')

    <section class="space-top-50 space-bottom-50 bg-color-light-2">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-8">

                    @include('partials.frontend.newsletter')

                </div>

            </div>

        </div>

    </section>

@endif