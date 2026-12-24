<?php
namespace AstroPHP\Internal\Generated;
final class C39 {
public static function f39($l0, $l1) {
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
$l8 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = ($l3 + (((unpack('V', $__astroPHP_M, $t1)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = $l3;
$l6 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l6;
$l6 = ($l3 + 8) & 0xFFFFFFFF;
$t2 = $l5;
$l5 = ((int)(($l3 === 0))) | ((int)(($l3 === $l4)));
$l7 = ($l5) ? $t2 : $l6;
$l8 = 0;
do {
$t3 = $l5;
if ($t3) { break 1; }
$l5 = $l7;
$l6 = $l6;
$l8 = $l3;
$t4 = $l3; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) === 255);
if ($t5) { continue 2; }
} while (false);
do {
do {
do {
do {
do {
$l3 = $l8;
$t6 = ($l3 === 0);
if ($t6) { break 1; }
do {
$t7 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l5 = ord($__astroPHP_M[$t7]);
$t8 = ($l5 !== 16);
if ($t8) { break 1; }
$t9 = $l3 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l3 = unpack('V', $__astroPHP_M, $t9)[1];
$l5 = ($l3 + 8) & 0xFFFFFFFF;
do {
do {
$t10 = $l3 + 8; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l6 = ord($__astroPHP_M[$t10]);
$t11 = (((($l6 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t11) { break 1; }
C31::f31($l0, $l5);
break 2;
} while (false);
$t12 = (($l6 & 62) !== 8);
if ($t12) { break 4; }
C51::f51($l0, $l5);
} while (false);
C10::f10($l0, ($l3 + 16) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$t13 = ((($l5 + 4294967291) & 0xFFFFFFFF) < 43);
if ($t13) { break 1; }
C31::f31($l0, $l3);
break 6;
} while (false);
$t14 = (($l5 & 62) !== 8);
if ($t14) { break 3; }
C51::f51($l0, $l3);
break 5;
} while (false);
do {
$t15 = $l1 + 24; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l3 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l3 === 0);
if ($t16) { break 1; }
$l7 = ($l3 + 8) & 0xFFFFFFFF;
do {
$t17 = $l3 + 8; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l3 = ord($__astroPHP_M[$t17]);
$t18 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t18) { break 1; }
C31::f31($l0, $l7);
break 2;
} while (false);
$t19 = (($l3 & 62) !== 8);
if ($t19) { break 4; }
C51::f51($l0, $l7);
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
} while (false);
$l5 = $l7;
$l6 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
