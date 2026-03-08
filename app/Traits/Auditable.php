<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

trait Auditable
{
    public static function bootAuditable()
    {
        static::created(function (Model $model) {
            self::logAction($model, 'Created');
        });

        static::updated(function (Model $model) {
            self::logAction($model, 'Updated', clone $model);
        });

        static::deleted(function (Model $model) {
            self::logAction($model, 'Deleted');
        });
    }

    protected static function logAction(Model $model, $action, Model $originalModel = null)
    {
        // Don't log if running in console (e.g. migrations/seeders)
        if (app()->runningInConsole()) {
            return;
        }

        // Only log if a user is authenticated
        if (!auth()->check()) {
            return;
        }

        $oldValues = null;
        $newValues = null;

        if ($action === 'Updated' && $originalModel) {
            $oldValues = $originalModel->getRawOriginal();
            $newValues = $model->getAttributes();

            // Filter out unchanged values
            foreach ($oldValues as $key => $value) {
                if (array_key_exists($key, $newValues) && $oldValues[$key] === $newValues[$key]) {
                    unset($oldValues[$key]);
                    unset($newValues[$key]);
                }
            }
            // If no actual changes, don't log
            if (empty($oldValues)) {
                return;
            }

            // Smart detection of status changes
            if (isset($newValues['status']) && isset($oldValues['status'])) {
                $status = strtolower($newValues['status']);
                if (in_array($status, ['approved', 'rejected', 'cancelled', 'completed'])) {
                    $action = ucfirst($status);
                }
            }

        } elseif ($action === 'Created') {
            $newValues = $model->getAttributes();
        } elseif ($action === 'Deleted') {
            $oldValues = $model->getAttributes();
        }

        $modelName = class_basename($model);
        $description = "{$modelName} #{$model->id} was {$action}";

        AuditLog::log($action, $description, $model, $oldValues, $newValues);
    }
}
