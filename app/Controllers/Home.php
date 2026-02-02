<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Home',
            'meta_description' => 'AgroLanding - Soluções completas em agricultura, jardinagem e paisagismo. Serviços de qualidade para o seu sucesso.'
        ];
        
        return view('pages/home', $data);
    }
}