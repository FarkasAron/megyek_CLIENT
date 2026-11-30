<?php

namespace App\Http\Controllers;

use App\Services\MegyekApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class CityController extends Controller
{
    public function __construct(private MegyekApi $api)
    {
    }

    public function index(Request $request)
    {
        // A tananyag "needle" paramétere; az API ezt "search" néven várja.
        $query = array_filter([
            'search' => $request->query('needle'),
            'county' => $request->query('county'),
            'per_page' => $request->query('per_page'),
            'page' => $request->query('page'),
        ], fn ($v) => $v !== null && $v !== '');

        $response = $this->api->get('/cities', $query);
        // Itt nem átirányítunk (a cities.index-re az irányítás hurkot okozna).
        abort_if($response->failed(), 502, 'Hiba történt.');

        $meta = $response->json('meta');
        $cities = (new LengthAwarePaginator(
            $this->getCities($response),
            $meta['total'],
            $meta['per_page'],
            $meta['current_page'],
            ['path' => route('cities.index')],
        ))->withQueryString();

        return view('cities.index', [
            'cities' => $cities,
            'counties' => $this->counties(),
            'needle' => $request->query('needle', ''),
            'countyFilter' => $request->query('county', ''),
            'perPage' => $meta['per_page'],
        ]);
    }

    public function show(string $id)
    {
        $response = $this->api->get("/cities/{$id}");
        if ($response->failed()) {
            return redirect()->route('cities.index')->with('error', 'A város nem található.');
        }

        return view('cities.show', ['city' => $this->getCity($response)]);
    }

    public function create()
    {
        return view('cities.create', ['counties' => $this->counties()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $response = $this->api->post('/cities', $this->payload($request));

        if ($response->status() === 422) {
            return back()->withInput()->withErrors($response->json('errors', []));
        }
        if ($response->failed()) {
            return back()->withInput()->with('error', 'Nem sikerült létrehozni a várost.');
        }

        return redirect()->route('cities.index')->with('success', 'Város sikeresen létrehozva!');
    }

    public function edit(string $id)
    {
        $response = $this->api->get("/cities/{$id}");
        if ($response->failed()) {
            return redirect()->route('cities.index')->with('error', 'A város nem található.');
        }

        return view('cities.edit', [
            'city' => $this->getCity($response),
            'counties' => $this->counties(),
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $response = $this->api->put("/cities/{$id}", $this->payload($request));

        if ($response->status() === 422) {
            return back()->withInput()->withErrors($response->json('errors', []));
        }
        if ($response->failed()) {
            return back()->withInput()->with('error', 'Nem sikerült módosítani.');
        }

        return redirect()->route('cities.index')->with('success', 'Város sikeresen frissítve!');
    }

    public function destroy(string $id): RedirectResponse
    {
        $response = $this->api->delete("/cities/{$id}");

        if ($response->failed()) {
            return back()->with('error', 'Nem sikerült törölni.');
        }

        return redirect()->route('cities.index')->with('success', 'Város sikeresen törölve!');
    }

    private function payload(Request $request): array
    {
        return $request->only(['name', 'id_county', 'zip_code', 'population']);
    }

    /** Az összes megye (legördülő listához és szűrőhöz). */
    private function counties(): array
    {
        $response = $this->api->get('/counties');
        abort_if($response->failed(), 502, 'A megyék lekérése nem sikerült.');

        return $response->json('data') ?? [];
    }

    /** JSON feldolgozó segédfüggvények (az API a "data" kulcs alatt adja az adatot). */
    private function getCities($response): array
    {
        return $response->json('data') ?? [];
    }

    private function getCity($response): ?array
    {
        return $response->json('data');
    }
}
