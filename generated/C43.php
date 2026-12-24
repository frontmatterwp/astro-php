<?php
namespace AstroPHP\Internal\Generated;
final class C43 {
public static function f43($l0, $l1) {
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
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ord($__astroPHP_M[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } else { break 1; }
} while (false);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
do {
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l4 === 0);
if ($t4) { break 1; }
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = ((unpack('V', $__astroPHP_M, $t5)[1]) + 16) & 0xFFFFFFFF;
$l4 = __mul32($l4, 24);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
C11::f11($l0, ((unpack('V', $__astroPHP_M, $t6)[1]) + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l5 = ($l4 + 4294967272) & 0xFFFFFFFF;
$l4 = $l5;
$t7 = $l5;
if ($t7) { continue 1; }
break;
}
} while (false);
$t8 = $l3 + 24; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
C11::f11($l0, ((unpack('V', $__astroPHP_M, $t8)[1]) + 8) & 0xFFFFFFFF);
break 5;
} while (false);
C14::f14($l0, ($l3 + 8) & 0xFFFFFFFF);
$t9 = $l3 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l1 === 0);
if ($t10) { break 4; }
C11::f11($l0, ($l1 + 8) & 0xFFFFFFFF);
break 4;
} while (false);
do {
$t11 = $l3 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l1 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l1 === 0);
if ($t12) { break 1; }
C1615::f1615(($l2 + 16) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t13 = $l2 + 20; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l1 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l1 === 0);
if ($t14) { break 1; }
$l1 = __mul32($l1, 60);
$t15 = $l2 + 16; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = unpack('V', $__astroPHP_M, $t15)[1];
$l6 = ($l4 + 60) & 0xFFFFFFFF;
$l7 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l6;
$l5 = $l1;
do {
$l1 = $l7;
$t16 = $l1 + 36; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((ord($__astroPHP_M[$t16])) === 255);
if ($t17) { break 1; }
C11::f11($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
do {
$t18 = $l1 + 44; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = ((ord($__astroPHP_M[$t18])) === 255);
if ($t19) { break 1; }
C11::f11($l0, ($l1 + 44) & 0xFFFFFFFF);
} while (false);
$l8 = ($l5 + 4294967236) & 0xFFFFFFFF;
$l1 = $l8;
$l6 = ($l4 + 60) & 0xFFFFFFFF;
$l7 = (($l5 === 60)) ? 0 : $l4;
$t20 = $l8;
if ($t20) { continue 1; }
break;
}
} while (false);
do {
$t21 = $l3 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l1 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = ($l1 === 0);
if ($t22) { break 1; }
$t23 = $l1 + 16; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l1 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = ($l1 === 0);
if ($t24) { break 1; }
C11::f11($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t25 = $l3 + 16; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l1 = unpack('V', $__astroPHP_M, $t25)[1];
C21::f21($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t26 = $l1 + 24; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l1 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l1 === 0);
if ($t27) { break 1; }
C22::f22($l0, $l1);
} while (false);
$t28 = $l3 + 20; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l1 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l1 === 0);
if ($t29) { break 3; }
C11::f11($l0, ($l1 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t30 = $l3 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l1 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = ($l1 === 0);
if ($t31) { break 1; }
C1615::f1615(($l2 + 24) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t32 = $l2 + 28; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l4 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = ($l4 === 0);
if ($t33) { break 1; }
$t34 = $l2 + 24; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l5 = unpack('V', $__astroPHP_M, $t34)[1];
$l1 = ($l5 + 60) & 0xFFFFFFFF;
$l6 = __mul32($l4, 60);
$l7 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l6;
$l5 = $l1;
do {
$l1 = $l7;
$t35 = $l1 + 36; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = ((ord($__astroPHP_M[$t35])) === 255);
if ($t36) { break 1; }
C11::f11($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
do {
$t37 = $l1 + 44; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$t38 = ((ord($__astroPHP_M[$t37])) === 255);
if ($t38) { break 1; }
C11::f11($l0, ($l1 + 44) & 0xFFFFFFFF);
} while (false);
$l1 = ($l5 + 60) & 0xFFFFFFFF;
$l8 = ($l4 + 4294967236) & 0xFFFFFFFF;
$l6 = $l8;
$l7 = (($l4 === 60)) ? 0 : $l5;
$t39 = $l8;
if ($t39) { continue 1; }
break;
}
} while (false);
$t40 = $l3 + 12; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
C17::f17($l0, unpack('V', $__astroPHP_M, $t40)[1]);
$t41 = $l3 + 16; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l1 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = ($l1 === 0);
if ($t42) { break 2; }
C11::f11($l0, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
C23::f23($l0, $l3);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
