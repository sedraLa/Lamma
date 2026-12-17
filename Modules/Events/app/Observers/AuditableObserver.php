<?php

namespace Modules\Events\Observers;

use Illuminate\Database\Eloquent\Model;
use Modules\Registrations\Models\AuditLog;

class AuditableObserver
{
    private array $exclude = ['updated_at', 'created_at', 'remember_token', 'password'];

    public function created(Model $model): void
    {
        $this->log($model, 'created', [], $this->clean($model->getAttributes()));
    }

    public function updated(Model $model): void
    {
        $dirty = $model->getDirty();
        $clean = $this->clean($dirty);

        if (empty($clean)) {
            return;
        }

        $old = [];
        foreach (array_keys($clean) as $key) {
            $old[$key] = $model->getOriginal($key);
        }

        $this->log($model, 'updated', $old, $clean);
    }

    public function deleted(Model $model): void
    {
        $this->log($model, 'deleted', $this->clean($model->getAttributes()), []);
    }

    private function log(Model $model, string $action, array $old, array $new): void
    {
        AuditLog::create([
            'user_id'          => auth()->id(),
            'auditable_type'   => get_class($model),
            'auditable_id'     => $model->getKey(),
            'action'           => $action,
            'old_values'       => empty($old) ? null : $old,
            'new_values'       => empty($new) ? null : $new,
        ]);
    }

    private function clean(array $attributes): array
    {
        return array_filter(
            $attributes,
            fn ($key) => ! in_array($key, $this->exclude, true),
            ARRAY_FILTER_USE_KEY
        );
    }
}
