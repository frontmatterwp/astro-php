<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5835 {
public static function f5835($l0, $l1) {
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
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l2 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = $l1 + 240; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l1 + 244; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l2 + 72; $t4 = 4294967295; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$l4 = ($l1 + 248) & 0xFFFFFFFF;
C5746::f5746(($l2 + 64) & 0xFFFFFFFF, $l4, $l3);
$t5 = $l2 + 68; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 64; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$l7 = 4294967295;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t7 = ($l6 === $l5);
if ($t7) { break 1; }
$t8 = $l2 + 120; $t9 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 116; $t11 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 112; $t13 = 1; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$l8 = ($l6 + 16) & 0xFFFFFFFF;
$l9 = ($l6 + 36) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5836::f5836(($l2 + 56) & 0xFFFFFFFF, ($l2 + 112) & 0xFFFFFFFF);
$t14 = $l2 + 56; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ((unpack('V', $__astroCompiler_M, $t14)[1]) !== 1);
if ($t15) { break 2; }
$t16 = $l2 + 60; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = C5745::f5745($l4, unpack('V', $__astroCompiler_M, $t16)[1], $l8);
$t18 = ($t17 === 0);
if ($t18) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t19 = ($l7 !== 4294967295);
if ($t19) { break 1; }
$t20 = $l2 + 92; $t21 = 0; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l2 + 84; $t23 = 17179869184; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l2 + 120; $t25 = $l4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 116; $t27 = $l3; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 112; $t29 = 1; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5836::f5836(($l2 + 48) & 0xFFFFFFFF, ($l2 + 112) & 0xFFFFFFFF);
$t30 = $l2 + 48; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = ((unpack('V', $__astroCompiler_M, $t30)[1]) !== 1);
if ($t31) { break 2; }
$t32 = $l1 + 264; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l1 + 268; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l2 + 52; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = C5642::f5642(unpack('V', $__astroCompiler_M, $t32)[1], unpack('V', $__astroCompiler_M, $t33)[1], unpack('V', $__astroCompiler_M, $t34)[1]);
$l8 = $t35;
$t36 = $l8 + 8; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l10 = __mul32((unpack('V', $__astroCompiler_M, $t36)[1]), 24);
$t37 = $l8 + 4; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l8 = unpack('V', $__astroCompiler_M, $t37)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t38 = ($l10 === 0);
if ($t38) { continue 2; }
do {
$t39 = (($l8 + 20) & 0xFFFFFFFF); if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$t40 = ((ord($__astroCompiler_M[$t39])) !== 1);
if ($t40) { break 1; }
C3367::f3367(($l2 + 32) & 0xFFFFFFFF, $l8);
$t41 = $l2 + 32; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = $l2 + 36; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
C5791::f5791(($l2 + 84) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t41)[1], unpack('V', $__astroCompiler_M, $t42)[1]);
} while (false);
$l8 = ($l8 + 24) & 0xFFFFFFFF;
$l10 = ($l10 + 4294967272) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = $l2 + 84; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$l15 = unpack('P', $__astroCompiler_M, $t43)[1];
$t44 = $l2 + 72; $t45 = $l15; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l2 + 92; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l11 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l2 + 80; $t48 = $l11; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$l7 = ($l15 & 0xFFFFFFFF);
$t49 = $l2 + 76; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l12 = unpack('V', $__astroCompiler_M, $t49)[1];
} while (false);
$t50 = $l6 + 16; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = $l6 + 20; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
C5397::f5397(($l2 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t50)[1], unpack('V', $__astroCompiler_M, $t51)[1], $l12, ($l12 + (($l11 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 2);
$t52 = $l6 + 28; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l8 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l6 + 32; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l13 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l2 + 44; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l14 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l2 + 40; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l10 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l6 + 16; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l2 + 96; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l2 + 88; $t60 = 10; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l2 + 84; $t62 = ($l2 + 96) & 0xFFFFFFFF; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
C5646::f5646(($l2 + 112) & 0xFFFFFFFF, 1051168, ($l2 + 84) & 0xFFFFFFFF);
$t63 = C6881::f6881(($l2 + 112) & 0xFFFFFFFF);
$t64 = C6877::f6877($t63, $l8, $l13);
$l8 = $t64;
do {
$t65 = ($l10 === 0);
if ($t65) { break 1; }
$t66 = $l2 + 104; $t67 = $l10; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l2 + 108; $t69 = $l14; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l2 + 88; $t71 = 10; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l2 + 84; $t73 = ($l2 + 104) & 0xFFFFFFFF; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
C5646::f5646(($l2 + 112) & 0xFFFFFFFF, 1075767, ($l2 + 84) & 0xFFFFFFFF);
$t74 = C7058::f7058($l8, ($l2 + 112) & 0xFFFFFFFF);
$l8 = $t74;
} while (false);
C5648::f5648($l1, $l8);
break 2;
} while (false);
C5385::f5385(($l2 + 72) & 0xFFFFFFFF);
break 3;
} while (false);
$l6 = $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t75 = C6170::f6170($l0);
$t76 = ($t75 === 0);
if ($t76) { break 1; }
$t77 = $l0 + 32; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$t78 = unpack('V', $__astroCompiler_M, $t77)[1];
if ($t78) { break 1; }
$t79 = $l1 + 104; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
C5719::f5719(($l2 + 24) & 0xFFFFFFFF, ($l1 + 204) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t79)[1]);
$t80 = $l2 + 24; if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$t81 = ((ord($__astroCompiler_M[$t80])) === 90);
if ($t81) { break 1; }
$t82 = $l0; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
C7111::f7111(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t82)[1], 5);
$t83 = $l2 + 20; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l8 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = $l2 + 16; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l10 = unpack('V', $__astroCompiler_M, $t84)[1];
$t85 = C5313::f5313(1150439, 25);
$t86 = C6877::f6877($t85, $l10, $l8);
C5648::f5648($l1, $t86);
} while (false);
$t87 = $l0 + 84; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t87)[1]) + 8) & 0xFFFFFFFF);
$t88 = $l2 + 8; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l8 = unpack('V', $__astroCompiler_M, $t88)[1];
$t89 = $l2 + 12; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$l10 = ($l8 + (((unpack('V', $__astroCompiler_M, $t89)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t90 = ($l8 === $l10);
if ($t90) { break 1; }
C5837::f5837(($l2 + 84) & 0xFFFFFFFF, $l8, $l8);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t91 = $l2 + 84; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$t92 = ((unpack('V', $__astroCompiler_M, $t91)[1]) !== 1);
if ($t92) { continue 3; }
$t93 = $l2 + 92; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l3 = unpack('V', $__astroCompiler_M, $t93)[1];
$t94 = $l2 + 88; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l12 = unpack('V', $__astroCompiler_M, $t94)[1];
$t95 = (($l4 & 1) === 0);
if ($t95) { break 2; }
$t96 = C5313::f5313(1150857, 53);
$l8 = $t96;
C5247::f5247(($l2 + 112) & 0xFFFFFFFF, $l9, $l6, 1150910, 42);
C5247::f5247(($l2 + 136) & 0xFFFFFFFF, $l12, $l3, 1150952, 28);
$t97 = C5308::f5308($l8, ($l2 + 112) & 0xFFFFFFFF);
C5648::f5648($l1, $t97);
} while (false);
$__astroCompiler_G0 = ($l2 + 160) & 0xFFFFFFFF;
return;
} while (false);
$l4 = 1;
$l6 = $l3;
$l9 = $l12;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
