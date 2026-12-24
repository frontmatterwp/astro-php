<?php
namespace AstroPHP\Internal\Generated;
final class C1005 {
public static function f1005($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$t1 = $l3;
if ($t1) { break 1; }
do {
do {
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
break 2;
} while (false);
do {
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) === 1);
if ($t7) { break 1; }
$l4 = 0;
$l5 = 4;
break 2;
} while (false);
$l4 = 1;
$l5 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l5 = $l5;
do {
$l4 = $l4;
$t8 = ($l4 === 0);
if ($t8) { break 1; }
$l4 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l7 = 0;
$l5 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
$l4 = $l4;
$l5 = $l5;
$t9 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = unpack('V', $__astroPHP_M, $t9)[1];
if ($t10) { break 4; }
$l6 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l4 = $l6;
$l7 = __add64($l7, 32);
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$t11 = $l6;
if ($t11) { continue 1; }
break;
}
} while (false);
C1903::f1903(1105292, 28, 1105320);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1023::f1023(($l2 + 4) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
$t12 = $l5; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = unpack('V', $__astroPHP_M, $t12)[1];
C1023::f1023(($l2 + 4) & 0xFFFFFFFF, $l1);
$t13 = (((int)((($l7 | ((__ctz32($l4)))) === 0))) === 0);
if ($t13) { break 1; }
C1021::f1021(($l2 + 4) & 0xFFFFFFFF, 1);
} while (false);
$t14 = $l2 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l2 + 24; $t16 = unpack('V', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 4; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$l7 = unpack('P', $__astroPHP_M, $t17)[1];
$t18 = $l2 + 16; $t19 = $l7; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$l4 = ($l7 & 0xFFFFFFFF);
do {
do {
$t20 = ($l3 === 1);
if ($t20) { break 1; }
do {
do {
$t21 = ($l4 === 4294967295);
if ($t21) { break 1; }
$t22 = $l2 + 24; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l4 = (int)(((unpack('V', $__astroPHP_M, $t22)[1]) === 0));
break 2;
} while (false);
$t23 = $l2 + 20; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l4 = (unpack('V', $__astroPHP_M, $t23)[1]) ^ 1;
} while (false);
$l4 = ($l4) ? 1 : $l3;
break 2;
} while (false);
$t24 = (((($l2 + 16) & 0xFFFFFFFF) + ((($l4 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t25 = 0; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
do {
$t26 = ($l4 !== 4294967295);
if ($t26) { break 1; }
$t27 = $l2 + 20; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = unpack('V', $__astroPHP_M, $t27)[1];
if ($t28) { break 1; }
$t29 = $l2 + 16; $t30 = 4294967295; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
} while (false);
C984::f984(($l2 + 16) & 0xFFFFFFFF);
$l4 = 1;
} while (false);
$t31 = $l2 + 24; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l0 + 8; $t33 = unpack('V', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 16; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l0; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l0 + 12; $t38 = $l4; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
