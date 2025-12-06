<?php

namespace Src\Controllers;

use Slim\Views\PhpRenderer;
class Controller
{
    public function __construct(
        protected PhpRenderer $renderer,
    )
    {
        $this->setLayout();
    }
    public function generateSlug()
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $slug = '';

        for ($i = 0; $i < 8; $i++) {
            $slug .= $characters[mt_rand(0, strlen($characters) - 1)];
        }

        return $slug;
    }
    protected function setLayout():void
    {
        $this->renderer->setLayout('layout.php');
    }

}