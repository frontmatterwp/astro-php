<?php
namespace AstroPHP\Internal\Generated;
final class C11 {
public static function f11($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l1 = $l1;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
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
do {
do {
do {
$l1 = $l1;
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 26; } elseif ($t1 === 1) { break 26; } elseif ($t1 === 2) { break 26; } elseif ($t1 === 3) { break 26; } elseif ($t1 === 4) { break 26; } elseif ($t1 === 5) { break 26; } elseif ($t1 === 6) { break 26; } elseif ($t1 === 7) { break 26; } elseif ($t1 === 8) { break 26; } elseif ($t1 === 9) { break 26; } elseif ($t1 === 10) { break 26; } elseif ($t1 === 11) { break 26; } elseif ($t1 === 12) { break 26; } elseif ($t1 === 13) { break 26; } elseif ($t1 === 14) { break 2; } elseif ($t1 === 15) { break 3; } elseif ($t1 === 16) { break 4; } elseif ($t1 === 17) { break 5; } elseif ($t1 === 18) { break 6; } elseif ($t1 === 19) { break 7; } elseif ($t1 === 20) { break 8; } elseif ($t1 === 21) { break 9; } elseif ($t1 === 22) { break 10; } elseif ($t1 === 23) { break 11; } elseif ($t1 === 24) { break 12; } elseif ($t1 === 25) { break 1; } elseif ($t1 === 26) { break 13; } elseif ($t1 === 27) { break 14; } elseif ($t1 === 28) { break 15; } elseif ($t1 === 29) { break 16; } elseif ($t1 === 30) { break 17; } elseif ($t1 === 31) { break 18; } elseif ($t1 === 32) { break 19; } elseif ($t1 === 33) { break 20; } elseif ($t1 === 34) { break 21; } elseif ($t1 === 35) { break 22; } elseif ($t1 === 36) { break 23; } elseif ($t1 === 37) { break 26; } else { break 26; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = ((unpack('V', $__astroPHP_M, $t2)[1]) + 8) & 0xFFFFFFFF;
continue 22;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
C11::f11($l0, ($l1 + 8) & 0xFFFFFFFF);
C11::f11($l0, ($l1 + 16) & 0xFFFFFFFF);
C11::f11($l0, ($l1 + 24) & 0xFFFFFFFF);
$l1 = ($l1 + 32) & 0xFFFFFFFF;
continue 21;
} while (false);
do {
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l3 === 0);
if ($t6) { break 1; }
C16::f16($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$t7 = $l1 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
C17::f17($l0, unpack('V', $__astroPHP_M, $t7)[1]);
$t8 = $l1 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = ((unpack('V', $__astroPHP_M, $t8)[1]) + 8) & 0xFFFFFFFF;
continue 20;
} while (false);
do {
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l3 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l3 === 0);
if ($t11) { break 1; }
C16::f16($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t12 = $l1 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l3 === 0);
if ($t13) { break 1; }
$t14 = $l3 + 16; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ($l3 === 0);
if ($t15) { break 1; }
C11::f11($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$t16 = $l1 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
C17::f17($l0, unpack('V', $__astroPHP_M, $t16)[1]);
$t17 = $l1 + 20; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l1 = ((unpack('V', $__astroPHP_M, $t17)[1]) + 8) & 0xFFFFFFFF;
continue 19;
} while (false);
do {
$t18 = $l1 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l1 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l1 + 40; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l3 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ($l3 === 0);
if ($t20) { break 1; }
C18::f18($l0, $l3);
} while (false);
do {
$t21 = $l1 + 44; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$t22 = ((ord($__astroPHP_M[$t21])) === 2);
if ($t22) { break 1; }
C12::f12(($l1 + 44) & 0xFFFFFFFF);
} while (false);
$t23 = $l1 + 52; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l1 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = ($l1 === 0);
if ($t24) { break 20; }
C19::f19($l0, $l1);
break 20;
} while (false);
$t25 = $l1 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l1 = unpack('V', $__astroPHP_M, $t25)[1];
C11::f11($l0, ($l1 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 17;
} while (false);
do {
$t26 = $l1 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = (unpack('V', $__astroPHP_M, $t26)[1]) + 8; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l3 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l3 + 36; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = ((ord($__astroPHP_M[$t28])) === 255);
if ($t29) { break 1; }
C11::f11($l0, ($l3 + 36) & 0xFFFFFFFF);
} while (false);
$l1 = ($l3 + 44) & 0xFFFFFFFF;
$t30 = $l3 + 44; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$t31 = ((ord($__astroPHP_M[$t30])) !== 255);
if ($t31) { continue 16; }
break 18;
} while (false);
$t32 = $l1 + 4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
C1615::f1615($l2, ((unpack('V', $__astroPHP_M, $t32)[1]) + 8) & 0xFFFFFFFF);
$t33 = $l2 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l1 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = ($l1 === 0);
if ($t34) { break 17; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t35 = $l2; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l3 = unpack('V', $__astroPHP_M, $t35)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C11::f11($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t36 = $l4;
if ($t36) { continue 1; }
break 18;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t37 = $l1 + 4; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l1 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l1 + 8; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$l3 = ord($__astroPHP_M[$t38]);
$t39 = ($l3 < 4);
if ($t39) { break 16; }
do {
$t40 = ($l3 + 4294967292) & 0xFFFFFFFF;
if ($t40 === 0) { break 16; } elseif ($t40 === 1) { break 1; } else { break 16; }
} while (false);
$t41 = $l1 + 12; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
C10::f10($l0, ((unpack('V', $__astroPHP_M, $t41)[1]) + 8) & 0xFFFFFFFF);
break 16;
} while (false);
$t42 = $l1 + 4; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l3 = unpack('V', $__astroPHP_M, $t42)[1];
C11::f11($l0, ($l3 + 36) & 0xFFFFFFFF);
do {
$t43 = $l3 + 44; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$t44 = ((ord($__astroPHP_M[$t43])) === 255);
if ($t44) { break 1; }
C11::f11($l0, ($l3 + 44) & 0xFFFFFFFF);
} while (false);
$l1 = ($l3 + 52) & 0xFFFFFFFF;
$t45 = $l3 + 52; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$t46 = ((ord($__astroPHP_M[$t45])) !== 255);
if ($t46) { continue 13; }
break 15;
} while (false);
$t47 = $l1 + 4; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
C20::f20($l0, ((unpack('V', $__astroPHP_M, $t47)[1]) + 32) & 0xFFFFFFFF);
break 14;
} while (false);
$t48 = $l1 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l1 = unpack('V', $__astroPHP_M, $t48)[1];
C1615::f1615(($l2 + 24) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
C1615::f1615(($l2 + 16) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t49 = $l2 + 20; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l1 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = ($l1 === 0);
if ($t50) { break 13; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t51 = $l2 + 16; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l3 = unpack('V', $__astroPHP_M, $t51)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C11::f11($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t52 = $l4;
if ($t52) { continue 1; }
break 14;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t53 = $l1 + 4; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
C1615::f1615(($l2 + 32) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t53)[1]) + 8) & 0xFFFFFFFF);
$t54 = $l2 + 36; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l1 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = ($l1 === 0);
if ($t55) { break 12; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t56 = $l2 + 32; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l3 = unpack('V', $__astroPHP_M, $t56)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C20::f20($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t57 = $l4;
if ($t57) { continue 1; }
break 13;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t58 = $l1 + 4; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
C1615::f1615(($l2 + 64) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t58)[1]) + 8) & 0xFFFFFFFF);
$t59 = $l2 + 68; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l1 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = ($l1 === 0);
if ($t60) { break 11; }
$t61 = $l2 + 64; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l3 = unpack('V', $__astroPHP_M, $t61)[1];
$l5 = ($l3 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = ($l3 + 8) & 0xFFFFFFFF;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l1;
$l1 = $l3;
$t62 = $l1 + 4; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l7 = unpack('V', $__astroPHP_M, $t62)[1];
do {
do {
do {
do {
do {
do {
$t63 = $l1; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$t64 = ord($__astroPHP_M[$t63]);
if ($t64 === 0) { break 1; } elseif ($t64 === 1) { break 2; } elseif ($t64 === 2) { break 3; } elseif ($t64 === 3) { break 4; } elseif ($t64 === 4) { break 5; } else { break 1; }
} while (false);
C1615::f1615(($l2 + 40) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
do {
$t65 = $l2 + 44; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l3 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = ($l3 === 0);
if ($t66) { break 1; }
$t67 = $l2 + 40; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l1 = ((unpack('V', $__astroPHP_M, $t67)[1]) + 16) & 0xFFFFFFFF;
$l3 = __mul32($l3, 24);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$t68 = $l1; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
C11::f11($l0, ((unpack('V', $__astroPHP_M, $t68)[1]) + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l4 = ($l3 + 4294967272) & 0xFFFFFFFF;
$l3 = $l4;
$t69 = $l4;
if ($t69) { continue 1; }
break;
}
} while (false);
$t70 = $l7 + 24; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
C11::f11($l0, ((unpack('V', $__astroPHP_M, $t70)[1]) + 8) & 0xFFFFFFFF);
break 5;
} while (false);
C14::f14($l0, ($l7 + 8) & 0xFFFFFFFF);
$t71 = $l7 + 16; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l1 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = ($l1 === 0);
if ($t72) { break 4; }
C11::f11($l0, ($l1 + 8) & 0xFFFFFFFF);
break 4;
} while (false);
do {
$t73 = $l7 + 8; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l1 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = ($l1 === 0);
if ($t74) { break 1; }
C1615::f1615(($l2 + 48) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t75 = $l2 + 52; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l3 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = ($l3 === 0);
if ($t76) { break 1; }
$t77 = $l2 + 48; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l4 = unpack('V', $__astroPHP_M, $t77)[1];
$l1 = ($l4 + 60) & 0xFFFFFFFF;
$l8 = __mul32($l3, 60);
$l9 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l8;
$l4 = $l1;
do {
$l1 = $l9;
$t78 = $l1 + 36; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$t79 = ((ord($__astroPHP_M[$t78])) === 255);
if ($t79) { break 1; }
C11::f11($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
do {
$t80 = $l1 + 44; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$t81 = ((ord($__astroPHP_M[$t80])) === 255);
if ($t81) { break 1; }
C11::f11($l0, ($l1 + 44) & 0xFFFFFFFF);
} while (false);
$l1 = ($l4 + 60) & 0xFFFFFFFF;
$l10 = ($l3 + 4294967236) & 0xFFFFFFFF;
$l8 = $l10;
$l9 = (($l3 === 60)) ? 0 : $l4;
$t82 = $l10;
if ($t82) { continue 1; }
break;
}
} while (false);
do {
$t83 = $l7 + 12; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l1 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = ($l1 === 0);
if ($t84) { break 1; }
$t85 = $l1 + 16; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l1 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = ($l1 === 0);
if ($t86) { break 1; }
C11::f11($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t87 = $l7 + 16; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l1 = unpack('V', $__astroPHP_M, $t87)[1];
C21::f21($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t88 = $l1 + 24; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l1 = unpack('V', $__astroPHP_M, $t88)[1];
$t89 = ($l1 === 0);
if ($t89) { break 1; }
C22::f22($l0, $l1);
} while (false);
$t90 = $l7 + 20; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l1 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = ($l1 === 0);
if ($t91) { break 3; }
C11::f11($l0, ($l1 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t92 = $l7 + 8; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l1 = unpack('V', $__astroPHP_M, $t92)[1];
$t93 = ($l1 === 0);
if ($t93) { break 1; }
C1615::f1615(($l2 + 56) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t94 = $l2 + 60; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l3 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = ($l3 === 0);
if ($t95) { break 1; }
$t96 = $l2 + 56; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l4 = unpack('V', $__astroPHP_M, $t96)[1];
$l1 = ($l4 + 60) & 0xFFFFFFFF;
$l8 = __mul32($l3, 60);
$l9 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l8;
$l4 = $l1;
do {
$l1 = $l9;
$t97 = $l1 + 36; if ($t97 < 0 || $t97 + 1 > $__astroPHP_N) __oob($t97);
$t98 = ((ord($__astroPHP_M[$t97])) === 255);
if ($t98) { break 1; }
C11::f11($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
do {
$t99 = $l1 + 44; if ($t99 < 0 || $t99 + 1 > $__astroPHP_N) __oob($t99);
$t100 = ((ord($__astroPHP_M[$t99])) === 255);
if ($t100) { break 1; }
C11::f11($l0, ($l1 + 44) & 0xFFFFFFFF);
} while (false);
$l1 = ($l4 + 60) & 0xFFFFFFFF;
$l10 = ($l3 + 4294967236) & 0xFFFFFFFF;
$l8 = $l10;
$l9 = (($l3 === 60)) ? 0 : $l4;
$t101 = $l10;
if ($t101) { continue 1; }
break;
}
} while (false);
$t102 = $l7 + 12; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$l1 = unpack('V', $__astroPHP_M, $t102)[1];
C21::f21($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t103 = $l1 + 24; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$l1 = unpack('V', $__astroPHP_M, $t103)[1];
$t104 = ($l1 === 0);
if ($t104) { break 1; }
C22::f22($l0, $l1);
} while (false);
$t105 = $l7 + 16; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l1 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = ($l1 === 0);
if ($t106) { break 2; }
C11::f11($l0, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
C23::f23($l0, $l7);
} while (false);
$l4 = (int)(($l6 === $l5));
$l1 = ($l6 + (($l4) ? 0 : 8)) & 0xFFFFFFFF;
$l3 = $l6;
$t107 = ($l4 === 0);
if ($t107) { continue 1; }
break 12;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t108 = $l1 + 4; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l1 = ((unpack('V', $__astroPHP_M, $t108)[1]) + 8) & 0xFFFFFFFF;
continue 8;
} while (false);
$t109 = $l1 + 4; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$t110 = (unpack('V', $__astroPHP_M, $t109)[1]) + 24; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$l1 = unpack('V', $__astroPHP_M, $t110)[1];
$t111 = ($l1 === 0);
if ($t111) { break 9; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 7;
} while (false);
do {
do {
$t112 = $l1 + 4; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$l1 = unpack('V', $__astroPHP_M, $t112)[1];
$t113 = $l1 + 8; if ($t113 < 0 || $t113 + 1 > $__astroPHP_N) __oob($t113);
$t114 = ((ord($__astroPHP_M[$t113])) !== 3);
if ($t114) { break 1; }
do {
$t115 = $l1 + 12; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$l3 = unpack('V', $__astroPHP_M, $t115)[1];
$t116 = $l3 + 40; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$l4 = unpack('V', $__astroPHP_M, $t116)[1];
$t117 = ($l4 === 0);
if ($t117) { break 1; }
C18::f18($l0, $l4);
} while (false);
do {
$t118 = $l3 + 44; if ($t118 < 0 || $t118 + 1 > $__astroPHP_N) __oob($t118);
$t119 = ((ord($__astroPHP_M[$t118])) === 2);
if ($t119) { break 1; }
C12::f12(($l3 + 44) & 0xFFFFFFFF);
} while (false);
$t120 = $l3 + 52; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$l3 = unpack('V', $__astroPHP_M, $t120)[1];
$t121 = ($l3 === 0);
if ($t121) { break 2; }
C19::f19($l0, $l3);
break 2;
} while (false);
C12::f12(($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t122 = $l1 + 16; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$l1 = unpack('V', $__astroPHP_M, $t122)[1];
$t123 = ($l1 === 0);
if ($t123) { break 8; }
C19::f19($l0, $l1);
break 8;
} while (false);
$t124 = $l1 + 4; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l1 = unpack('V', $__astroPHP_M, $t124)[1];
C12::f12(($l1 + 8) & 0xFFFFFFFF);
$t125 = $l1 + 16; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l1 = unpack('V', $__astroPHP_M, $t125)[1];
$t126 = ($l1 === 0);
if ($t126) { break 7; }
C19::f19($l0, $l1);
break 7;
} while (false);
$t127 = $l1 + 4; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
C1615::f1615(($l2 + 72) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t127)[1]) + 8) & 0xFFFFFFFF);
$t128 = $l2 + 76; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$l1 = unpack('V', $__astroPHP_M, $t128)[1];
$t129 = ($l1 === 0);
if ($t129) { break 6; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t130 = $l2 + 72; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l3 = unpack('V', $__astroPHP_M, $t130)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C11::f11($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t131 = $l4;
if ($t131) { continue 1; }
break 7;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t132 = $l1 + 4; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$l1 = ((unpack('V', $__astroPHP_M, $t132)[1]) + 8) & 0xFFFFFFFF;
continue 3;
} while (false);
$t133 = $l1 + 4; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$l1 = ((unpack('V', $__astroPHP_M, $t133)[1]) + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
$t134 = $l1 + 4; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l1 = ((unpack('V', $__astroPHP_M, $t134)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t135 = $l1 + 12; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$l1 = unpack('V', $__astroPHP_M, $t135)[1];
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
C24::f24($l0, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
