<?php

namespace App\Controllers;

class Contact extends BaseController
{
    public function index()
    {
        return view('contact', [
            'title' => 'Contact Us'
        ]);
    }

    public function send()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'email' => 'required|valid_email',
            'subject' => 'required|min_length[3]|max_length[150]',
            'message' => 'required|min_length[10]|max_length[1000]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        return redirect()->to(base_url('contact'))
            ->with('success', 'Your message has been validated successfully!');
    }
}
