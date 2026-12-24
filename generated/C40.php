<?php
namespace AstroPHP\Internal\Generated;
final class C40 {
public static function f40($l0, $l1) {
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
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
do {
do {
do {
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$l3 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l3;
$l4 = $l4;
$t3 = (($l4 + 4) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
do {
do {
$t4 = $l4; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) !== 1);
if ($t5) { break 1; }
C14::f14($l0, ($l3 + 8) & 0xFFFFFFFF);
do {
$t6 = $l3 + 16; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l6 = ord($__astroPHP_M[$t6]);
$t7 = ($l6 !== 16);
if ($t7) { break 1; }
$t8 = $l3 + 20; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = unpack('V', $__astroPHP_M, $t8)[1];
$l6 = ($l3 + 8) & 0xFFFFFFFF;
do {
do {
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l7 = ord($__astroPHP_M[$t9]);
$t10 = (((($l7 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t10) { break 1; }
C31::f31($l0, $l6);
break 2;
} while (false);
$t11 = (($l7 & 62) !== 8);
if ($t11) { break 7; }
C51::f51($l0, $l6);
} while (false);
C10::f10($l0, ($l3 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
$l3 = ($l3 + 16) & 0xFFFFFFFF;
do {
$t12 = ((($l6 + 4294967291) & 0xFFFFFFFF) < 43);
if ($t12) { break 1; }
C31::f31($l0, $l3);
break 3;
} while (false);
$t13 = (($l6 & 62) !== 8);
if ($t13) { break 6; }
C51::f51($l0, $l3);
break 2;
} while (false);
$t14 = $l3 + 36; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = ((ord($__astroPHP_M[$t14])) === 255);
if ($t15) { break 1; }
C10::f10($l0, ($l3 + 36) & 0xFFFFFFFF);
} while (false);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l3 = $l5;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t16 = $l5;
if ($t16) { continue 1; }
break;
}
} while (false);
do {
$t17 = $l1 + 24; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l3 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = ($l3 === 0);
if ($t18) { break 1; }
$l4 = ($l3 + 8) & 0xFFFFFFFF;
do {
$t19 = $l3 + 8; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$l3 = ord($__astroPHP_M[$t19]);
$t20 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t20) { break 1; }
C31::f31($l0, $l4);
break 2;
} while (false);
$t21 = (($l3 & 62) !== 8);
if ($t21) { break 4; }
C51::f51($l0, $l4);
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
