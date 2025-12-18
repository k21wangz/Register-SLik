<?php
$img = imagecreate(100, 100); 
imagecolorallocate($img, 255, 0, 0); 
imagepng($img, 'public/test_files/dummy.png');
