@extends('layouts.frontend')

@section('title', filled($post->seo_title) ? $post->seo_title : $post->title)

@section(
    'meta_description',
    $post->seo_description ?: ($post->excerpt ?: '')
)

@section('canonical', $post->url)

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/celeb-related.css') }}">
@endpush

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

                        @include('partials.frontend.social-share')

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


@if(!empty($post->content_blocks))
@include('partials.frontend.content-blocks')
@else
@include('partials.frontend.legacy-content')
@endif

<div class="tag-share-wrap">
@if($post->tags->isNotEmpty())
<div class="tagcloud-wrap"><h4 class="mb-2 h4-small">Tags:</h4><div class="tagcloud">
@foreach($post->tags as $tag)
<a class="tag-cloud-link" href="{{ route('tags.show', ['tag'=>$tag->slug]) }}">{{ $tag->name }}</a>
@endforeach
</div></div>
@endif
<div class="share-wrap"><h4 class="mb-2 h4-small">Share:</h4>@include('partials.frontend.social-share', ['shareSize'=>'size-large'])</div>
</div>
@include('partials.frontend.post-navigation')
                    </article>

                </div>

                
                

                {{-- Sidebar --}}
                <div class="col-lg-4  sticky-coloum-item">

                    <aside class="sidebar-global  sidebar-layout4">
                        @include('partials.frontend.shortstories',['recentPosts' => $recentPosts])
                        @include('partials.frontend.sidebar-banner')
                        @include('partials.frontend.newsletter')
                        @include('partials.frontend.followus')
                    </aside>

                </div>

            </div>

        </div>

    </section>


    {{-- Related Articles --}}
    @if($relatedPosts->count())

        <section class="space-top-50 space-bottom-60 bg-color-light-2 cp-related">

            <div class="container">

                <div class="section-heading heading-style-1">

                    <h2 class="title">
                        Related Articles
                    </h2>

                </div>


                <div class="position-relative cp-related-slider">
                    <div id="post-slider-3" class="post-slider-3 gutter-30 outer-top-5">
                        @foreach($relatedPosts as $index => $related)
                            @include('partials.frontend.post-card', ['post' => $related, 'index' => $index, 'column' => 'single-slide', 'compact' => true])
                        @endforeach
                    </div>
                    @if($relatedPosts->count() > 1)
                    <ul class="slider-navigation-layout1 position-layout2 color-light-1 nav-size-large"><li id="post-prev-3" class="prev"><i class="regular-arrow-left"></i></li><li id="post-next-3" class="next"><i class="regular-arrow-right"></i></li></ul>
                    @endif
                </div>

            </div>

        </section>

    @endif

@endsection