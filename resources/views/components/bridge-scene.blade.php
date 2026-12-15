{{-- A footbridge carrying food from one bank to the other. --}}
@props(['view' => '0 0 1200 420'])
@php
    $food = App\Enums\FoodCategory::class;
    $crossing = [[285, $food::Bakery], [430, $food::Produce], [600, $food::Pantry], [745, $food::Meals], [880, $food::Dairy]];
@endphp
<svg {{ $attributes }} viewBox="{{ $view }}" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
    <circle cx="930" cy="130" r="74" fill="#fff0c2"/>
    <path d="M0 300C140 220 260 250 400 290S700 330 860 270S1100 220 1200 262V420H0Z" fill="#f5ad05"/>
    <path d="M0 372C200 356 330 384 520 374S900 358 1200 378V420H0Z" fill="#2f7f93"/>
    <path d="M330 392h70M480 402h110M700 390h60M820 404h80" stroke="#8fcbd6" stroke-width="5" stroke-linecap="round"/>
    <path d="M0 300H150C196 304 214 350 226 420H0ZM1200 300H1050C1004 304 986 350 974 420H1200Z" fill="#3c8b3f"/>
    <path d="M0 324H120C168 330 190 372 200 420H0ZM1200 324H1080C1032 330 1010 372 1000 420H1200Z" fill="#22663a"/>
    <g stroke="#311338" fill="none" stroke-linecap="round">
        <path d="M60 292C170 270 226 190 244 76C330 230 470 262 600 262S870 230 956 76C974 190 1030 270 1140 292" stroke-width="8"/>
        <path d="M110 280V300M165 248V300M205 196V300M300 158V300M356 204V300M412 232V300M468 248V300M524 258V300M600 262V300M676 258V300M732 248V300M788 232V300M844 204V300M900 158V300M995 196V300M1035 248V300M1090 280V300" stroke-width="3.500"/>
    </g>
    <path d="M228 60H260V420H228ZM940 60H972V420H940Z" fill="#421d4b"/><path d="M248 60H260V420H248ZM960 60H972V420H960Z" fill="#311338"/>
    <path d="M220 52H268V70H220ZM932 52H980V70H932Z" fill="#56295f"/>
    @foreach ($crossing as [$x, $category])
        <svg x="{{ $x - 55 }}" y="199" width="178" height="100" viewBox="0 0 160 90"><x-food-shape :category="$category"/></svg>
    @endforeach
    <rect x="20" y="286" width="1160" height="22" rx="4" fill="#421d4b"/><rect x="20" y="300" width="1160" height="8" rx="4" fill="#311338"/>
</svg>
