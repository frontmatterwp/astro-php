<?php
namespace AstroPHP\Internal\Generated;
final class C466 {
public static function f466($l0) {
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
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 48; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
C1743::f1743(($l1 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t0)[1]) - (unpack('V', $__astroPHP_M, $t1)[1])) & 0xFFFFFFFF);
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$l4 = 4294967295;
do {
$t4 = $l0 + 56; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l0 + 52; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ($l5 === (unpack('V', $__astroPHP_M, $t5)[1]));
if ($t6) { break 1; }
do {
$t7 = $l5; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l4 = __s8_32(ord($__astroPHP_M[$t7]));
$t8 = (__s32($l4) > __s32(4294967295));
if ($t8) { break 1; }
$t9 = C296::f296(($l0 + 48) & 0xFFFFFFFF);
$l4 = $t9;
break 2;
} while (false);
$l4 = $l4;
} while (false);
do {
do {
do {
$l4 = $l4;
$t10 = ($l4 === 4294967295);
if ($t10) { break 1; }
$t11 = C324::f324($l4, $l3, $l2);
$l2 = $t11;
$t12 = $l0 + 160; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = unpack('V', $__astroPHP_M, $t12)[1];
$l5 = $l3;
$l6 = $l2;
$l4 = $l3;
$l2 = $l2;
$t13 = $l0 + 152; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ($l3 === (unpack('V', $__astroPHP_M, $t13)[1]));
if ($t14) { break 2; }
break 3;
} while (false);
$t15 = C433::f433($l3, $l2);
$l2 = $t15;
$t16 = $l0 + 160; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l3 = unpack('V', $__astroPHP_M, $t16)[1];
$l5 = $l3;
$l6 = $l2;
$l4 = $l3;
$l2 = $l2;
$t17 = $l0 + 152; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ($l3 !== (unpack('V', $__astroPHP_M, $t17)[1]));
if ($t18) { break 2; }
} while (false);
C201::f201(($l0 + 152) & 0xFFFFFFFF);
$l4 = $l5;
$l2 = $l6;
} while (false);
$t19 = $l0 + 156; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l4 = $l4;
$t20 = (((unpack('V', $__astroPHP_M, $t19)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t21 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 160; $t23 = ($l4 + 1) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
