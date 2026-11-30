@php($county = $county ?? null)
<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="field">
        <label for="name">Név</label>
        <input id="name" name="name" value="{{ old('name', $county['name'] ?? '') }}" required minlength="3" maxlength="50">
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="badge">Címer (útvonal vagy URL, nem kötelező)</label>
        <input id="badge" name="badge" value="{{ old('badge', $county['badge'] ?? '') }}" maxlength="255" placeholder="images/badges/pest.jpg">
        @error('badge') <div class="error">{{ $message }}</div> @enderror
    </div>

    <button class="btn btn-primary" type="submit">Mentés</button>
    <a class="btn" href="{{ $cancel }}">Mégse</a>
</form>
