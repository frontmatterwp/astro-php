<?php
namespace AstroPHP\Internal\Generated;
final class C9 {
public static function f9($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
C1615::f1615(($l2 + 88) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l2 + 92; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l2 + 88; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = ((unpack('V', $__astroPHP_M, $t2)[1]) + 8) & 0xFFFFFFFF;
$l3 = __mul32($l3, 20);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C10::f10($l0, $l4);
$l4 = ($l4 + 20) & 0xFFFFFFFF;
$l5 = ($l3 + 4294967276) & 0xFFFFFFFF;
$l3 = $l5;
$t3 = $l5;
if ($t3) { continue 1; }
break;
}
} while (false);
do {
$t4 = $l1 + 52; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l4 === 0);
if ($t5) { break 1; }
C1615::f1615(($l2 + 80) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$t6 = $l2 + 84; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l3 === 0);
if ($t7) { break 1; }
$t8 = $l2 + 80; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
$l4 = ($l5 + 60) & 0xFFFFFFFF;
$l6 = __mul32($l3, 60);
$l7 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l6;
$l5 = $l4;
do {
$l4 = $l7;
$t9 = $l4 + 36; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ((ord($__astroPHP_M[$t9])) === 255);
if ($t10) { break 1; }
C11::f11($l0, ($l4 + 36) & 0xFFFFFFFF);
} while (false);
do {
$t11 = $l4 + 44; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ((ord($__astroPHP_M[$t11])) === 255);
if ($t12) { break 1; }
C11::f11($l0, ($l4 + 44) & 0xFFFFFFFF);
} while (false);
$l4 = ($l5 + 60) & 0xFFFFFFFF;
$l8 = ($l3 + 4294967236) & 0xFFFFFFFF;
$l6 = $l8;
$l7 = (($l3 === 60)) ? 0 : $l5;
$t13 = $l8;
if ($t13) { continue 1; }
break;
}
} while (false);
do {
$t14 = $l1 + 56; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = ((ord($__astroPHP_M[$t14])) === 255);
if ($t15) { break 1; }
C10::f10($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t16 = $l1 + 64; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l4 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l4 === 0);
if ($t17) { break 1; }
C1615::f1615(($l2 + 72) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$t18 = $l2 + 76; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l4 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l4 === 0);
if ($t19) { break 1; }
$l4 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
$t20 = $l2 + 72; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l3 = unpack('V', $__astroPHP_M, $t20)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C11::f11($l0, $l3);
$l5 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l4 = $l5;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t21 = $l5;
if ($t21) { continue 1; }
break;
}
} while (false);
C1615::f1615(($l2 + 64) & 0xFFFFFFFF, ($l1 + 68) & 0xFFFFFFFF);
do {
$t22 = $l2 + 68; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l4 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = ($l4 === 0);
if ($t23) { break 1; }
$t24 = $l2 + 64; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l3 = unpack('V', $__astroPHP_M, $t24)[1];
$l7 = ($l3 + (__mul32($l4, 24))) & 0xFFFFFFFF;
$l4 = ($l3 + 24) & 0xFFFFFFFF;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l4;
$l4 = $l3;
C12::f12(($l4 + 8) & 0xFFFFFFFF);
do {
$t25 = $l4 + 16; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l4 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = ($l4 === 0);
if ($t26) { break 1; }
C1615::f1615(($l2 + 56) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$t27 = $l2 + 60; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l4 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = ($l4 === 0);
if ($t28) { break 1; }
$l4 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
$t29 = $l2 + 56; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l3 = unpack('V', $__astroPHP_M, $t29)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C11::f11($l0, $l3);
$l5 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l4 = $l5;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t30 = $l5;
if ($t30) { continue 1; }
break;
}
} while (false);
$l4 = ($l6 + ((($l6 === $l7)) ? 0 : 24)) & 0xFFFFFFFF;
$l3 = $l6;
$t31 = ($l6 !== $l7);
if ($t31) { continue 1; }
break;
}
} while (false);
$t32 = $l1 + 84; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
C1615::f1615(($l2 + 48) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t32)[1]) + 8) & 0xFFFFFFFF);
do {
$t33 = $l2 + 52; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l4 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = ($l4 === 0);
if ($t34) { break 1; }
$t35 = $l2 + 48; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l3 = unpack('V', $__astroPHP_M, $t35)[1];
$l8 = ($l3 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = ($l3 + 8) & 0xFFFFFFFF;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l4;
$l4 = $l3;
$t36 = $l4 + 4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l7 = unpack('V', $__astroPHP_M, $t36)[1];
$l3 = ($l7 + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
$t37 = $l4; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$t38 = ord($__astroPHP_M[$t37]);
if ($t38 === 0) { break 1; } elseif ($t38 === 1) { break 2; } elseif ($t38 === 2) { break 3; } elseif ($t38 === 3) { break 4; } elseif ($t38 === 4) { break 5; } else { break 1; }
} while (false);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, $l3);
$t39 = $l2 + 12; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l4 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = ($l4 === 0);
if ($t40) { break 5; }
$l4 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
$t41 = $l2 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l3 = unpack('V', $__astroPHP_M, $t41)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C13::f13($l0, $l3);
$l5 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l4 = $l5;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t42 = $l5;
if ($t42) { continue 1; }
break 6;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1615::f1615(($l2 + 16) & 0xFFFFFFFF, $l3);
do {
$t43 = $l2 + 20; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l3 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ($l3 === 0);
if ($t44) { break 1; }
$t45 = $l2 + 16; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l4 = ((unpack('V', $__astroPHP_M, $t45)[1]) + 8) & 0xFFFFFFFF;
$l3 = __mul32($l3, 20);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C10::f10($l0, $l4);
$l4 = ($l4 + 20) & 0xFFFFFFFF;
$l5 = ($l3 + 4294967276) & 0xFFFFFFFF;
$l3 = $l5;
$t46 = $l5;
if ($t46) { continue 1; }
break;
}
} while (false);
C14::f14($l0, ($l7 + 24) & 0xFFFFFFFF);
$t47 = $l7 + 32; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
C15::f15($l0, unpack('V', $__astroPHP_M, $t47)[1], $l0);
break 4;
} while (false);
C1615::f1615(($l2 + 24) & 0xFFFFFFFF, $l3);
do {
$t48 = $l2 + 28; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l3 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = ($l3 === 0);
if ($t49) { break 1; }
$t50 = $l2 + 24; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l4 = ((unpack('V', $__astroPHP_M, $t50)[1]) + 8) & 0xFFFFFFFF;
$l3 = __mul32($l3, 20);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C10::f10($l0, $l4);
$l4 = ($l4 + 20) & 0xFFFFFFFF;
$l5 = ($l3 + 4294967276) & 0xFFFFFFFF;
$l3 = $l5;
$t51 = $l5;
if ($t51) { continue 1; }
break;
}
} while (false);
C14::f14($l0, ($l7 + 24) & 0xFFFFFFFF);
do {
$t52 = $l7 + 32; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l4 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = ($l4 === 0);
if ($t53) { break 1; }
C11::f11($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t54 = $l7 + 36; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$t55 = ((ord($__astroPHP_M[$t54])) === 255);
if ($t55) { break 3; }
C10::f10($l0, ($l7 + 36) & 0xFFFFFFFF);
break 3;
} while (false);
C1615::f1615(($l2 + 32) & 0xFFFFFFFF, $l3);
do {
$t56 = $l2 + 36; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l3 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = ($l3 === 0);
if ($t57) { break 1; }
$t58 = $l2 + 32; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l4 = ((unpack('V', $__astroPHP_M, $t58)[1]) + 8) & 0xFFFFFFFF;
$l3 = __mul32($l3, 20);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C10::f10($l0, $l4);
$l4 = ($l4 + 20) & 0xFFFFFFFF;
$l5 = ($l3 + 4294967276) & 0xFFFFFFFF;
$l3 = $l5;
$t59 = $l5;
if ($t59) { continue 1; }
break;
}
} while (false);
C14::f14($l0, ($l7 + 24) & 0xFFFFFFFF);
do {
$t60 = $l7 + 32; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l4 = unpack('V', $__astroPHP_M, $t60)[1];
$t61 = ($l4 === 0);
if ($t61) { break 1; }
C11::f11($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t62 = $l7 + 36; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$t63 = ((ord($__astroPHP_M[$t62])) === 255);
if ($t63) { break 2; }
C10::f10($l0, ($l7 + 36) & 0xFFFFFFFF);
break 2;
} while (false);
C1615::f1615(($l2 + 40) & 0xFFFFFFFF, $l3);
do {
$t64 = $l2 + 44; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l3 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = ($l3 === 0);
if ($t65) { break 1; }
$t66 = $l2 + 40; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l4 = ((unpack('V', $__astroPHP_M, $t66)[1]) + 16) & 0xFFFFFFFF;
$l3 = __mul32($l3, 24);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$t67 = $l4; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
C11::f11($l0, ((unpack('V', $__astroPHP_M, $t67)[1]) + 8) & 0xFFFFFFFF);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l5 = ($l3 + 4294967272) & 0xFFFFFFFF;
$l3 = $l5;
$t68 = $l5;
if ($t68) { continue 1; }
break;
}
} while (false);
$t69 = $l7 + 24; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
C11::f11($l0, ((unpack('V', $__astroPHP_M, $t69)[1]) + 8) & 0xFFFFFFFF);
} while (false);
$l4 = ($l6 + ((($l6 === $l8)) ? 0 : 8)) & 0xFFFFFFFF;
$l3 = $l6;
$t70 = ($l6 !== $l8);
if ($t70) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
