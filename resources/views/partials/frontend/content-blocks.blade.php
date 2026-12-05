@foreach($post->content_blocks as $block)
@php
$data = $block['data'] ?? [];
@endphp
@switch($block['type'] ?? '')
@case('text')
<div class="post-content">{!! \Illuminate\Support\Str::sanitizeHtml($data['html'] ?? '') !!}</div>
@break
@case('heading')
@if(($data['level'] ?? '') === 'h2')<h2>{{ $data['text'] ?? '' }}</h2>
@elseif(($data['level'] ?? '') === 'h4')<h4>{{ $data['text'] ?? '' }}</h4>
@else<h3>{{ $data['text'] ?? '' }}</h3>@endif
@break
@case('quote')
<blockquote><p>{{ $data['text'] ?? '' }}</p>@if(!empty($data['author']))<cite>{{ $data['author'] }}</cite>@endif</blockquote>
@break
@case('images')
@php
$items = $data['items'] ?? [];
@endphp
@if(($data['layout'] ?? '') === 'slider')
<div class="banner-figure-holder mb-4 position-relative"><div class="gutter-30" data-celeb-article-slider>
@foreach($items as $image)
<div class="single-slide">@include('partials.frontend.content-images',['images'=>[$image]])</div>
@endforeach
</div></div>
@elseif(($data['layout'] ?? '') === 'single')
@foreach($items as $image)@include('partials.frontend.content-images',['images'=>[$image]])@endforeach
@else
@include('partials.frontend.content-images',['images'=>$items])
@endif
@break
@endswitch
@endforeach
