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
	$s23 = file_get_contents("admin/s23.txt");
	$s24 = file_get_contents("admin/s24.txt");
	$s25 = file_get_contents("admin/s25.txt");
	//3chi sandiq priz
	$s31 = file_get_contents("admin/s31.txt");
	$s32 = file_get_contents("admin/s32.txt");
	$s33 = file_get_contents("admin/s33.txt");
	$s34 = file_get_contents("admin/s34.txt");
	$s35 = file_get_contents("admin/s35.txt");
	//4chi sandiq priz
	$s41 = file_get_contents("admin/s41.txt");
	$s42 = file_get_contents("admin/s42.txt");
	$s43 = file_get_contents("admin/s43.txt");
	$s44 = file_get_contents("admin/s44.txt");
	$s45 = file_get_contents("admin/s45.txt");
	//
//




$kam = file_get_contents("raqam/$cid.txt");
$step = file_get_contents("step/$cid.step");
$pul = file_get_contents("pul/$cid.txt");
$solv = file_get_contents("pul/$cid.dat");
$odam = file_get_contents("odam/$cid.txt");
$ban = file_get_contents("ban/$cid.txt");
$baza = file_get_contents("azo.dat");
$saved = file_get_contents("step/pulbot.txt");
$tugma = file_get_contents("step/tugma.txt");
$matn = file_get_contents("step/matn.txt");

$turi = file_get_contents("number/turi.txt");
$raqam = file_get_contents("number/$cid.txt");

$valyuta = file_get_contents("admin/valyuta.txt");
$taklif = file_get_contents("admin/taklif.txt");
$narx = file_get_contents("admin/narx.txt");
$kanal = file_get_contents("admin/kanal.txt");
$vazifa = file_get_contents("admin/vazifa.txt");

//tugma
$earn = str_replace("earn","💵 Pul ishlash",file_get_contents("tugma/earn.txt"));
$solve = str_replace("solve","🏦 Pulni yechish",file_get_contents("tugma/solve.txt"));
$cabinet = str_replace("cabinet","💰 Hisobim",file_get_contents("tugma/cabinet.txt"));
$tolov = str_replace("tolov","📢 To'lovlar kanali",file_get_contents("tugma/tolov.txt"));
$support = str_replace("support","📨 Murojaat",file_get_contents("tugma/support.txt"));
$manual = str_replace("manual","📚 Qo'llanma",file_get_contents("tugma/manual.txt"));
$orqa = str_replace("back","◀️ Orqaga",file_get_contents("tugma/back.txt"));
$getPhone = str_replace("getPhone","📱 Telefon raqamni yuborish",file_get_contents("tugma/getPhone.txt"));
$check = str_replace("check","🔄 Tekshirish",file_get_contents("tugma/check.txt"));
$contiune = str_replace("contiune","✅ Davom etish",file_get_contents("tugma/contiune.txt"));
$share = str_replace("share","↗️ Ulashish",file_get_contents("tugma/share.txt"));
$cancellation = str_replace("cancellation","🚫 Bekor qilish",file_get_contents("tugma/cancellation.txt"));
$confirm = str_replace("confirm","✅ Tasdiqlash",file_get_contents("tugma/confirm.txt"));
$transition = str_replace("transition","🤖 Botga o'tish",file_get_contents("tugma/transition.txt"));

