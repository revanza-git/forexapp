<?php

namespace App\Http\Controllers;

use App\Models\Ohlc;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    // public function export()
    // {
    //     $article = new Article;
    //     $export = $article->export();

    //     return response($export, 200)->header('Content-Type', 'application/json');
    // }

    public function getLatestOhlcs(Request $request)
    {
        $id = $request->all()['id'];

        // Resolved through the container so tests can swap in a mocked client.
        $client = app(Client::class);

        // truncate last data
        Ohlc::truncate();

        $response = $client->request('GET', 'https://fcsapi.com/api-v2/forex/history', [
            'query' => [
                'id' => $id,
                'period' => '1h',
                'access_key' => config('services.fcsapi.key'),
            ],
        ]);

        $data = json_decode($response->getBody()->getContents(), true)['response'];

        foreach ($data as $row) {
            Ohlc::create([
                'symbol_id' => $id,
                'open' => $row['o'],
                'high' => $row['h'],
                'low' => $row['l'],
                'close' => $row['c'],
                'uts' => $row['t'],
                'utc' => $row['tm'],
            ]);
        }

        return response()->json(200)->header('Content-Type', 'application/json');
    }
}
