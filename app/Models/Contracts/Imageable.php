<?php

namespace App\Models\Contracts;

use App\Models\Image;
use Illuminate\Database\Eloquent\Relations\MorphOne;

/**
 * A model that owns one public image (e.g. a profile photo). Implement it
 * together with the App\Models\Concerns\HasImage trait, and register the
 * model's alias in the morph map (AppServiceProvider).
 */
interface Imageable
{
    /**
     * @return MorphOne<Image, covariant \Illuminate\Database\Eloquent\Model>
     */
    public function image(): MorphOne;

    public function imageUrl(): ?string;

    /**
     * Implemented by Eloquent\Model (declared without a native return type
     * there, so it can't be added here either).
     *
     * @return string
     */
    public function getMorphClass();

    /**
     * @return mixed
     */
    public function getKey();

    /**
     * @return $this
     */
    public function setRelation(string $relation, mixed $value);
}
