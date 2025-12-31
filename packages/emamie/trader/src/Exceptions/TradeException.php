<?php

namespace Emamie\Trader\Exceptions;

use Exception;

class TradeException extends Exception
{
    /**
     * Render the exception as an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function render($request)
    {
        return response()->json([
            'status' => 'error',
            'error' => [
                'code' => $this->getCode() ?: 500,
                'message' => [$this->getMessage()],
            ],
        ], 200);
    }
}

