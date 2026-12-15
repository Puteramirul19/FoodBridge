{{-- Offers the language you are not using. --}}
@php $other = app()->getLocale() === 'ms' ? 'en' : 'ms'; @endphp
<form method="POST" action="{{ route('locale') }}">@csrf
    <input type="hidden" name="locale" value="{{ $other }}">
    <button type="submit" lang="{{ $other }}" aria-label="{{ config('foodbridge.locales')[$other] }}" {{ $attributes->class('min-h-11 rounded-lg px-3 font-semibold') }}>{{ $other === 'ms' ? 'BM' : 'EN' }}</button>
</form>
