<?php
namespace AstroPHP\Internal\Generated;
final class C870 {
public static function f870($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l1 = 255;
do {
$l0 = ($l0 + 4294967286) & 0xFFFFFFFF;
$t0 = (($l0 & 255) > 77);
if ($t0) { break 1; }
$t1 = ($l0 & 255) + 1104548; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l1 = ord($__astroPHP_M[$t1]);
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
