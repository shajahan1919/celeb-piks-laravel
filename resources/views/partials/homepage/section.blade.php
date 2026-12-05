@php
    $type = match(strtolower($section->section_type)) { 'trending' => 'TRENDING_TOPICS', 'lifestyle' => 'LIFESTYLE_GRID', 'technology' => 'TECH_MULTI_COLUMN', default => strtoupper($section->section_type) };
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

                        <div class="heading-nav-wrap cp-trending-nav">

                            <div class="section-heading heading-style-8 color-dark-1-fixed">

                                <h2 class="title h2-small">

                                    {{ $section->title ?: 'Trending Topics' }}

                                </h2>

                            </div>


                        </div>

                    </div>

                    <div class="col-lg-9 col-xxl-10">

                        <div
                            data-home-track="trending"
                            class="cp-trending-track"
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
                                                        <a href="{{ route('category.show',['category'=>$post->category->slug]) }}">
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

@elseif($type === 'HERO_FEATURED' && $posts->isNotEmpty())
<section class="space-top-30"><div class="container"><div class="row g-3 cp-hero-row">
<div class="col-lg-7">@include('partials.homepage.overlay',['post'=>$posts->first(),'ratio'=>'705 / 600','large'=>true])</div>
<div class="col-lg-5"><div class="cp-side" data-home-track="hero">
@foreach($posts->slice(1) as $index=>$post)
@include('partials.frontend.post-card',['post'=>$post,'index'=>$index+3,'column'=>'col-12'])
@endforeach
</div></div></div></div></section>
@elseif($type === 'STANDARD_POST_GRID' && $posts->isNotEmpty())
<section class="space-top-30"><div class="container">
@if($section->content_source === 'featured')
<div data-home-track="featured" class="cp-featured">
@foreach($posts as $post)<div>@include('partials.homepage.overlay',['post'=>$post,'ratio'=>'1 / 1'])</div>@endforeach
</div>
@else
@include('partials.homepage.heading')
<div class="row g-3 cp-equal">@foreach($posts as $index=>$post) @include('partials.frontend.post-card',['post'=>$post,'index'=>[3,0,2][$index % 3]]) @endforeach</div>
@endif
</div></section>
@elseif($type === 'CELEBRITY_GALLERY' && $posts->isNotEmpty())
<section class="space-top-50"><div class="container">@include('partials.homepage.heading')
<div class="row g-3"><div class="col-lg-8"><div class="row g-3">
<div class="col-12">@include('partials.homepage.overlay',['post'=>$posts->first(),'ratio'=>'810 / 558','large'=>true])</div>
@foreach($posts->slice(1,2) as $post)<div class="col-md-6">@include('partials.homepage.overlay',['post'=>$post,'ratio'=>'660 / 470'])</div>@endforeach
</div></div><div class="col-lg-4"><div class="post-box-layout7 box-border-dark-1 radius-default padding-20 bg-color-scandal h-100">
@foreach($posts->slice(3,5) as $post)
@if($loop->first) @include('partials.homepage.image',['ratio'=>'660 / 470']) @endif
<div class="content-holder"><h3 class="h3-small color-dark-1-fixed"><a href="{{ $post->url }}">{{ $post->title }}</a></h3>@include('partials.homepage.meta')</div>
@endforeach
</div></div></div></div></section>
@elseif($type === 'LIFESTYLE_GRID' && $posts->isNotEmpty())
<section class="space-top-40"><div class="container">@include('partials.homepage.heading')<div class="row g-3 cp-fashion">
<div class="col-lg-6">@include('partials.homepage.overlay',['post'=>$posts->first(),'ratio'=>'630 / 500','large'=>true])</div>
<div class="col-lg-6"><div class="row g-3 cp-equal">@foreach($posts->slice(1,4) as $index=>$post) @include('partials.frontend.post-card',['post'=>$post,'index'=>$index,'column'=>'col-md-6 col-12','compact'=>true]) @endforeach</div></div>
</div></div></section>
@elseif($type === 'TECH_MULTI_COLUMN' && $posts->isNotEmpty())
<section class="space-top-50"><div class="container">@include('partials.homepage.heading')<div class="row g-3 cp-equal">
@foreach($posts->chunk(3) as $group)
<div class="col-lg-4 col-md-6"><div class="post-box-layout12 box-border-dark-1 radius-default padding-20 {{ ['bg-color-scandal','bg-color-mimosa','bg-color-old-lace'][$loop->index % 3] }}">
@foreach($group as $post)<div class="single-item">@include('partials.homepage.image',['ratio'=>$loop->first?'660 / 440':'250 / 168'])<div class="content-holder"><h3 class="h3-small color-dark-1-fixed"><a href="{{ $post->url }}">{{ $post->title }}</a></h3>@if($loop->first) @include('partials.homepage.meta') @endif</div></div>@endforeach
</div></div>@endforeach
</div></div></section>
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
                        target="{{ $banner->target ?: '_self' }}" rel="noopener"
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
<section class="newsletter-wrap-layout1 space-top-60 space-bottom-60"><div class="container"><div class="newsletter-box-layout1 box-border-dark-1 radius-default bg-color-perano">
<h2 class="entry-title h2-medium f-w-700 color-dark-1-fixed">{{ \App\Models\SiteSetting::getValue('newsletter_title','SUBSCRIBE TO OUR NEWSLETTER') }}</h2>
<p class="entry-description color-dark-1-fixed">{{ \App\Models\SiteSetting::getValue('newsletter_description','Get the latest stories in your inbox.') }}</p>
@if(session('newsletter_success'))<div class="alert alert-success">{{ session('newsletter_success') }}</div>@endif
@error('email')<div class="alert alert-danger">{{ $message }}</div>@enderror
<form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-form box-border-dark-1 radius-default">@csrf<input type="email" name="email" class="email-input" placeholder="Email Address" aria-label="Email Address" value="{{ old('email') }}" required><button type="submit" class="axil-btn">{{ \App\Models\SiteSetting::getValue('newsletter_button_text','Subscribe') }} <i class="solid-navigation"></i></button></form>
</div></div></section>
@endif
