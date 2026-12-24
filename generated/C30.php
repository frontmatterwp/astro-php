<?php
namespace AstroPHP\Internal\Generated;
final class C30 {
public static function f30($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$l4 = ($l3 + (__mul32($l1, 36))) & 0xFFFFFFFF;
$l1 = $l3;
$l5 = ($l3 + 36) & 0xFFFFFFFF;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l5;
$l7 = $l1;
do {
do {
do {
do {
$l8 = $l3;
$t3 = $l8 + 8; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ord($__astroPHP_M[$t3]);
if ($t4 === 0) { break 4; } elseif ($t4 === 1) { break 1; } elseif ($t4 === 2) { break 2; } elseif ($t4 === 3) { break 3; } else { break 4; }
} while (false);
$t5 = $l7 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l9 = unpack('V', $__astroPHP_M, $t5)[1];
C1615::f1615($l2, ($l9 + 8) & 0xFFFFFFFF);
do {
$t6 = $l2 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l1 === 0);
if ($t7) { break 1; }
$l5 = ($l1 << (5 & 31)) & 0xFFFFFFFF;
$t8 = $l2; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = ((unpack('V', $__astroPHP_M, $t8)[1]) + 20) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$l1 = $l1;
C14::f14($l0, ($l1 + 4294967284) & 0xFFFFFFFF);
do {
do {
do {
do {
$t9 = (($l1 + 4294967292) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ord($__astroPHP_M[$t9]);
if ($t10 === 0) { break 4; } elseif ($t10 === 1) { break 1; } elseif ($t10 === 2) { break 2; } elseif ($t10 === 3) { break 3; } else { break 4; }
} while (false);
$t11 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
C45::f45($l0, unpack('V', $__astroPHP_M, $t11)[1]);
break 3;
} while (false);
$t12 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
C46::f46($l0, unpack('V', $__astroPHP_M, $t12)[1]);
break 2;
} while (false);
$t13 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l3 = unpack('V', $__astroPHP_M, $t13)[1];
C47::f47($l0, ($l3 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l3 + 16) & 0xFFFFFFFF);
} while (false);
$l3 = ($l5 + 4294967264) & 0xFFFFFFFF;
$l5 = $l3;
$l1 = ($l1 + 32) & 0xFFFFFFFF;
$t14 = $l3;
if ($t14) { continue 1; }
break;
}
} while (false);
$t15 = $l9 + 24; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l1 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l1 === 0);
if ($t16) { break 3; }
do {
do {
do {
$t17 = $l1 + 8; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = ord($__astroPHP_M[$t17]);
if ($t18 === 0) { break 6; } elseif ($t18 === 1) { break 1; } elseif ($t18 === 2) { break 2; } elseif ($t18 === 3) { break 3; } else { break 6; }
} while (false);
$t19 = $l1 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
C45::f45($l0, unpack('V', $__astroPHP_M, $t19)[1]);
break 5;
} while (false);
$t20 = $l1 + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
C46::f46($l0, unpack('V', $__astroPHP_M, $t20)[1]);
break 4;
} while (false);
$t21 = $l1 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l1 = unpack('V', $__astroPHP_M, $t21)[1];
C47::f47($l0, ($l1 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l1 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
$t22 = $l7 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
C46::f46($l0, unpack('V', $__astroPHP_M, $t22)[1]);
break 2;
} while (false);
$t23 = $l7 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
C48::f48($l0, unpack('V', $__astroPHP_M, $t23)[1]);
} while (false);
do {
$t24 = $l8 + 16; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l1 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l1 === 0);
if ($t25) { break 1; }
C11::f11($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t26 = $l7 + 20; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = ((ord($__astroPHP_M[$t26])) === 255);
if ($t27) { break 1; }
C10::f10($l0, ($l7 + 20) & 0xFFFFFFFF);
} while (false);
$l5 = (int)(($l6 === $l4));
$l1 = ($l5) ? 0 : $l6;
$l5 = ($l6 + (($l5) ? 0 : 36)) & 0xFFFFFFFF;
$l3 = $l6;
$t28 = ($l6 !== $l4);
if ($t28) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
