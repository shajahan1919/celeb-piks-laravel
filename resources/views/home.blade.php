@extends('layouts.frontend')

@section('title', 'CELEBPIKS | Celebrity News, Entertainment & Trending Stories')

@section(
    'meta_description',
    'Latest celebrity news, gossip, entertainment, fashion, technology and trending stories from CELEBPIKS.'
)

@section('content')

    @forelse($sections as $section)

        @include(
            'partials.homepage.section',
            [
                'section' => $section
            ]
        )

    @empty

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

    @endforelse

@endsection