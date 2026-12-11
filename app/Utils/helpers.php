<?php

if (! function_exists('setting')) {

    function setting($key, $default = null)
    {
        if (is_null($key)) {
            return new App\Setting();
        }

        if (is_array($key)) {
            return App\Setting::set($key[0], $key[1]);
        }

        $value = App\Setting::get($key);

        return is_null($value) ? value($default) : $value;
    }
}

function send_notification_FCM($notification_id, $title, $message, $id,$type) {
 
    $accesstoken = 'AAAAhhGWwVw:APA91bE_sLXfZwq9Zs5SOoWyMyudtoiCMoZ3M7ytt2CQbVPvtweOuyq2dECFjXuXglRneGWdF0lwkBDdk80mZWMC0w8LaGmlvpiTnQgICoOwJdNeDD__1bXEGS8W2vAeNl-trbaOjBr7';
 
    $URL = 'https://fcm.googleapis.com/fcm/send';
 
 
        $post_data = '{
            "to" : "fDj8iG5ajZI:APA91bHfs_AjdxOc5Qn-1Plr_OfitrdCTchb4syhPGC0DhPMGiWggJ9mQ5W00ombqowlUSCUOfH_0N3KA-KF0VjQvj5mcMNUMUBgTblpsNzra60kwrbtH2ikfdBa8lenh__olBpGZD4O",
            "data" : {
              "body" : "",
              "title" : "' . $title . '",
              "type" : "' . $type . '",
              "id" : "' . $id . '",
              "message" : "' . $message . '",
            },
            "notification" : {
                 "body" : "' . $message . '",
                 "title" : "' . $title . '",
                  "type" : "' . $type . '",
                 "id" : "' . $id . '",
                 "message" : "' . $message . '",
                "icon" : "new",
                "sound" : "default"
                },
 
          }';
        // print_r($post_data);die;
 
    $crl = curl_init();
 
    $header = array();
    $header[] = 'Content-type: application/json';
    $header[] = 'authorization: key='. $accesstoken;
    curl_setopt($crl, CURLOPT_SSL_VERIFYPEER, false);
 
    curl_setopt($crl, CURLOPT_URL, $URL);
    curl_setopt($crl, CURLOPT_HTTPHEADER, $header);
 
    curl_setopt($crl, CURLOPT_POST, true);
    curl_setopt($crl, CURLOPT_POSTFIELDS, $post_data);
    curl_setopt($crl, CURLOPT_RETURNTRANSFER, true);
 
    $rest = curl_exec($crl);
 
    if ($rest === false) {
        // throw new Exception('Curl error: ' . curl_error($crl));
        //print_r('Curl error: ' . curl_error($crl));
        $result_noti = 0;
    } else {
 
        $result_noti = 1;
    }
 
    //curl_close($crl);
    //print_r($result_noti);die;
    return $rest;
}