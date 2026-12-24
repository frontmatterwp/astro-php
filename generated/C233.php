<?php
namespace AstroPHP\Internal\Generated;
final class C233 {
public static function f233($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) & 255) !== 19);
if ($t1) { break 1; }
do {
$t2 = $l1 + 298; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) !== 1);
if ($t3) { break 1; }
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l6 = unpack('P', $__astroPHP_M, $t4)[1];
C150::f150($l1, ($l6 & 0xFFFFFFFF), ((__shru64($l6, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l1 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l6 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 24; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 296; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l6; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l1 + 553; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l3 = ord($__astroPHP_M[$t14]);
$t15 = $l1 + 553; $t16 = $l3 | 32; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
C184::f184(($l2 + 8) & 0xFFFFFFFF, $l1);
$t17 = $l2 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l4 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l2 + 8; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l5 = ord($__astroPHP_M[$t18]);
$t19 = $l1 + 553; $t20 = $l3; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
do {
$t21 = (($l3 & 32) === 0);
if ($t21) { break 1; }
$l3 = $l4;
$l4 = $l5;
break 3;
} while (false);
$l3 = $l4;
$l4 = $l5;
$t22 = $l1 + 296; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ((ord($__astroPHP_M[$t22])) !== 126);
if ($t23) { break 2; }
} while (false);
C138::f138($l1);
$l4 = 255;
} while (false);
$t24 = $l0 + 4; $t25 = $l3; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0; $t27 = $l4; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
