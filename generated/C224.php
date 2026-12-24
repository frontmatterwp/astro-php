<?php
namespace AstroPHP\Internal\Generated;
final class C224 {
public static function f224($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t1) { break 1; }
$t2 = $l0 + 298; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = (((ord($__astroPHP_M[$t2])) & 1) === 0);
if ($t3) { break 1; }
$t4 = $l0 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l5 = unpack('P', $__astroPHP_M, $t4)[1];
C150::f150($l0, ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l0 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151($l1, $l0);
$t8 = $l1; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l5 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l6 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l0 + 296; $t11 = $l6; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l0 + 288; $t13 = $l5; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
do {
do {
$l2 = ($l6 & 0xFFFFFFFF);
$l3 = $l2 & 255;
$l4 = ($l3 + 4294967194) & 0xFFFFFFFF;
$t14 = ($l4 > 31);
if ($t14) { break 1; }
$t15 = ((((1 << ($l4 & 31)) & 0xFFFFFFFF) & 2147483841) === 0);
if ($t15) { break 1; }
$l4 = 1;
break 2;
} while (false);
do {
$t16 = ($l3 !== 166);
if ($t16) { break 1; }
$l4 = 1;
break 2;
} while (false);
do {
$t17 = (((($l2 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t17) { break 1; }
$t18 = C212::f212($l2);
$t19 = $t18;
if ($t19) { break 1; }
$l4 = 1;
break 2;
} while (false);
do {
$l4 = $l2 & 255;
$t20 = ($l4 !== 5);
if ($t20) { break 1; }
$l4 = 1;
break 2;
} while (false);
do {
$t21 = ($l4 !== 88);
if ($t21) { break 1; }
$l4 = 1;
break 2;
} while (false);
$t22 = C617::f617($l2);
$l3 = $t22;
do {
$t23 = (($l2 & 255) !== 168);
if ($t23) { break 1; }
$l4 = 1;
break 2;
} while (false);
$l4 = 1;
$t24 = $l3;
if ($t24) { break 1; }
$l4 = 1;
$t25 = C757::f757($l0, 1);
$t26 = $t25;
if ($t26) { break 1; }
$t27 = C757::f757($l0, 0);
$l4 = $t27;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
