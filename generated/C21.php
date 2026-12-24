<?php
namespace AstroPHP\Internal\Generated;
final class C21 {
public static function f21($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
C1615::f1615(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
$t0 = $l2 + 28; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = $l2 + 24; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$l4 = ($l3 + (__mul32($l1, 48))) & 0xFFFFFFFF;
$l1 = $l3;
$l5 = ($l3 + 48) & 0xFFFFFFFF;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l5;
$l7 = $l1;
$l8 = $l3;
C1615::f1615(($l2 + 16) & 0xFFFFFFFF, ($l8 + 8) & 0xFFFFFFFF);
do {
$t3 = $l2 + 20; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l5 === 0);
if ($t4) { break 1; }
$t5 = $l2 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = ((unpack('V', $__astroPHP_M, $t5)[1]) + 8) & 0xFFFFFFFF;
$l5 = __mul32($l5, 20);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
C10::f10($l0, $l1);
$l1 = ($l1 + 20) & 0xFFFFFFFF;
$l3 = ($l5 + 4294967276) & 0xFFFFFFFF;
$l5 = $l3;
$t6 = $l3;
if ($t6) { continue 1; }
break;
}
} while (false);
do {
do {
do {
do {
$t7 = $l8 + 24; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = ord($__astroPHP_M[$t7]);
if ($t8 === 0) { break 4; } elseif ($t8 === 1) { break 1; } elseif ($t8 === 2) { break 2; } elseif ($t8 === 3) { break 3; } else { break 4; }
} while (false);
$t9 = $l7 + 28; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l7 = unpack('V', $__astroPHP_M, $t9)[1];
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
do {
$t10 = $l2 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l1 === 0);
if ($t11) { break 1; }
$l5 = ($l1 << (5 & 31)) & 0xFFFFFFFF;
$t12 = $l2 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = ((unpack('V', $__astroPHP_M, $t12)[1]) + 20) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$l1 = $l1;
C14::f14($l0, ($l1 + 4294967284) & 0xFFFFFFFF);
do {
do {
do {
do {
$t13 = (($l1 + 4294967292) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ord($__astroPHP_M[$t13]);
if ($t14 === 0) { break 4; } elseif ($t14 === 1) { break 1; } elseif ($t14 === 2) { break 2; } elseif ($t14 === 3) { break 3; } else { break 4; }
} while (false);
$t15 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
C45::f45($l0, unpack('V', $__astroPHP_M, $t15)[1]);
break 3;
} while (false);
$t16 = $l1; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
C46::f46($l0, unpack('V', $__astroPHP_M, $t16)[1]);
break 2;
} while (false);
$t17 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l3 = unpack('V', $__astroPHP_M, $t17)[1];
C47::f47($l0, ($l3 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l3 + 16) & 0xFFFFFFFF);
} while (false);
$l3 = ($l5 + 4294967264) & 0xFFFFFFFF;
$l5 = $l3;
$l1 = ($l1 + 32) & 0xFFFFFFFF;
$t18 = $l3;
if ($t18) { continue 1; }
break;
}
} while (false);
$t19 = $l7 + 24; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ($l1 === 0);
if ($t20) { break 3; }
do {
do {
do {
$t21 = $l1 + 8; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$t22 = ord($__astroPHP_M[$t21]);
if ($t22 === 0) { break 6; } elseif ($t22 === 1) { break 1; } elseif ($t22 === 2) { break 2; } elseif ($t22 === 3) { break 3; } else { break 6; }
} while (false);
$t23 = $l1 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
C45::f45($l0, unpack('V', $__astroPHP_M, $t23)[1]);
break 5;
} while (false);
$t24 = $l1 + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
C46::f46($l0, unpack('V', $__astroPHP_M, $t24)[1]);
break 4;
} while (false);
$t25 = $l1 + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l1 = unpack('V', $__astroPHP_M, $t25)[1];
C47::f47($l0, ($l1 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l1 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
$t26 = $l7 + 28; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
C46::f46($l0, unpack('V', $__astroPHP_M, $t26)[1]);
break 2;
} while (false);
$t27 = $l7 + 28; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
C48::f48($l0, unpack('V', $__astroPHP_M, $t27)[1]);
} while (false);
do {
$t28 = $l8 + 32; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l1 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l1 === 0);
if ($t29) { break 1; }
C11::f11($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t30 = $l8 + 36; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l1 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = ($l1 === 0);
if ($t31) { break 1; }
C10::f10($l0, $l1);
} while (false);
$l5 = (int)(($l6 === $l4));
$l1 = ($l5) ? 0 : $l6;
$l5 = ($l6 + (($l5) ? 0 : 48)) & 0xFFFFFFFF;
$l3 = $l6;
$t32 = ($l6 !== $l4);
if ($t32) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
