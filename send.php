<?php

use Infobip\Configuration;
use Infobip\Api\SmsApi;
use Infobip\Model\SmsDestination;
use Infobip\Model\SmsTextualMessage;
use Infobip\Model\SmsAdvancedTextualRequest;

require __DIR__ . "/vendor/autoload.php";

$number = $_POST["number"];
$message = $_POST["message"];

if ($_POST["provider"] === "infobip") {

$base_url = "1gkem9.api.infobip.com";
$api_key = "d1484fb3f12718d6ad291edb4d848907-e40bb9a2-224f-40b4-937f-27c639ecad46";


$configuration = new Configuration(host: $base_url, apiKey: $api_key);

$api = new SmsApi(config: $configuration);

$destination = new  SmsDestination(to: $number);

$message = new SmsTextualMessage(
     destinations: [$destination],
      text: $message
    );

$request = new SmsAdvancedTextualRequest(messages: [$message]);

$response = $api ->sendSmsMessage($request);


}

echo "Message sent. ";
