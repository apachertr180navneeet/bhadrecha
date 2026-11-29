@if(\App\Models\Setting::isDevtoolsRestricted())
<script src="{{ asset('assets/admin/js/devtools-guard.js') }}?v={{ filemtime(public_path('assets/admin/js/devtools-guard.js')) }}"></script>
@endif
