<?php
namespace AstroPHP\Internal\Generated;
final class C966 {
public static function f966($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
$t0 = $l1;
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l2 = $l1 & 3;
do {
do {
do {
$t1 = ($l1 >= 4);
if ($t1) { break 1; }
$l5 = 0;
$l3 = $l0;
break 2;
} while (false);
$l3 = $l1 & 2147483644;
$l5 = 0;
$l1 = $l0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l0 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l3 = $l0;
$l1 = $l1;
$t2 = (($l1 + 3) & 0xFFFFFFFF); if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = (($l1 + 2) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (($l1 + 1) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = $l1; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l6 = (1 << ((ord($__astroPHP_M[$t2])) & 63)) | ((1 << ((ord($__astroPHP_M[$t3])) & 63)) | ((1 << ((ord($__astroPHP_M[$t4])) & 63)) | ((1 << ((ord($__astroPHP_M[$t5])) & 63)) | $l5)));
$l5 = $l6;
$l4 = ($l1 + 4) & 0xFFFFFFFF;
$l1 = $l4;
$t6 = $l0;
if ($t6) { continue 1; }
break;
}
$l5 = $l6;
$l3 = $l4;
$l6 = $l6;
$t7 = ($l2 === 0);
if ($t7) { break 2; }
} while (false);
$l1 = $l2;
$l5 = $l5;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l0 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l1 = $l0;
$l3 = $l3;
$t8 = $l3; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l6 = (1 << ((ord($__astroPHP_M[$t8])) & 63)) | $l5;
$l5 = $l6;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l6 = $l6;
$t9 = $l0;
if ($t9) { continue 1; }
break;
}
} while (false);
return $l6;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
