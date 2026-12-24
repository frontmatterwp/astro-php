<?php
namespace AstroPHP\Internal\Generated;
final class C35 {
public static function f35($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 112) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) + 4294967264) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 7; } elseif ($t2 === 7) { break 8; } elseif ($t2 === 8) { break 9; } else { break 1; }
} while (false);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 9; }
$l4 = __mul32($l1, 36);
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$l5 = ($l1 + 36) & 0xFFFFFFFF;
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l1;
$l7 = $l4;
$l1 = $l5;
C42::f42($l0, ($l1 + 4294967268) & 0xFFFFFFFF);
do {
$t6 = (($l1 + 4294967276) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l4 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l4 === 0);
if ($t7) { break 1; }
C11::f11($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t8 = $l6 + 20; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ((ord($__astroPHP_M[$t8])) === 255);
if ($t9) { break 1; }
C10::f10($l0, ($l6 + 20) & 0xFFFFFFFF);
} while (false);
$l6 = ($l7 + 4294967260) & 0xFFFFFFFF;
$l4 = $l6;
$l5 = ($l1 + 36) & 0xFFFFFFFF;
$l1 = (($l7 === 36)) ? 0 : $l1;
$t10 = $l6;
if ($t10) { continue 1; }
break 10;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C15::f15($l0, $l3, $l0);
break 8;
} while (false);
C9::f9($l0, $l3);
break 7;
} while (false);
do {
$t11 = $l3 + 36; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l1 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l1 === 0);
if ($t12) { break 1; }
C1615::f1615(($l2 + 16) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t13 = $l2 + 20; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l7 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l7 === 0);
if ($t14) { break 1; }
$t15 = $l2 + 16; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l6 = unpack('V', $__astroPHP_M, $t15)[1];
$l1 = ($l6 + 60) & 0xFFFFFFFF;
$l4 = __mul32($l7, 60);
$l5 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l4;
$l6 = $l1;
do {
$l1 = $l5;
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
$l1 = ($l6 + 60) & 0xFFFFFFFF;
$l8 = ($l7 + 4294967236) & 0xFFFFFFFF;
$l4 = $l8;
$l5 = (($l7 === 60)) ? 0 : $l6;
$t20 = $l8;
if ($t20) { continue 1; }
break;
}
} while (false);
C11::f11($l0, ($l3 + 40) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$t21 = $l3 + 36; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l1 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = ($l1 === 0);
if ($t22) { break 1; }
C1615::f1615(($l2 + 48) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t23 = $l2 + 52; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l7 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = ($l7 === 0);
if ($t24) { break 1; }
$t25 = $l2 + 48; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l6 = unpack('V', $__astroPHP_M, $t25)[1];
$l1 = ($l6 + 60) & 0xFFFFFFFF;
$l4 = __mul32($l7, 60);
$l5 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l4;
$l6 = $l1;
do {
$l1 = $l5;
$t26 = $l1 + 36; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = ((ord($__astroPHP_M[$t26])) === 255);
if ($t27) { break 1; }
C11::f11($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
do {
$t28 = $l1 + 44; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = ((ord($__astroPHP_M[$t28])) === 255);
if ($t29) { break 1; }
C11::f11($l0, ($l1 + 44) & 0xFFFFFFFF);
} while (false);
$l1 = ($l6 + 60) & 0xFFFFFFFF;
$l8 = ($l7 + 4294967236) & 0xFFFFFFFF;
$l4 = $l8;
$l5 = (($l7 === 60)) ? 0 : $l6;
$t30 = $l8;
if ($t30) { continue 1; }
break;
}
} while (false);
C1615::f1615(($l2 + 40) & 0xFFFFFFFF, ($l3 + 40) & 0xFFFFFFFF);
do {
$t31 = $l2 + 44; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l1 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = ($l1 === 0);
if ($t32) { break 1; }
$t33 = $l2 + 40; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l7 = unpack('V', $__astroPHP_M, $t33)[1];
$l5 = ($l7 + (__mul32($l1, 24))) & 0xFFFFFFFF;
$l1 = ($l7 + 24) & 0xFFFFFFFF;
$l7 = $l7;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l1;
$l1 = $l7;
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t34 = $l1 + 16; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l1 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = ($l1 === 0);
if ($t35) { break 1; }
C1615::f1615(($l2 + 32) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t36 = $l2 + 36; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l1 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = ($l1 === 0);
if ($t37) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t38 = $l2 + 32; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l7 = unpack('V', $__astroPHP_M, $t38)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
C11::f11($l0, $l7);
$l6 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l6;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$t39 = $l6;
if ($t39) { continue 1; }
break;
}
} while (false);
$l1 = ($l4 + ((($l4 === $l5)) ? 0 : 24)) & 0xFFFFFFFF;
$l7 = $l4;
$t40 = ($l4 !== $l5);
if ($t40) { continue 1; }
break;
}
} while (false);
$t41 = $l3 + 56; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
C1615::f1615(($l2 + 24) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t41)[1]) + 8) & 0xFFFFFFFF);
$t42 = $l2 + 28; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l1 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = ($l1 === 0);
if ($t43) { break 5; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t44 = $l2 + 24; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l7 = unpack('V', $__astroPHP_M, $t44)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
C43::f43($l0, $l7);
$l6 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l6;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$t45 = $l6;
if ($t45) { continue 1; }
break 6;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1615::f1615(($l2 + 72) & 0xFFFFFFFF, ($l3 + 44) & 0xFFFFFFFF);
$t46 = $l2 + 76; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l7 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = ($l7 === 0);
if ($t47) { break 4; }
$t48 = $l2 + 72; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l1 = unpack('V', $__astroPHP_M, $t48)[1];
$l3 = ($l1 + (__mul32($l7, 28))) & 0xFFFFFFFF;
$l7 = $l1;
$l6 = ($l1 + 28) & 0xFFFFFFFF;
$l8 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l6;
$l5 = $l7;
do {
$l1 = $l8;
$t49 = $l1 + 8; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$t50 = ((ord($__astroPHP_M[$t49])) !== 3);
if ($t50) { break 1; }
$t51 = $l1 + 12; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l1 = unpack('V', $__astroPHP_M, $t51)[1];
C1615::f1615(($l2 + 64) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
C1615::f1615(($l2 + 56) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t52 = $l2 + 60; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l1 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = ($l1 === 0);
if ($t53) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t54 = $l2 + 56; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l7 = unpack('V', $__astroPHP_M, $t54)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
C10::f10($l0, $l7);
$l6 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l6;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$t55 = $l6;
if ($t55) { continue 1; }
break;
}
} while (false);
do {
$t56 = $l5 + 16; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$t57 = ((ord($__astroPHP_M[$t56])) === 255);
if ($t57) { break 1; }
C10::f10($l0, ($l5 + 16) & 0xFFFFFFFF);
} while (false);
$l1 = (int)(($l4 === $l3));
$l7 = ($l1) ? 0 : $l4;
$l6 = ($l4 + (($l1) ? 0 : 28)) & 0xFFFFFFFF;
$l8 = $l4;
$t58 = ($l1 === 0);
if ($t58) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l3 + 44) & 0xFFFFFFFF;
do {
$t59 = $l3 + 44; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$t60 = ((ord($__astroPHP_M[$t59])) === 2);
if ($t60) { break 1; }
$t61 = C1580::f1580($l1);
} while (false);
$t62 = $l1; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$l1 = ord($__astroPHP_M[$t62]);
$t63 = ($l1 === 2);
if ($t63) { break 3; }
$t64 = $l3 + 48; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l7 = unpack('V', $__astroPHP_M, $t64)[1];
do {
$t65 = (($l1 & 1) === 0);
if ($t65) { break 1; }
C1615::f1615(($l2 + 88) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
C1615::f1615(($l2 + 80) & 0xFFFFFFFF, ($l7 + 24) & 0xFFFFFFFF);
$t66 = $l2 + 84; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l1 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = ($l1 === 0);
if ($t67) { break 4; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t68 = $l2 + 80; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l7 = unpack('V', $__astroPHP_M, $t68)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
C13::f13($l0, $l7);
$l6 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l6;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$t69 = $l6;
if ($t69) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C44::f44($l0, $l7);
break 3;
} while (false);
C1615::f1615(($l2 + 104) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
C1615::f1615(($l2 + 96) & 0xFFFFFFFF, ($l3 + 40) & 0xFFFFFFFF);
$t70 = $l2 + 100; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l1 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = ($l1 === 0);
if ($t71) { break 2; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t72 = $l2 + 96; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l7 = unpack('V', $__astroPHP_M, $t72)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
C13::f13($l0, $l7);
$l6 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l6;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$t73 = $l6;
if ($t73) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t74 = $l3 + 36; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$t75 = ((ord($__astroPHP_M[$t74])) !== 2);
if ($t75) { break 1; }
$t76 = $l3 + 40; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
C12::f12(((unpack('V', $__astroPHP_M, $t76)[1]) + 8) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l2 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
