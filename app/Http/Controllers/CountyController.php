<?php

namespace App\Http\Controllers;

use App\Services\MegyekApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CountyController extends Controller
{
    public function __construct(private MegyekApi $api)
    {
    }

    public function index(Request $request)
    {
        // A tananyag "needle" paramétere; az API ezt "search" néven várja.
        $needle = $request->query('needle', '');
        $response = $this->api->get('/counties', array_filter(['search' => $needle]));
        // Itt nem átirányítunk (a counties.index-re az irányítás hurkot okozna).
        abort_if($response->failed(), 502, 'Hiba történt az adatok lekérdezése során.');

        return view('counties.index', [
            'counties' => $this->getCounties($response),
            'needle' => $needle,
        ]);
    }

    public function show(string $id)
    {
        $response = $this->api->get("/counties/{$id}");
        if ($response->failed()) {
            return redirect()->route('counties.index')->with('error', 'A megye nem található.');
        }

        // A megye városai a /cities?county= szűrővel (legfeljebb 100 db).
        $cities = $this->api->get('/cities', ['county' => $id, 'per_page' => 100]);

        return view('counties.show', [
            'county' => $this->getCounty($response),
            'cities' => $cities->successful() ? $cities->json('data') : [],
            'citiesTotal' => $cities->successful() ? $cities->json('meta.total') : 0,
        ]);
    }

    public function create()
    {
        return view('counties.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $response = $this->api->post('/counties', $this->payload($request));

        if ($response->status() === 422) {
            return back()->withInput()->withErrors($response->json('errors', []));
        }
        if ($response->failed()) {
            return back()->withInput()->with('error', 'Nem sikerült létrehozni a megyét.');
        }

        return redirect()->route('counties.index')->with('success', 'Megye sikeresen létrehozva!');
    }

    public function edit(string $id)
    {
        $response = $this->api->get("/counties/{$id}");
        if ($response->failed()) {
            return redirect()->route('counties.index')->with('error', 'A megye nem található.');
        }

        return view('counties.edit', ['county' => $this->getCounty($response)]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $response = $this->api->put("/counties/{$id}", $this->payload($request));

        if ($response->status() === 422) {
            return back()->withInput()->withErrors($response->json('errors', []));
        }
        if ($response->failed()) {
            return back()->withInput()->with('error', 'Nem sikerült módosítani.');
        }

        return redirect()->route('counties.index')->with('success', 'Megye sikeresen frissítve!');
    }

    public function destroy(string $id): RedirectResponse
    {
        $response = $this->api->delete("/counties/{$id}");

        if ($response->status() === 409) {
            return back()->with('error', $response->json('message', 'A megye nem törölhető, mert vannak hozzá rendelt városok.'));
        }
        if ($response->failed()) {
            return back()->with('error', 'Nem sikerült törölni.');
        }

        return redirect()->route('counties.index')->with('success', 'Megye sikeresen törölve!');
    }

    private function payload(Request $request): array
    {
        // Az üres jelvény null legyen (az API nullable).
        return [
            'name' => $request->input('name'),
            'badge' => $request->filled('badge') ? $request->input('badge') : null,
        ];
    }

    /** JSON feldolgozó segédfüggvények (az API a "data" kulcs alatt adja az adatot). */
    private function getCounties($response): array
    {
        return $response->json('data') ?? [];
    }

    private function getCounty($response): ?array
    {
        return $response->json('data');
    }
}
