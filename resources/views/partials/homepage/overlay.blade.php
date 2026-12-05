<article class="cp-overlay box-border-dark-1 radius-default" style="--cp-ratio:{{ $ratio }}">
<a href="{{ $post->url }}" class="cp-overlay-link"><img src="{{ media_url($post->featured_image) }}" alt="{{ $post->featured_image_alt ?: $post->title }}"><h3 class="{{ ($large ?? false) ? 'h3-large' : 'h3-medium' }}">{{ $post->title }}</h3></a>
</article>
