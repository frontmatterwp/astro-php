<?php
namespace AstroPHP\Internal\Generated;
final class C289 {
public static function f289($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$l4 = 4294967295;
do {
$t0 = $l1 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = (int)(($l5 === (unpack('V', $__astroPHP_M, $t1)[1])));
$t2 = $l6;
if ($t2) { break 1; }
do {
$t3 = $l5; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l4 = __s8_32(ord($__astroPHP_M[$t3]));
$t4 = (__s32($l4) > __s32(4294967295));
if ($t4) { break 1; }
$t5 = C296::f296(($l1 + 48) & 0xFFFFFFFF);
$l4 = $t5;
break 2;
} while (false);
$l4 = $l4;
} while (false);
do {
do {
$l4 = $l4;
$t6 = ($l4 === 4294967295);
if ($t6) { break 1; }
do {
do {
$t7 = (($l4 & 2097150) === 8204);
if ($t7) { break 1; }
$t8 = ((($l4 > 918015)) ? 1059993 : ((($l4 >> (9 & 31)) + 1129408) & 0xFFFFFFFF)); if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = (((((ord($__astroPHP_M[$t8])) << (5 & 31)) & 0xFFFFFFFF) + (($l4 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1131392; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ((ord($__astroPHP_M[$t9])) >> (($l4 & 7) & 31)) & 1;
if ($t10) { break 1; }
$t11 = $l1 + 56; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l1 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = (__s32((($l2 - $l1) & 0xFFFFFFFF)) >= __s32(1));
if ($t12) { break 4; }
$l4 = $l2;
$l1 = ($l1 - $l2) & 0xFFFFFFFF;
break 2;
} while (false);
do {
do {
do {
$t13 = $l6;
if ($t13) { break 1; }
$t14 = $l5; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = (__s32((__s8_32(ord($__astroPHP_M[$t14])))) > __s32(4294967295));
if ($t15) { break 2; }
$t16 = C297::f297(($l1 + 48) & 0xFFFFFFFF);
break 3;
} while (false);
C1902::f1902(1079868);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = $l1 + 56; $t18 = ($l5 + 1) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
C820::f820(($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
$t19 = $l3 + 8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l4 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l3 + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = unpack('V', $__astroPHP_M, $t20)[1];
} while (false);
$t21 = $l0; $t22 = $l4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0 + 4; $t24 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
C1902::f1902(1080708);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1867::f1867(1081444, 40, 1081484);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
