<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CityController extends Controller
{
    public function index(Request $request)
    {
        $needle = $request->get('needle');

        // Az API a keresőszót "search" néven várja, és lapozva válaszol (oldalanként legfeljebb 100 elem).
        $url = $needle ? '/cities?per_page=100&search=' . urlencode($needle) : '/cities?per_page=100';
        $response = Http::api()->get($url);

        if ($response->failed()) {
            // Nem irányítunk vissza a cities.index-re, mert az végtelen átirányítás lenne.
            session()->now('error', 'Hiba történt.');
            $entities = [];
        } else {
            $entities = $this->getCities($response);
        }

        return view('cities.index', [
            'entities' => $entities,
            'needle' => $needle,
        ]);
    }

    public function show($id)
    {
        $response = Http::api()->get("/cities/$id");

        if ($response->failed()) {
            return redirect()->route('cities.index')->with('error', 'A város nem található.');
        }

        return view('cities.show', ['entity' => $this->getCity($response)]);
    }

    public function create()
    {
        return view('cities.create', ['counties' => $this->getCounties(Http::api()->get('/counties'))]);
    }

    public function store(Request $request)
    {
        $response = Http::api()->withToken(session('api_token'))->post('/cities', $request->all());

        if ($response->failed()) {
            return back()->with('error', 'Nem sikerült létrehozni a várost.');
        }

        return redirect()->route('cities.index')->with('success', 'Város sikeresen létrehozva!');
    }

    public function edit($id)
    {
        $response = Http::api()->get("/cities/$id");

        if ($response->failed()) {
            return redirect()->route('cities.index')->with('error', 'A város nem található.');
        }

        return view('cities.edit', [
            'entity' => $this->getCity($response),
            'counties' => $this->getCounties(Http::api()->get('/counties')),
        ]);
    }

    public function update(Request $request, $id)
    {
        $response = Http::api()->withToken(session('api_token'))->put("/cities/$id", $request->all());

        if ($response->failed()) {
            return back()->with('error', 'Nem sikerült módosítani.');
        }

        return redirect()->route('cities.index')->with('success', 'Város sikeresen frissítve!');
    }

    public function destroy($id)
    {
        $response = Http::api()->withToken(session('api_token'))->delete("/cities/$id");

        if ($response->failed()) {
            return back()->with('error', 'Nem sikerült törölni.');
        }

        return redirect()->route('cities.index')->with('success', 'Város sikeresen törölve!');
    }

    // JSON feldolgozó segédfüggvények (az API az adatot a "data" kulcs alatt adja vissza).
    private function getCities($response)
    {
        $body = json_decode($response->body(), false);

        return $body->data ?? [];
    }

    private function getCity($response)
    {
        $body = json_decode($response->body(), false);

        return $body->data ?? null;
    }

    private function getCounties($response)
    {
        $body = json_decode($response->body(), false);

        return $body->data ?? [];
    }
}
