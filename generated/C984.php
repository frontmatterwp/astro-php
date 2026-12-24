<?php
namespace AstroPHP\Internal\Generated;
final class C984 {
public static function f984($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l1 === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l3;
if ($t4) { break 2; }
break 3;
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ((unpack('V', $__astroPHP_M, $t5)[1]) !== 1);
if ($t6) { break 3; }
$t7 = $l0 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = unpack('V', $__astroPHP_M, $t7)[1];
if ($t8) { break 3; }
$t9 = $l0 + 4; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
return;
} while (false);
$l4 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$t11 = (((($l2 + $l4) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = unpack('V', $__astroPHP_M, $t11)[1];
if ($t12) { break 1; }
do {
do {
$t13 = $l4;
if ($t13) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l5 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l4 = $l4;
$l6 = $l3 & 1073741823;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$l4 = $l4;
$t14 = (($l5 + $l4) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = unpack('V', $__astroPHP_M, $t14)[1];
if ($t15) { break 2; }
$l7 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l4 = $l7;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t16 = $l7;
if ($t16) { continue 1; }
break;
}
$l4 = 0;
break 2;
} while (false);
$l4 = $l6;
} while (false);
$l4 = $l4;
$t17 = ($l4 > $l3);
if ($t17) { break 1; }
$t18 = $l0 + 8; $t19 = $l4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
$t20 = $l0 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l4 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = ($l4 >= ($l1 >> (1 & 31)));
if ($t21) { break 1; }
do {
do {
do {
$t22 = $l4;
if ($t22 === 0) { break 1; } elseif ($t22 === 1) { break 2; } else { break 3; }
} while (false);
do {
$t23 = ($l1 === 0);
if ($t23) { break 1; }
C84::f84($l2, ($l1 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t24 = 0 + 1105360; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l0 + 8; $t26 = unpack('V', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = 0 + 1105352; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l0; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
return;
} while (false);
$t30 = $l2; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l4 = unpack('V', $__astroPHP_M, $t30)[1];
do {
$t31 = ($l1 === 0);
if ($t31) { break 1; }
C84::f84($l2, ($l1 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t32 = $l0 + 8; $t33 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0; $t35 = 8589934591; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
return;
} while (false);
$l6 = ($l4 + 1) & 0xFFFFFFFF;
$t36 = ($l1 <= $l6);
if ($t36) { break 1; }
$t37 = ($l4 > $l1);
if ($t37) { break 2; }
$l7 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$t38 = C85::f85($l2, ($l1 << (2 & 31)) & 0xFFFFFFFF, 4, $l7);
$l4 = $t38;
$t39 = ($l4 === 0);
if ($t39) { break 3; }
$t40 = $l0; $t41 = $l6; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0 + 4; $t43 = $l4; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
} while (false);
return;
} while (false);
C1871::f1871(1105444, 73, 1105480);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851(4, $l7);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
