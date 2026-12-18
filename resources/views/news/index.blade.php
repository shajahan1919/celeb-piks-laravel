@extends('layouts.frontend')

@section('title', filled($seoTitle ?? null) ? $seoTitle : (($archiveTitle ?? $category?->name ?? 'Search') . ' | CELEBPIKS'))

@section(
    'meta_description',
    $category?->seo_description ?: ($category?->description ?: 'Latest stories from CELEBPIKS.')
)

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

                        <li
                            class="breadcrumb-item active"
                            aria-current="page"
                        >
                            {{ $archiveTitle ?? $category?->name ?? 'Search' }}
                        </li>

                    </ol>

                </nav>

            </div>

        </div>

    </section>


    {{-- Archive --}}
    <section class="archive-wrap-layout-2 space-top-60 bg-color-light-1 transition-default">

        <div class="container">

            <div class="row">

                {{-- Main Content --}}
                <div class="col-lg-12">

                   

                    {{-- Posts --}}
                    <div id="postContainer" class="row g-3  pe-lg-4">

                        @forelse($posts as $index => $post)

                            <div class="col-12 post-item">

                                <div class="post-box-layout20 box-border-dark-1 radius-default padding-20 figure-scale-animation {{ ['bg-color-scandal', 'bg-color-mimosa', 'bg-color-selago', 'bg-color-old-lace'][$index % 4] }} box-shadow-large shadow-style-2 transition-default">


                                    <div class="figure-holder radius-default">
                                        <a href="{{ $post->url }}" class="link-wrap img-height-100"><img width="500" height="500" src="{{ media_url($post->featured_image) }}" alt="{{ $post->featured_image_alt ?: $post->title }}" loading="lazy" ></a>
                                    </div>

                                     <div class="content-holder">
                                        <div>
                                            @if($post->category)
                                            <div class="entry-category style-2 color-dark-1-fixed">
                                                <ul>
                                                    <li>
                                                        <a href="{{ route('category.show', ['category' => $post->category->slug]) }}"> {{ strtoupper($post->category->name) }}  </a>
                                                    </li>
                                                </ul>
                                            </div>
                                             @endif
                                            <h3 class="entry-title color-dark-1-fixed underline-animation"><a href="{{ $post->url }}" class="link-wrap">  {{ $post->title }} </a></h3>
                                             @if($post->excerpt)
                                            <p class="entry-description color-dark-1-fixed">
                                                  {{ $post->excerpt }}
                                            </p>
                                             @endif
                                            <a href="{{ $post->url }}" class="btn-text color-dark-1-fixed mt-3">Read
                                                More<span class="icon-holder"><i class="regular-arrow-right"></i></span></a>
                                        </div>
                                    </div>


                                  
                                </div>

                            </div>

                        @empty

                            <div class="col-12">

                                <div class="alert alert-info">

                                    @if(request('q'))

                                        No stories found for
                                        <strong>{{ request('q') }}</strong>.

                                    @else

                                        No stories found.

                                    @endif

                                </div>

                            </div>

                        @endforelse

                    </div>

                    
                    {{-- Pagination --}}
                    @if($posts->hasPages())

                        <div class="mt-5">

                            {{ $posts->links('pagination::bootstrap-5') }}

                        </div>

                    @endif

                </div>


                

            </div>

        </div>

        <div class="container">&nbsp;</div>

    </section>



@endsection

 