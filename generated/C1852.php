<?php
namespace AstroPHP\Internal\Generated;
final class C1852 {
public static function f1852($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
do {
$t0 = (__s32($l3) >= __s32(0));
if ($t0) { break 1; }
$l1 = 1;
$l2 = 4;
$l3 = 0;
break 2;
} while (false);
do {
do {
do {
do {
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = C85::f85($l2, $l1, 1, $l3);
$l1 = $t2;
break 2;
} while (false);
do {
$t3 = $l3;
if ($t3) { break 1; }
$l1 = 1;
break 3;
} while (false);
C87::f87();
$t4 = C83::f83($l3, 1);
$l1 = $t4;
} while (false);
$t5 = $l1;
if ($t5) { break 1; }
$l1 = 1;
$t6 = $l0 + 4; $t7 = 1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = $l0 + 4; $t9 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l1 = 0;
} while (false);
$l2 = 8;
} while (false);
$t10 = (($l0 + $l2) & 0xFFFFFFFF); $t11 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
