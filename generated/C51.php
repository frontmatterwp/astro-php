<?php
namespace AstroPHP\Internal\Generated;
final class C51 {
public static function f51($l0, $l1) {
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
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) !== 8);
if ($t2) { break 1; }
C39::f39($l0, $l3);
break 2;
} while (false);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
do {
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l1;
$l4 = $l4;
$t6 = (($l4 + 4) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
do {
do {
$t7 = $l4; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = ((ord($__astroPHP_M[$t7])) !== 1);
if ($t8) { break 1; }
C14::f14($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t9 = $l1 + 16; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l6 = ord($__astroPHP_M[$t9]);
$t10 = ($l6 !== 16);
if ($t10) { break 1; }
do {
do {
$t11 = $l1 + 20; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l1 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l6 = ord($__astroPHP_M[$t12]);
$t13 = (((($l6 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t13) { break 1; }
C31::f31($l0, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t14 = (($l6 & 62) !== 8);
if ($t14) { break 8; }
$t15 = $l1 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l7 = unpack('V', $__astroPHP_M, $t15)[1];
do {
$t16 = (($l6 & 255) !== 8);
if ($t16) { break 1; }
C39::f39($l0, $l7);
break 2;
} while (false);
C80::f80($l0, $l7);
} while (false);
C10::f10($l0, ($l1 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t17 = ((($l6 + 4294967291) & 0xFFFFFFFF) < 43);
if ($t17) { break 1; }
C31::f31($l0, ($l1 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
$t18 = (($l6 & 62) !== 8);
if ($t18) { break 7; }
$t19 = $l1 + 20; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
do {
$t20 = ($l6 !== 8);
if ($t20) { break 1; }
C39::f39($l0, $l1);
break 3;
} while (false);
C80::f80($l0, $l1);
break 2;
} while (false);
$t21 = $l1 + 36; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$t22 = ((ord($__astroPHP_M[$t21])) === 255);
if ($t22) { break 1; }
C10::f10($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l1 = $l5;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t23 = $l5;
if ($t23) { continue 1; }
break;
}
} while (false);
$t24 = $l3 + 24; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l1 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l1 === 0);
if ($t25) { break 1; }
do {
$t26 = $l1 + 8; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$l4 = ord($__astroPHP_M[$t26]);
$t27 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t27) { break 1; }
C31::f31($l0, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t28 = (($l4 & 62) !== 8);
if ($t28) { break 4; }
$t29 = $l1 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l1 = unpack('V', $__astroPHP_M, $t29)[1];
do {
$t30 = (($l4 & 255) !== 8);
if ($t30) { break 1; }
C39::f39($l0, $l1);
break 2;
} while (false);
C80::f80($l0, $l1);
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
