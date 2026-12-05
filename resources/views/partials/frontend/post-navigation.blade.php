@if($previousPost || $nextPost)
<div class="post-navigation">
@foreach(['prev'=>$previousPost,'next'=>$nextPost] as $direction=>$adjacent)
@if($adjacent)
<div class="post-box {{ $direction }}-post">
<div class="figure-holder"><a href="{{ $adjacent->url }}" class="link-wrap img-height-100"><img width="540" height="540" src="{{ media_url($adjacent->featured_image) }}" alt="{{ $adjacent->title }}"></a></div>
<div class="content-holder"><a href="{{ $adjacent->url }}" class="text-box {{ $direction }}-text">@if($direction==='prev')<i class="regular-arrow-left"></i> Previous Post @else Next Post <i class="regular-arrow-right"></i>@endif</a>
<h3 class="entry-title h3-small color-dark-1 underline-animation"><a href="{{ $adjacent->url }}">{{ $adjacent->title }}</a></h3></div>
</div>
@endif
@endforeach
</div>
@endif
