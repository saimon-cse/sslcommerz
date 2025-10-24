<?php

    $api_url="https://securepay.sslcommerz.com/gwprocess/v4/api.php";
    $store_id="XXXXXXXXXXXXX";
    $store_passwd="XXXXXXXXXXXXXXX";
    $validation_url="https://securepay.sslcommerz.com/validator/api/validationserverAPI.php";
    
    $site_url = 'https://test.site.bd/';
    
    function init_pay($std_id, $std_name, $std_phone, $pay_id, $pay_amt){
        global $site_url, $api_url, $store_id, $store_passwd;
        if(!empty($std_id)){
            $success_url = $site_url . 'success-url.php?std='.$std_id;
            $fail_url = $site_url . 'fail-url.php?std='.$std_id;
            $ipn_url = $site_url . 'ipn-url.php?std='.$std_id;
            $cancel_url = $site_url . 'cancel-url.php?std='.$std_id;
            
            $post_data = array();
            
            $post_data['success_url'] = $success_url;
            $post_data['fail_url'] = $fail_url;
            $post_data['cancel_url'] = $cancel_url;
            $post_data['ipn_url']= $ipn_url;
            
            $post_data['store_id'] = $store_id;
            $post_data['store_passwd'] = $store_passwd;
            $post_data['total_amount'] = $pay_amt;
            $post_data['currency'] = "BDT";
            $post_data['tran_id'] = $pay_id;
            ///$post_data['success_url'] = $site_url . 'payments/success_url/'.$std_id.'/'.$pay_id.'/'.'12345678';
            ///$post_data['fail_url'] = $site_url. 'payments/fail_url/'.$std_id.'/'.'12345678';
            ///$post_data['cancel_url'] =$site_url. 'payments/cancel_url/'.$std_id.'/'.'12345678';
            ///$post_data['ipn_url']=$site_url. 'payments/ipn_url/'.$std_id.'/'.$pay_id.'/'.'12345678';
            # CUSTOMER INFORMATION
            $post_data['cus_name'] = $std_name;
            $post_data['cus_email'] = $std_id.'@bsmru.ac.bd';
            ///$post_data['cus_add1'] = $this->input->ip_address();
            $post_data['cus_add1'] = 'Test Kishoreganj';
            $post_data['cus_city'] = 'Kishoreganj';
            $post_data['cus_postcode'] =2350;
            $post_data['cus_country'] = "Bangladesh";
            $post_data['cus_phone'] = $std_phone;
    
            # SHIPMENT INFORMATION
            $post_data['shipping_method'] = "NO";
    
            #PRODUCT INFORMATION
            $post_data['product_name'] = 'BSMRU-Fee';
            $post_data['product_category'] = 'BSMRU-Fee';
            $post_data['product_profile'] = 'general';
    
        
            $handle = curl_init();
            curl_setopt($handle, CURLOPT_URL, $api_url);
            curl_setopt($handle, CURLOPT_TIMEOUT, 30);
            curl_setopt($handle, CURLOPT_CONNECTTIMEOUT, 30);
            curl_setopt($handle, CURLOPT_POST, 1);
            curl_setopt($handle, CURLOPT_POSTFIELDS, $post_data);
            curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($handle, CURLOPT_SSL_VERIFYPEER, FALSE); # KEEP IT FALSE IF YOU RUN FROM LOCAL PC
    
    
            $content = curl_exec($handle);
    
            $code = curl_getinfo($handle, CURLINFO_HTTP_CODE);
    
        //echo "<pre>";
        //    print_r(json_decode($content,TRUE));
          //  exit(0);
    
            if ($code == 200 && !(curl_errno($handle))) {
                curl_close($handle);
                $sslcommerzResponse = $content;
            } else {
                curl_close($handle);
                echo "FAILED TO CONNECT WITH SSLCOMMERZ API";
                exit;
            }
    
            # PARSE THE JSON RESPONSE
            $sslcz = json_decode($sslcommerzResponse, true);
             //   print_r($sslcz);
            //exit(0);
            if (isset($sslcz['GatewayPageURL']) && $sslcz['GatewayPageURL'] != "") {
                echo "<meta http-equiv='refresh' content='0;url=" . $sslcz['GatewayPageURL'] . "'>";
                # header("Location: ". $sslcz['GatewayPageURL']);
                exit;
            } else {
                echo "JSON Data parsing error!";
            }
        }
    }
    
    
    
?>