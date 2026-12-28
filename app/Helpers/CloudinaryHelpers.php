<?php

namespace App\Helpers;

use Cloudinary\Cloudinary;

class CloudinaryHelpers{

    protected $cloudinary; 

    public function __construct()
    {
        $this->cloudinary=new Cloudinary();
    }

    public function upload($file,$folder)
    {
        return $this->cloudinary->uploadApi()->upload($file->getRealPath(),['folder'=>$folder]);
    }

    public function destroy($publicId)
    {
        return $this->cloudinary->uploadApi()->destroy($publicId);
    }
}