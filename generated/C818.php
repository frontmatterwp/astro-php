<?php
namespace AstroPHP\Internal\Generated;
final class C818 {
public static function f818($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l2 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
do {
do {
do {
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l3 = __s8_32(ord($__astroPHP_M[$t3]));
$t4 = (__s32($l3) > __s32(4294967295));
if ($t4) { break 1; }
do {
do {
$t5 = $l2; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l3 = __s8_32(ord($__astroPHP_M[$t5]));
$t6 = (__s32($l3) > __s32(4294967295));
if ($t6) { break 1; }
$t7 = C296::f296(($l0 + 48) & 0xFFFFFFFF);
$l3 = $t7;
break 2;
} while (false);
$l3 = $l3;
} while (false);
$l3 = $l3;
$t8 = ((($l3 > 261631)) ? 1059993 : ((($l3 >> (9 & 31)) + 1128768) & 0xFFFFFFFF)); if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = (((((ord($__astroPHP_M[$t8])) << (5 & 31)) & 0xFFFFFFFF) + (($l3 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1131392; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ((((ord($__astroPHP_M[$t9])) >> (($l3 & 7) & 31)) & 1) === 0);
if ($t10) { break 2; }
$t11 = $l0 + 56; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l3 = unpack('V', $__astroPHP_M, $t11)[1];
do {
do {
$t12 = $l2; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = (__s32((__s8_32(ord($__astroPHP_M[$t12])))) > __s32(4294967295));
if ($t13) { break 1; }
$t14 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t15 = $l0 + 56; $t16 = ($l2 + 1) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
} while (false);
C820::f820(($l1 + 8) & 0xFFFFFFFF, $l0, $l3);
$l0 = 166;
break 4;
} while (false);
$t17 = ($l3 === 92);
if ($t17) { break 2; }
} while (false);
$t18 = $l0 + 48; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l3 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = C465::f465($l0);
$t20 = $l0 + 56; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l0 + 48; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = C324::f324($t19, ($l2 - $l3) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t20)[1]) - (unpack('V', $__astroPHP_M, $t21)[1])) & 0xFFFFFFFF);
$l3 = $t22;
do {
$t23 = $l0 + 160; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l2 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l0 + 152; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ($l2 !== (unpack('V', $__astroPHP_M, $t24)[1]));
if ($t25) { break 1; }
C201::f201(($l0 + 152) & 0xFFFFFFFF);
} while (false);
$t26 = $l0 + 156; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = (((unpack('V', $__astroPHP_M, $t26)[1]) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t28 = $l3; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0 + 160; $t30 = ($l2 + 1) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0 + 52; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l0 + 56; $t33 = unpack('V', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l0 = 0;
break 2;
} while (false);
$t34 = C292::f292($l0);
$l0 = 166;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C1902::f1902(1080724);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
