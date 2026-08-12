<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WantedController extends Controller
{
    // 🔹 FBI
    public function fbi(Request $request)
    {
        $page = $request->input('page', 1);
        $name = $request->input('q', null);

        $url = 'https://api.fbi.gov/wanted/v1/list';
        $query = [
            'page' => $page,
            'pageSize' => $page == 1 ? 25 : 20, // primeira 25, depois 20
        ];

        if ($name) {
            $query['title'] = $name;
        }

        $response = Http::get($url, $query);
        $data = $response->json();

        return view('wanted.fbi', [
            'items' => $data['items'] ?? [],
            'page'  => $page,
            'name'  => $name
        ]);
    }

    // 🔹 CIA (Não tem API pública real – vamos simular usando JSON estático ou endpoint interno)
    public function cia(Request $request)
    {
        // Exemplo fictício
        $data = [
            [
                'name' => 'John Doe',
                'crime' => 'Espionagem',
                'reward' => '$500,000',
                'photo' => 'https://via.placeholder.com/300',
                'details' => 'Suspeito de espionagem internacional.'
            ],
            [
                'name' => 'Jane Smith',
                'crime' => 'Cibercrime',
                'reward' => null,
                'photo' => 'https://via.placeholder.com/300',
                'details' => 'Envolvida em ataques a sistemas governamentais.'
            ]
        ];

        return view('wanted.cia', ['items' => $data]);
    }

    // 🔹 INTERPOL
    public function interpol(Request $request)
{
    $page = $request->input('page', 1);
    $name = $request->input('q', null);

    $url = 'https://ws-public.interpol.int/notices/v1/red';
    $query = [
        'page' => $page,
        'resultPerPage' => $page == 1 ? 25 : 20, // primeira vez 25, depois 20
    ];

    if ($name) {
        $query['forename'] = $name;
        $query['name'] = $name;
    }

    $response = Http::get($url, $query);
    $data = $response->json();

    return view('wanted.interpol', [
        'items' => $data['_embedded']['notices'] ?? [],
        'page'  => $page,
        'name'  => $name,
        'total' => $data['total'] ?? 0,
    ]);
    }

}
