<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

if (!function_exists('store_user_photo')) {
    /**
     * Store an uploaded user photo on the "public" disk (inside "user_photos").
     *
     * @param bool $asPublicPath false => "user_photos/abc.jpg" (path relative to the public disk),
     *                           true  => "storage/user_photos/abc.jpg" (path relative to the web root,
     *                           the format that the register endpoint has always saved).
     * @return string the value to save in users.photo
     */
    function store_user_photo(UploadedFile $photo, bool $asPublicPath = false): string
    {
        $path = $photo->store('user_photos', 'public');

        return $asPublicPath ? 'storage/' . $path : $path;
    }
}

if (!function_exists('delete_user_photo')) {
    /**
     * Delete a user photo from the "public" disk.
     *
     * Accepts both formats that exist in users.photo ("user_photos/abc.jpg" and
     * "storage/user_photos/abc.jpg"), and does nothing for an empty value.
     *
     * @return bool true when a file was deleted
     */
    function delete_user_photo(?string $path): bool
    {
        if (!$path)
            return false;

        return Storage::disk('public')->delete(preg_replace('#^storage/#', '', $path));
    }
}
