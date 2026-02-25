<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Helpers\Validator;
use App\Middleware\AuthMiddleware;

class ReportController
{
    // POST /api/reports
    public function store(array $params): void
    {
        AuthMiddleware::handle();

        $req = new Request();

        $v = Validator::make($req->all())
            ->required('target_type', 'Hedef türü')
            ->in('target_type', ['listing','user'], 'Hedef türü')
            ->required('target_id', 'Hedef ID')
            ->required('reason', 'Neden')
            ->in('reason', ['spam','offensive','fake','inappropriate','cheating','other'], 'Neden');

        if ($v->fails()) {
            Response::error('Doğrulama hatası', 422, $v->errors());
        }

        $myId      = Auth::id();
        $targetType = $req->str('target_type');
        $targetId   = $req->int('target_id');

        // Daha önce aynı şikayeti göndermiş mi?
        $existing = Database::fetchOne(
            'SELECT id FROM reports
             WHERE reporter_id = ? AND target_type = ? AND target_id = ? AND status = "open"',
            [$myId, $targetType, $targetId]
        );

        if ($existing) {
            Response::error('Bu içeriği zaten raporladınız', 409);
        }

        Database::insert(
            'INSERT INTO reports (reporter_id, target_type, target_id, reason, description, status, created_at)
             VALUES (?, ?, ?, ?, ?, "open", NOW())',
            [
                $myId,
                $targetType,
                $targetId,
                $req->str('reason'),
                $req->str('description') ?: null,
            ]
        );

        Response::success(null, 'Rapor gönderildi. Teşekkürler!', 201);
    }
}
