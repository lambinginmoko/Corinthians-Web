<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\Admin\PropertyController as AdminPropertyController;
use App\Http\Controllers\Admin\SubdivisionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\Auth\LoginController; 
use App\Http\Controllers\Agent\Auth\AgentRegisterController;
use App\Http\Controllers\Agent\Auth\AgentForgotPasswordController;
use App\Http\Controllers\Admin\InviteController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\Auth\ClientAuthController;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Verified;

// user routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Test page for invite system (remove in production)
Route::get('/test-invite', function () {
    return view('test-invite');
})->name('test-invite');

// Database viewer for testing (remove in production)
Route::get('/test-database', function () {
    $users = \App\Models\User::orderBy('created_at', 'desc')->get();
    $invites = \App\Models\Invite::with('inviter')->orderBy('created_at', 'desc')->get();
    $passwordResets = \DB::table('password_resets')->orderBy('created_at', 'desc')->get();
    
    return view('test-invite-database', compact('users', 'invites', 'passwordResets'));
})->name('test-database');
// Terms & Privacy removed
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/properties/search', [PropertyController::class, 'search'])->name('properties.search');
Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');
Route::get('/properties/{property}/inquire', [PropertyController::class, 'inquireForm'])->name('properties.inquire.form');
Route::post('/properties/{property}/inquire', [PropertyController::class, 'submitInquiry'])
    ->middleware('auth')
    ->name('properties.inquire.submit');

// Client authentication for inquiry flow (JIT auth)
Route::post('/client/login', [ClientAuthController::class, 'login'])->name('client.login');
Route::post('/client/register', [ClientAuthController::class, 'register'])->name('client.register');
Route::post('/client/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');
})->middleware('auth')->name('client.logout');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('status', 'Verification email has been resent. Please check your inbox.');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

Route::get('/email/verify/{id}/{hash}', function (Request $request) {
    $user = $request->user() ?? User::findOrFail($request->route('id'));

    if (!hash_equals((string) $request->route('hash'), sha1($user->getEmailForVerification()))) {
        abort(403, 'Invalid verification link.');
    }

    if (!Auth::check()) {
        Auth::login($user);
        $request->session()->regenerate();
    }

    if (!$user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
        event(new Verified($user));
    }

    $propertyId = (int) $request->session()->pull('inquiry_property_id', 0);
    if ($propertyId > 0) {
        return redirect()
            ->route('properties.show', $propertyId)
            ->with('open_inquiry_modal', true)
            ->with('email_verified_popup', 'Your email has been successfully verified. You may now proceed with your inquiry.');
    }

    return redirect()
        ->route('home')
        ->with('success', 'Email verified successfully.');
})->middleware(['signed', 'throttle:6,1'])->name('verification.verify');

// Clear viewed properties session (for testing/development)
Route::post('/clear-viewed-properties', [PropertyController::class, 'clearViewedProperties'])->name('properties.clear.viewed');


// New JavaScript Chatbot API endpoints
Route::get('/api/chatbot/faqs', [ChatbotController::class, 'getFaqs'])->name('api.chatbot.faqs');
Route::get('/api/chatbot/properties', [ChatbotController::class, 'getPropertiesByIds'])->name('api.chatbot.properties.byIds');
Route::get('/api/chatbot/properties/financing', [ChatbotController::class, 'getPropertiesWithFinancing'])->name('api.chatbot.properties.financing');
Route::get('/api/chatbot/properties/{property}/financing', [ChatbotController::class, 'getPropertyFinancing'])->name('api.chatbot.property.financing');
Route::post('/api/chatbot/inquire/{property}', [ChatbotController::class, 'handleInquiry'])->name('api.chatbot.inquire');
Route::post('/api/chatbot/negotiate/{property}', [ChatbotController::class, 'handleNegotiation'])->name('api.chatbot.negotiate');

// Session cleanup helpers
Route::post('/api/chatbot/clear-negotiation/{property}', [PropertyController::class, 'clearNegotiationSession'])->name('api.chatbot.clear.negotiation');
Route::post('/api/chatbot/clear-redirect', [PropertyController::class, 'clearRedirectSession'])->name('api.chatbot.clear.redirect');

// Route to clear negotiation session data (legacy support)
Route::post('/clear-negotiation-session/{propertyId}', function($propertyId) {
    session()->forget('negotiation_message_' . $propertyId);
    return response()->json(['success' => true]);
})->name('clear.negotiation.session');

// ✅ New route to clear redirect session data
Route::post('/clear-redirect-session', function() {
    session()->forget(['redirect_to_property', 'negotiation_message']);
    return response()->json(['success' => true]);
});


// Legacy API route (keep for backwards compatibility)
Route::get('/api/properties/{property}/financing', [App\Http\Controllers\Admin\PropertyController::class, 'getFinancingData'])
    ->name('api.properties.financing');
    
// admin login/admin authentication
Route::get('/admin', function () {
    return redirect()->route('admin.login');
});
Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'login']);
Route::post('/admin/logout', [LoginController::class, 'logout'])->name('admin.logout');

// Password reset for invited agents only (no registration)
Route::get('/admin/forgot-password', [App\Http\Controllers\Admin\Auth\ForgotPasswordController::class, 'showForgotPasswordForm'])->name('admin.forgot-password');
Route::post('/admin/forgot-password', [App\Http\Controllers\Admin\Auth\ForgotPasswordController::class, 'sendResetLink']);
Route::get('/admin/reset-password', [App\Http\Controllers\Admin\Auth\ForgotPasswordController::class, 'showResetPasswordForm'])->name('admin.reset-password');
Route::post('/admin/reset-password', [App\Http\Controllers\Admin\Auth\ForgotPasswordController::class, 'resetPassword']);

// auth and admin middleware for admin protected routes
Route::middleware(['auth:web', 'role:admin,agent'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD operations
    Route::resource('properties', AdminPropertyController::class)->except(['destroy']);
    Route::resource('subdivisions', SubdivisionController::class)->except(['destroy']);

    // toggling property status
    Route::post('properties/{property}/toggle-status', [AdminPropertyController::class, 'toggleStatus'])->name('properties.toggleStatus');

    // inquiry management
    Route::resource('inquiries', AdminInquiryController::class)->only(['index', 'show', 'update', 'destroy']);

    // Calendar
    Route::get('calendar', [AdminInquiryController::class, 'calendar'])->name('inquiries.calendar');

    // Document download
    Route::get('inquiries/{inquiry}/documents/{document}/download', [AdminInquiryController::class, 'downloadDocument'])
        ->name('inquiries.download');

    // Event management
    Route::resource('events', \App\Http\Controllers\Admin\EventController::class);
    Route::post('events/{event}/toggle-status', [\App\Http\Controllers\Admin\EventController::class, 'toggleStatus'])->name('events.toggleStatus');

    // Developers CRUD
    Route::resource('developers', \App\Http\Controllers\Admin\DeveloperController::class)->except(['destroy']);

    // FAQ CRUD
    Route::resource('faqs', FaqController::class)->except(['show']);

    // Admin-only invite management
    Route::middleware(['role:admin'])->group(function () {
    Route::get('/invites', [InviteController::class, 'index'])->name('invites.index');
    Route::post('/invites', [InviteController::class, 'store'])->name('invites.store');
    Route::post('/invites/{invite}/resend', [InviteController::class, 'resend'])->name('invites.resend');
    Route::delete('/invites/{invite}', [InviteController::class, 'revoke'])->name('invites.revoke');
    });
});

// Agent invite acceptance (public routes)
Route::get('/agent/invite/accept', [\App\Http\Controllers\Agent\InviteAcceptanceController::class, 'showAcceptForm'])->name('agent.invite.accept');
Route::post('/agent/invite/accept', [\App\Http\Controllers\Agent\InviteAcceptanceController::class, 'accept'])->name('agent.invite.accept');

// Debug route for checking property images (temporary)
Route::get('/debug-images/{property}', function (Property $property) {
    $property->load('images');
    
    foreach ($property->images as $image) {
        echo "Path in DB: " . $image->path . "<br>";
        echo "Full file path: " . storage_path('app/public/' . $image->path) . "<br>";
        echo "File exists: " . (file_exists(storage_path('app/public/' . $image->path)) ? 'YES' : 'NO') . "<br>";
        echo "Public path: " . public_path('storage/' . $image->path) . "<br>";
        echo "Public file exists: " . (file_exists(public_path('storage/' . $image->path)) ? 'YES' : 'NO') . "<br>";
        echo "URL: " . asset('storage/' . $image->path) . "<br>";
        echo "<hr>";
    }
});
