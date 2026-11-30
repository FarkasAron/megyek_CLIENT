@php($city = $city ?? null)
<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="field">
        <label for="name">Név</label>
        <input id="name" name="name" value="{{ old('name', $city['name'] ?? '') }}" required minlength="3" maxlength="50">
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="id_county">Megye</label>
        <select id="id_county" name="id_county" required>
            <option value="">– válassz –</option>
            @foreach ($counties as $county)
                <option value="{{ $county['id'] }}" @selected((string) old('id_county', $city['id_county'] ?? '') === (string) $county['id'])>{{ $county['name'] }}</option>
            @endforeach
        </select>
        @error('id_county') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="zip_code">Irányítószám</label>
        <input id="zip_code" type="number" name="zip_code" value="{{ old('zip_code', $city['zip_code'] ?? '') }}" required min="1000" max="9999">
        @error('zip_code') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="population">Lakosságszám</label>
        <input id="population" type="number" name="population" value="{{ old('population', $city['population'] ?? '') }}" required min="0">
        @error('population') <div class="error">{{ $message }}</div> @enderror
    </div>

    <button class="btn btn-primary" type="submit">Mentés</button>
    <a class="btn" href="{{ $cancel }}">Mégse</a>
</form>
