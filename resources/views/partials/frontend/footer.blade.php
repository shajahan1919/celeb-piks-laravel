<footer class="footer footer1">

    <div class="footer-top">

        <div class="container">

            <div>

                <div class="section-heading">

                    <h2 class="title">
                        Follow Us On Instagram
                    </h2>

                </div>

                <div class="instagram-wrap-layout1">

                    @php
                        $instagram = \App\Models\SocialLink::query()
                            ->where('platform', 'instagram')
                            ->where('is_active', true)
                            ->orderBy('sort_order')
                            ->first();
                    @endphp

                    <a
                        target="_blank"
                        href="{{ $instagram?->url ?? '#' }}"
                        class="follow-btn"
                    >
                        Follow Us
                        <i class="solid-navigation"></i>
                    </a>

                    @php
                        $instagramPosts = \App\Models\Post::query()
                            ->where('status', 'published')
                            ->where('is_active', true)
                            ->whereNotNull('featured_image')
                            ->latest('published_at')
                            ->limit(4)
                            ->get();
                    @endphp

                    <div class="row g-3">

                        @foreach($instagramPosts as $index => $instagramPost)

                            @php
                                $backgroundClasses = [
                                    'bg-color-scandal',
                                    'bg-color-mimosa',
                                    'bg-color-selago',
                                    'bg-color-old-lace',
                                ];

                                $background =
                                    $backgroundClasses[$index % count($backgroundClasses)];
                            @endphp

                            <div class="col-lg-3 col-6">

                                <div
                                    class="instagram-box-layout1 box-border-light-1-fixed padding-20 pxy-xs-10 radius-default {{ $background }}"
                                >

                                    <div class="figure-holder radius-default">

                                        <a
                                            href="{{ route(
                                                'posts.show',
                                                [
                                                    'category' => $instagramPost->category->slug,
                                                    'slug' => $instagramPost->slug
                                                ]
                                            ) }}"
                                            class="link-wrap img-height-100"
                                        >

                                            <img
                                                width="300"
                                                height="300"
                                                src="{{ media_url($instagramPost->featured_image) }}"
                                                alt="{{ $instagramPost->featured_image_alt ?: $instagramPost->title }}"
                                                loading="lazy"
                                            >

                                        </a>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="footer-bottom">

        <div class="container">

            <div class="footer-copyright">

                <span class="copyright-text">

                    © {{ date('Y') }}.
                    All rights reserved by
                    <a href="{{ route('home') }}">
                        CELEBPIKS
                    </a>

                </span>

            </div>

        </div>

    </div>

</footer>