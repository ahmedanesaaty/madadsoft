<?php

namespace App\Traits;
trait ImageTrait{


    public function removeImage($path){
        if($path!=''){
                $path='/storage/'.$path;
            //if(file_exists(base_path().$path)){

            if(file_exists(public_path().$path) and $path!=null){

                unlink(public_path().$path);
            // unlink(base_path().$path);
            }

       }


     }


}
