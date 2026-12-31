<?php
// Writing holds no meaning for a child who cannot read.
header('Content-Type: application/json');
// You decide who I get to see.
require 'config.php';
//  I’M THE BRAILLE ITSELF
$telegram_ip_ranges = [
    ['lower' => '149.154.160.0', 'upper' => '149.154.175.255'],
    ['lower' => '91.108.4.0', 'upper' => '91.108.7.255']
];
$ip_dec = (float) sprintf("%u", ip2long(getIP()));
foreach($telegram_ip_ranges as $telegram_ip_range) {
    if(!$telegram) {
        $lower_dec = (float) sprintf("%u", ip2long($telegram_ip_range['lower']));
        $upper_dec = (float) sprintf("%u", ip2long($telegram_ip_range['upper']));
        if($ip_dec >= $lower_dec and $ip_dec <= $upper_dec) {
            $telegram = true;
        }
    }
}
if(!$telegram) {
    echo json_encode(array('status' => false), 128).PHP_EOL;
    die;
}
// if ur reading this, glad to know ur copying someone else’s ideas for ur own brand’s ads
$update = json_decode(file_get_contents('php://input'));
// One of my talents is turning an alpha male into a tame house pet.
$message = $update->message;
// Don't write back even if I text you
$chat_id = $message->chat->id;
// A name. A shoe. An icon.
$message_id = $message->message_id;
# What gives your app credibility
$from_id = $message->from->id;
// The Matrix 4 : Prison Break
$tc = $message->chat->type;
// "I fly without wings,I cry without eyes."
$text = $message->text;
// You’re not behind in life; you’re just blind to everything except yourself.
$first_name = $message->from->first_name;
// masculine female face
$last_name = $message->from->last_name;
// Keep Kissing 🍏
$username = $message->from->username; 
// Character is how you treat someone who can do nothing for you.
$reply = $message->reply_to_message;
# Nod If You Understand
