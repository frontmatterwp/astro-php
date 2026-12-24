<?php
namespace AstroPHP\Internal\Generated;
final class C1929 {
public static function f1929($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$l0 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t1 = ((($l3 & 15) + 1155624) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = (((((($l2 + 14) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF); $t3 = ord($__astroPHP_M[$t1]); if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 >> (4 & 31)) & 15;
$t4 = $l3;
if ($t4) { continue 1; }
break;
}
$t5 = C1887::f1887($l1, 1, 1172976, 2, ((((($l2 + 14) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF, (0 - $l0) & 0xFFFFFFFF);
$l0 = $t5;
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
