<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CountyController extends Controller
{
    public function index(Request $request)
    {
        $needle = $request->get('needle');

        // Az API a keresőszót "search" néven várja.
        $url = $needle ? '/counties?search=' . urlencode($needle) : '/counties';
        $response = Http::api()->get($url);

        if ($response->failed()) {
            // Nem irányítunk vissza a counties.index-re, mert az végtelen átirányítás lenne.
            session()->now('error', 'Hiba történt az adatok lekérdezése során.');
            $entities = [];
        } else {
            $entities = $this->getCounties($response);
        }

        return view('counties.index', [
            'entities' => $entities,
            'needle' => $needle,
        ]);
    }

    public function show($id)
    {
        $response = Http::api()->get("/counties/$id");

        if ($response->failed()) {
            return redirect()->route('counties.index')->with('error', 'A megye nem található.');
        }

        $entity = $this->getCounty($response);

        // Az API a megyét városok nélkül adja vissza, ezért a városait a /cities?county= szűrővel kérjük le
        // (az API lapozva válaszol, ezért az összes oldalt végigjárjuk).
        $entity->cities = [];
        $page = 1;
        do {
            $citiesResponse = Http::api()->get('/cities', ['county' => $id, 'per_page' => 100, 'page' => $page]);
            if ($citiesResponse->failed()) {
                break;
            }
            $body = json_decode($citiesResponse->body(), false);
            $entity->cities = array_merge($entity->cities, $body->data ?? []);
            $page++;
        } while ($page <= ($body->meta->last_page ?? 1));

        return view('counties.show', ['entity' => $entity]);
    }

    public function create()
    {
        return view('counties.create');
    }

    public function store(Request $request)
    {
        $response = Http::api()->withToken(session('api_token'))->post('/counties', $request->all());

        if ($response->failed()) {
            return back()->with('error', 'Nem sikerült létrehozni a megyét.');
        }

        return redirect()->route('counties.index')->with('success', 'Megye sikeresen létrehozva!');
    }

    public function edit($id)
    {
        $response = Http::api()->get("/counties/$id");

        if ($response->failed()) {
            return redirect()->route('counties.index')->with('error', 'A megye nem található.');
        }

        return view('counties.edit', ['entity' => $this->getCounty($response)]);
    }

    public function update(Request $request, $id)
    {
        $response = Http::api()->withToken(session('api_token'))->put("/counties/$id", $request->all());

        if ($response->failed()) {
            return back()->with('error', 'Nem sikerült módosítani.');
        }

        return redirect()->route('counties.index')->with('success', 'Megye sikeresen frissítve!');
    }

    public function destroy($id)
    {
        $response = Http::api()->withToken(session('api_token'))->delete("/counties/$id");

        if ($response->failed()) {
            return back()->with('error', 'Nem sikerült törölni.');
        }

        return redirect()->route('counties.index')->with('success', 'Megye sikeresen törölve!');
    }

    // JSON feldolgozó segédfüggvények (az API az adatot a "data" kulcs alatt adja vissza).
    private function getCounties($response)
    {
        $body = json_decode($response->body(), false);

        return $body->data ?? [];
    }

    private function getCounty($response)
    {
        $body = json_decode($response->body(), false);

        return $body->data ?? null;
    }
}
