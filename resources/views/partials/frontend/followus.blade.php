@php
    $profiles = [
        ['facebook', 'Facebook', 'facebook', 'solid-facebook2', null],
        ['instagram', 'Instagram', 'instagram', 'regular-instagram', null],
        ['threads', 'Threads', 'mail-fast', null, '@'],
        ['mail_fast', 'Mail Fast', 'mail-fast', 'regular-mail-fast', null],
        ['pinterest', 'Pinterest', 'pinterest', 'solid-pinterest-01', null],
        ['youtube', 'YouTube', 'youtube', 'solid-youtube', null],
        ['x', 'X', 'mail-fast', null, 'X'],
        ['linkedin', 'LinkedIn', 'facebook', null, 'in'],
    ];
    $profiles = array_filter($profiles, function ($profile) {
        $url = config('social.'.$profile[0]);
        return is_string($url) && filter_var($url, FILTER_VALIDATE_URL)
            && in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true);
    });
@endphp
@if(count($profiles))
    <div class="sidebar-widget">
        <div class="widget-follow follow-layout1 radius-default padding-40 box-border-dark-1">
            <h3 class="title h3-medium">Follow Us</h3>
            <p class="description">Follow us on Social Network</p>
            <div class="axil-social social-layout-1 size-small gap-12 justify-content-center">
                <ul>
                    @foreach($profiles as [$key, $label, $class, $icon, $symbol])
                        <li class="{{ $class }}">
                            <a href="{{ config('social.'.$key) }}" target="_blank" rel="noopener noreferrer" aria-label="Follow us on {{ $label }}">
                                @if($icon)<i class="{{ $icon }}" aria-hidden="true"></i>@else<span aria-hidden="true">{{ $symbol }}</span>@endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif
