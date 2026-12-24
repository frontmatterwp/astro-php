<?php
namespace AstroPHP\Internal\Generated;
final class C295 {
public static function f295($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($l0 + 48) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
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
$t5 = C296::f296($l1);
$l2 = $t5;
break 2;
} while (false);
$l2 = $l2;
} while (false);
do {
$l2 = $l2;
$t6 = ($l2 === 45);
if ($t6) { break 1; }
do {
$t7 = ($l2 === 4294967295);
if ($t7) { break 1; }
do {
do {
$t8 = ($l2 < 128);
if ($t8) { break 1; }
$t9 = ((($l2 > 918015)) ? 1059993 : ((($l2 >> (9 & 31)) + 1129408) & 0xFFFFFFFF)); if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = (((((ord($__astroPHP_M[$t9])) << (5 & 31)) & 0xFFFFFFFF) + (($l2 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1131392; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l2 = ((int)((($l2 & 2097150) === 8204))) | ((ord($__astroPHP_M[$t10])) >> (($l2 & 7) & 31));
break 2;
} while (false);
$t11 = $l2 + 1128640; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l2 = ((ord($__astroPHP_M[$t11])) & 2) >> (1 & 31);
} while (false);
$t12 = $l2 & 1;
if ($t12) { break 2; }
} while (false);
return;
} while (false);
do {
$t13 = $l4;
if ($t13) { break 1; }
do {
$t14 = $l3; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = (__s32((__s8_32(ord($__astroPHP_M[$t14])))) > __s32(4294967295));
if ($t15) { break 1; }
$t16 = C297::f297($l1);
continue 3;
} while (false);
$t17 = $l0 + 56; $t18 = ($l3 + 1) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
continue 2;
} while (false);
break;
}
C1902::f1902(1079868);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
