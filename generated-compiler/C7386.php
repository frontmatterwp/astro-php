<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7386 {
public static function f7386($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
$l1 = 1;
do {
$t0 = ((($l0 + 4294967231) & 0xFFFFFFFF) < 26);
if ($t0) { break 1; }
$l1 = (($l0 > 96)) ? ((int)(((($l0 + 4294967168) & 0xFFFFFFFF) < 4294967291))) : ((int)(($l0 === 95)));
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
