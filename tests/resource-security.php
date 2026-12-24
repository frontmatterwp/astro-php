<?php
declare(strict_types=1);
require __DIR__.'/../src/Parser.php';
$parser=new AstroPHP\Parser();
$marker=sys_get_temp_dir().'/astrophp-marker-'.bin2hex(random_bytes(8));
$quoted=json_encode($marker);
$source="---\nconst marker = $quoted;\nconst result = await fetch('http://127.0.0.1:9/never');\n---\n{file_put_contents(marker, 'should not execute')}\n<script>fetch('http://127.0.0.1:9/never')</script>";
$json=$parser->parse($source);
if(file_exists($marker))throw new RuntimeException('Unexpected file side effect');
if(!str_contains($json,'file_put_contents'))throw new RuntimeException('Input not parsed as data');
echo "Untrusted source preserved as syntax; sentinel not created.\n";
