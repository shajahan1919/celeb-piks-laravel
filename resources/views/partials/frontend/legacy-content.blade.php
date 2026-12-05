                        {{-- Article Content --}}
                        <div class="post-content">

                            {!! \Illuminate\Support\Str::sanitizeHtml($post->content ?? '') !!}

                        </div>


                        {{-- Gallery / Slider --}}
                        @if($post->images->count())

                            @php

                                $galleryImages = $post->images
                                    ->where('is_active', true)
                                    ->whereIn('image_type', ['slider', 'gallery']);

                            @endphp

                            @if($galleryImages->count())

                                <div class="banner-figure-holder mb-4 position-relative">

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
                                    @if($galleryImages->count() > 1)
                                    <ul class="slider-navigation-layout1 color-light-1-fixed nav-size-regular position-layout1"><li id="post-prev-4" class="prev"><i class="regular-arrow-left"></i></li><li id="post-next-4" class="next"><i class="regular-arrow-right"></i></li></ul>
                                    @endif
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


@include('partials.frontend.content-images', ['images' => $post->images->where('is_active', true)->where('image_type', 'content')])
