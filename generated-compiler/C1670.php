<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1670 {
public static function f1670($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l3 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l2 + 352; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
$t1 = $l2 + 340; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = (unpack('V', $__astroCompiler_M, $t1)[1]); if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$t3 = (((ord($__astroCompiler_M[$t2]) | (ord($__astroCompiler_M[$t2 + 1]) << 8))) === 3);
if ($t3) { break 1; }
C2884::f2884(($l3 + 64) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF, $l4);
do {
$t4 = $l3 + 64; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l5 = ord($__astroCompiler_M[$t4]);
$t5 = ($l5 === 254);
if ($t5) { break 1; }
$t6 = $l3 + 76; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 72; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l7 = ord($__astroCompiler_M[$t7]);
$t8 = $l3 + 68; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l8 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C1137::f1137(($l3 + 80) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t9)[1]) + 2) & 0xFFFFFFFF, $l4);
do {
do {
do {
do {
$t10 = ($l5 === 255);
if ($t10) { break 1; }
$t11 = (($l7 & 255) !== 255);
if ($t11) { break 3; }
$l7 = $l5;
$l6 = $l8;
break 2;
} while (false);
$t12 = (($l7 & 255) === 255);
if ($t12) { break 4; }
} while (false);
C2734::f2734(($l3 + 80) & 0xFFFFFFFF, $l7, $l6);
break 2;
} while (false);
$t13 = $l3 + 44; $t14 = $l6; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 40; $t16 = $l7; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$t17 = $l3 + 36; $t18 = $l8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 32; $t20 = $l5; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = $l3 + 24; $t22 = 8589934592; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
C1441::f1441(($l3 + 80) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF, $l2);
} while (false);
C5931::f5931(($l3 + 16) & 0xFFFFFFFF, $l1);
$t23 = $l3 + 16; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l7 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l3 + 20; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l4 = unpack('V', $__astroCompiler_M, $t24)[1];
C2403::f2403(($l3 + 80) & 0xFFFFFFFF, $l4);
$t25 = $l3 + 84; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l5 = unpack('V', $__astroCompiler_M, $t25)[1];
do {
$l6 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
$t26 = ($l6 === 0);
if ($t26) { break 1; }
$t27 = $l3 + 80; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
__copy($__astroCompiler_M, ((unpack('V', $__astroCompiler_M, $t27)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l7, $l6);
} while (false);
$t28 = $l3 + 88; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l1 + 8; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l3 + 84; $t32 = ($l5 + $l4) & 0xFFFFFFFF; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l3 + 80; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l1; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
} while (false);
$t36 = $l2 + 352; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l4 = unpack('V', $__astroCompiler_M, $t36)[1];
} while (false);
do {
$t37 = $l2 + 140; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = ((unpack('V', $__astroCompiler_M, $t37)[1]) === 0);
if ($t38) { break 1; }
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, $l1);
$l9 = ($l2 + 128) & 0xFFFFFFFF;
$t39 = $l3 + 32; $t40 = $l9; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l3 + 8; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l2 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l3 + 24; $t43 = $l2; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l3 + 12; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = $l3 + 28; $t46 = ($l2 + (((unpack('V', $__astroCompiler_M, $t44)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = C2545::f2545(($l3 + 24) & 0xFFFFFFFF);
$l2 = $t47;
$t48 = ($l2 === 0);
if ($t48) { break 1; }
$t49 = $l1 + 4; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
C1137::f1137(($l3 + 64) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t49)[1]) + $l2) & 0xFFFFFFFF, $l4);
$t50 = $l1 + 4; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l2 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l1 + 4; $t52 = 0; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l1; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l7 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l3 + 40; $t55 = 0; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l3 + 36; $t57 = $l2; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l3 + 32; $t59 = $l1; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$l10 = ($l7 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t60 = $l3 + 28; $t61 = $l10; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t62 = ($l7 === $l10);
if ($t62) { break 1; }
$t63 = $l7; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$l8 = ord($__astroCompiler_M[$t63]);
$t64 = $l7 + 4; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l11 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = $l3 + 60; $t66 = $l11; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
C1173::f1173(($l3 + 48) & 0xFFFFFFFF, $l9, ($l3 + 60) & 0xFFFFFFFF);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
do {
$t67 = $l3 + 48; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l12 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = ($l12 !== 4294967295);
if ($t68) { break 1; }
C2734::f2734(($l3 + 64) & 0xFFFFFFFF, $l8, $l11);
continue 4;
} while (false);
$t69 = $l3 + 52; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l6 = unpack('V', $__astroCompiler_M, $t69)[1];
$t70 = $l3 + 56; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l13 = unpack('V', $__astroCompiler_M, $t70)[1];
$l2 = __mul32($l13, 12);
$l14 = ($l6 + $l2) & 0xFFFFFFFF;
$l5 = 0;
$l4 = $l6;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t71 = $l2;
if ($t71) { break 1; }
$l5 = $l13;
break 4;
} while (false);
$t72 = $l4 + 8; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$t73 = ord($__astroCompiler_M[$t72]);
if ($t73) { break 3; }
$l2 = ($l2 + 4294967284) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 12) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t74 = $l3 + 24; $t75 = $l10; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
C1519::f1519(($l3 + 24) & 0xFFFFFFFF);
$t76 = $l3 + 72; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l1 + 8; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l3 + 64; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l1; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
break 3;
} while (false);
do {
$t82 = $l5;
if ($t82) { break 1; }
C2734::f2734(($l3 + 64) & 0xFFFFFFFF, $l8, $l11);
$t83 = $l3 + 92; $t84 = $l14; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l3 + 88; $t86 = $l12; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l3 + 84; $t88 = $l6; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l3 + 80; $t90 = $l6; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
C1446::f1446(($l3 + 64) & 0xFFFFFFFF, ($l3 + 80) & 0xFFFFFFFF, $l2);
continue 2;
} while (false);
$l13 = ($l13 - $l5) & 0xFFFFFFFF;
C56::f56($l3, $l13, 4, 12);
$l4 = ($l6 + (__mul32($l5, 12))) & 0xFFFFFFFF;
$t91 = $l3; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$l14 = unpack('V', $__astroCompiler_M, $t91)[1];
$t92 = $l3 + 4; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l2 = unpack('V', $__astroCompiler_M, $t92)[1];
do {
$l5 = __mul32($l13, 12);
$t93 = ($l5 === 0);
if ($t93) { break 1; }
__copy($__astroCompiler_M, $l2, $l4, $l5);
} while (false);
$t94 = $l3 + 92; $t95 = $l4; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l3 + 88; $t97 = $l12; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l3 + 84; $t99 = $l6; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l3 + 80; $t101 = $l6; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
C1446::f1446(($l3 + 64) & 0xFFFFFFFF, ($l3 + 80) & 0xFFFFFFFF, $l2);
C2734::f2734(($l3 + 64) & 0xFFFFFFFF, $l8, $l11);
$t102 = $l3 + 92; $t103 = ($l2 + $l5) & 0xFFFFFFFF; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l3 + 88; $t105 = $l14; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l3 + 84; $t107 = $l2; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l3 + 80; $t109 = $l2; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
C1446::f1446(($l3 + 64) & 0xFFFFFFFF, ($l3 + 80) & 0xFFFFFFFF, $l2);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
