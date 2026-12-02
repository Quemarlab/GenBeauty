<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * One answer for both worlds: JavaScript forms get JSON (no page reload, inline messages);
     * plain browsers get a normal redirect with a flash message. Everything keeps working without JS.
     */
    protected function respond(Request $request, string $message, ?string $redirect = null, int $status = 200)
    {
        if ($request->expectsJson()) {
            return response()->json(array_filter(['message' => $message, 'redirect' => $redirect]), $status);
        }

        return ($redirect ? redirect($redirect) : back())->with('success', $message);
    }
}
