<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Exception;

class StorageLinkController extends Controller
{
    public function link()
    {
        try {
            // First try basic artisan command
            Artisan::call('storage:link');
            return "Storage link created successfully using Artisan.";
        } catch (Exception $e) {
            try {
                // Manual fallback if symlink() is partially blocked but link() works
                if (!File::exists(public_path('storage'))) {
                    app('files')->link(storage_path('app/public'), public_path('storage'));
                }
                return "Storage link created manually.";
            } catch (Exception $e2) {
                return "Could not create storage link. Please contact your hosting provider. Error: " . $e2->getMessage();
            }
        }
    }
}
