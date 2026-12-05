@php
    $backgroundClasses = [
        'bg-color-scandal',
        'bg-color-mimosa',
        'bg-color-selago',
        'bg-color-old-lace',
        'bg-color-polar',
        'bg-color-aquamarine',
    ];

    $background =
        $backgroundClasses[
            ($index ?? 0) % count($backgroundClasses)
        ];
@endphp

<div class="{{ $column ?? 'col-lg-4 col-md-6' }}">

    <div
        class="{{ ($compact ?? false) ? 'post-box-layout6' : 'post-box-layout4' }} box-border-dark-1 radius-default padding-20 {{ $background }} box-shadow-large shadow-style-2 transition-default"
    >

        <div class="figure-holder radius-default">

            <a
                href="{{ $post->url }}"
                class="link-wrap img-height-100"
            >

                <img
                    width="660"
                    height="470"
                    src="{{ media_url($post->featured_image) }}"
                    alt="{{ $post->featured_image_alt ?: $post->title }}"
                    loading="lazy"
                >

            </a>

        </div>

        <div class="content-holder">

            <div class="entry-category style-2 color-dark-1-fixed">

                <ul>

                    <li>

                        <a href="{{ route('category.show', ['category' => $post->category->slug]) }}">
                            {{ $post->category->name }}
                        </a>

                    </li>

                </ul>

            </div>

            <h3
                class="entry-title color-dark-1-fixed underline-animation"
            >

                <a
                    href="{{ $post->url }}"
                    class="link-wrap"
                >
                    {{ $post->title }}
                </a>

            </h3>

            @if($post->excerpt && !($compact ?? false))

                <p class="entry-description color-dark-1-fixed">

                    {{ $post->excerpt }}

                </p>

            @endif

            <ul class="entry-meta color-dark-1-fixed">

                @if($post->author)

                    <li class="post-author">

                        <a href="#">

                            @if($post->author->profile_photo)

                                <img
                                    src="{{ media_url($post->author->profile_photo) }}"
                                    alt="{{ $post->author->name }}"
                                >

                            @endif

                            {{ $post->author->name }}

                        </a>

                    </li>

                @endif

                <li>

                    <i class="regular-clock-circle"></i>

                    {{ $post->reading_time ?: 1 }} min read

                </li>

                <li>

                    <i class="regular-eye"></i>

                    {{ number_format($post->view_count) }}

                </li>

            </ul>

        </div>

    </div>

</div>