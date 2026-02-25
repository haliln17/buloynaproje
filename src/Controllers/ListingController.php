<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Helpers\Validator;
use App\Models\Listing;
use App\Middleware\AuthMiddleware;

class ListingController
{
    // GET /api/listings?lat=..&lng=..&radius=..&game=..&platform=..&mode=..&date=..&is_now=..
    public function index(array $params): void
    {
        AuthMiddleware::handle();

        $req = new Request();

        $lat    = $req->float('lat');
        $lng    = $req->float('lng');
        $radius = $req->float('radius', 25);
        $hasLocation = ($lat !== 0.0 || $lng !== 0.0);

        $filters = [
            'lat'      => $hasLocation ? $lat : null,
            'lng'      => $hasLocation ? $lng : null,
            'radius'   => min($radius, 200),
            'game'          => $req->get('game'),
            'platform'      => $req->get('platform'),
            'mode'          => $req->get('mode'),
            'is_now'        => $req->get('is_now'),
            'date'          => $req->get('date'),
            'activity_type' => $req->get('activity_type'),
            'limit'    => $req->int('limit', 50),
            'offset'   => $req->int('offset', 0),
        ];

        $listings = Listing::findNearby($filters);
        Response::success($listings);
    }

    // POST /api/listings
    public function store(array $params): void
    {
        AuthMiddleware::handle();

        $req = new Request();

        $activityType = $req->str('activity_type') ?: 'virtual';
        if (!in_array($activityType, ['virtual', 'social'])) $activityType = 'virtual';

        $v = Validator::make($req->all())
            ->required('title', 'Başlık')
            ->maxLength('title', 150, 'Başlık');

        if ($activityType === 'virtual') {
            $v->required('game_name', 'Oyun');
        }

        if ($v->fails()) {
            Response::error('Doğrulama hatası', 422, $v->errors());
        }

        $isNow = $req->bool('is_now', true);
        $lat   = $req->float('lat');
        $lng   = $req->float('lng');

        $platform = $req->str('platform') ?: null;
        if ($platform && !in_array($platform, ['PC','PS','Xbox','Mobile','Switch','Other'])) {
            $platform = null;
        }
        $mode = $req->str('mode') ?: null;
        if ($mode && !in_array($mode, ['duo','squad','team','custom'])) {
            $mode = null;
        }

        $data = [
            ':user_id'         => Auth::id(),
            ':activity_type'   => $activityType,
            ':activity_name'   => $activityType === 'social' ? ($req->str('activity_name') ?: null) : null,
            ':title'           => $req->str('title'),
            ':game_name'       => $activityType === 'virtual' ? ($req->str('game_name') ?: null) : null,
            ':platform'        => $platform,
            ':mode'            => $mode,
            ':rank'            => $req->str('rank') ?: null,
            ':description'     => $req->str('description') ?: null,
            ':is_now'          => (int)$isNow,
            ':event_time'      => $isNow ? null : ($req->post('event_time') ?: null),
            ':duration_min'    => $req->int('duration_min') ?: null,
            ':contact_pref'    => $req->str('contact_pref') ?: 'any',
            ':contact_info'    => $req->str('contact_info') ?: null,
            ':lat'             => $lat !== 0.0 ? $lat : null,
            ':lng'             => $lng !== 0.0 ? $lng : null,
            ':location_text'   => $req->str('location_text') ?: null,
            ':location_approx' => (int)$req->bool('location_approx', false),
        ];

        $id = Listing::create($data);
        $listing = Listing::findById($id);

        Response::success(Listing::formatRow($listing), 'İlan oluşturuldu', 201);
    }

    // GET /api/listings/{id}
    public function show(array $params): void
    {
        AuthMiddleware::handle();

        $id = (int)($params['id'] ?? 0);
        $listing = Listing::findById($id);

        if (!$listing) {
            Response::notFound('İlan bulunamadı');
        }

        Listing::incrementView($id);

        // Giriş yapmış kullanıcının konumuna göre mesafe hesapla
        $req = new Request();
        $formatted = Listing::formatRow($listing);

        if (($lat = $req->float('lat')) && ($lng = $req->float('lng'))) {
            if ($listing['lat'] && $listing['lng']) {
                $dist = \App\Helpers\Haversine::distance(
                    $lat, $lng,
                    (float)$listing['lat'], (float)$listing['lng']
                );
                $formatted['distance_km'] = round($dist, 1);
            }
        }

        // İlan sahibiyle arkadaş mı? (giriş yapılmışsa)
        $formatted['relationship'] = $this->getRelationship($listing['user_id']);

        Response::success($formatted);
    }

    // PUT /api/listings/{id}
    public function update(array $params): void
    {
        AuthMiddleware::handle();

        $id  = (int)($params['id'] ?? 0);
        $req = new Request();

        $listing = Listing::findById($id);
        if (!$listing) Response::notFound('İlan bulunamadı');
        if ((int)$listing['user_id'] !== Auth::id()) Response::forbidden();

        $updatable = ['title','game_name','platform','mode','rank','description',
                      'is_now','event_time','duration_min','contact_pref','contact_info',
                      'lat','lng','location_text','status'];
        $updates = [];
        foreach ($updatable as $field) {
            if ($req->input($field) !== null) {
                $updates[$field] = $req->input($field);
            }
        }

        $updated = Listing::update($id, Auth::id(), $updates);
        if (!$updated) Response::error('Güncelleme yapılamadı');

        $listing = Listing::findById($id);
        Response::success(Listing::formatRow($listing), 'İlan güncellendi');
    }

    // DELETE /api/listings/{id}
    public function destroy(array $params): void
    {
        AuthMiddleware::handle();

        $id = (int)($params['id'] ?? 0);
        $listing = Listing::findById($id);

        if (!$listing) Response::notFound('İlan bulunamadı');

        // Admin veya ilan sahibi silebilir
        if ((int)$listing['user_id'] !== Auth::id() && !Auth::isAdmin()) {
            Response::forbidden();
        }

        Listing::softDelete($id, (int)$listing['user_id']);
        Response::success(null, 'İlan silindi');
    }

    private function getRelationship(int $targetUserId): array
    {
        if (!Auth::check() || Auth::id() === $targetUserId) {
            return ['is_friend' => false, 'request_status' => null, 'is_self' => Auth::id() === $targetUserId];
        }

        $myId = Auth::id();
        $u1 = min($myId, $targetUserId);
        $u2 = max($myId, $targetUserId);

        $friend = \App\Core\Database::fetchOne(
            'SELECT id FROM friends WHERE user_id = ? AND friend_user_id = ?',
            [$u1, $u2]
        );

        $req = \App\Core\Database::fetchOne(
            'SELECT id, from_user_id, status FROM friend_requests
             WHERE (from_user_id = ? AND to_user_id = ?) OR (from_user_id = ? AND to_user_id = ?)
             ORDER BY created_at DESC LIMIT 1',
            [$myId, $targetUserId, $targetUserId, $myId]
        );

        $direction = null;
        if ($req && $req['status'] === 'pending') {
            $direction = ((int)$req['from_user_id'] === $myId) ? 'outgoing' : 'incoming';
        }

        return [
            'is_friend'         => $friend !== null,
            'request_status'    => $req['status'] ?? null,
            'request_id'        => $req ? (int)$req['id'] : null,
            'request_direction' => $direction,
            'is_self'           => false,
        ];
    }
}
