<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Auth\Factory as AuthFactory;

class ExternalApi
{
    /**
     * The guard factory instance.
     *
     * @var \Illuminate\Contracts\Auth\Factory
     */
    protected $auth;

    /**
     * Create a new middleware instance.
     *
     * @param  \Illuminate\Contracts\Auth\Factory  $auth
     * @return void
     */
    public function __construct(AuthFactory $auth)
    {
        $this->auth = $auth;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $signatureColumn
     * @return mixed
     */
    public function handle($request, Closure $next, $signatureColumn =null)
    {
        $credentials = [
            'username' => $request->getUser(),
            'password' => $request->getPassword()
        ];

        $attempt = $this->auth->guard('api_external')->attempt($credentials);

        $message = ["status" => false , "message" => ["Authentication Required!"]];

        if ($attempt && $signatureColumn){
            if (empty($request->header('X-Signature')) || $this->buildSignature($request, $signatureColumn) !== $request->header('X-Signature')){
              $attempt = false;
              $message["message"] = ["Signature Doesn't match"];
            }
        }

        if (!$attempt) return response()->json($message, 401);

        return $next($request);
    }


    /**
     * Build Signature
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string|null  $signatureColumn
     * @return string
     */
    protected function buildSignature($request, $signatureColumn)
    {
        return hash_hmac(
            'sha256',
            sprintf('%s', $request->input($signatureColumn)),
            $request->getUser()
        );
    }
}
