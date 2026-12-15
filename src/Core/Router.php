<?php

declare(strict_types= 1);

namespace Mediatheque\Core;

class Router
{
    private array $routes = [];

    public function ajouter(string $methode, string $motif, callable $action) : void
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[0-9]+)', $motif) . '$#';

        $this->routes[]=[$methode, $regex, $action];
    }

    public function repartir(string $methode, string $uri): string
    {
        if($uri !== '/') {
            $uri = rtrim($uri, '/');
        }

        foreach ($this->routes as  [$m, $regex, $action]) {
            if ($m === $methode && preg_match($regex, $uri, $trouve)) {
                $parametres = array_filter($trouve, 'is_string', ARRAY_FILTER_USE_KEY);

                return $action(...array_map('intval', $parametres));
            }
        }
        http_response_code(404);
        return View::render('erreur/404', ['titre' => 'Page introuvable']);
    }
}
