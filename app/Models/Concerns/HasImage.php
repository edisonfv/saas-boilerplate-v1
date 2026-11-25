<?php

namespace App\Models\Concerns;

use App\Models\Image;
use Illuminate\Database\Eloquent\Relations\MorphOne;

/**
 * Gives a model a one-to-one polymorphic `image` (Laravel's documented
 * `Image` / `imageable` pattern). The image and its file are deleted with
 * the owner. The model must be registered in the morph map
 * (AppServiceProvider).
 */
trait HasImage
{
    public static function bootHasImage(): void
    {
        static::deleting(function (self $model): void {
            $model->image()->first()?->delete();
        });
    }

    /**
     * @return MorphOne<Image, $this>
     */
    public function image(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function imageUrl(): ?string
    {
        return $this->image?->url();
    }
}
