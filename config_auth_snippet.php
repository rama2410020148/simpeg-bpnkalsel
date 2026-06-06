<?php
/**
 * TAMBAHKAN bagian 'providers' di config/auth.php:
 *
 * 'providers' => [
 *     'users' => [
 *         'driver' => 'eloquent',
 *         'model'  => App\Models\Pengguna::class,
 *     ],
 * ],
 *
 * TAMBAHKAN di bootstrap/app.php (dalam withMiddleware):
 *
 * ->withMiddleware(function (Middleware $middleware) {
 *     $middleware->alias([
 *         'role' => \App\Http\Middleware\RoleMiddleware::class,
 *     ]);
 * })
 */
