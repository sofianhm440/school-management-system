<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLogObserver
{
    public function created(Model $model): void
    {
        $this->record($model, 'created', null, $model->getAttributes());
    }

    public function updated(Model $model): void
{
    $changes = $model->getChanges();
    $oldValues = [];

    foreach (array_keys($changes) as $key) {
        $oldValues[$key] = $model->getOriginal($key);
    }

    $this->record(
        $model,
        'updated',
        $oldValues,
        $changes
    );
}

    public function deleted(Model $model): void
    {
        $this->record($model, 'deleted', $model->getAttributes(), null);
    }

    private function record(
        Model $model,
        string $action,
        ?array $oldValues,
        ?array $newValues
    ): void {

        $oldValues = $this->cleanValues($oldValues);
        $newValues = $this->cleanValues($newValues);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'auditable_type' => get_class($model),
            'auditable_id' => $model->getKey(),
        ]);
    }

    private function cleanValues(?array $values): ?array
{
    if ($values === null) {
        return null;
    }

    $sensitivePatterns = [
        'password',
        'token',
        'secret',
        'private_key',
        'recovery_code',
        'verification_code',
        'api_key',
        'client_secret',
    ];

    foreach (array_keys($values) as $key) {
        foreach ($sensitivePatterns as $pattern) {
            if (str_contains(strtolower($key), $pattern)) {
                unset($values[$key]);
                break;
            }
        }
    }

    return $values;
}

}
