<?php

use JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter;
use JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter;
use JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter;
use JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter;
use JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter;
use JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter;
use JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter;

return [

    'title' => 'SetCon',
    'title_prefix' => '',
    'title_postfix' => ' | SetCon',

    'use_ico_only' => false,
    'use_full_favicon' => false,

    'google_fonts' => [
        'allowed' => false,
    ],

    'logo' => '<span class="setcon-wordmark"><b>Set</b><span class="setcon-wordmark-accent">Con</span></span>',
    'logo_img' => 'img/icone.svg',
    'logo_img_class' => 'brand-image elevation-3 setcon-brand-icon',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => 'SetCon',

    'auth_logo' => [
        'enabled' => true,
        'img' => [
            'path' => 'img/icone.svg',
            'alt' => 'SetCon',
            'class' => 'setcon-brand-icon',
            'width' => 48,
            'height' => 48,
        ],
    ],

    'preloader' => [
        'enabled' => false,
        'mode' => 'fullscreen',
        'img' => [
            'path' => 'img/icone.svg',
            'alt' => 'SetCon Preloader Image',
            'effect' => 'animation__shake',
            'width' => 60,
            'height' => 60,
        ],
    ],

    'usermenu_enabled' => false,
    'usermenu_header' => false,
    'usermenu_header_class' => 'bg-primary',
    'usermenu_image' => false,
    'usermenu_desc' => false,
    'usermenu_profile_url' => false,

    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => true,
    'layout_fixed_navbar' => true,
    'layout_fixed_footer' => null,
    'layout_dark_mode' => null,

    'classes_auth_card' => 'card-outline card-primary',
    'classes_auth_header' => '',
    'classes_auth_body' => '',
    'classes_auth_footer' => '',
    'classes_auth_icon' => '',
    'classes_auth_btn' => 'btn-flat btn-primary',

    'classes_body' => '',
    'classes_brand' => '',
    'classes_brand_text' => '',
    'classes_content_wrapper' => '',
    'classes_content_header' => '',
    'classes_content' => '',
    'classes_sidebar' => 'sidebar-dark-primary elevation-4',
    'classes_sidebar_nav' => '',
    'classes_topnav' => 'navbar-dark setcon-navbar',
    'classes_topnav_nav' => 'navbar-expand',
    'classes_topnav_container' => 'container',

    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_collapse_auto_size' => false,
    'sidebar_collapse_remember' => false,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'l',
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 300,

    'right_sidebar' => false,
    'right_sidebar_icon' => 'fas fa-cogs',
    'right_sidebar_theme' => 'dark',
    'right_sidebar_slide' => true,
    'right_sidebar_push' => true,
    'right_sidebar_scrollbar_theme' => 'os-theme-light',
    'right_sidebar_scrollbar_auto_hide' => 'l',

    'use_route_url' => true,
    'dashboard_url' => 'home',
    'logout_url' => 'logout',
    'logout_method' => 'POST',
    'login_url' => 'login',
    'register_url' => false,
    'password_reset_url' => false,
    'password_email_url' => false,
    'profile_url' => '',
    'disable_darkmode_routes' => false,

    'laravel_asset_bundling' => false,
    'laravel_css_path' => 'css/app.css',
    'laravel_js_path' => 'js/app.js',

    'menu' => [
        // Menu do Usuário (access-user)
        [
            'text' => 'Home',
            'route' => 'home',
            'icon' => 'fas fa-fw fa-home',
            'can' => 'access-user',
        ],
        [
            'text' => 'Equipamentos',
            'route' => 'user.equipments.index',
            'icon' => 'fas fa-fw fa-camera',
            'can' => 'access-user',
        ],
        [
            'text' => 'Kits',
            'route' => 'user.kits.index',
            'icon' => 'fas fa-fw fa-box',
            'can' => 'access-user',
        ],
        [
            'text' => 'Reservas',
            'route' => 'user.reservations.index',
            'icon' => 'fas fa-fw fa-calendar-check',
            'can' => 'access-user',
        ],
        [
            'text' => 'Problemas',
            'route' => 'user.issue-reports.index',
            'icon' => 'fas fa-fw fa-exclamation-triangle',
            'can' => 'access-user',
        ],

        // Menu Gestor (access-gestor)
        [
            'text' => 'Dashboard',
            'route' => 'gestor.dashboard',
            'icon' => 'fas fa-fw fa-tachometer-alt',
            'can' => 'access-gestor',
        ],
        [
            'text' => 'Equipamentos',
            'route' => 'user.equipments.index',
            'icon' => 'fas fa-fw fa-camera',
            'can' => 'access-gestor',
        ],
        [
            'text' => 'Kits',
            'route' => 'user.kits.index',
            'icon' => 'fas fa-fw fa-box',
            'can' => 'access-gestor',
        ],
        [
            'text' => 'Reservas',
            'route' => 'user.reservations.index',
            'icon' => 'fas fa-fw fa-calendar-check',
            'can' => 'access-gestor',
        ],
        [
            'text' => 'Problemas',
            'route' => 'user.issue-reports.index',
            'icon' => 'fas fa-fw fa-exclamation-triangle',
            'can' => 'access-gestor',
        ],

        // Menu Admin/Root (access-admin)
        [
            'text' => 'Dashboard',
            'route' => 'admin.dashboard',
            'icon' => 'fas fa-fw fa-tachometer-alt',
            'can' => 'access-admin',
        ],
        [
            'text' => 'Reservas',
            'icon' => 'fas fa-fw fa-calendar-alt',
            'can' => 'access-admin',
            'submenu' => [
                [
                    'text' => 'Todas as Reservas',
                    'route' => 'admin.reservations.index',
                    'icon' => 'fas fa-fw fa-list',
                ],
                [
                    'text' => 'Nova Reserva',
                    'route' => 'admin.reservations.create',
                    'icon' => 'fas fa-fw fa-plus',
                ],
            ],
        ],
        [
            'text' => 'Equipamentos',
            'icon' => 'fas fa-fw fa-camera',
            'can' => 'access-admin',
            'submenu' => [
                [
                    'text' => 'Listar Equipamentos',
                    'route' => 'admin.equipments.index',
                    'icon' => 'fas fa-fw fa-list',
                ],
                [
                    'text' => 'Novo Equipamento',
                    'route' => 'admin.equipments.create',
                    'icon' => 'fas fa-fw fa-plus',
                ],
            ],
        ],
        [
            'text' => 'Kits',
            'icon' => 'fas fa-fw fa-box-open',
            'can' => 'access-admin',
            'submenu' => [
                [
                    'text' => 'Listar Kits',
                    'route' => 'admin.kits.index',
                    'icon' => 'fas fa-fw fa-list',
                ],
                [
                    'text' => 'Novo Kit',
                    'route' => 'admin.kits.create',
                    'icon' => 'fas fa-fw fa-plus',
                ],
            ],
        ],
        [
            'text' => 'Setores',
            'route' => 'admin.sectors.index',
            'icon' => 'fas fa-fw fa-building',
            'can' => 'access-admin',
        ],
        [
            'text' => 'Categorias',
            'route' => 'admin.categories.index',
            'icon' => 'fas fa-fw fa-tags',
            'can' => 'access-admin',
        ],
        [
            'text' => 'Problemas',
            'route' => 'admin.issue-reports.index',
            'icon' => 'fas fa-fw fa-exclamation-triangle',
            'can' => 'access-admin',
        ],
        [
            'text' => 'Perfil',
            'route' => 'profile.edit',
            'icon' => 'fas fa-fw fa-user'
        ],
        // Seção SISTEMA (root)
        ['header' => 'SISTEMA', 'can' => 'access-root'],
        [
            'text' => 'Usuários',
            'route' => 'admin.users.index',
            'icon' => 'fas fa-fw fa-users',
            'can' => 'access-root',
        ],
        [
            'text' => 'Configurações',
            'route' => 'admin.settings.index',
            'icon' => 'fas fa-fw fa-cog',
            'can' => 'access-root',
        ],
        [
            'text' => 'Logs de Atividades',
            'route' => 'admin.activity-logs.index',
            'icon' => 'fas fa-fw fa-clipboard-list',
            'can' => 'access-root',
        ],
    ],

    'filters' => [
        GateFilter::class,
        HrefFilter::class,
        SearchFilter::class,
        ActiveFilter::class,
        ClassesFilter::class,
        LangFilter::class,
        DataFilter::class,
    ],

    'plugins' => [
        'SetConBrand' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => 'https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&family=DM+Mono:wght@400;500&display=swap',
                ],
                [
                    'type' => 'css',
                    'asset' => true,
                    'location' => 'css/setcon-brand.css',
                ],
            ],
        ],
        'CustomJS' => [
            'active' => true,
            'files' => [
                [
                    'type'     => 'js',
                    'asset'    => true,
                    'location' => 'js/custom.js',
                ],
            ],
        ],
        'Datatables' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css',
                ],
            ],
        ],
        'Select2' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.css',
                ],
            ],
        ],
        'Sweetalert2' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.jsdelivr.net/npm/sweetalert2@11',
                ],
            ],
        ],
    ],

    'iframe' => [
        'default_tab' => [
            'url' => null,
            'title' => null,
        ],
        'buttons' => [
            'close' => true,
            'close_all' => true,
            'close_all_other' => true,
            'scroll_left' => true,
            'scroll_right' => true,
            'fullscreen' => true,
        ],
        'options' => [
            'loading_screen' => 1000,
            'auto_show_new_tab' => true,
            'use_navbar_items' => true,
        ],
    ],

    'livewire' => false,
];
