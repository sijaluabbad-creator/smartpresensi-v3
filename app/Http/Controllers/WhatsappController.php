<?php

namespace App\Http\Controllers;

use App\Models\WhatsappConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WhatsappController extends Controller
{
    public function index()
    {
        $config = WhatsappConfig::query()->first();

        return view('whatsapp.index', [
            'config' => $config,
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'api_key' => ['nullable', 'string'],
            'is_active' => ['nullable'],
        ]);

        $config = WhatsappConfig::query()->first();
        if (!$config) {
            $config = WhatsappConfig::create([
                'api_key' => $data['api_key'] ?? null,
                'is_active' => !empty($data['is_active']),
            ]);
        } else {
            $config->update([
                'api_key' => $data['api_key'] ?? null,
                'is_active' => !empty($data['is_active']),
            ]);
        }

        return back();
    }

    public function test(Request $request)
    {
        $data = $request->validate([
            'target' => ['required', 'string'],
        ]);

        $config = WhatsappConfig::query()->first();
        if (!$config || !$config->api_key) {
            return back()->withErrors(['api_key' => 'API token is required.']);
        }

        $message = '*SmartPresensi Test Message*' . "\n\n" . 'Koneksi WhatsApp API Berhasil!';

        Http::withHeaders([
            'Authorization' => $config->api_key,
        ])->asForm()->post('https://api.fonnte.com/send', [
            'target' => $data['target'],
            'message' => $message,
        ]);

        return back();
    }
}
