@php($entity = $entity ?? null)
<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="field">
        <label for="name">Név</label>
        <input id="name" name="name" value="{{ $entity->name ?? '' }}" required minlength="3" maxlength="50">
    </div>

    <div class="field">
        <label for="id_county">Megye</label>
        <select id="id_county" name="id_county" required>
            <option value="">– válassz –</option>
            @foreach ($counties as $county)
                <option value="{{ $county->id }}" @selected(($entity->id_county ?? null) == $county->id)>{{ $county->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="zip_code">Irányítószám</label>
        <input id="zip_code" type="number" name="zip_code" value="{{ $entity->zip_code ?? '' }}" required min="1000" max="9999">
    </div>

    <div class="field">
        <label for="population">Lakosságszám</label>
        <input id="population" type="number" name="population" value="{{ $entity->population ?? '' }}" required min="0">
    </div>

    <button class="btn btn-primary" type="submit">Mentés</button>
    <a class="btn" href="{{ $cancel }}">Mégse</a>
</form>
