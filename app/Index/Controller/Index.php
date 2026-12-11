<?php

namespace App\Index\Controller;

use Fize\Framework\Controller\CommonController;
use Fize\Framework\Facade\View;


class Index extends CommonController
{

    public function index()
    {
        View::assign('title', 'Hello FizeFramework.');
        View::assign('body', 'This is a Demo for FizeFramework.');
        return View::render();
    }
}