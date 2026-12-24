<?php
namespace AstroPHP\Internal\Generated;
final class C525 {
public static function f525($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$l5 = ($l4 + 4294967291) & 0xFFFFFFFF;
$t1 = ($l5 > 31);
if ($t1) { break 1; }
$t2 = ((1 << ($l5 & 31)) & 0xFFFFFFFF) & 2684355073;
if ($t2) { break 2; }
} while (false);
do {
do {
do {
$t3 = ($l4 + 4294967200) & 0xFFFFFFFF;
if ($t3 === 0) { break 4; } elseif ($t3 === 1) { break 3; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 3; } elseif ($t3 === 4) { break 3; } elseif ($t3 === 5) { break 3; } elseif ($t3 === 6) { break 3; } elseif ($t3 === 7) { break 3; } elseif ($t3 === 8) { break 3; } elseif ($t3 === 9) { break 3; } elseif ($t3 === 10) { break 3; } elseif ($t3 === 11) { break 1; } elseif ($t3 === 12) { break 3; } elseif ($t3 === 13) { break 3; } elseif ($t3 === 14) { break 3; } elseif ($t3 === 15) { break 3; } elseif ($t3 === 16) { break 4; } elseif ($t3 === 17) { break 3; } elseif ($t3 === 18) { break 3; } elseif ($t3 === 19) { break 3; } elseif ($t3 === 20) { break 3; } elseif ($t3 === 21) { break 3; } elseif ($t3 === 22) { break 3; } elseif ($t3 === 23) { break 3; } elseif ($t3 === 24) { break 3; } elseif ($t3 === 25) { break 3; } elseif ($t3 === 26) { break 3; } elseif ($t3 === 27) { break 4; } else { break 2; }
} while (false);
$t4 = $l1 + 542; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ord($__astroPHP_M[$t4]);
if ($t5) { break 2; }
break 3;
} while (false);
$t6 = ($l4 === 147);
if ($t6) { break 2; }
} while (false);
C523::f523($l3, $l1, $l2);
$t7 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l1 = ord($__astroPHP_M[$t7]);
$t8 = $l3 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
break 2;
} while (false);
C526::f526(($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l1 = ord($__astroPHP_M[$t9]);
$t10 = $l3 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = unpack('V', $__astroPHP_M, $t10)[1];
} while (false);
$t11 = $l0; $t12 = $l1; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
$t13 = $l0 + 4; $t14 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
