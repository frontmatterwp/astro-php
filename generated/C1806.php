<?php
namespace AstroPHP\Internal\Generated;
final class C1806 {
public static function f1806($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = $l0;
$l3 = 10;
do {
$t0 = ($l0 < 1000);
if ($t0) { break 1; }
$l4 = 10;
$l5 = $l0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$l2 = ($l1 + $l4) & 0xFFFFFFFF;
$l6 = $l5;
$l5 = __divu($l6, 10000);
$l3 = ($l6 - (__mul32($l5, 10000))) & 0xFFFFFFFF;
$l7 = (__mul32($l3, 5243)) >> (19 & 31);
$t1 = (($l7 << (1 & 31)) & 0xFFFFFFFF) + 1150816; if ($t1 < 0 || $t1 + 2 > $__astroPHP_N) __oob($t1);
$t2 = (($l2 + 4294967292) & 0xFFFFFFFF); $t3 = (ord($__astroPHP_M[$t1]) | (ord($__astroPHP_M[$t1 + 1]) << 8)); if ($t2 < 0 || $t2 + 2 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255);
$t4 = (((((__mul32($l7, 2147483548)) + $l3) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) + 1150816; if ($t4 < 0 || $t4 + 2 > $__astroPHP_N) __oob($t4);
$t5 = (($l2 + 4294967294) & 0xFFFFFFFF); $t6 = (ord($__astroPHP_M[$t4]) | (ord($__astroPHP_M[$t4 + 1]) << 8)); if ($t5 < 0 || $t5 + 2 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255);
$l2 = $l5;
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l3 = $l4;
$l4 = $l4;
$l5 = $l5;
$t7 = ($l6 > 9999999);
if ($t7) { continue 1; }
break;
}
} while (false);
$l5 = $l3;
do {
do {
$l6 = $l2;
$t8 = ($l6 > 9);
if ($t8) { break 1; }
$l6 = $l6;
$l5 = $l5;
break 2;
} while (false);
$l5 = ($l5 + 4294967294) & 0xFFFFFFFF;
$l4 = (__mul32($l6, 5243)) >> (19 & 31);
$t9 = (((((__mul32($l4, 2147483548)) + $l6) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) + 1150816; if ($t9 < 0 || $t9 + 2 > $__astroPHP_N) __oob($t9);
$t10 = (($l1 + $l5) & 0xFFFFFFFF); $t11 = (ord($__astroPHP_M[$t9]) | (ord($__astroPHP_M[$t9 + 1]) << 8)); if ($t10 < 0 || $t10 + 2 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255);
$l6 = $l4;
$l5 = $l5;
} while (false);
$l5 = $l5;
$l6 = $l6;
do {
$t12 = ($l0 === 0);
if ($t12) { break 1; }
$t13 = $l6;
if ($t13) { break 1; }
$s0 = $l5;
return $s0;
} while (false);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t14 = (($l1 + $l5) & 0xFFFFFFFF); $t15 = ($l6 & 15) | 48; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
return $l5;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
