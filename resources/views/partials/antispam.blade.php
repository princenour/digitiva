{{-- Champ piège invisible pour les humains + jeton horodaté --}}
<div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true">
    <label for="website_{{ $token ? substr(md5($token), 0, 6) : '' }}">Website</label>
    <input type="text" id="website_{{ substr(md5($token), 0, 6) }}" name="website" value="" tabindex="-1" autocomplete="off">
</div>
<input type="hidden" name="_ts" value="{{ $token }}">
