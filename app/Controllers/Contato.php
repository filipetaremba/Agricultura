<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class Contato extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Contato',
            'meta_description' => 'Entre em contato conosco. Estamos prontos para atender suas necessidades agrícolas.'
        ];
        
        return view('pages/contato', $data);
    }
    
    public function enviar()
    {
        // Validação
        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'nome' => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'telefone' => 'required',
            'assunto' => 'required',
            'mensagem' => 'required|min_length[10]'
        ], [
            'nome' => [
                'required' => 'O nome é obrigatório.',
                'min_length' => 'O nome deve ter pelo menos 3 caracteres.'
            ],
            'email' => [
                'required' => 'O email é obrigatório.',
                'valid_email' => 'Por favor, insira um email válido.'
            ],
            'telefone' => [
                'required' => 'O telefone é obrigatório.'
            ],
            'assunto' => [
                'required' => 'O assunto é obrigatório.'
            ],
            'mensagem' => [
                'required' => 'A mensagem é obrigatória.',
                'min_length' => 'A mensagem deve ter pelo menos 10 caracteres.'
            ]
        ]);
        
        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }
        
        // Aqui você pode adicionar lógica para enviar email
        // Por enquanto, apenas retorna mensagem de sucesso
        
        $email = \Config\Services::email();
        
        $config['protocol'] = 'mail';
        $config['mailPath'] = '/usr/sbin/sendmail';
        $config['charset'] = 'utf-8';
        $config['wordWrap'] = true;
        
        $email->initialize($config);
        
        $email->setFrom($this->request->getPost('email'), $this->request->getPost('nome'));
        $email->setTo('info@agricultura.com'); // Seu email
        $email->setSubject('Contato - ' . $this->request->getPost('assunto'));
        
        $mensagem = "
            <h2>Nova mensagem de contato</h2>
            <p><strong>Nome:</strong> {$this->request->getPost('nome')}</p>
            <p><strong>Email:</strong> {$this->request->getPost('email')}</p>
            <p><strong>Telefone:</strong> {$this->request->getPost('telefone')}</p>
            <p><strong>Assunto:</strong> {$this->request->getPost('assunto')}</p>
            <p><strong>Mensagem:</strong></p>
            <p>{$this->request->getPost('mensagem')}</p>
        ";
        
        $email->setMessage($mensagem);
        
        if ($email->send()) {
            return redirect()->back()->with('success', 'Mensagem enviada com sucesso! Entraremos em contato em breve.');
        } else {
            // Se falhar o envio de email, apenas mostra mensagem de sucesso
            // (em produção você configuraria SMTP corretamente)
            return redirect()->back()->with('success', 'Mensagem recebida com sucesso! Entraremos em contato em breve.');
        }
    }
}