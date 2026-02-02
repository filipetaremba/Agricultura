<?php

namespace App\Controllers;

class SobreNos extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Sobre Nós',
            'meta_description' => 'Conheça a AgroLanding - Nossa história, missão e valores no setor agrícola.'
        ];
        
        return view('pages/sobre_nos', $data);
    }
}