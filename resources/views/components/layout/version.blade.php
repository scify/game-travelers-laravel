{{-- The version from package.json and the short deployed commit (see config/app.php). --}}
<p class="small pt-3 mb-0 {{ $class ?? '' }}">v{{ config('app.version') }}@if (config('app.commit')) ({{ config('app.commit') }})@endif</p>
