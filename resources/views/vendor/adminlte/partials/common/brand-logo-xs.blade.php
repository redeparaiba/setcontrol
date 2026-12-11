@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')

@php
    $dashboard_route = auth()->check() && auth()->user()->canAccessAdmin()
        ? 'admin.dashboard'
        : 'home';
    $dashboard_url = route($dashboard_route);
@endphp

<a href="{{ $dashboard_url }}"
    @if($layoutHelper->isLayoutTopnavEnabled())
        class="navbar-brand {{ config('adminlte.classes_brand') }}"
    @else
        class="brand-link {{ config('adminlte.classes_brand') }}"
    @endif>

    {{-- Small brand logo --}}
    <img src="{{ asset(config('adminlte.logo_img', 'img/icone.svg')) }}"
         alt="{{ config('adminlte.logo_img_alt', 'SetCon') }}"
         class="{{ config('adminlte.logo_img_class', 'brand-image img-circle elevation-3') }}">

    {{-- Brand text --}}
    <span class="brand-text font-weight-light {{ config('adminlte.classes_brand_text') }}">
        {!! config('adminlte.logo', '<span class="setcon-wordmark"><b>Set</b><span class="setcon-wordmark-accent">Con</span></span>') !!}
    </span>

</a>
