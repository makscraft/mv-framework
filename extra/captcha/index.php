<?php
require_once '../../config/autoload.php';

$image = imagecreatetruecolor(120, 27);
imagesavealpha($image, true);
$transparent = imagecolorallocatealpha($image, 0, 0, 0, 127);
imagefill($image, 0, 0, $transparent);

$string = '';

$chars = [
	'a','b','c','d','e','f','g','h','i','j','k','m','n','p','q','r',
	's','t','u','v','w','x','y','z','2','3','4','5','6','7','8','9'
];

$number = count($chars) - 1;

for($i = 0; $i < random_int(3, 5); $i ++)
	$string .= $chars[random_int(0, $number)];
		
$number = strlen($string);

for($i = 0; $i < $number; $i ++)
{
	$color = imagecolorallocate($image, random_int(100, 200), random_int(100, 200), random_int(100, 200));
	$x = random_int(2, 12) + $i * 20;
	$y = random_int(1, 10);
	imagechar($image, 5, $x, $y, $string[$i], $color);
}

if(Security::checkHashValues(Form::generateCaptchaToken(), Http::fromGet('h')))
{
	Session::start();
	Session::set('form_captcha', $string);
}

header('Expires: Wed, 1 Jan 1997 00:00:00 GMT');
header('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Content-type: image/png');

imagepng($image);