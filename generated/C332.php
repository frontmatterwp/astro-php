<?php
namespace AstroPHP\Internal\Generated;
final class C332 {
public static function f332($l0, $l1) {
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
$l9 = 0;
$l10 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$l4 = ($l3 + 1) & 0xFFFFFFFF;
$t1 = $l2 + 28; $t2 = $l4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$l5 = $l4;
do {
do {
do {
$t3 = $l1 + 60; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l6 < $l4);
if ($t4) { break 1; }
$l3 = $l3;
$l7 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l3;
$l9 = $l7;
$l10 = ($l9 + 32) & 0xFFFFFFFF;
$l5 = 0;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l5;
$l5 = ($l8 + $l3) & 0xFFFFFFFF;
$t5 = (($l5 + 1) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l7 = ord($__astroPHP_M[$t5]);
$t6 = $l7 + 1094848; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ord($__astroPHP_M[$t6]);
if ($t7) { break 2; }
$t8 = (($l5 + 2) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l7 = ord($__astroPHP_M[$t8]);
$t9 = $l7 + 1094848; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ord($__astroPHP_M[$t9]);
if ($t10) { break 5; }
$t11 = (($l5 + 3) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l7 = ord($__astroPHP_M[$t11]);
$t12 = $l7 + 1094848; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ord($__astroPHP_M[$t12]);
if ($t13) { break 4; }
$t14 = (($l5 + 4) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l5 = ord($__astroPHP_M[$t14]);
$t15 = $l5 + 1094848; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ord($__astroPHP_M[$t15]);
if ($t16) { break 3; }
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l5 = $l3;
$t17 = ($l3 === 32);
if ($t17) { break 6; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = $l9;
$l5 = $l7;
$l3 = $l3;
break 7;
} while (false);
$l6 = $l9;
$l5 = $l5;
$l3 = ($l3 + 3) & 0xFFFFFFFF;
break 6;
} while (false);
$l6 = $l9;
$l5 = $l7;
$l3 = ($l3 + 2) & 0xFFFFFFFF;
break 5;
} while (false);
$l6 = $l9;
$l5 = $l7;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
break 4;
} while (false);
$l5 = $l10;
$l3 = ($l8 + 32) & 0xFFFFFFFF;
$l7 = $l10;
$t18 = ($l6 >= $l10);
if ($t18) { continue 1; }
break;
}
} while (false);
do {
$l5 = $l5;
$t19 = $l1 + 52; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l7 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ($l5 === $l7);
if ($t20) { break 1; }
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
$t21 = (($l5 + $l3) & 0xFFFFFFFF); if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l8 = ord($__astroPHP_M[$t21]);
$t22 = $l8 + 1094848; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ord($__astroPHP_M[$t22]);
if ($t23) { break 2; }
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l8;
$t24 = ((($l5 + $l8) & 0xFFFFFFFF) === $l7);
if ($t24) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = $l5;
$l5 = $l8;
$l3 = $l3;
break 2;
} while (false);
$t25 = $l1 + 56; $t26 = $l7; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$l5 = $l4;
$l3 = ($l7 - $l4) & 0xFFFFFFFF;
break 2;
} while (false);
$l3 = ($l6 + $l3) & 0xFFFFFFFF;
$t27 = $l1 + 56; $t28 = $l3; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
do {
$l5 = $l5;
$t29 = (__s32((__s8_32($l5 & 255))) > __s32(4294967295));
if ($t29) { break 1; }
C290::f290(($l2 + 16) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF, $l1);
$t30 = $l2 + 16; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l5 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l2 + 20; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l3 = unpack('V', $__astroPHP_M, $t31)[1];
break 2;
} while (false);
do {
$t32 = ($l5 !== 92);
if ($t32) { break 1; }
C291::f291(($l2 + 8) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF, $l1);
$t33 = $l2 + 8; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l5 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l2 + 12; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l3 = unpack('V', $__astroPHP_M, $t34)[1];
break 2;
} while (false);
$l5 = $l4;
$l3 = ($l3 - $l4) & 0xFFFFFFFF;
} while (false);
$t35 = $l0 + 4; $t36 = $l3; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l0; $t38 = $l5; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
