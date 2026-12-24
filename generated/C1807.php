<?php
namespace AstroPHP\Internal\Generated;
final class C1807 {
public static function f1807($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = $l0;
$l5 = 20;
do {
$t0 = __ltu64($l0, 1000);
if ($t0) { break 1; }
$l6 = 20;
$l3 = $l0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$l5 = ($l1 + $l6) & 0xFFFFFFFF;
$l4 = $l3;
$l3 = __divu64($l4, 10000);
$l7 = ((__sub64($l4, (__mul64($l3, 10000)))) & 0xFFFFFFFF);
$l8 = (__mul32($l7, 5243)) >> (19 & 31);
$t1 = (($l8 << (1 & 31)) & 0xFFFFFFFF) + 1150816; if ($t1 < 0 || $t1 + 2 > $__astroPHP_N) __oob($t1);
$t2 = (($l5 + 4294967292) & 0xFFFFFFFF); $t3 = (ord($__astroPHP_M[$t1]) | (ord($__astroPHP_M[$t1 + 1]) << 8)); if ($t2 < 0 || $t2 + 2 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255);
$t4 = (((((__mul32($l8, 2147483548)) + $l7) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) + 1150816; if ($t4 < 0 || $t4 + 2 > $__astroPHP_N) __oob($t4);
$t5 = (($l5 + 4294967294) & 0xFFFFFFFF); $t6 = (ord($__astroPHP_M[$t4]) | (ord($__astroPHP_M[$t4 + 1]) << 8)); if ($t5 < 0 || $t5 + 2 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255);
$l2 = $l3;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$l5 = $l6;
$l6 = $l6;
$l3 = $l3;
$t7 = __ltu64(9999999, $l4);
if ($t7) { continue 1; }
break;
}
} while (false);
$l6 = $l5;
do {
do {
$l4 = $l2;
$t8 = __ltu64(9, $l4);
if ($t8) { break 1; }
$l4 = $l4;
$l6 = $l6;
break 2;
} while (false);
$l6 = ($l6 + 4294967294) & 0xFFFFFFFF;
$l5 = ($l4 & 0xFFFFFFFF);
$l7 = (__mul32($l5, 5243)) >> (19 & 31);
$t9 = (((((__mul32($l7, 2147483548)) + $l5) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) + 1150816; if ($t9 < 0 || $t9 + 2 > $__astroPHP_N) __oob($t9);
$t10 = (($l1 + $l6) & 0xFFFFFFFF); $t11 = (ord($__astroPHP_M[$t9]) | (ord($__astroPHP_M[$t9 + 1]) << 8)); if ($t10 < 0 || $t10 + 2 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255);
$l4 = $l7;
$l6 = $l6;
} while (false);
$l6 = $l6;
$l4 = $l4;
do {
$t12 = ($l0 === 0);
if ($t12) { break 1; }
$t13 = (((int)(($l4 === 0))) === 0);
if ($t13) { break 1; }
$s0 = $l6;
return $s0;
} while (false);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t14 = (($l1 + $l6) & 0xFFFFFFFF); $t15 = ((($l4 & 0xFFFFFFFF)) & 15) | 48; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
return $l6;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
