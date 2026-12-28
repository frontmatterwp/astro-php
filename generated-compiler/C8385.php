<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8385 {
public static function f8385($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l4 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l5 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = C9754::f9754($l5);
$l5 = $t3;
$t4 = $l4 + 17; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4 + 12; $t8 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l7 = $l5 & 255;
$t9 = $l4 + 16; $t10 = 2113664 >> ((($l7 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
C8365::f8365(($l4 + 60) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF, $l2);
$t11 = $l4 + 72; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l4 + 68; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l2 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l4 + 64; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
do {
do {
do {
$t14 = $l4 + 60; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l8 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = ($l8 === 4294967294);
if ($t15) { break 1; }
$t16 = $l4 + 84; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l4 + 40; $t18 = unpack('V', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l4 + 76; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l4 + 32; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l4 + 88; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l3 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l4 + 92; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l9 = unpack('V', $__astroCompiler_M, $t23)[1];
break 2;
} while (false);
$t24 = $l4 + 56; $t25 = $l5; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 52; $t27 = $l2; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 48; $t29 = $l1; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
do {
do {
do {
do {
do {
do {
do {
$t30 = $l1;
if ($t30 === 0) { break 1; } elseif ($t30 === 1) { break 2; } else { break 3; }
} while (false);
$t31 = $l3; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = ord($__astroCompiler_M[$t31]);
if ($t32) { break 2; }
$t33 = $l4 + 60; $t34 = $l2; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = C9755::f9755($l2);
$l10 = $t35;
C8035::f8035(($l4 + 60) & 0xFFFFFFFF);
$t36 = C11699::f11699($l10);
$l10 = $t36;
break 4;
} while (false);
$t37 = $l3; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$l1 = ord($__astroCompiler_M[$t37]);
$t38 = C11699::f11699(unpack('g', pack('V', $l2))[1]);
$l10 = $t38;
$t39 = ($l10 != $l10);
if ($t39) { break 2; }
$t40 = (($l1 & 1) === 0);
if ($t40) { break 2; }
$t41 = $l4 + 60; $t42 = 4294967294; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l4 + 12; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l1 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l1 + 20; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = $l1 + 24; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l9 = ((((unpack('V', $__astroCompiler_M, $t44)[1]) - (unpack('V', $__astroCompiler_M, $t45)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t46 = $l1 + 28; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l3 = unpack('V', $__astroCompiler_M, $t46)[1];
C9439::f9439(($l4 + 60) & 0xFFFFFFFF);
C8007::f8007(($l4 + 48) & 0xFFFFFFFF);
$l8 = 33;
$l1 = 0;
break 6;
} while (false);
$t47 = $l4 + 12; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l2 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l2 + 20; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l2 + 24; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l9 = ((((unpack('V', $__astroCompiler_M, $t48)[1]) - (unpack('V', $__astroCompiler_M, $t49)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t50 = $l2 + 28; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l3 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = ($l1 === 0);
if ($t51) { break 3; }
C8007::f8007(($l4 + 48) & 0xFFFFFFFF);
break 4;
} while (false);
C8007::f8007(($l4 + 48) & 0xFFFFFFFF);
} while (false);
$t52 = $l4 + 24; $t53 = $l10; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
__stb($__astroCompiler_M, $t52, pack('g', $t53));
$t54 = $l4 + 20; $t55 = 1; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
C9721::f9721(($l4 + 60) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF);
do {
$t56 = $l4 + 60; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l1 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = ($l1 === 4294967295);
if ($t57) { break 1; }
$t58 = $l4 + 80; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = $l0 + 24; $t60 = unpack('V', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l4 + 72; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$t62 = $l0 + 16; $t63 = unpack('P', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__st64($__astroCompiler_M, $t62, $t63);
$t64 = $l4 + 64; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l0 + 8; $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l4 + 84; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l0 + 28; $t69 = unpack('P', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l0 + 4; $t71 = $l1; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l0; $t73 = 4294967295; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
C8413::f8413(($l4 + 20) & 0xFFFFFFFF);
break 5;
} while (false);
$t74 = $l4 + 28; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 12; $t76 = unpack('V', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l4 + 20; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 4; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l0; $t81 = 4294967294; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
break 4;
} while (false);
C8035::f8035(($l4 + 52) & 0xFFFFFFFF);
} while (false);
$l8 = 33;
} while (false);
$t82 = $l0 + 12; $t83 = $l5; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l0 + 8; $t85 = $l2; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l0 + 4; $t87 = $l1; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l0; $t89 = $l8; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l4 + 32; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l0 + 16; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l4 + 40; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$t94 = $l0 + 24; $t95 = unpack('V', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l0 + 32; $t97 = $l9; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l0 + 28; $t99 = $l3; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
} while (false);
do {
$t100 = $l4 + 17; if ($t100 < 0 || $t100 + 1 > $__astroCompiler_N) __oob($t100);
$l0 = ord($__astroCompiler_M[$t100]);
$t101 = ($l0 === 255);
if ($t101) { break 1; }
$t102 = $l4 + 12; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t102)[1]);
} while (false);
C11463::f11463($l7, $l6);
$__astroCompiler_G0 = ($l4 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
