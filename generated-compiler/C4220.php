<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4220 {
public static function f4220($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
C4055::f4055(($l2 + 76) & 0xFFFFFFFF, $l1);
C4136::f4136(($l2 + 92) & 0xFFFFFFFF, $l1, 1, 1);
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) !== 87);
if ($t2) { break 1; }
C3985::f3985(($l2 + 112) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 120; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 109);
if ($t4) { break 2; }
} while (false);
do {
$t5 = $l2 + 108; if ($t5 < 0 || $t5 + 2 > $__astroCompiler_N) __oob($t5);
$t6 = (__s32((__s16_32(ord($__astroCompiler_M[$t5]) | (ord($__astroCompiler_M[$t5 + 1]) << 8)))) > __s32(4294967295));
if ($t6) { break 1; }
C3904::f3904($l1, ($l2 + 92) & 0xFFFFFFFF, 28671, 0);
} while (false);
$t7 = C4239::f4239(($l2 + 92) & 0xFFFFFFFF, 0);
$l4 = $t7;
do {
$t8 = C4240::f4240($l1, 41);
$t9 = $t8;
if ($t9) { break 1; }
do {
$t10 = C4240::f4240($l1, 44);
$t11 = $t10;
if ($t11) { break 1; }
do {
do {
$t12 = $l1 + 296; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l5 = ord($__astroCompiler_M[$t12]);
$t13 = ($l5 === 55);
if ($t13) { break 1; }
$t14 = ($l5 !== 160);
if ($t14) { break 2; }
} while (false);
$t15 = C4239::f4239(($l2 + 92) & 0xFFFFFFFF, 10);
$t16 = $t15;
if ($t16) { break 1; }
C4232::f4232(($l2 + 64) & 0xFFFFFFFF, $l1);
$t17 = $l2 + 64; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l5 = ord($__astroCompiler_M[$t17]);
$t18 = ($l5 === 255);
if ($t18) { break 1; }
$t19 = $l2 + 68; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C4241::f4241(($l2 + 56) & 0xFFFFFFFF, $l1, $l3, $l4, $l5, unpack('V', $__astroCompiler_M, $t19)[1], ($l2 + 92) & 0xFFFFFFFF, ($l2 + 76) & 0xFFFFFFFF);
$l4 = 1;
$t20 = $l2 + 60; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l3 = unpack('V', $__astroCompiler_M, $t20)[1];
break 5;
} while (false);
do {
$t21 = C4242::f4242($l1);
$t22 = $t21;
if ($t22) { break 1; }
do {
do {
do {
$t23 = $l1 + 296; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$l5 = ord($__astroCompiler_M[$t23]);
$t24 = ($l5 === 108);
if ($t24) { break 1; }
$t25 = ($l5 === 143);
if ($t25) { break 1; }
$t26 = ($l5 === 166);
if ($t26) { break 1; }
$t27 = (((($l5 + 107) & 0xFFFFFFFF) & 255) < 12);
if ($t27) { break 1; }
$t28 = (((($l5 + 4294967292) & 0xFFFFFFFF) & 255) >= 88);
if ($t28) { break 2; }
} while (false);
$t29 = C4239::f4239(($l2 + 92) & 0xFFFFFFFF, 4);
$t30 = $t29;
if ($t30) { break 2; }
C4243::f4243(($l2 + 40) & 0xFFFFFFFF, $l1, $l3, $l4, ($l2 + 92) & 0xFFFFFFFF, ($l2 + 76) & 0xFFFFFFFF);
$t31 = $l2 + 44; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l3 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l2 + 40; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$l4 = ord($__astroCompiler_M[$t32]);
break 7;
} while (false);
C3521::f3521(($l2 + 48) & 0xFFFFFFFF, $l1);
$t33 = $l2 + 52; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l3 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l2 + 48; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$l4 = ord($__astroCompiler_M[$t34]);
break 6;
} while (false);
$t35 = $l1 + 553; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$l5 = ord($__astroCompiler_M[$t35]);
$t36 = $l1 + 553; $t37 = $l5 | 64; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255);
$t38 = $l2 + 84; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l2 + 120; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l2 + 76; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l2 + 112; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
C4243::f4243(($l2 + 32) & 0xFFFFFFFF, $l1, $l3, $l4, ($l2 + 92) & 0xFFFFFFFF, ($l2 + 112) & 0xFFFFFFFF);
$t44 = $l2 + 36; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l3 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l2 + 32; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$l4 = ord($__astroCompiler_M[$t45]);
$t46 = $l1 + 553; $t47 = $l5; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
break 5;
} while (false);
$t48 = $l2 + 76; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l4 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l2 + 80; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l6 = __mul32((unpack('V', $__astroCompiler_M, $t49)[1]), 20);
$l5 = ($l4 + $l6) & 0xFFFFFFFF;
$t50 = $l2 + 116; $t51 = $l5; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$l7 = ($l4 + 20) & 0xFFFFFFFF;
$l8 = ($l1 + 320) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t52 = ($l6 === 0);
if ($t52) { break 1; }
$t53 = $l4 + 8; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$t54 = ((ord($__astroCompiler_M[$t53])) !== 255);
if ($t54) { break 2; }
$l5 = $l7;
} while (false);
$t55 = $l2 + 112; $t56 = $l5; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
C1423::f1423(($l2 + 112) & 0xFFFFFFFF);
C3737::f3737($l1, ($l2 + 92) & 0xFFFFFFFF, 48);
$l4 = 4;
$t57 = C4244::f4244($l1, $l3, ($l2 + 92) & 0xFFFFFFFF);
$l3 = $t57;
break 6;
} while (false);
$t58 = $l4; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = $l4 + 4; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = C4245::f4245(unpack('V', $__astroCompiler_M, $t58)[1], unpack('V', $__astroCompiler_M, $t59)[1]);
C3573::f3573($l8, $t60);
$l6 = ($l6 + 4294967276) & 0xFFFFFFFF;
$l7 = ($l7 + 20) & 0xFFFFFFFF;
$l4 = ($l4 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4246::f4246(($l2 + 24) & 0xFFFFFFFF, $l1, $l3, $l4, 3, ($l2 + 92) & 0xFFFFFFFF, ($l2 + 76) & 0xFFFFFFFF);
$l4 = 1;
$t61 = $l2 + 28; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l3 = unpack('V', $__astroCompiler_M, $t61)[1];
break 3;
} while (false);
C4246::f4246(($l2 + 16) & 0xFFFFFFFF, $l1, $l3, $l4, 2, ($l2 + 92) & 0xFFFFFFFF, ($l2 + 76) & 0xFFFFFFFF);
$l4 = 1;
$t62 = $l2 + 20; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l3 = unpack('V', $__astroCompiler_M, $t62)[1];
break 2;
} while (false);
$t63 = $l2 + 76; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l4 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = $l2 + 80; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l6 = __mul32((unpack('V', $__astroCompiler_M, $t64)[1]), 20);
$l5 = ($l4 + $l6) & 0xFFFFFFFF;
$t65 = $l2 + 116; $t66 = $l5; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$l7 = ($l4 + 20) & 0xFFFFFFFF;
$l8 = ($l1 + 320) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t67 = ($l6 === 0);
if ($t67) { break 1; }
$t68 = $l4 + 8; if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$t69 = ((ord($__astroCompiler_M[$t68])) !== 255);
if ($t69) { break 2; }
$l5 = $l7;
} while (false);
$t70 = $l2 + 112; $t71 = $l5; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
C1423::f1423(($l2 + 112) & 0xFFFFFFFF);
do {
$t72 = $l2 + 108; if ($t72 < 0 || $t72 + 2 > $__astroCompiler_N) __oob($t72);
$t73 = ((((ord($__astroCompiler_M[$t72]) | (ord($__astroCompiler_M[$t72 + 1]) << 8))) & 61439) === 0);
if ($t73) { break 1; }
C3900::f3900($l1, ($l2 + 92) & 0xFFFFFFFF, 0, 0);
} while (false);
C4247::f4247(($l2 + 8) & 0xFFFFFFFF, $l1, $l3);
$l4 = 0;
$t74 = $l2 + 12; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l3 = unpack('V', $__astroCompiler_M, $t74)[1];
break 3;
} while (false);
$t75 = $l4; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = $l4 + 4; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = C4245::f4245(unpack('V', $__astroCompiler_M, $t75)[1], unpack('V', $__astroCompiler_M, $t76)[1]);
C3573::f3573($l8, $t77);
$l6 = ($l6 + 4294967276) & 0xFFFFFFFF;
$l7 = ($l7 + 20) & 0xFFFFFFFF;
$l4 = ($l4 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t78 = $l0 + 4; $t79 = $l3; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l0; $t81 = $l4; if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255);
$__astroCompiler_G0 = ($l2 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
