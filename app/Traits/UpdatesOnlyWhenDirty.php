<?php

namespace App\Traits;

use App\GeneralClasses\Response;
use Closure;
use Illuminate\Database\Eloquent\Model;

/**
 * "Fill the model, and save it only if something actually changed" for services and repositories.
 */
trait UpdatesOnlyWhenDirty
{
    /**
     * Repository flavor: fill the model and save it only when it is dirty.
     *
     * @param Closure(Model): void|null $beforeSave runs right before saving (only when there are changes)
     * @return bool true when nothing changed, otherwise the result of save()
     */
    protected function saveIfDirty(Model $model, array $attributes, ?Closure $beforeSave = null): bool
    {
        $model->fill($attributes);

        if (!$model->isDirty())
            return true;

        if ($beforeSave)
            $beforeSave($model);

        return $model->save();
    }

    /**
     * Service flavor: same as saveIfDirty(), but answers with a Response.
     *
     * @param string $label what was updated, e.g. 'Doctor' => "Doctor updated successfully"
     * @param Closure(Model): void|null $beforeSave runs right before saving (only when there are changes)
     */
    protected function updateIfDirty(
        Model $model,
        array $attributes,
        string $label,
        ?Closure $beforeSave = null
    ): Response {
        $model->fill($attributes);

        if (!$model->isDirty())
            return ok('No changes detected');

        if ($beforeSave)
            $beforeSave($model);

        $model->save();

        return ok("$label updated successfully", $model);
    }
}
