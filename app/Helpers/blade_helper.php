<?php

if (! function_exists('blade')) {
    function blade(string $view, array $data = []): string
    {
        return service('blade')->render($view, $data);
    }
}
