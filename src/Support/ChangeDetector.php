<?php

namespace MrTolouei\LaravelAudit\Support;

use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class ChangeDetector
{
    public function detect(Model $model, $event): array
    {
        return match ($event) {
            'created' => $this->created($model),
            'updated' => $this->updated($model),
            'deleted' => $this->deleted($model),
            'restored' => $this->restored($model),

            default => throw new InvalidArgumentException(
                "Unsupported audit event [{$event}]."
            ),
        };
    }

    protected function created(Model $model): array
    {
        $changed = $this->filter(
            $model,
            $model->getAttributes()
        );

        return [
            'original' => [],
            'changed' => $changed,
        ];
    }

    protected function filter(Model $model, array $values): array
    {
        $include = $model->getAuditInclude();
        $exclude = $model->getAuditExclude();

        if ($include !== []) {
            $values = array_intersect_key(
                $values,
                array_flip($include)
            );
        }

        if ($exclude !== []) {
            $values = array_diff_key(
                $values,
                array_flip($exclude)
            );
        }

        return $values;
    }

    protected function updated(Model $model): array
    {
        $changes = $model->getChanges();

        $changed = $this->filter($model, $changes);

        $original = array_intersect_key(
            $model->getOriginal(),
            $changed
        );

        return [
            'original' => $original,
            'changed' => $changed,
        ];
    }

    protected function deleted(Model $model): array
    {
        $original = $this->filter(
            $model,
            $model->getAttributes()
        );

        return [
            'original' => $original,
            'changed' => [],
        ];
    }

    protected function restored(Model $model): array
    {
        $changes = $model->getChanges();

        $changed = $this->filter($model, $changes);

        $original = $model->getOriginal(
            array_keys($changed)
        );

        return [
            'original' => $original,
            'changed' => $changed,
        ];
    }
}