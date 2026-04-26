
use App\Http\Controllers\Api\WebhookController;

// Webhooks should NOT be authenticated or rate-limited
Route::post('/webhooks/stripe', [WebhookController::class, 'stripe']);
Route::post('/webhooks/sendgrid', [WebhookController::class, 'sendgrid']);
