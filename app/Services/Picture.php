<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class Picture
{
    public function getPicture($id)
    {
        $sql = "SELECT * FROM camera_picture WHERE id=$id";
        $result = DB::select($sql);
        if ($result) {
            $dir = config('gcs.ftp_root');
            $result['filename'] = $dir .'/'. $result['filename'];
        }
        return $result;
    }

    public function getFirstGMPicture()
    {
        $sql = "SELECT * FROM gm_camera_picture WHERE seq>0";
        $result = DB::select($sql);
        return $result;
    }

    public function getGMPicture($seq)
    {
        $sql = "SELECT * FROM gm_camera_picture WHERE seq=$seq";
        $result = DB::select($sql);
        if (!$result) {
            $result = $this->getFirstGMPicture();
        }
        return $result;
    }

    public function drawPlaceholder($w = 1280, $h = 720)
    {
        $im = imagecreatetruecolor($w, $h);

        $textcolor = imagecolorallocate($im, 233, 14, 91);

        $text = 'Camera Not Available';
        $font = 'c:/xampp/php/extras/fonts/ttf/Vera.ttf';

        imagettftext($im, 20, 0, $w/3, $h/2, $textcolor, $font, $text);

        // Set the content type header - in this case image/jpeg
        header('Content-Type: image/jpeg');

        // Output the image
        imagejpeg($im);

        // Free up memory
        imagedestroy($im);
    }

    public function getAllCameras()
    {
        $sql = "SELECT * FROM project_camera";
        return DB::select($sql);
    }

    public function getCameras($prj)
    {
        $sql = "SELECT * FROM project_camera WHERE project_id=$prj";
        return DB::select($sql);
    }

    public function getLatestPictures($prj)
    {
        $pictures = [];

        $cameras = $this->getCameras($prj);

        if ($cameras) {
            foreach ($cameras as $camera) {
                $camid = $camera['id'];
                $sql = "SELECT * FROM camera_picture WHERE project_id=$prj AND camera_id=$camid ORDER BY id DESC";
                $picture = DB::select($sql);
                $picture['camera'] = $camera['camera_name'];
                $pictures[] = $picture;
            }
        }

        return $pictures;
    }

    public function getNextPicture($id)
    {
        $sql = "SELECT * FROM camera_picture WHERE id=$id";
        $curpic = DB::select($sql);
        if (!$curpic) {
            return false;
        }

        $prj = $curpic['project_id'];
        $cam = $curpic['camera_id'];

        $sql = "SELECT *
                  FROM camera_picture
                 WHERE project_id=$prj AND camera_id=$cam AND id>$id
              ORDER BY id LIMIT 1";
        $picture = DB::select($sql);
        return $picture;
    }

    public function getPrevPicture($id)
    {
        $sql = "SELECT * FROM camera_picture WHERE id=$id";
        $curpic = DB::select($sql);
        if (!$curpic) {
            return false;
        }

        $prj = $curpic['project_id'];
        $cam = $curpic['camera_id'];

        $sql = "SELECT *
                  FROM camera_picture
                 WHERE project_id=$prj AND camera_id=$cam AND id<$id
              ORDER BY id DESC LIMIT 1";
        $picture = DB::select($sql);
        return $picture;
    }

    public function getPicturesByDate($prj, $date)
    {
        $pictures = [];

        $cameras = $this->getCameras($prj);

        if ($cameras) {
            foreach ($cameras as $camera) {
                $camid = $camera['id'];
                $sql = "SELECT * FROM camera_picture WHERE project_id=$prj AND camera_id=$camid AND DATE(createdon)='$date' ORDER BY id";
                $picture = DB::select($sql);
                $picture['camera'] = $camera['camera_name'];
                $pictures[] = $picture;
            }
        }

        return $pictures;
    }
}
