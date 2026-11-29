<!DOCTYPE html>
<html ng-app="{{ config('app.name') }}" lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr" data-theme="theme-default"
    data-assets-path="../assets/" data-template="vertical-menu-template-free">
    <head>
        <meta charset="utf-8" />
        <title>{{ config('app.name') }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('assets/admin/img/bhadrecha-favicon.svg') }}" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="description" content="" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta name="ws_url" content="{{ env('WS_URL') }}">
        <meta name="user_id" content="{{ Auth::id() }}">
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet"/>
        <link rel="stylesheet" href="{{asset('assets/admin/vendor/fonts/boxicons.css')}}" />
        <link rel="stylesheet" href="{{asset('assets/admin/vendor/css/core.css')}}" class="template-customizer-core-css" />
        <link rel="stylesheet" href="{{asset('assets/admin/vendor/css/theme-default.css')}}" class="template-customizer-theme-css" />
        <link rel="stylesheet" href="{{asset('assets/admin/css/demo.css')}}" />
        <link rel="stylesheet" href="{{ asset('assets/admin/css/custom.css') }}?v={{ filemtime(public_path('assets/admin/css/custom.css')) }}" />
        <link rel="stylesheet" href="{{asset('assets/admin/css/bootstrapDataTable.css')}}" />
        <link rel="stylesheet" href="{{asset('assets/admin/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}" />
        <link rel="stylesheet" href="{{asset('assets/admin/vendor/libs/apex-charts/apex-charts.css')}}" />
        <script src="{{asset('assets/admin/vendor/js/helpers.js')}}"></script>
        <script src="{{asset('assets/admin/js/config.js')}}"></script>
        <link rel="stylesheet" href="{{asset('assets/admin/css/sweet-alert.css')}}" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
@yield('style')
        
    </head>
    <body>
       <div class="layout-wrapper layout-content-navbar">
            <div class="layout-container">
                @include('admin.layouts.elements.left_sidebar')
                <div class="layout-page">
                    @include('admin.layouts.elements.header')
                    <div class="content-wrapper">
                        @yield('content')
                        @include('admin.layouts.elements.footer')
                        <div class="content-backdrop fade"></div>
                    </div>
                    @include('admin.layouts.elements.right_sidebar')
                </div>
        
                <script src="{{asset('assets/admin/vendor/libs/jquery/jquery.js')}}"></script>
                <script src="{{asset('assets/admin/vendor/libs/popper/popper.js')}}"></script>
                <script src="{{asset('assets/admin/vendor/js/bootstrap.js')}}"></script>
                <script src="{{asset('assets/admin/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>
                <script src="{{asset('assets/admin/vendor/js/menu.js')}}"></script>
                <script src="{{asset('assets/admin/vendor/libs/apex-charts/apexcharts.js')}}"></script>
                <script src="{{asset('assets/admin/js/main.js')}}"></script>
                <script src="{{asset('assets/admin/js/dataTable.js')}}"></script>
                <script src="{{asset('assets/admin/js/bootstrapDataTable.js')}}"></script>
                <script src="{{asset('assets/admin/js/dashboards-analytics.js')}}"></script>
                <script src="{{asset('assets/admin/js/moment.min.js')}}"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
                <script async defer src="https://buttons.github.io/buttons.js"></script>
                <script>
                    $(document).ready(function() {
                        function initGlobalSelect2(context) {
                            if (typeof $.fn.select2 === 'undefined') return;
                            var selector = '.select2, select.select2-search';
                            var $target = context ? $(context).find(selector) : $(selector);
                            $target.each(function() {
                                var $this = $(this);
                                if ($this.data('select2')) return;
                                if ($this.closest('.dataTables_wrapper, .dt-container, .swal2-container').length) return;
                                var firstEmpty = $this.find('option[value=""]');
                                var explicitPlaceholder = $this.attr('data-placeholder') || $this.attr('placeholder');
                                var isMultiple = $this.prop('multiple');
                                var $modal = $this.closest('.modal');
                                var selectConfig = {
                                    minimumResultsForSearch: ($this.hasClass('select2-search') || $this.find('option').length > 8) ? 0 : Infinity,
                                    width: '100%'
                                };
                                if (explicitPlaceholder || firstEmpty.length || isMultiple) {
                                    var placeholderText = explicitPlaceholder || (firstEmpty.length ? firstEmpty.text() : 'Select an option');
                                    selectConfig.placeholder = {
                                        id: '',
                                        text: placeholderText
                                    };
                                    selectConfig.allowClear = !$this.prop('required') && !isMultiple && firstEmpty.length > 0;
                                }
                                if ($modal.length) {
                                    selectConfig.dropdownParent = $modal;
                                }
                                $this.select2(selectConfig);
                            });
                        }
                        window.initGlobalSelect2 = initGlobalSelect2;
                        initGlobalSelect2();

                        $(document).on('shown.bs.modal', '.modal', function() {
                            initGlobalSelect2(this);
                        });

                        $(document).on('submit', 'form', function() {
                            $(this).find('.select2').each(function() {
                                var val = $(this).val();
                                if (val !== null && val !== undefined) {
                                    $(this).val(val);
                                }
                            });
                        });
                    });
                </script>
                @yield('script')
                @include('admin.layouts.elements.sweet_alerts')
            </div>
            <div class="layout-overlay mobile-menu-overlay"></div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var menu = document.getElementById('layout-menu');
                var overlay = document.querySelector('.mobile-menu-overlay');
                var closeBtn = document.querySelector('.menu-close-btn');

                if (!menu) return;

                function openMobileMenu() {
                    if (!menu || window.innerWidth > 992) return;
                    menu.classList.add('show-menu');
                    if (overlay) overlay.classList.add('active');
                    document.body.style.overflow = 'hidden';
                }

                function closeMobileMenu() {
                    if (!menu) return;
                    menu.classList.remove('show-menu');
                    if (overlay) overlay.classList.remove('active');
                    document.body.style.overflow = '';
                }

                document.querySelectorAll('.layout-menu-toggle a').forEach(function(toggle) {
                    toggle.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        if (menu.classList.contains('show-menu')) {
                            closeMobileMenu();
                        } else {
                            openMobileMenu();
                        }
                    });
                });

                if (closeBtn) {
                    closeBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        closeMobileMenu();
                    });
                }

                if (overlay) {
                    overlay.addEventListener('click', function() {
                        closeMobileMenu();
                    });
                }

                var menuLinks = menu.querySelectorAll('.menu-link');
                menuLinks.forEach(function(link) {
                    link.addEventListener('click', function() {
                        if (window.innerWidth <= 992) {
                            setTimeout(closeMobileMenu, 200);
                        }
                    });
                });

                var resizeTimer;
                window.addEventListener('resize', function() {
                    clearTimeout(resizeTimer);
                    resizeTimer = setTimeout(function() {
                        if (window.innerWidth > 992) {
                            closeMobileMenu();
                        }
                    }, 100);
                });

                window.closeMobileMenu = closeMobileMenu;
            });
        </script>
        @include('partials.devtools_guard')
    </body>
</html>