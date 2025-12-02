<?php

namespace tpcookie;

use Webman\Http\Request;
use Webman\Http\Response;
use Webman\MiddlewareInterface;

/**
 * for webman
 */

class Middleware implements MiddlewareInterface
{
    public function process(Request $request, callable $next): Response
    {
        $response = $next($request);
        $this->saveCookie($response);
        return $response;
    }

    protected function saveCookie(Response $response)
    {
        $cookies = Cookie::getCookie();

        foreach ($cookies as $name => $val) {
            [$value, $expire, $option] = $val;

            $response->cookie(
                $name,
                $value,
                $expire ?: null,
                $option['path'] ?? '',
                $option['domain'] ?? '',
                $option['secure'] ?? false,
                $option['httponly'] ?? false,
                $option['samesite'] ?? ''
            );
        }
    }
}
