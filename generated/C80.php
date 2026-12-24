<?php
namespace AstroPHP\Internal\Generated;
final class C80 {
public static function f80($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l1 = $l1;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l1;
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l1;
$l4 = $l4;
$t3 = (($l4 + 4) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
do {
do {
$t4 = $l4; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) !== 1);
if ($t5) { break 1; }
C14::f14($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t6 = $l1 + 16; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l6 = ord($__astroPHP_M[$t6]);
$t7 = ($l6 !== 16);
if ($t7) { break 1; }
do {
do {
$t8 = $l1 + 20; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l6 = ord($__astroPHP_M[$t9]);
$t10 = (((($l6 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t10) { break 1; }
C31::f31($l0, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t11 = (($l6 & 62) !== 8);
if ($t11) { break 9; }
$t12 = $l1 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l7 = unpack('V', $__astroPHP_M, $t12)[1];
do {
$t13 = (($l6 & 255) !== 8);
if ($t13) { break 1; }
C39::f39($l0, $l7);
break 2;
} while (false);
C80::f80($l0, $l7);
} while (false);
C10::f10($l0, ($l1 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t14 = ((($l6 + 4294967291) & 0xFFFFFFFF) < 43);
if ($t14) { break 1; }
C31::f31($l0, ($l1 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
$t15 = (($l6 & 62) !== 8);
if ($t15) { break 8; }
$t16 = $l1 + 20; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l1 = unpack('V', $__astroPHP_M, $t16)[1];
do {
$t17 = ($l6 !== 8);
if ($t17) { break 1; }
C39::f39($l0, $l1);
break 3;
} while (false);
C80::f80($l0, $l1);
break 2;
} while (false);
$t18 = $l1 + 36; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = ((ord($__astroPHP_M[$t18])) === 255);
if ($t19) { break 1; }
C10::f10($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l1 = $l5;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t20 = $l5;
if ($t20) { continue 1; }
break;
}
} while (false);
$t21 = $l3 + 24; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l1 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = ($l1 === 0);
if ($t22) { break 2; }
do {
$t23 = $l1 + 8; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$l4 = ord($__astroPHP_M[$t23]);
$t24 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t24) { break 1; }
C31::f31($l0, ($l1 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
$t25 = (($l4 & 62) !== 8);
if ($t25) { break 5; }
$t26 = $l1 + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l5 = unpack('V', $__astroPHP_M, $t26)[1];
$l1 = $l5;
$t27 = (($l4 & 255) !== 8);
if ($t27) { continue 1; }
break;
}
C39::f39($l0, $l5);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
C1902::f1902(1060220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1060220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1060220);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
