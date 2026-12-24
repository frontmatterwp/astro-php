<?php
namespace AstroPHP\Internal\Generated;
final class C17 {
public static function f17($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
C1615::f1615(($l2 + 40) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l2 + 44; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l2 + 40; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$l5 = ($l4 + (__mul32($l3, 48))) & 0xFFFFFFFF;
$l3 = $l4;
$l6 = ($l4 + 48) & 0xFFFFFFFF;
$l4 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l6;
$l8 = $l3;
$l9 = $l4;
C1615::f1615(($l2 + 32) & 0xFFFFFFFF, ($l9 + 8) & 0xFFFFFFFF);
do {
$t3 = $l2 + 36; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l6 === 0);
if ($t4) { break 1; }
$t5 = $l2 + 32; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = ((unpack('V', $__astroPHP_M, $t5)[1]) + 8) & 0xFFFFFFFF;
$l6 = __mul32($l6, 20);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C10::f10($l0, $l3);
$l3 = ($l3 + 20) & 0xFFFFFFFF;
$l4 = ($l6 + 4294967276) & 0xFFFFFFFF;
$l6 = $l4;
$t6 = $l4;
if ($t6) { continue 1; }
break;
}
} while (false);
do {
do {
do {
do {
$t7 = $l9 + 24; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = ord($__astroPHP_M[$t7]);
if ($t8 === 0) { break 4; } elseif ($t8 === 1) { break 1; } elseif ($t8 === 2) { break 2; } elseif ($t8 === 3) { break 3; } else { break 4; }
} while (false);
$t9 = $l8 + 28; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l8 = unpack('V', $__astroPHP_M, $t9)[1];
C1615::f1615(($l2 + 24) & 0xFFFFFFFF, ($l8 + 8) & 0xFFFFFFFF);
do {
$t10 = $l2 + 28; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l3 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l3 === 0);
if ($t11) { break 1; }
$l6 = ($l3 << (5 & 31)) & 0xFFFFFFFF;
$t12 = $l2 + 24; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = ((unpack('V', $__astroPHP_M, $t12)[1]) + 20) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$l3 = $l3;
C14::f14($l0, ($l3 + 4294967284) & 0xFFFFFFFF);
do {
do {
do {
do {
$t13 = (($l3 + 4294967292) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ord($__astroPHP_M[$t13]);
if ($t14 === 0) { break 4; } elseif ($t14 === 1) { break 1; } elseif ($t14 === 2) { break 2; } elseif ($t14 === 3) { break 3; } else { break 4; }
} while (false);
$t15 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
C45::f45($l0, unpack('V', $__astroPHP_M, $t15)[1]);
break 3;
} while (false);
$t16 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
C46::f46($l0, unpack('V', $__astroPHP_M, $t16)[1]);
break 2;
} while (false);
$t17 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l4 = unpack('V', $__astroPHP_M, $t17)[1];
C47::f47($l0, ($l4 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l4 + 16) & 0xFFFFFFFF);
} while (false);
$l4 = ($l6 + 4294967264) & 0xFFFFFFFF;
$l6 = $l4;
$l3 = ($l3 + 32) & 0xFFFFFFFF;
$t18 = $l4;
if ($t18) { continue 1; }
break;
}
} while (false);
$t19 = $l8 + 24; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l3 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ($l3 === 0);
if ($t20) { break 3; }
do {
do {
do {
$t21 = $l3 + 8; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$t22 = ord($__astroPHP_M[$t21]);
if ($t22 === 0) { break 6; } elseif ($t22 === 1) { break 1; } elseif ($t22 === 2) { break 2; } elseif ($t22 === 3) { break 3; } else { break 6; }
} while (false);
$t23 = $l3 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l8 = unpack('V', $__astroPHP_M, $t23)[1];
C1615::f1615(($l2 + 16) & 0xFFFFFFFF, ($l8 + 8) & 0xFFFFFFFF);
do {
$t24 = $l2 + 20; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l6 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l6 === 0);
if ($t25) { break 1; }
$t26 = $l2 + 16; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l3 = ((unpack('V', $__astroPHP_M, $t26)[1]) + 8) & 0xFFFFFFFF;
$l6 = ($l6 << (5 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C14::f14($l0, $l3);
C47::f47($l0, ($l3 + 8) & 0xFFFFFFFF);
$l3 = ($l3 + 32) & 0xFFFFFFFF;
$l4 = ($l6 + 4294967264) & 0xFFFFFFFF;
$l6 = $l4;
$t27 = $l4;
if ($t27) { continue 1; }
break;
}
} while (false);
$t28 = $l8 + 24; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l3 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l3 === 0);
if ($t29) { break 5; }
C47::f47($l0, ($l3 + 8) & 0xFFFFFFFF);
break 5;
} while (false);
$t30 = $l3 + 12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
C46::f46($l0, unpack('V', $__astroPHP_M, $t30)[1]);
break 4;
} while (false);
$t31 = $l3 + 12; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l3 = unpack('V', $__astroPHP_M, $t31)[1];
C47::f47($l0, ($l3 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l3 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
$t32 = $l8 + 28; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
C46::f46($l0, unpack('V', $__astroPHP_M, $t32)[1]);
break 2;
} while (false);
$t33 = $l8 + 28; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
C48::f48($l0, unpack('V', $__astroPHP_M, $t33)[1]);
} while (false);
do {
$t34 = $l9 + 32; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l3 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = ($l3 === 0);
if ($t35) { break 1; }
C11::f11($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t36 = $l9 + 36; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l3 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = ($l3 === 0);
if ($t37) { break 1; }
C10::f10($l0, $l3);
} while (false);
$l6 = (int)(($l7 === $l5));
$l3 = ($l6) ? 0 : $l7;
$l6 = ($l7 + (($l6) ? 0 : 48)) & 0xFFFFFFFF;
$l4 = $l7;
$t38 = ($l7 !== $l5);
if ($t38) { continue 1; }
break;
}
} while (false);
do {
$t39 = $l1 + 24; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l7 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = ($l7 === 0);
if ($t40) { break 1; }
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
do {
$t41 = $l2 + 12; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l6 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = ($l6 === 0);
if ($t42) { break 1; }
$t43 = $l2 + 8; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l3 = ((unpack('V', $__astroPHP_M, $t43)[1]) + 8) & 0xFFFFFFFF;
$l6 = __mul32($l6, 20);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C10::f10($l0, $l3);
$l3 = ($l3 + 20) & 0xFFFFFFFF;
$l4 = ($l6 + 4294967276) & 0xFFFFFFFF;
$l6 = $l4;
$t44 = $l4;
if ($t44) { continue 1; }
break;
}
} while (false);
do {
do {
do {
do {
$t45 = $l7 + 32; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$t46 = ord($__astroPHP_M[$t45]);
if ($t46 === 0) { break 4; } elseif ($t46 === 1) { break 1; } elseif ($t46 === 2) { break 2; } elseif ($t46 === 3) { break 3; } else { break 4; }
} while (false);
$t47 = $l7 + 36; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l9 = unpack('V', $__astroPHP_M, $t47)[1];
C1615::f1615($l2, ($l9 + 8) & 0xFFFFFFFF);
do {
$t48 = $l2 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l6 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = ($l6 === 0);
if ($t49) { break 1; }
$t50 = $l2; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l3 = ((unpack('V', $__astroPHP_M, $t50)[1]) + 8) & 0xFFFFFFFF;
$l6 = ($l6 << (5 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C14::f14($l0, $l3);
C47::f47($l0, ($l3 + 8) & 0xFFFFFFFF);
$l3 = ($l3 + 32) & 0xFFFFFFFF;
$l4 = ($l6 + 4294967264) & 0xFFFFFFFF;
$l6 = $l4;
$t51 = $l4;
if ($t51) { continue 1; }
break;
}
} while (false);
$t52 = $l9 + 24; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l3 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = ($l3 === 0);
if ($t53) { break 3; }
C47::f47($l0, ($l3 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
$t54 = $l7 + 36; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
C46::f46($l0, unpack('V', $__astroPHP_M, $t54)[1]);
break 2;
} while (false);
$t55 = $l7 + 36; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l3 = unpack('V', $__astroPHP_M, $t55)[1];
C47::f47($l0, ($l3 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l3 + 16) & 0xFFFFFFFF);
} while (false);
$t56 = $l7 + 44; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l3 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = ($l3 === 0);
if ($t57) { break 1; }
C11::f11($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
