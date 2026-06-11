<?php

namespace Myragon\Core;

use Myragon\Http\Request;
use Myragon\Http\Response;
use Myragon\Routing\Router;
use Myragon\Core\Facade;

class Application
{
    protected Router $router;

    public function __construct()
    {
        $this->router = new Router();

        Facade::setFacadeInstance('router', $this->router);
    }

    /**
     * Handle the incoming HTTP request.
     */
    public function handle(Request $request): Response
    {
        return $this->router->dispatch($request);
    }
}
