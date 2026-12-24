<?php
namespace AstroPHP\Internal\Generated;
final class C71 {
public static function f71($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0; $t2 = 4294967295; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
$t3 = ($l3 === 4294967295);
if ($t3) { break 1; }
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$t5 = $l2 + 40; $t6 = unpack('P', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$t7 = $l2 + 36; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 8; $t10 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
C7::f7(($l2 + 48) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
do {
do {
$t11 = $l2 + 48; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ((ord($__astroPHP_M[$t11])) !== 255);
if ($t12) { break 1; }
$t13 = $l2 + 52; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l0 = unpack('V', $__astroPHP_M, $t13)[1];
C132::f132(($l2 + 36) & 0xFFFFFFFF);
C106::f106(($l2 + 36) & 0xFFFFFFFF);
$l0 = $l0;
break 2;
} while (false);
$t14 = $l2 + 64; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = $l2 + 88; $t16 = unpack('P', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l2 + 56; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l2 + 80; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l2 + 48; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l2 + 72; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
C118::f118(($l2 + 8) & 0xFFFFFFFF, ($l0 + 12) & 0xFFFFFFFF, ($l2 + 36) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
$l0 = 0;
do {
do {
do {
do {
$t23 = $l2 + 8; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$l3 = ord($__astroPHP_M[$t23]);
$t24 = $l3;
if ($t24 === 0) { break 5; } elseif ($t24 === 1) { break 5; } elseif ($t24 === 2) { break 5; } elseif ($t24 === 3) { break 2; } elseif ($t24 === 4) { break 3; } else { break 1; }
} while (false);
$t25 = ($l3 === 255);
if ($t25) { break 3; }
C119::f119((($l2 + 8) & 0xFFFFFFFF) | 4);
break 3;
} while (false);
$l0 = (($l2 + 8) & 0xFFFFFFFF) | 4;
C132::f132($l0);
C106::f106($l0);
break 2;
} while (false);
$l0 = (($l2 + 8) & 0xFFFFFFFF) | 4;
C105::f105($l0);
C121::f121($l0);
} while (false);
$l0 = 0;
} while (false);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C1903::f1903(1048659, 43, 1059996);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
