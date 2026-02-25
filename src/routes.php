<?php
declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\ListingController;
use App\Controllers\ConversationController;
use App\Controllers\FriendController;
use App\Controllers\ProfileController;
use App\Controllers\ReportController;
use App\Controllers\AdminController;
use App\Controllers\PageController;
use App\Controllers\SearchController;
use App\Controllers\VoiceCallController;
use App\Controllers\GoogleAuthController;
use App\Controllers\PostController;
use App\Controllers\StoryController;
use App\Controllers\MatchController;

// ──────────────────────────────────────────────
// SAYFA ROTALARI (HTML)
// ──────────────────────────────────────────────
$router->get('/',                   [PageController::class, 'landing']);
$router->get('/giris',              [PageController::class, 'login']);
$router->get('/kayit',              [PageController::class, 'register']);
$router->get('/kesfet',             [PageController::class, 'explore']);
$router->get('/ilan/olustur',       [PageController::class, 'createListing']);
$router->get('/ilan/{id}',          [PageController::class, 'listingDetail']);
$router->get('/mesajlar',           [PageController::class, 'messages']);
$router->get('/mesajlar/{id}',      [PageController::class, 'conversation']);
$router->get('/profil',             [PageController::class, 'myProfile']);
$router->get('/profil/{username}',  [PageController::class, 'userProfile']);
$router->get('/admin',              [PageController::class, 'admin']);
$router->get('/admin/kullanicilar', [PageController::class, 'adminUsers']);
$router->get('/admin/ilanlar',      [PageController::class, 'adminListings']);
$router->get('/admin/raporlar',     [PageController::class, 'adminReports']);

// ──────────────────────────────────────────────
// AUTH API
// ──────────────────────────────────────────────
$router->post('/api/auth/register',    [AuthController::class, 'register']);
$router->post('/api/auth/login',       [AuthController::class, 'login']);
$router->post('/api/auth/logout',      [AuthController::class, 'logout']);
$router->get('/api/me',                [AuthController::class, 'me']);
$router->get('/auth/google',           [GoogleAuthController::class, 'redirect']);
$router->get('/auth/google/callback',  [GoogleAuthController::class, 'callback']);
$router->put('/api/me',             [AuthController::class, 'updateProfile']);
$router->post('/api/me/avatar',     [AuthController::class, 'uploadAvatar']);

// ──────────────────────────────────────────────
// LİSTİNGS API
// ──────────────────────────────────────────────
$router->get('/api/listings',         [ListingController::class, 'index']);
$router->post('/api/listings',        [ListingController::class, 'store']);
$router->get('/api/listings/{id}',    [ListingController::class, 'show']);
$router->put('/api/listings/{id}',    [ListingController::class, 'update']);
$router->delete('/api/listings/{id}', [ListingController::class, 'destroy']);

// ──────────────────────────────────────────────
// CONVERSATIONS / MESSAGES API
// ──────────────────────────────────────────────
$router->post('/api/conversations',                       [ConversationController::class, 'store']);
$router->get('/api/conversations',                        [ConversationController::class, 'index']);
$router->get('/api/conversations/{id}/messages',          [ConversationController::class, 'messages']);
$router->post('/api/conversations/{id}/messages',         [ConversationController::class, 'sendMessage']);
$router->post('/api/conversations/{id}/messages/read',    [ConversationController::class, 'markRead']);

// ──────────────────────────────────────────────
// FRIENDS API
// ──────────────────────────────────────────────
$router->get('/api/friends',                        [FriendController::class, 'index']);
$router->post('/api/friends/request',               [FriendController::class, 'sendRequest']);
$router->post('/api/friends/request/{id}/accept',   [FriendController::class, 'acceptRequest']);
$router->post('/api/friends/request/{id}/reject',   [FriendController::class, 'rejectRequest']);
$router->delete('/api/friends/{friendUserId}',      [FriendController::class, 'removeFriend']);
$router->get('/api/friends/requests',               [FriendController::class, 'requests']);

// ──────────────────────────────────────────────
// BLOCKS API
// ──────────────────────────────────────────────
$router->post('/api/blocks',              [FriendController::class, 'block']);
$router->delete('/api/blocks/{userId}',   [FriendController::class, 'unblock']);
$router->get('/api/blocks',               [FriendController::class, 'blocklist']);

// ──────────────────────────────────────────────
// REPORTS API
// ──────────────────────────────────────────────
$router->post('/api/reports', [ReportController::class, 'store']);

// ──────────────────────────────────────────────
// STATS API
// ──────────────────────────────────────────────
$router->get('/api/stats', [ProfileController::class, 'stats']);

// ──────────────────────────────────────────────
// PROFILE API
// ──────────────────────────────────────────────
$router->get('/api/users/{username}',           [ProfileController::class, 'show']);
$router->post('/api/users/{username}/follow',   [ProfileController::class, 'follow']);
$router->delete('/api/users/{username}/follow', [ProfileController::class, 'unfollow']);

// ──────────────────────────────────────────────
// SEARCH API
// ──────────────────────────────────────────────
$router->get('/api/search', [SearchController::class, 'search']);

// ──────────────────────────────────────────────
// VOICE CALLS API
// ──────────────────────────────────────────────
$router->post('/api/calls',              [VoiceCallController::class, 'initiate']);
$router->get('/api/calls/incoming',      [VoiceCallController::class, 'incoming']);
$router->get('/api/calls/{id}/status',   [VoiceCallController::class, 'status']);
$router->post('/api/calls/{id}/accept',  [VoiceCallController::class, 'accept']);
$router->post('/api/calls/{id}/reject',  [VoiceCallController::class, 'reject']);
$router->post('/api/calls/{id}/end',     [VoiceCallController::class, 'end']);

// ──────────────────────────────────────────────
// POSTS API
// ──────────────────────────────────────────────
$router->get('/api/posts',                                  [PostController::class, 'index']);
$router->post('/api/posts',                                 [PostController::class, 'store']);
$router->delete('/api/posts/{id}',                          [PostController::class, 'destroy']);
$router->post('/api/posts/{id}/like',                       [PostController::class, 'like']);
$router->delete('/api/posts/{id}/like',                     [PostController::class, 'unlike']);
$router->get('/api/posts/{id}/comments',                    [PostController::class, 'comments']);
$router->post('/api/posts/{id}/comments',                   [PostController::class, 'addComment']);
$router->delete('/api/posts/{id}/comments/{commentId}',     [PostController::class, 'deleteComment']);
$router->post('/api/posts/{id}/save',                       [PostController::class, 'save']);
$router->delete('/api/posts/{id}/save',                     [PostController::class, 'unsave']);

// ──────────────────────────────────────────────
// STORIES API  (literal routes BEFORE parameterized ones)
// ──────────────────────────────────────────────
$router->get('/api/stories',                   [StoryController::class, 'index']);
$router->get('/api/stories/mine',              [StoryController::class, 'myStories']);
$router->post('/api/stories',                  [StoryController::class, 'store']);
$router->post('/api/stories/{id}/view',        [StoryController::class, 'view']);
$router->delete('/api/stories/{id}',           [StoryController::class, 'destroy']);
$router->get('/api/stories/user/{userId}',     [StoryController::class, 'userStories']);

// ──────────────────────────────────────────────
// MATCH API
// ──────────────────────────────────────────────
$router->post('/api/match/join',    [MatchController::class, 'join']);
$router->get('/api/match/status',   [MatchController::class, 'status']);
$router->post('/api/match/leave',   [MatchController::class, 'leave']);
$router->post('/api/match/signal',  [MatchController::class, 'signal']);
$router->get('/api/match/signals',  [MatchController::class, 'signals']);

// ──────────────────────────────────────────────
// ADMIN API
// ──────────────────────────────────────────────
$router->get('/api/admin/users',              [AdminController::class, 'users']);
$router->post('/api/admin/users/{id}/ban',    [AdminController::class, 'banUser']);
$router->post('/api/admin/users/{id}/unban',  [AdminController::class, 'unbanUser']);
$router->get('/api/admin/listings',           [AdminController::class, 'listings']);
$router->delete('/api/admin/listings/{id}',   [AdminController::class, 'deleteListing']);
$router->get('/api/admin/reports',            [AdminController::class, 'reports']);
$router->post('/api/admin/reports/{id}',      [AdminController::class, 'resolveReport']);
