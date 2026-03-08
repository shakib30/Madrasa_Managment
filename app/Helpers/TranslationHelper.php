<?php

namespace App\Helpers;

use Stichoza\GoogleTranslate\GoogleTranslate;

class TranslationHelper
{
    /**
     * Translate the HTML content for PDF generation if the selected locale is not Bengali.
     *
     * @param string $html The raw HTML string.
     * @return string The translated HTML (or original if 'bn').
     */
    public static function translatePdfHtml(string $html): string
    {
        $targetLang = session('locale', 'bn');

        if ($targetLang === 'bn') {
            return $html;
        }

        try {
            $tr = new GoogleTranslate();
            $tr->setSource('bn'); // Original content is mostly Bengali
            $tr->setTarget($targetLang);

            // Note: Stichoza/GoogleTranslate supports translating HTML strings natively in ^5.1
            return $tr->translate($html);
        } catch (\Exception $e) {
            // Fallback to original HTML if translation fails
            \Log::error('PDF Translation Failed: ' . $e->getMessage());
            return $html;
        }
    }
}
