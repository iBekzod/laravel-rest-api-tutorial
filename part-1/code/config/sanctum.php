'middleware' => [
    'throttle:api',  // Uses APP_RATE_LIMIT from .env
],

// Advanced: Custom rate limits per endpoint
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/login', [...]);  // 10 attempts per minute
});
