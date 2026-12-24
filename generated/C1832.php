<?php
namespace AstroPHP\Internal\Generated;
final class C1832 {
public static function f1832($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l1 = 0;
$t0 = 0 + 1173776; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = 0 + 1173776; $t2 = ($l2 + 1) & 0xFFFFFFFF; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
$t3 = (__s32($l2) < __s32(0));
if ($t3) { break 1; }
$l1 = 1;
$t4 = 0 + 1173756; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ord($__astroPHP_M[$t4]);
if ($t5) { break 1; }
$t6 = 0 + 1173756; $t7 = $l0; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
$t8 = 0 + 1173752; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = 0 + 1173752; $t10 = ((unpack('V', $__astroPHP_M, $t8)[1]) + 1) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l1 = 2;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
