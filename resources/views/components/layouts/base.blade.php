@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' | FoodBridge' : 'FoodBridge' }}</title>
    <meta name="description" content="{{ __('app.description') }}">
    <meta name="theme-color" content="#311338">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php $demo = App\Services\DemoService::enabled(); @endphp
<body {{ $attributes->class(['grid-rows-[auto_1fr]' => $demo]) }}>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-3 focus:font-semibold">{{ __('app.skip') }}</a>
    @if ($demo)<x-demo-bar/>@endif
    {{ $slot }}
</body>
</html>
