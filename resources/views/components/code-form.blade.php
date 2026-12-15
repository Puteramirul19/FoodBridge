<form method="POST" action="{{ route('partner.pickups.find') }}" {{ $attributes->class('rounded-2xl bg-mango-400 p-6 text-plum-900') }}>
    @csrf
    <label for="code" class="font-display text-2xl font-semibold">{{ __('partner.enter_code') }}</label>
    <p class="mt-1">{{ __('partner.enter_code_text') }}</p>
    <div class="mt-4 flex gap-3">
        <input id="code" name="code" required maxlength="20" autocomplete="off" autocapitalize="characters" spellcheck="false" value="{{ old('code') }}" @error('code') aria-invalid="true" aria-describedby="code-error" @enderror class="input h-14 max-w-56 min-w-0 flex-1 font-display text-2xl! font-semibold tracking-[0.15em] uppercase">
        <button type="submit" class="btn btn-primary h-14 px-6 text-lg">{{ __('partner.check_code') }}</button>
    </div>
    @error('code')<p id="code-error" class="mt-3 inline-block rounded-lg bg-white px-3 py-2 font-semibold text-chilli-700">{{ $message }}</p>@enderror
</form>
