<?php


function fsdapikey_fetch_external_api_data($req) {

  $data_encryption = new FSD_Data_Encryption();
  $api_key = $data_encryption->decrypt(get_option( 'our_api_key' ));

  if(empty($api_key)){
    return new WP_Error( 'error', 'Please enter an API key in settings to use this feature', array( 'status' => 403 ) );
  }

  // You can enable this to test the API is properly stored. DO NOT leave this uncommented on production
  // $test_mode = $req["testMode"];
  // if($test_mode){
  //   $res = new WP_REST_Response("Your API key is: {$api_key}");
  //   $res->set_status(200);
  
  //   return $res;
  // }

  $url = "https://api.paystack.co/transaction/initialize";
  
    $fields = [
      'email'=> $req["email"],
      'amount'=> $req["amount"],
      'reference'=> $req["reference"],
      'callback_url'=> $req["callback_url"]
    ];
  
    $fields_string = http_build_query($fields);
  
    //open connection
    $ch = curl_init();
  
    //set the url, number of POST vars, POST data
    curl_setopt($ch,CURLOPT_URL, $url);
    curl_setopt($ch,CURLOPT_POST, true);
    curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
      "Authorization: Bearer " . $api_key,
      "Cache-Control: no-cache",
    ));
    
    //So that curl_exec returns the contents of the cURL; rather than echoing it
    curl_setopt($ch,CURLOPT_RETURNTRANSFER, true); 
    
    //execute post
  
  $response = curl_exec($ch);
  $err = curl_error($ch);
  
  curl_close($ch);
  
  if ($err) {

    return new WP_Error( 'error', 'Invalid Request', array( 'status' => 404 ) );

  } else {

    $res = new WP_REST_Response($response);
    $res->set_status(200);
  
    return $res;
  }
}

function verify_payment($reference) {
  
  $reference =  $reference["reference"];
  $data_encryption = new FSD_Data_Encryption();
  $api_key = $data_encryption->decrypt(get_option( 'our_api_key' ));

  if(empty($api_key)){
    return new WP_Error( 'error', 'Please enter an API key in settings to use this feature', array( 'status' => 403 ) );
  }

  $curl = curl_init();
  
  curl_setopt_array($curl, array(
    CURLOPT_URL => "https://api.paystack.co/transaction/verify/:".$reference,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "GET",
    CURLOPT_HTTPHEADER => array(
      "Authorization: Bearer " . $api_key,
      "Cache-Control: no-cache",
    ),
  ));
  
  $response = curl_exec($curl);
  $err = curl_error($curl);

  curl_close($curl);
  if ($err) {

    return new WP_Error( 'error', 'Your payment was not successful', array( 'status' => 404 ) );

  } else {
    create_booking($reference);
    $res = new WP_REST_Response($response);
    $res->set_status(200);
    return $res;
  }
  
}