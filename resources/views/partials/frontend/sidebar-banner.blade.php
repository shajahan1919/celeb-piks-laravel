@php
$sidebarBannerId = \App\Models\SiteSetting::getValue('sidebar_banner_id');
$sidebarBanner = $sidebarBannerId ? \App\Models\Banner::query()->whereKey($sidebarBannerId)->where('is_active',true)->where(fn($q)=>$q->whereNull('start_date')->orWhere('start_date','<=',now()))->where(fn($q)=>$q->whereNull('end_date')->orWhere('end_date','>=',now()))->first() : null;
@endphp
@if($sidebarBanner)
<div class="sidebar-widget"><div class="widget-banner banner-layout2"><div class="figure-holder radius-default box-border-dark-1">
<a href="{{ $sidebarBanner->url ?: '#' }}" target="{{ $sidebarBanner->target }}" rel="noopener" class="link-wrap img-height-100"><img width="700" height="772" src="{{ media_url($sidebarBanner->image) }}" alt="{{ $sidebarBanner->alt_text ?: $sidebarBanner->title }}"></a>
</div></div></div>
@endif
