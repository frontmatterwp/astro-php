<?php
namespace AstroPHP\Internal\Generated;
final class C535 {
public static function f535($l0, $l1) {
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
do {
$t0 = $l1 + 540; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = C1749::f1749(unpack('V', $__astroPHP_M, $t0)[1]);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l1 + 288; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l5 = unpack('P', $__astroPHP_M, $t3)[1];
$l3 = ($l5 & 0xFFFFFFFF);
do {
$t4 = $l1 + 296; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$t5 = (((((((unpack('P', $__astroPHP_M, $t4)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t5) { break 1; }
$t6 = $l1 + 298; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = (((ord($__astroPHP_M[$t6])) & 1) === 0);
if ($t7) { break 1; }
C150::f150($l1, $l3, ((__shru64($l5, 32)) & 0xFFFFFFFF));
} while (false);
$t8 = $l1 + 292; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l1 + 548; $t10 = unpack('V', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t11 = $l2 + 16; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l5 = unpack('P', $__astroPHP_M, $t11)[1];
$t12 = $l2 + 24; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l6 = unpack('P', $__astroPHP_M, $t12)[1];
$t13 = $l1 + 296; $t14 = $l6; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l1 + 288; $t16 = $l5; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$l4 = ($l6 & 0xFFFFFFFF);
$t17 = (($l4 & 255) === 130);
if ($t17) { break 2; }
do {
$t18 = (($l4 & 255) === 166);
if ($t18) { break 1; }
$t19 = (((($l4 + 107) & 0xFFFFFFFF) & 255) < 12);
if ($t19) { break 1; }
$t20 = (((($l4 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t20) { break 1; }
C138::f138($l1);
$t21 = $l1 + 544; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
C1621::f1621(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t21)[1]);
$t22 = $l2 + 8; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$l4 = ord($__astroPHP_M[$t22]);
$t23 = $l2 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l1 = unpack('V', $__astroPHP_M, $t23)[1];
break 4;
} while (false);
$l4 = 32;
$t24 = C873::f873($l1, $l3, 0);
$l1 = $t24;
break 3;
} while (false);
C885::f885($l2, $l1);
$t25 = $l2; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l4 = ord($__astroPHP_M[$t25]);
$t26 = $l2 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l1 = unpack('V', $__astroPHP_M, $t26)[1];
break 2;
} while (false);
$l4 = 33;
$t27 = C878::f878($l1, $l3, 0);
$l1 = $t27;
} while (false);
$t28 = $l0; $t29 = $l4; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
$t30 = $l0 + 4; $t31 = $l1; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
