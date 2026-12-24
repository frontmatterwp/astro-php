<?php
namespace AstroPHP\Internal\Generated;
final class C291 {
public static function f291($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
C288::f288(($l3 + 8) & 0xFFFFFFFF, $l2, ((unpack('V', $__astroPHP_M, $t0)[1]) + 4294967295) & 0xFFFFFFFF, 0);
$t1 = $l3 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
$t2 = $l3 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l1 > 1);
if ($t3) { break 1; }
$l4 = (int)(($l1 === 1));
break 2;
} while (false);
$t4 = $l2 + 1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l4 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t4])))) > __s32(4294967231)));
} while (false);
do {
$t5 = $l4;
if ($t5) { break 1; }
C1898::f1898($l2, $l1, 1, $l1, 1079652);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = $l0 + 4; $t7 = ($l1 + 4294967295) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = ($l2 + 1) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
