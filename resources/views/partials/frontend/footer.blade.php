<footer class="footer footer1">

    @if(count(\App\Models\SiteSetting::getValue('instagram_images', []) ?: []) && (!request()->routeIs('home') || \App\Models\SiteSetting::getValue('homepage_show_instagram', true)))
<div class="footer-top">

        <div class="container">

            <div>

                <div class="section-heading">

                    <h2 class="title">
                        {{ \App\Models\SiteSetting::getValue('instagram_title', 'Follow Us On Instagram') }}
                    </h2>

                </div>

                <div class="instagram-wrap-layout1">

                    @php
                        $instagramProfile = trim((string) config('social.instagram'));
                    @endphp
                    @if(filter_var($instagramProfile, FILTER_VALIDATE_URL) && in_array(parse_url($instagramProfile, PHP_URL_SCHEME), ['http', 'https'], true))
                        <a target="_blank" rel="noopener noreferrer" href="{{ $instagramProfile }}" class="follow-btn">
                            {{ \App\Models\SiteSetting::getValue('instagram_button_text', 'Follow Us') }}
                            <i class="solid-navigation"></i>
                        </a>
                    @endif

                    @php
                        $instagramPosts = \App\Models\SiteSetting::getValue('instagram_images', []);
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

                                    <div class="figure-holder radius-default" style="aspect-ratio:1;overflow:hidden">

                                        <a
                                            href="{{ $instagramPost['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer"
                                            class="link-wrap img-height-100" style="display:block;width:100%;height:100%"
                                        >

                                            <img
                                                width="300"
                                                height="300"
                                                src="{{ media_url($instagramPost['image'] ?? null) }}"
                                                alt="{{ $instagramPost['alt'] ?? 'Instagram image' }}"
                                                loading="lazy" style="display:block;width:100%;height:100%;object-fit:cover"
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

    @endif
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