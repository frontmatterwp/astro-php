<?php
namespace AstroPHP\Internal\Generated;
final class C32 {
public static function f32($l0, $l1) {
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
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$l4 = ($l3 + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) !== 8);
if ($t2) { break 1; }
C1615::f1615($l2, $l4);
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = ($l1 + (((unpack('V', $__astroPHP_M, $t4)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = $l1;
$l7 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l7;
$l7 = ($l1 + 8) & 0xFFFFFFFF;
$t5 = $l6;
$l6 = ((int)(($l1 === 0))) | ((int)(($l1 === $l5)));
$l4 = ($l6) ? $t5 : $l7;
$l8 = 0;
do {
$t6 = $l6;
if ($t6) { break 1; }
$l6 = $l4;
$l7 = $l7;
$l8 = $l1;
$t7 = $l1; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = ((ord($__astroPHP_M[$t7])) === 255);
if ($t8) { continue 2; }
} while (false);
do {
do {
do {
do {
do {
$l1 = $l8;
$t9 = ($l1 === 0);
if ($t9) { break 1; }
do {
$t10 = $l1; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l6 = ord($__astroPHP_M[$t10]);
$t11 = ($l6 !== 16);
if ($t11) { break 1; }
$t12 = $l1 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = unpack('V', $__astroPHP_M, $t12)[1];
$l6 = ($l1 + 8) & 0xFFFFFFFF;
do {
do {
$t13 = $l1 + 8; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l7 = ord($__astroPHP_M[$t13]);
$t14 = (((($l7 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t14) { break 1; }
C31::f31($l0, $l6);
break 2;
} while (false);
$t15 = (($l7 & 62) !== 8);
if ($t15) { break 4; }
C51::f51($l0, $l6);
} while (false);
C10::f10($l0, ($l1 + 16) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$t16 = ((($l6 + 4294967291) & 0xFFFFFFFF) < 43);
if ($t16) { break 1; }
C31::f31($l0, $l1);
break 6;
} while (false);
$t17 = (($l6 & 62) !== 8);
if ($t17) { break 3; }
C51::f51($l0, $l1);
break 5;
} while (false);
$t18 = $l3 + 24; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l1 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l1 === 0);
if ($t19) { break 7; }
$l4 = ($l1 + 8) & 0xFFFFFFFF;
do {
$t20 = $l1 + 8; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$l1 = ord($__astroPHP_M[$t20]);
$t21 = (((($l1 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t21) { break 1; }
C31::f31($l0, $l4);
break 8;
} while (false);
$t22 = (($l1 & 62) !== 8);
if ($t22) { break 3; }
C51::f51($l0, $l4);
break 7;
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
$l6 = $l4;
$l7 = $l4;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, $l4);
do {
$t23 = $l2 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l1 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = ($l1 === 0);
if ($t24) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t25 = $l2 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l4 = unpack('V', $__astroPHP_M, $t25)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l1;
$l4 = $l4;
$t26 = (($l4 + 4) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l1 = unpack('V', $__astroPHP_M, $t26)[1];
do {
do {
$t27 = $l4; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = ((ord($__astroPHP_M[$t27])) !== 1);
if ($t28) { break 1; }
C14::f14($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t29 = $l1 + 16; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$l7 = ord($__astroPHP_M[$t29]);
$t30 = ($l7 !== 16);
if ($t30) { break 1; }
$t31 = $l1 + 20; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l1 = unpack('V', $__astroPHP_M, $t31)[1];
$l7 = ($l1 + 8) & 0xFFFFFFFF;
do {
do {
$t32 = $l1 + 8; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$l8 = ord($__astroPHP_M[$t32]);
$t33 = (((($l8 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t33) { break 1; }
C31::f31($l0, $l7);
break 2;
} while (false);
$t34 = (($l8 & 62) !== 8);
if ($t34) { break 8; }
C51::f51($l0, $l7);
} while (false);
C10::f10($l0, ($l1 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
do {
$t35 = ((($l7 + 4294967291) & 0xFFFFFFFF) < 43);
if ($t35) { break 1; }
C31::f31($l0, $l1);
break 3;
} while (false);
$t36 = (($l7 & 62) !== 8);
if ($t36) { break 7; }
C51::f51($l0, $l1);
break 2;
} while (false);
$t37 = $l1 + 36; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$t38 = ((ord($__astroPHP_M[$t37])) === 255);
if ($t38) { break 1; }
C10::f10($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
$l6 = ($l6 + 4294967288) & 0xFFFFFFFF;
$l1 = $l6;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t39 = $l6;
if ($t39) { continue 1; }
break;
}
} while (false);
$t40 = $l3 + 24; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l1 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ($l1 === 0);
if ($t41) { break 1; }
$l4 = ($l1 + 8) & 0xFFFFFFFF;
do {
$t42 = $l1 + 8; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$l1 = ord($__astroPHP_M[$t42]);
$t43 = (((($l1 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t43) { break 1; }
C31::f31($l0, $l4);
break 2;
} while (false);
$t44 = (($l1 & 62) !== 8);
if ($t44) { break 4; }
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
