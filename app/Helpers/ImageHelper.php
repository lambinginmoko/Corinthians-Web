<?php

namespace App\Helpers;

class ImageHelper
{
    /**
     * Get the proper URL for a stored image
     * This handles both symbolic link and direct file access
     */
    public static function getImageUrl($path)
    {
        if (empty($path)) {
            return asset('images/no-image.png'); // fallback image
        }

        // Check if the symbolic link exists and works
        $publicPath = public_path('storage/' . $path);
        if (file_exists($publicPath)) {
            return asset('storage/' . $path);
        }

        // Fallback: try direct storage path
        $storagePath = storage_path('app/public/' . $path);
        if (file_exists($storagePath)) {
            // Copy to public directory if needed
            $publicDir = public_path('images/storage/');
            if (!is_dir($publicDir)) {
                mkdir($publicDir, 0755, true);
            }
            
            $filename = basename($path);
            $publicFile = $publicDir . $filename;
            
            if (!file_exists($publicFile)) {
                copy($storagePath, $publicFile);
            }
            
            return asset('images/storage/' . $filename);
        }

        // Final fallback
        return asset('images/no-image.png');
    }

    /**
     * Get event image URL with fallback
     */
    public static function getEventImageUrl($event)
    {
        if (empty($event->image_url)) {
            return asset('images/no-event.png');
        }

        // If it's already a full URL, return as is
        if (filter_var($event->image_url, FILTER_VALIDATE_URL)) {
            return $event->image_url;
        }

        // If it's a storage path, use the helper
        if (str_starts_with($event->image_url, 'storage/')) {
            return self::getImageUrl(str_replace('storage/', '', $event->image_url));
        }

        return $event->image_url;
    }
}
