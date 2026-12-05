@if(count($images))
<div class="row g-2 mb-4">
@foreach($images as $image)
<div class="{{ count($images) === 1 ? 'col-12' : 'col-md-6' }}">
<div class="figure-holder radius-medium box-border-dark-1"><img class="w-100" src="{{ media_url(data_get($image,'image')) }}" alt="{{ data_get($image,'alt_text') ?: $post->title }}" loading="lazy"></div>
@if(data_get($image,'caption'))<div class="figure-caption text-center">{{ data_get($image,'caption') }}</div>@endif
</div>
@endforeach
</div>
@endif
