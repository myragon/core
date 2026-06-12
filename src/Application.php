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

    /**
     * Register route files.
     *
     * @param string|string[] $paths Path or array of paths to route files.
     * @return self
     */
    public function withRoutes(string|array $paths): self
    {
        $paths = (array) $paths;

        foreach ($paths as $path) {
            if (file_exists($path)) {
                // Requiring the file executes the Route::get/post calls inside it.
                require_once $path;
            }
        }

        return $this;
    }
}
