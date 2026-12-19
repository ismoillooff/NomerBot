<?php
ob_start();
date_Default_timezone_set('Asia/Tashkent');
define("BOT_TOKEN", getenv("TELEGRAM_BOT_TOKEN") ?: "");
$adminId = getenv("TELEGRAM_ADMIN_ID") ?: "";
$user = file_get_contents("admin/user.txt");
$bot = bot('getme',['bot'])->result->username;
$soat = date('H:i');
$sana = date("d.m.Y");
$apikey = getenv("SMS_API_TOKEN") ?: "";
$smsEndpoint = getenv("SMS_ENDPOINT") ?: "";
$humoWallet = getenv("HUMO_WALLET") ?: "";

// NomerBot — Author: Hayotbek Ismoilov (@ismoillooff).

function getAdmin($chat){
$url = "https://api.telegram.org/bot".BOT_TOKEN."/getChatAdministrators?chat_id=@".$chat;
$result = file_get_contents($url);
$result = json_decode ($result);
return $result->ok;
}

function bot($method,$datas=[]){
$url = "https://api.telegram.org/bot".BOT_TOKEN."/".$method;
$ch = curl_init();
curl_setopt($ch,CURLOPT_URL,$url);
curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch,CURLOPT_POSTFIELDS,$datas);
$res = curl_exec($ch);
if(curl_error($ch)){
var_dump(curl_error($ch));
}else{
return json_decode($res);
}
}

function joinchat($id){
global $mid;
$array = array("inline_keyboard");
$kanallar=file_get_contents("admin/kanal.txt");
if($kanallar == null){
return true;
}else{
$ex = explode("\n",$kanallar);
for($i=0;$i<=count($ex) -1;$i++){
$first_line = $ex[$i];
$first_ex = explode("@",$first_line);
$url = $first_ex[1];
$ism=bot('getChat',['chat_id'=>"@".$url,])->result->title;
$ret = bot("getChatMember",[
"chat_id"=>"@$url",
"user_id"=>$id,
]);
$stat = $ret->result->status;
if((($stat=="creator" or $stat=="administrator" or $stat=="member"))){
$array['inline_keyboard']["$i"][0]['text'] = "✅ ". $ism;
$array['inline_keyboard']["$i"][0]['url'] = "https://t.me/$url";
}else{
$array['inline_keyboard']["$i"][0]['text'] = "❌ ". $ism;
$array['inline_keyboard']["$i"][0]['url'] = "https://t.me/$url";
$uns = true;
}
}
$array['inline_keyboard']["$i"][0]['text'] = "🔄 Tekshirish";
$array['inline_keyboard']["$i"][0]['callback_data'] = "check";
if($uns == true){
bot('sendMessage',[
'chat_id'=>$id,
'text'=>"<b>⚠️ Botdan to'liq foydalanish uchun quyidagi kanallarimizga obuna bo'ling!</b>",
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode($array),
]);
return false;
}else{
return true;
}}}


$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$tx = $message->text;
$cid = $message->chat->id;
$mid = $message->message_id;
$text = $message->text;
$chat_id = $message->chat->id;
$message_id = $message->message_id;
$from_id = $message->from->id;
$name = $message->from->first_name;
$last = $message->from->last_name;
$username = $message->from->username;
$bio = $message->from->about;

$contact = $message->contact;
$contact_id = $contact->user_id;
$contact_user = $contact->username;
$contact_name = $contact->first_name;
$phone = $contact->phone_number;

$data = $update->callback_query->data;
$qid = $update->callback_query->id;
$cid2 = $update->callback_query->message->chat->id;
$mid2 = $update->callback_query->message->message_id;
$callback = $update->callback_query;
$callfrid = $update->callback_query->from->id;
$callname = $update->callback_query->from->first_name;
$calluser = $update->callback_query->from->username;
$surname = $update->callback_query->from->last_name;
$about = $update->callback_query->from->about;


//baraban
	$baraban = file_get_contents("admin/btext.txt");
	$bnarx = file_get_contents("admin/bnarx.txt");
	//priz
	$b1 = file_get_contents("admin/b1.txt");
	$b2 = file_get_contents("admin/b2.txt");
	$b3 = file_get_contents("admin/b3.txt");
	$b4 = file_get_contents("admin/b4.txt");
	$b5 = file_get_contents("admin/b5.txt");
	//sandiq
	$stext = file_get_contents("admin/stext.txt");
	$sandiq1 = file_get_contents("admin/sandiq1.txt");
	$sandiq2 = file_get_contents("admin/sandiq2.txt");
	$sandiq3 = file_get_contents("admin/sandiq3.txt");
	$sandiq4 = file_get_contents("admin/sandiq4.txt");
//1chi sandiq priz
	$s11 = file_get_contents("admin/s11.txt");
	$s12 = file_get_contents("admin/s12.txt");
	$s13 = file_get_contents("admin/s13.txt");
	$s14 = file_get_contents("admin/s14.txt");
	$s15 = file_get_contents("admin/s15.txt");
	//2chi sandiq priz
	$s21 = file_get_contents("admin/s21.txt");
	$s22 = file_get_contents("admin/s22.txt");
