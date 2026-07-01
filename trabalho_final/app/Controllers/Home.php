<?php

namespace App\Controllers;

class Home extends BaseController
{
    private function dadosBase(): array
    {
        return [
            'apiKey' => env('API_KEY'),
            'apiBaseUrl' => env('API_BASE_URL') ?: 'http://localhost/trabalho_final_api/',
            'totemId' => env('TOTEM_ID') ?: 'TOTEM-01',
        ];
    }

    public function index(): string
    {
        return view('pages/inicio', $this->dadosBase());
    }

    public function produtos(): string
    {
        return view('pages/produtos', $this->dadosBase());
    }

    public function carrinho(): string
    {
        return view('pages/carrinho', $this->dadosBase());
    }

    public function checkout(): string
    {
        return view('pages/checkout', $this->dadosBase());
    }

    public function nota(): string
    {
        return view('pages/nota', $this->dadosBase());
    }
}
