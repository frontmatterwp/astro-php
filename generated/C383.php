<?php
namespace AstroPHP\Internal\Generated;
final class C383 {
public static function f383($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$l2 = 4294967295;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = (int)(($l3 === (unpack('V', $__astroPHP_M, $t1)[1])));
$t2 = $l4;
if ($t2) { break 1; }
do {
$t3 = $l3; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l2 = __s8_32(ord($__astroPHP_M[$t3]));
$t4 = (__s32($l2) > __s32(4294967295));
if ($t4) { break 1; }
$t5 = C296::f296(($l0 + 48) & 0xFFFFFFFF);
$l2 = $t5;
break 2;
} while (false);
$l2 = $l2;
} while (false);
do {
do {
$l2 = $l2;
$t6 = ($l2 === 4294967295);
if ($t6) { break 1; }
do {
$t7 = ($l2 !== 65533);
if ($t7) { break 1; }
$t8 = C845::f845($l0);
$l0 = 0;
break 3;
} while (false);
do {
do {
do {
$t9 = ((($l2 > 261631)) ? 1059993 : ((($l2 >> (9 & 31)) + 1128768) & 0xFFFFFFFF)); if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = (((((ord($__astroPHP_M[$t9])) << (5 & 31)) & 0xFFFFFFFF) + (($l2 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1131392; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) >> (($l2 & 7) & 31)) & 1;
if ($t11) { break 1; }
$t12 = C841::f841($l2);
$t13 = $t12;
if ($t13) { break 2; }
$t14 = (($l2 & 2097150) === 8232);
if ($t14) { break 3; }
$t15 = C846::f846($l0, $l2);
$l0 = 1;
break 5;
} while (false);
do {
do {
do {
$t16 = $l4;
if ($t16) { break 1; }
$t17 = $l0 + 56; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l2 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l3; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = (__s32((__s8_32(ord($__astroPHP_M[$t18])))) > __s32(4294967295));
if ($t19) { break 2; }
$t20 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 3;
} while (false);
C1902::f1902(1079868);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t21 = $l0 + 56; $t22 = ($l3 + 1) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
C820::f820(($l1 + 8) & 0xFFFFFFFF, $l0, $l2);
$l0 = 4;
break 4;
} while (false);
$t23 = C847::f847($l0, $l0);
$l0 = 2;
break 3;
} while (false);
$t24 = C848::f848($l0, $l0);
$l0 = 2;
break 2;
} while (false);
C1902::f1902(1081660);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
