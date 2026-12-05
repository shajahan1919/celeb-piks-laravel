
 <?php
    $firstPost = $recentPosts->shift();

 ?>
 <div class="sidebar-widget">
                                <div class="section-heading heading-style-6">
                                    <h3 class="title">Recent Stories</h3>
                                </div>
                                <div class="widget-post post-layout1">
                                    <div class="post-box">
                                        <div class="figure-holder radius-default">
                                            <a href="{{ $firstPost->url }}" class="link-wrap figure-overlay img-height-100"><img width="700" height="470" src="{{ media_url($firstPost->featured_image) }}"
                    alt="{{ $firstPost->featured_image_alt ?: $firstPost->title }}" alt="{{ $firstPost->title }}"></a>
                                        </div>
                                        <div class="content-holder">
                                            <h3 class="entry-title color-light-1-fixed h3-small underline-animation"><a href="{{ $firstPost->url }}" class="link-wrap">{{ $firstPost->title }}</a></h3>
                                            <ul class="entry-meta color-light-1-fixed">
                                                <li>
                                                    <i class="regular-clock-circle"></i>{{ $firstPost->reading_time ?: 1 }} min read
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                     @foreach($recentPosts as $index => $recentPost)

                                    

                                    <div class="post-box">
                                        <div class="figure-holder radius-default">
                                            <a href="{{ $recentPost->url }}" class="link-wrap figure-overlay img-height-100"><img width="140" height="140" src="{{ media_url($recentPost->featured_image) }}"
                    alt="{{ $recentPost->featured_image_alt ?: $recentPost->title }}" alt="{{ $recentPost->title }}"></a>
                                        </div>
                                        <div class="content-holder">
                                            <h3 class="entry-title color-dark-1 underline-animation h3-extra-small"><a href="{{ $recentPost->url }}" class="link-wrap">{{ $recentPost->title }}</a></h3>
                                            <ul class="entry-meta color-dark-1">
                                                <li>
                                                    <i class="regular-clock-circle"></i>{{ $recentPost->reading_time ?: 1 }} min read
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    @endforeach

                                </div>
                            </div>