<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9864 {
public static function f9864($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = C9754::f9754($l3);
$l3 = $t3;
$t4 = $l2 + 9; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 4; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = $l3 & 255;
$t9 = $l2 + 8; $t10 = 2113664 >> ((($l5 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$l3 = ($l2 + 20) & 0xFFFFFFFF;
$l6 = 255;
$l1 = 4294967294;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t11 = (($l6 & 255) !== 255);
if ($t11) { break 1; }
C9073::f9073(($l2 + 76) & 0xFFFFFFFF, ($l2 + 4) & 0xFFFFFFFF);
$t12 = C9859::f9859(($l2 + 76) & 0xFFFFFFFF);
$l6 = $t12;
} while (false);
do {
do {
do {
$t13 = ($l1 !== 4294967294);
if ($t13) { break 1; }
$t14 = $l2 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l1 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l1 + 28; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l7 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l1 + 24; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l8 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l1 + 20; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l1 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l2 + 9; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l9 = ord($__astroCompiler_M[$t18]);
C9865::f9865(($l2 + 76) & 0xFFFFFFFF, ($l2 + 4) & 0xFFFFFFFF);
do {
$t19 = $l2 + 76; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = ((unpack('V', $__astroCompiler_M, $t19)[1]) === 4294967294);
if ($t20) { break 1; }
$t21 = $l2 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l10 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l10 + 28; $t23 = $l7; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l10 + 24; $t25 = $l8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l10 + 20; $t27 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 9; $t29 = $l9; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 12) & 0xFFFFFFFF, ($l2 + 76) & 0xFFFFFFFF, 36);
$t30 = $l2 + 12; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = ((unpack('V', $__astroCompiler_M, $t30)[1]) === 4294967294);
if ($t31) { break 2; }
C7408::f7408(($l2 + 12) & 0xFFFFFFFF);
break 3;
} while (false);
$t32 = $l2 + 84; $t33 = 4294967295; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 76; $t35 = 4294967295; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 64; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l2 + 48; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = $l2 + 72; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l2 + 56; $t41 = unpack('V', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
C9392::f9392(($l2 + 76) & 0xFFFFFFFF);
break 4;
} while (false);
$t42 = $l3; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l2 + 64; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l3 + 8; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l2 + 72; $t47 = unpack('V', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 16; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l1 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = ($l1 !== 4294967294);
if ($t49) { continue 2; }
} while (false);
break;
}
$l1 = 4294967295;
$t50 = $l2 + 84; $t51 = 4294967295; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l2 + 88; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l2 + 56; $t54 = unpack('V', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l2 + 80; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$t56 = $l2 + 48; $t57 = unpack('P', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
} while (false);
$t58 = $l2 + 12; $t59 = $l1; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l2 + 48; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l2 + 16; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l2 + 56; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = $l2 + 24; $t65 = unpack('V', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l2 + 28; $t67 = ((($l6 & 255) === 255)) ? 0 : $l6; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255);
C9721::f9721(($l2 + 76) & 0xFFFFFFFF, ($l2 + 4) & 0xFFFFFFFF);
$l1 = 4294967295;
do {
do {
$t68 = $l2 + 76; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l3 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = ($l3 !== 4294967295);
if ($t69) { break 1; }
$t70 = $l2 + 28; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = $l0 + 20; $t72 = unpack('V', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l2 + 20; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l0 + 12; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l2 + 12; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l0 + 4; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$l1 = 4294967294;
break 2;
} while (false);
$t79 = $l2 + 96; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = $l0 + 24; $t81 = unpack('V', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l2 + 88; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
$t83 = $l0 + 16; $t84 = unpack('P', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = $l2 + 80; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
$t86 = $l0 + 8; $t87 = unpack('P', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
$t88 = $l2 + 100; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l0 + 28; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l0 + 4; $t92 = $l3; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
C9392::f9392(($l2 + 12) & 0xFFFFFFFF);
} while (false);
$t93 = $l0; $t94 = $l1; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
do {
$t95 = $l2 + 9; if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
$l1 = ord($__astroCompiler_M[$t95]);
$t96 = ($l1 === 255);
if ($t96) { break 1; }
$t97 = $l2 + 4; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
C11463::f11463($l1, unpack('V', $__astroCompiler_M, $t97)[1]);
} while (false);
C11463::f11463($l5, $l4);
$__astroCompiler_G0 = ($l2 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
