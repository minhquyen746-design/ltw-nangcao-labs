<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\AuditLogRepository;
use App\Services\AuditService;
use App\Services\BackupService;

class AuditController extends Controller
{
    public function index(Request $request): void
    {
        $logs = (new AuditLogRepository())->getRecent(100);
        $this->render('audit/index', ['logs' => $logs]);
    }

    public function backup(Request $request): void
    {
        $this->verifyCsrf();
        $res = (new BackupService())->createSqlBackup();
        (new AuditService())->record($_SESSION['user']['id'], 'DB_BACKUP', 'system', null, $res['file']);
        if ($res['ok']) {
            $this->flash('success', 'Sao luu thanh cong: ' . $res['file']);
        } else {
            $this->flash('error', 'Sao luu that bai: ' . $res['output']);
        }
        Response::redirect('/audit');
    }
}
