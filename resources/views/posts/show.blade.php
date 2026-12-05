@extends('layouts.frontend')

@section('title', $post->seo_title ?: $post->title)

@section(
    'meta_description',
    $post->seo_description ?: ($post->excerpt ?: '')
)

@section('canonical', $post->canonical_url ?: $post->url)

@section('content')

    {{-- Breadcrumb --}}
    <section class="breadcrumb-wrap-layout1 bg-color-old-lace">

        <div class="container">

            <div class="breadcrumb-layout1">

                <nav aria-label="breadcrumb">

                    <ol class="breadcrumb">

                        <li class="breadcrumb-item">

                            <a href="{{ route('home') }}">
                                Home
                            </a>

                        </li>

                        @if($post->category)

                            <li class="breadcrumb-item">

                                <a
                                    href="{{ route('category.show', [
                                        'category' => $post->category->slug
                                    ]) }}"
                                >
                                    {{ $post->category->name }}
                                </a>

                            </li>

                        @endif

                        <li
                            class="breadcrumb-item active"
                            aria-current="page"
                        >
                            {{ \Illuminate\Support\Str::limit($post->title, 50) }}
                        </li>

                    </ol>

                </nav>

            </div>

        </div>

    </section>


    {{-- Single Post --}}
    <section class="space-top-60 space-bottom-60 single-blog-wrap1 bg-color-light-1 transition-default">

        <div class="container">

            <div class="row sticky-coloum-wrap">

                {{-- Main Content --}}
                <div class="col-lg-8 sticky-coloum-item">

                    <article class="single-blog-content content-layout1 pe-lg-4">

                        {{-- Category --}}
                        @if($post->category)

                            <div class="entry-category style-2 color-dark-1">

                                <ul>

                                    <li>

                                        <a
                                            href="{{ route('category.show', [
                                                'category' => $post->category->slug
                                            ]) }}"
                                        >
                                            {{ strtoupper($post->category->name) }}
                                        </a>

                                    </li>

                                </ul>

                            </div>

                        @endif


                        {{-- Title --}}
                        <h1 class="entry-title color-dark-1">

                            {{ $post->title }}

                        </h1>

                        {{-- Social Sharing --}}
                        <div class="axil-social social-layout-1 size-small gap-12">

                            <ul>

                                {{-- Facebook --}}
                                <li class="facebook">

                                    <a
                                        target="_blank"
                                        rel="noopener"
                                        href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($post->url) }}"
                                        aria-label="Share on Facebook"
                                    >

                                        <i class="solid-facebook2"></i>

                                    </a>

                                </li>


                                {{-- X / Twitter --}}
                                <li class="twitter">

                                    <a
                                        target="_blank"
                                        rel="noopener"
                                        href="https://twitter.com/intent/tweet?url={{ urlencode($post->url) }}&text={{ urlencode($post->title) }}"
                                        aria-label="Share on X"
                                    >

                                        <i class="regular-twitter"></i>

                                    </a>

                                </li>


                                {{-- Email --}}
                                <li class="mail-fast">

                                    <a
                                        href="mailto:?subject={{ urlencode($post->title) }}&body={{ urlencode($post->url) }}"
                                        aria-label="Share by email"
                                    >

                                        <i class="regular-mail-fast"></i>

                                    </a>

                                </li>


                                {{-- WhatsApp --}}
                                <li class="whatsapp">

                                    <a
                                        target="_blank"
                                        rel="noopener"
                                        href="https://wa.me/?text={{ urlencode($post->title . ' ' . $post->url) }}"
                                        aria-label="Share on WhatsApp"
                                    >

                                        <i class="regular-whatsapp"></i>

                                    </a>

                                </li>

                            </ul>

                        </div>


                        {{-- Featured Image --}}
                        @if($post->featured_image)

                            <div class="mb-4 box-border-dark-1 radius-default transition-default">

                                <div class="figure-holder img-height-100 radius-medium">

                                    <img
                                        width="810"
                                        height="490"
                                        src="{{ media_url($post->featured_image) }}"
                                        alt="{{ $post->featured_image_alt ?: $post->title }}"
                                    >

                                </div>

                            </div>

                        @endif


                        {{-- Excerpt --}}
                        @if($post->excerpt)

                            <p class="lead">

                                {{ $post->excerpt }}

                            </p>

                        @endif


                        {{-- Video --}}
                        @if($post->post_type === 'video')

                            @php

                                $videoUrl = data_get(
                                    $post->configuration ?? [],
                                    'video_url'
                                );

                            @endphp

                            @if($videoUrl)

                                <div class="video-post-wrap">

                                    <div class="ratio ratio-16x9">

                                        <iframe
                                            src="{{ $videoUrl }}"
                                            title="{{ $post->title }}"
                                            allowfullscreen
                                        ></iframe>

                                    </div>

                                </div>

                            @endif

                        @endif


                        {{-- Article Content --}}
                        <div class="post-content">

                            {!! $post->content !!}

                        </div>


                        {{-- Gallery / Slider --}}
                        @if($post->images->count())

                            @php

                                $galleryImages = $post->images
                                    ->where('is_active', true)
                                    ->whereIn('image_type', ['slider', 'gallery']);

                            @endphp

                            @if($galleryImages->count())

                                <div class="banner-figure-holder mb-4">

                                    <div
                                        id="post-slider-4"
                                        class="post-slider-4 img-height-100 gutter-30"
                                    >

                                        @foreach($galleryImages as $image)

                                            <div class="single-slide">

                                                <div class="box-border-dark-1 radius-default transition-default">

                                                    <div class="figure-holder radius-medium">

                                                        <img
                                                            width="810"
                                                            height="490"
                                                            src="{{ media_url($image->image) }}"
                                                            alt="{{ $image->alt_text ?: $post->title }}"
                                                        >

                                                    </div>

                                                </div>


                                                @if($image->caption)

                                                    <div class="figure-caption text-center">

                                                        {{ $image->caption }}

                                                    </div>

                                                @endif

                                            </div>

                                        @endforeach

                                    </div>

                                </div>

                            @endif

                        @endif


                        {{-- Quote --}}
                        @if($post->quote_text)

                            <blockquote>

                                <p>
                                    {{ $post->quote_text }}
                                </p>

                                @if($post->quote_author)

                                    <cite>
                                        {{ $post->quote_author }}
                                    </cite>

                                @endif

                            </blockquote>

                        @endif


                        {{-- Tags --}}
                        @if($post->tags->count())

                            <div class="tag-share-wrap">

                                <div class="tagcloud-wrap">

                                    <h4 class="mb-2 h4-small">
                                        Tags:
                                    </h4>

                                    <div class="tagcloud">

                                        @foreach($post->tags as $tag)

                                            <a
                                                href="{{ route('search', [
                                                    'q' => $tag->name
                                                ]) }}"
                                                class="tag-cloud-link"
                                            >

                                                <span class="icon-holder">

                                                    <i class="solid-interactive"></i>

                                                </span>

                                                {{ $tag->name }}

                                            </a>

                                        @endforeach

                                    </div>

                                </div>

                            </div>

                        @endif


                      


                        {{-- Previous / Next --}}
                        <div class="d-flex justify-content-between gap-3 mt-5">

                            @if($previousPost)

                                <a
                                    href="{{ route('posts.show', [
                                        'category' => $previousPost->category->slug,
                                        'slug' => $previousPost->slug
                                    ]) }}"
                                    class="axil-btn axil-btn-fill axil-btn-dark-fixed"
                                >

                                    ← Previous

                                </a>

                            @else

                                <span></span>

                            @endif


                            @if($nextPost)

                                <a
                                    href="{{ route('posts.show', [
                                        'category' => $nextPost->category->slug,
                                        'slug' => $nextPost->slug
                                    ]) }}"
                                    class="axil-btn axil-btn-fill axil-btn-dark-fixed"
                                >

                                    Next →

                                </a>

                            @endif

                        </div>

                    </article>

                </div>

                
                

                {{-- Sidebar --}}
                <div class="col-lg-4  sticky-coloum-item">

                    <aside class="sidebar-global  sidebar-layout4">
                        @include('partials.frontend.shortstories',['recentPosts' => $recentPosts])
                        @include('partials.frontend.newsletter')
                        @include('partials.frontend.followus')
                    </aside>

                </div>

            </div>

        </div>

    </section>


    {{-- Related Articles --}}
    @if($relatedPosts->count())

        <section class="space-top-50 space-bottom-60 bg-color-light-2">

            <div class="container">

                <div class="section-heading heading-style-1">

                    <h2 class="title">
                        Related Articles
                    </h2>

                </div>


                <div class="row g-3">

                    @foreach($relatedPosts as $index => $related)

                        @include(
                            'partials.frontend.post-card',
                            [
                                'post' => $related,
                                'index' => $index,
                                'column' => 'col-lg-4 col-md-6'
                            ]
                        )

                    @endforeach

                </div>

            </div>

        </section>

    @endif

@endsection