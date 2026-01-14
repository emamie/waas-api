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
        $code = $this->getCode() ?: 500;
        return response()->json([
            'status' => 'error',
            'code' => $code,
            'message' => $this->getMessage(),
            'errors' => [$this->getMessage()],
        ], 200);
    }
}

