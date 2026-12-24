<?php
namespace AstroPHP\Internal\Generated;
final class C820 {
public static function f820($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$l4 = ($l1 + 48) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = 4294967295;
do {
$t0 = $l1 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l6 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l7 = (int)(($l6 === (unpack('V', $__astroPHP_M, $t1)[1])));
$t2 = $l7;
if ($t2) { break 1; }
do {
$t3 = $l6; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l5 = __s8_32(ord($__astroPHP_M[$t3]));
$t4 = (__s32($l5) > __s32(4294967295));
if ($t4) { break 1; }
$t5 = C296::f296($l4);
$l5 = $t5;
break 2;
} while (false);
$l5 = $l5;
} while (false);
$l5 = $l5;
$t6 = ($l5 === 4294967295);
if ($t6) { break 2; }
do {
do {
$t7 = ($l5 < 128);
if ($t7) { break 1; }
$t8 = ((($l5 > 918015)) ? 1059993 : ((($l5 >> (9 & 31)) + 1129408) & 0xFFFFFFFF)); if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = (((((ord($__astroPHP_M[$t8])) << (5 & 31)) & 0xFFFFFFFF) + (($l5 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1131392; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l8 = ((int)((($l5 & 2097150) === 8204))) | ((ord($__astroPHP_M[$t9])) >> (($l5 & 7) & 31));
break 2;
} while (false);
$t10 = $l5 + 1128640; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l8 = ((ord($__astroPHP_M[$t10])) & 2) >> (1 & 31);
} while (false);
do {
$t11 = $l8 & 1;
if ($t11) { break 1; }
$t12 = ($l5 !== 92);
if ($t12) { break 3; }
C288::f288(($l3 + 8) & 0xFFFFFFFF, $l1, $l2, 0);
$t13 = $l3 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l6 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l3 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l5 = unpack('V', $__astroPHP_M, $t14)[1];
break 4;
} while (false);
do {
$t15 = $l7;
if ($t15) { break 1; }
do {
$t16 = $l6; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = (__s32((__s8_32(ord($__astroPHP_M[$t16])))) > __s32(4294967295));
if ($t17) { break 1; }
$t18 = C297::f297($l4);
continue 3;
} while (false);
$t19 = $l1 + 56; $t20 = ($l6 + 1) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
continue 2;
} while (false);
break;
}
C1902::f1902(1079868);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t21 = $l1 + 56; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l5 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = (__s32((($l2 - $l5) & 0xFFFFFFFF)) < __s32(1));
if ($t22) { break 1; }
C1867::f1867(1081444, 40, 1081484);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = $l2;
$l5 = ($l5 - $l2) & 0xFFFFFFFF;
} while (false);
$t23 = $l0; $t24 = $l6; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 4; $t26 = $l5; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
