<?php

function payment_information($val_id){
        global $site_url, $api_url, $store_id, $store_passwd, $validation_url;
        $str=$validation_url.'?store_id='.$store_id.'&store_passwd='.$store_passwd.'&val_id='.$val_id.'&v=1&format=json';
        $post_data = array();
        $post_data['store_id'] = $store_id;
        $post_data['store_passwd'] = $store_passwd;
        $post_data['val_id'] = $val_id;
        $handle = curl_init();
        
        curl_setopt($handle, CURLOPT_URL, $str);
        curl_setopt($handle, CURLOPT_TIMEOUT, 60);
        curl_setopt($handle, CURLOPT_CONNECTTIMEOUT, 60);
        curl_setopt($handle, CURLOPT_HTTPGET, 1);
        //curl_setopt($handle, CURLOPT_POSTFIELDS, $post_data);
        curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($handle, CURLOPT_SSL_VERIFYPEER, FALSE); # KEEP IT FALSE IF YOU RUN FROM LOCAL PC
        $content = curl_exec($handle);
        # PARSE THE JSON RESPONSE
        $sslcz = json_decode($content, true);
        return $sslcz;
    }
    
    function isValid($response){
        global $site_url, $api_url, $store_id, $store_passwd, $validation_url;
        
        if(  !empty($response)  ){
            
            if(  isset($response['status'])  &&  $response['status']=='VALID'  ){
                
                $pay_info = payment_information( $response['val_id'] );
                
                if(  isset($pay_info['status'])   &&   $pay_info['status']=='VALID'  ){
                        /*
                        The following Info are important
                        1. Pay Info => json_encode($pay_info)
                        2. Pay Amount => $pay_info['store_amount']
                        3. pay_trnx => $pay_info['val_id']
                        */
                        return $pay_info;
                }
                else{
                    ///Particular payment Info not found;
                    return 0;
                }
            }
            else{
                ///POST array ['status'] not set;
                return 0;
            }
        }
        else{
            ///Empty Response;
            return 0;
        }
    }
?>