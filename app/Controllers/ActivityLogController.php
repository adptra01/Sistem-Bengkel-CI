<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;

class ActivityLogController extends BaseController
{
    public function index()
    {
        if (! auth()->user()?->inGroup('owner')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $action     = trim((string) $this->request->getGet('action'));
        $entityType = trim((string) $this->request->getGet('entity_type'));

        $model   = new ActivityLogModel();
        $perPage = 20;
        $logs    = $model->select('activity_logs.id, activity_logs.user_id, activity_logs.action, activity_logs.entity_type, activity_logs.entity_id, activity_logs.description, activity_logs.created_at, users.username AS user_name')
            ->join('users', 'users.id = activity_logs.user_id', 'left')
            ->when($action !== '', static fn($q) => $q->where('activity_logs.action', $action))
            ->when($entityType !== '', static fn($q) => $q->where('activity_logs.entity_type', $entityType))
            ->orderBy('activity_logs.created_at', 'DESC')
            ->orderBy('activity_logs.id', 'DESC')
            ->paginate($perPage);

        $actions = $model->builder()
            ->select('action')
            ->distinct()
            ->where('action IS NOT NULL', null, false)
            ->orderBy('action', 'ASC')
            ->get()
            ->getResultArray();

        $entityTypes = $model->builder()
            ->select('entity_type')
            ->distinct()
            ->where('entity_type IS NOT NULL', null, false)
            ->orderBy('entity_type', 'ASC')
            ->get()
            ->getResultArray();

        return view('activity_logs/index', [
            'title'          => 'Activity Log',
            'logs'           => $logs,
            'pager'          => $model->pager,
            'action'         => $action,
            'entityType'     => $entityType,
            'actions'        => array_column($actions, 'action'),
            'entityTypes'    => array_column($entityTypes, 'entity_type'),
        ]);
    }
}
