<?php

namespace App\Services\Images;

use App\Models\Contracts\Imageable;
use App\Models\Image;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

/**
 * Stores the public image of any App\Models\Contracts\Imageable model on
 * the "public" disk (tenant-suffixed inside a tenant). Replacing an image
 * deletes the previous file (see Image::booted()).
 */
class ImageStore
{
    public const Disk = 'public';

    /** Max size, in kilobytes. */
    public const MaxKilobytes = 2048;

    public function replace(Imageable $owner, UploadedFile $file): Image
    {
        $this->remove($owner);

        $image = $owner->image()->create([
            'disk' => self::Disk,
            'path' => $file->store('images/'.$owner->getMorphClass().'/'.$owner->getKey(), self::Disk),
            'size' => $file->getSize(),
        ]);

        $owner->setRelation('image', $image);

        return $image;
    }

    public function remove(Imageable $owner): void
    {
        $owner->image()->first()?->delete();
        $owner->setRelation('image', null);
    }

    /**
     * Validation rules for an image upload field (add required/nullable).
     *
     * @return list<mixed>
     */
    public static function rules(): array
    {
        return [
            File::image()
                ->types(['jpg', 'jpeg', 'png', 'webp'])
                ->max(self::MaxKilobytes)
                ->dimensions(Rule::dimensions()->minWidth(64)->minHeight(64)->maxWidth(4000)->maxHeight(4000)),
        ];
    }
}
