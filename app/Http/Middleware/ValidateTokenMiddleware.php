<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;

class ValidateTokenMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get bearer token
        $token = $request->bearerToken();
        
        if (!$token) {
            Log::warning('Token validation failed: No token provided');
            return response()->json(['message' => 'Token not provided'], 401);
        }

        // Validate JWT token only (stateless validation)
        try {
            Log::info('Attempting JWT validation', [
                'token_length' => strlen($token),
                'token_preview' => substr($token, 0, 20) . '...',
                'url' => $request->url(),
                'method' => $request->method()
            ]);
            
            // Parse and validate the token
            $payload = JWTAuth::parseToken()->getPayload();
            $user = JWTAuth::parseToken()->authenticate();
            
            if (!$user) {
                Log::warning('Token validation failed: User not found', ['token' => substr($token, 0, 20) . '...']);
                return response()->json(['message' => 'Invalid JWT token'], 401);
            }
            
            // Set the authenticated user
            auth('api')->setUser($user);
            
            Log::info('Token validation successful', [
                'user_id' => $user->id,
                'email' => $user->email,
                'guard' => 'api',
                'payload_sub' => $payload->get('sub'),
                'expires_at' => date('Y-m-d H:i:s', $payload->get('exp')),
                'current_time' => date('Y-m-d H:i:s'),
                'time_remaining' => $payload->get('exp') - time()
            ]);

            return $next($request);
            
        } catch (TokenExpiredException $e) {
            Log::warning('Token validation failed: Token expired', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Token expired'], 401);
        } catch (TokenInvalidException $e) {
            Log::warning('Token validation failed: Invalid token', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Invalid JWT token'], 401);
        } catch (\Exception $e) {
            Log::warning('Token validation failed: JWT exception', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return response()->json(['message' => 'Invalid JWT token'], 401);
        }
    }
}
