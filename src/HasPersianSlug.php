<?php

namespace Pishran\LaravelPersianSlug;

use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

trait HasPersianSlug
{
    use HasSlug;

    /**
     * Get the options for generating the slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    /**
     * Generate a non unique slug for this record.
     */
    protected function generateNonUniqueSlug(): string
    {
        if ($this->hasCustomSlugBeenUsed()) {
            $slugField = $this->slugOptions->slugField;

            return $this->$slugField;
        }

        $text = $this->normalizePersianText($this->getSlugSourceString());

        return str_slug_persian($text, $this->slugOptions->slugSeparator);
    }

    /**
     * Normalize Persian text: convert Persian numbers to Latin and Arabic chars to Persian.
     */
    protected function normalizePersianText(string $text): string
    {
        $numbers = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
        $latinNumbers = ['0','1','2','3','4','5','6','7','8','9'];
        $text = str_replace($numbers, $latinNumbers, $text);

        $arabicChars = ['ي', 'ك'];
        $persianChars = ['ی', 'ک'];
        $text = str_replace($arabicChars, $persianChars, $text);

        return $text;
    }

    /**
     * Get the value of the model's route key.
     *
     * @return mixed
     */
    public function getRouteKeyName()
    {
        $this->slugOptions = $this->getSlugOptions();

        return $this->slugOptions->slugField;
    }
}
