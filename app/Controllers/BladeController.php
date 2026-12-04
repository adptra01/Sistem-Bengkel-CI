<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class BladeController extends BaseController
{
    public function index(): ResponseInterface
    {
        $response = service('response');
        $response->setBody(
            (string) service('blade')->render('blade.welcome', [
                'name' => 'Blade',
            ])
        );

        return $response;
    }
}
