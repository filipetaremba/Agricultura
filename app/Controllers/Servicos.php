<?php

namespace App\Controllers;

class Servicos extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Serviços',
            'meta_description' => 'Conheça todos os nossos serviços agrícolas: manutenção, jardinagem, paisagismo e muito mais.'
        ];
        
        return view('pages/servicos', $data);
    }
}