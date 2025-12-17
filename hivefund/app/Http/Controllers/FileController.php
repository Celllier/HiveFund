<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Account;
use App\Models\Photo;


class FileController extends Controller
{
    static $diskName = 'FileStorage';

    static $defaults = [
        'profile'         => 'images/avatar-defaults/avatar.jpg',
        'campaign' => [
            'images/campaign-defaults/campaign1.jpeg',
            'images/campaign-defaults/campaign2.jpeg',
            'images/campaign-defaults/campaign3.jpeg',
            'images/campaign-defaults/campaign4.jpeg',
            'images/campaign-defaults/campaign5.jpeg',
            'images/campaign-defaults/campaign6.jpeg',
            'images/campaign-defaults/campaign7.jpeg',
            'images/campaign-defaults/campaign8.jpeg',
            'images/campaign-defaults/campaign9.jpeg',
            'images/campaign-defaults/campaign10.jpeg',
            'images/campaign-defaults/campaign11.jpeg',
            'images/campaign-defaults/campaign12.jpeg',
            'images/campaign-defaults/campaign13.jpeg',
            'images/campaign-defaults/campaign14.jpeg',
            'images/campaign-defaults/campaign15.jpeg',
        ],
        'campaign_update' => 'images/campaign-defaults/campaign1.jpeg',
    ];

    static $systemTypes = [
        'profile'         => ['png', 'jpg', 'jpeg', 'gif'],
        'campaign'        => ['png', 'jpg', 'jpeg', 'gif'],
        'campaign_update' => ['png', 'jpg', 'jpeg', 'gif'],
    ];

    private static function getDefaultExtension(String $type) {
        return reset(self::$systemTypes[$type]);
    }

    private static function isValidExtension (String $type, String $extension) {
        $allowedExtensions = self::$systemTypes[$type];

        return in_array(strtolower($extension), $allowedExtensions);
    }

    private static function isValidType(String $type) {
        return array_key_exists($type, self::$systemTypes);
    }

    private static function getFileNames(String $type, int $id) {
        $fileNames = [];

        switch($type) {
            case 'profile':
                $path = Account::find($id)?->profile_picture_path;
                $fileNames = $path ? [$path] : [];
                break;
            case 'campaign':
                $fileNames = Photo::where('id_campaign', $id)->pluck('path')->toArray();
                break;
            case 'campaign_update':
                $fileNames = Photo::where('id_campaign_update', $id)->pluck('path')->toArray();
                break;
            default:
                return [];
        }

        return $fileNames;
    }

    public static function delete(String $type, int $id) {
        $existingFileNames = self::getFileNames($type, $id);

        if (empty($existingFileNames)) return;

        foreach($existingFileNames as $existingFileName) {
            if($existingFileName) {
                Storage::disk(self::$diskName)->delete("$type/$existingFileName");
            }
        }

        switch ($type) {
            case 'profile':
                $account = Account::find($id);
                if ($account) {
                    $account->profile_picture_path = null;
                    $account->save();
                }
                break;
            case 'campaign':
                Photo::where('id_campaign', $id)->delete();
                break;
            case 'campaign_update':
                Photo::where('id_campaign_update', $id)->delete();
                break;
        }
    }

    public function uploadFile(string $type, int $id, $file) {

        if(!self::isValidType($type)) {
            return back()->with('error', "Error: Unsupported upload type");
        }

        if($type == 'profile') {

            if(!$file) {
                return back()->with('error', "Error: No file uploaded");
            }

            if(!self::isValidExtension($type, $file->getClientOriginalExtension())) {
                return back()->with('error', "Error: Invalid file type");
            }

            self::delete($type, $id);

            $fileName = $file->hashName();

            $account = Account::findOrFail($id);
            if($account) {
                $account->profile_picture_path = $fileName;
                $account->save();
            }
            else {
                return back()->with('error', "Error: Unknown account");
            }

            $file->storeAs($type, $fileName, self::$diskName);
        }
        else {
            redirect()->back()->with('error', 'Error: Unsupported upload object');
        }

        return back()->with('success', 'Success: upload completed!');
    }

    public function uploadFiles(string $type, int $id, array $files) {

        if(!self::isValidType($type)) {
            return back()->with('error', "Error: Unsupported upload type");
        }

        foreach ($files as $file) {
            if (!self::isValidExtension($type, $file->getClientOriginalExtension())) {
                return back()->with('error', "Error: Invalid file type ({$file->getClientOriginalName()})");
            }

            $fileName = $file->hashName();
            $file->storeAs($type, $fileName, self::$diskName);

            switch ($type) {
                case 'campaign':
                    Photo::create(['id_campaign' => $id, 'path' => $fileName]);
                    break;
                case 'campaign_update':
                    Photo::create(['id_campaign_update' => $id, 'path' => $fileName]);
                    break;
                default:
                    redirect()->back()->with('error', 'Error: Unsupported upload object');
            }
        }
        return back()->with('success', 'Success: upload completed!');
    }

    public static function get(String $type, int $id) {

        if (!self::isValidType($type)) {
            return [asset(self::$defaults[$type] ?? self::$defaults['profile'])];
        }

        $fileNames = self::getFileNames($type, $id);

        if (empty($fileNames)) {
            $defaultFiles = self::$defaults[$type] ?? [self::$defaults['profile']];
            
            // If it's an array (multiple defaults), pick a random one
            if (is_array($defaultFiles)) {
                $defaultFile = $defaultFiles[array_rand($defaultFiles)];
            } else {
                $defaultFile = $defaultFiles;
            }
            
            return [asset($defaultFile)];
        }

        return array_map(fn($file) => asset("$type/$file"), $fileNames);
    }


    public function uploadGoogleAvatar($avatar) {
        $avatarContents = file_get_contents($avatar);
        $fileName = uniqid().'_google.jpeg';

        Storage::disk(FileController::$diskName)
            ->put('profile/'.$fileName, $avatarContents);
        return $fileName;
    }

}

