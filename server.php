<?php
session_start();

$baseURL = "https://your-site.com/";
$headers = array(
    'Origin: https://source-domain.com',
    'Referer: https://source-domain.com/',
    'User-Agent: Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
);

if(!isset($_REQUEST["m3u8"]) && !isset($_REQUEST["ts"])){
    http_response_code(403);
    die("Unauthorized Access!");
}

function removeFilename($url){
    $file_info = pathinfo($url);
    return isset($file_info['extension']) ? str_replace($file_info['filename'].".".$file_info['extension'], "", $url) : $url;
}

function encodeStreamURL($url){
    return strrev(base64_encode(strrev(trim($url))));
}

function decodeStreamURL($url){
    return strrev(base64_decode(strrev(trim($url))));
}

if(isset($_REQUEST["ts"])){
    $url = decodeStreamURL($_REQUEST["ts"]);
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_VERBOSE, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 222222);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt( $ch, CURLOPT_AUTOREFERER, true );
    curl_setopt($ch, CURLOPT_NOBODY, false);
    curl_setopt($ch, CURLOPT_FRESH_CONNECT, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HEADERFUNCTION, function($curl, $header){
        header($header);
        return strlen($header);
    });
    curl_setopt($ch, CURLOPT_WRITEFUNCTION, function($curl, $body){
        echo $body;
        return strlen($body);
    });
}else{
    $m3u8 = decodeStreamURL($_REQUEST["m3u8"]);
    $domain = removeFilename($m3u8);
    $ch = curl_init($m3u8);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_VERBOSE, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 222222);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_NOBODY, false);
    curl_setopt($ch, CURLOPT_FRESH_CONNECT, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HEADERFUNCTION, function($curl, $header){
        header($header);
        return strlen($header);
    });
    curl_setopt($ch, CURLOPT_WRITEFUNCTION, function($curl, $body){
        global $m3u8, $baseURL, $domain;
        $n = explode("\n", $body);
        foreach($n as $line){
            if(strpos($line, ".ts") !== false && strpos($line, "http") !== false){
                    $body = str_replace($line, $baseURL.$_REQUEST["m3u8"].'/'.encodeStreamURL($line).'.ts', $body);
                }elseif(strpos($line, ".ts") !== false){
                    $body = str_replace($line, $baseURL.encodeStreamURL($domain.$line).'.ts', $body);
                }
        }
        echo $body;
        return strlen($body);
    });
}
$response = curl_exec($ch);
curl_close($ch);
exit;
?>