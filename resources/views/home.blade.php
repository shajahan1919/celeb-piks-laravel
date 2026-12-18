@extends('layouts.frontend')

@section('title', filled(\App\Models\SiteSetting::getValue('homepage_meta_title')) ? \App\Models\SiteSetting::getValue('homepage_meta_title') : 'CELEBPIKS | Celebrity News, Entertainment & Trending Stories')

@section(
    'meta_description',
    \App\Models\SiteSetting::getValue('homepage_meta_description', 'Latest celebrity news, gossip, entertainment, fashion, technology and trending stories from CELEBPIKS.')
)

@section('canonical', \App\Models\SiteSetting::getValue('homepage_canonical_url') ?: route('home'))

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/celeb-home.css') }}?v=20261205-3">
@endpush
@push('scripts')
<script src="{{ asset('assets/js/celeb-home.js') }}?v=20261205-3" defer></script>
@endpush
@section('content')
<div class="cp-home">

    @forelse($sections as $section)

        @include(
            'partials.homepage.section',
            [
                'section' => $section
            ]
        )

    @empty
    @unless($homepageHasSections)

        <section class="space-top-60 space-bottom-60 bg-color-light-1">

            <div class="container">

                <div class="section-heading heading-style-1">

                    <h2 class="title">
                        Latest Stories
                    </h2>

                </div>

                <div class="row g-3">

                    @php
                        $fallbackPosts = \App\Models\Post::query()
                            ->with(['category', 'author'])
                            ->where('status', 'published')
                            ->where('is_active', true)
                            ->whereNotNull('published_at')
                            ->where('published_at', '<=', now())
                            ->latest('published_at')
                            ->limit(12)
                            ->get();
                    @endphp

                    @foreach($fallbackPosts as $index => $post)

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

    @endunless
    @endforelse

</div>
@endsection