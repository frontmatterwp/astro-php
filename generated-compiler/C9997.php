<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9997 {
public static function f9997($l0, $l1) {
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l2 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ($l2 + 36) & 0xFFFFFFFF;
$l4 = ($l2 + 129) & 0xFFFFFFFF;
$l5 = 0;
$l6 = 4294967294;
$l7 = 4294967295;
$l8 = 255;
$l9 = 2;
$l10 = 2;
$l11 = 255;
$l12 = 2;
$l13 = 255;
$l14 = 2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t0 = ($l14 !== 2);
if ($t0) { break 1; }
C7889::f7889(($l2 + 124) & 0xFFFFFFFF, $l1);
do {
$t1 = $l2 + 124; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) !== 4294967294);
if ($t2) { break 1; }
$t3 = $l2 + 132; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l19 = unpack('g', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 128; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l14 = unpack('V', $__astroCompiler_M, $t4)[1];
C7435::f7435(($l2 + 124) & 0xFFFFFFFF);
continue 3;
} while (false);
C7435::f7435(($l2 + 124) & 0xFFFFFFFF);
} while (false);
do {
$t5 = (($l13 & 255) !== 255);
if ($t5) { break 1; }
C9097::f9097(($l2 + 124) & 0xFFFFFFFF, $l1);
do {
$t6 = $l2 + 124; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) !== 4294967294);
if ($t7) { break 1; }
$t8 = $l4; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l2 + 8; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l4 + 8; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l2 + 16; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l4 + 15; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l2 + 23; $t16 = unpack('V', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 128; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l13 = ord($__astroCompiler_M[$t17]);
C7435::f7435(($l2 + 124) & 0xFFFFFFFF);
continue 3;
} while (false);
C7435::f7435(($l2 + 124) & 0xFFFFFFFF);
} while (false);
do {
$t18 = ($l9 !== 2);
if ($t18) { break 1; }
C7889::f7889(($l2 + 124) & 0xFFFFFFFF, $l1);
do {
$t19 = $l2 + 124; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = ((unpack('V', $__astroCompiler_M, $t19)[1]) !== 4294967294);
if ($t20) { break 1; }
$t21 = $l2 + 132; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l20 = unpack('g', $__astroCompiler_M, $t21)[1];
$t22 = $l2 + 128; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l9 = unpack('V', $__astroCompiler_M, $t22)[1];
C7435::f7435(($l2 + 124) & 0xFFFFFFFF);
continue 3;
} while (false);
C7435::f7435(($l2 + 124) & 0xFFFFFFFF);
} while (false);
do {
$t23 = ($l12 !== 2);
if ($t23) { break 1; }
$t24 = $l1 + 5; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l15 = ord($__astroCompiler_M[$t24]);
$t25 = $l1; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l16 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l16 + 28; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l17 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l16 + 24; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l18 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l16 + 20; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l16 = unpack('V', $__astroCompiler_M, $t28)[1];
C9995::f9995(($l2 + 124) & 0xFFFFFFFF, $l1);
do {
$t29 = $l2 + 124; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = ((unpack('V', $__astroCompiler_M, $t29)[1]) === 4294967294);
if ($t30) { break 1; }
$t31 = $l1 + 5; $t32 = $l15; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
$t33 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l15 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l15 + 28; $t35 = $l17; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l15 + 24; $t37 = $l18; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l15 + 20; $t39 = $l16; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 28) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF, 36);
do {
$t40 = $l2 + 28; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = ((unpack('V', $__astroCompiler_M, $t40)[1]) !== 4294967294);
if ($t41) { break 1; }
$t42 = $l2 + 36; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l21 = unpack('g', $__astroCompiler_M, $t42)[1];
$t43 = $l2 + 32; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l12 = unpack('V', $__astroCompiler_M, $t43)[1];
C7435::f7435(($l2 + 28) & 0xFFFFFFFF);
continue 3;
} while (false);
C7435::f7435(($l2 + 28) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t44 = (($l11 & 255) !== 255);
if ($t44) { break 1; }
$t45 = $l1 + 5; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$l15 = ord($__astroCompiler_M[$t45]);
$t46 = $l1; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l16 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l16 + 28; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l17 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l16 + 24; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l18 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l16 + 20; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l16 = unpack('V', $__astroCompiler_M, $t49)[1];
C9987::f9987(($l2 + 124) & 0xFFFFFFFF, $l1);
do {
$t50 = $l2 + 124; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = ((unpack('V', $__astroCompiler_M, $t50)[1]) === 4294967294);
if ($t51) { break 1; }
$t52 = $l1 + 5; $t53 = $l15; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
$t54 = $l1; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l15 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l15 + 28; $t56 = $l17; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l15 + 24; $t58 = $l18; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l15 + 20; $t60 = $l16; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 28) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF, 36);
$t61 = $l2 + 28; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = ((unpack('V', $__astroCompiler_M, $t61)[1]) === 4294967294);
if ($t62) { break 2; }
C7435::f7435(($l2 + 28) & 0xFFFFFFFF);
} while (false);
do {
$t63 = (($l8 & 255) !== 255);
if ($t63) { break 1; }
$t64 = $l1 + 5; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$l15 = ord($__astroCompiler_M[$t64]);
$t65 = $l1; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l16 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = $l16 + 28; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l17 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l16 + 24; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l18 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = $l16 + 20; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l16 = unpack('V', $__astroCompiler_M, $t68)[1];
C9981::f9981(($l2 + 124) & 0xFFFFFFFF, $l1);
do {
$t69 = $l2 + 124; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = ((unpack('V', $__astroCompiler_M, $t69)[1]) === 4294967294);
if ($t70) { break 1; }
$t71 = $l1 + 5; $t72 = $l15; if ($t71 < 0 || $t71 + 1 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255);
$t73 = $l1; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l15 = unpack('V', $__astroCompiler_M, $t73)[1];
$t74 = $l15 + 28; $t75 = $l17; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l15 + 24; $t77 = $l18; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l15 + 20; $t79 = $l16; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 28) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF, 36);
$t80 = $l2 + 28; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = ((unpack('V', $__astroCompiler_M, $t80)[1]) === 4294967294);
if ($t81) { break 3; }
C7435::f7435(($l2 + 28) & 0xFFFFFFFF);
} while (false);
do {
$t82 = (($l10 & 255) !== 2);
if ($t82) { break 1; }
$t83 = $l1 + 5; if ($t83 < 0 || $t83 + 1 > $__astroCompiler_N) __oob($t83);
$l15 = ord($__astroCompiler_M[$t83]);
$t84 = $l1; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l16 = unpack('V', $__astroCompiler_M, $t84)[1];
$t85 = $l16 + 28; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l17 = unpack('V', $__astroCompiler_M, $t85)[1];
$t86 = $l16 + 24; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$l18 = unpack('V', $__astroCompiler_M, $t86)[1];
$t87 = $l16 + 20; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l16 = unpack('V', $__astroCompiler_M, $t87)[1];
C9989::f9989(($l2 + 124) & 0xFFFFFFFF, $l1);
do {
$t88 = $l2 + 124; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = ((unpack('V', $__astroCompiler_M, $t88)[1]) === 4294967294);
if ($t89) { break 1; }
$t90 = $l1 + 5; $t91 = $l15; if ($t90 < 0 || $t90 + 1 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255);
$t92 = $l1; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l15 = unpack('V', $__astroCompiler_M, $t92)[1];
$t93 = $l15 + 28; $t94 = $l17; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l15 + 24; $t96 = $l18; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l15 + 20; $t98 = $l16; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 28) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF, 36);
$t99 = $l2 + 28; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$t100 = ((unpack('V', $__astroCompiler_M, $t99)[1]) === 4294967294);
if ($t100) { break 4; }
C7435::f7435(($l2 + 28) & 0xFFFFFFFF);
} while (false);
do {
$t101 = ($l7 !== 4294967295);
if ($t101) { break 1; }
$t102 = $l1 + 5; if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$l15 = ord($__astroCompiler_M[$t102]);
$t103 = $l1; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$l16 = unpack('V', $__astroCompiler_M, $t103)[1];
$t104 = $l16 + 28; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l17 = unpack('V', $__astroCompiler_M, $t104)[1];
$t105 = $l16 + 24; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$l18 = unpack('V', $__astroCompiler_M, $t105)[1];
$t106 = $l16 + 20; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l16 = unpack('V', $__astroCompiler_M, $t106)[1];
C9977::f9977(($l2 + 124) & 0xFFFFFFFF, $l1);
do {
$t107 = $l2 + 124; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$t108 = ((unpack('V', $__astroCompiler_M, $t107)[1]) === 4294967294);
if ($t108) { break 1; }
$t109 = $l1 + 5; $t110 = $l15; if ($t109 < 0 || $t109 + 1 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255);
$t111 = $l1; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l15 = unpack('V', $__astroCompiler_M, $t111)[1];
$t112 = $l15 + 28; $t113 = $l17; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l15 + 24; $t115 = $l18; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l15 + 20; $t117 = $l16; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 28) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF, 36);
do {
$t118 = $l2 + 28; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$t119 = ((unpack('V', $__astroCompiler_M, $t118)[1]) !== 4294967294);
if ($t119) { break 1; }
$t120 = $l2 + 36; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
$l22 = unpack('P', $__astroCompiler_M, $t120)[1];
$t121 = $l2 + 32; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$l7 = unpack('V', $__astroCompiler_M, $t121)[1];
continue 6;
} while (false);
C9456::f9456(($l2 + 28) & 0xFFFFFFFF);
} while (false);
do {
$t122 = ($l6 !== 4294967294);
if ($t122) { break 1; }
$t123 = $l1 + 5; if ($t123 < 0 || $t123 + 1 > $__astroCompiler_N) __oob($t123);
$l15 = ord($__astroCompiler_M[$t123]);
$t124 = $l1; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l16 = unpack('V', $__astroCompiler_M, $t124)[1];
$t125 = $l16 + 28; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$l17 = unpack('V', $__astroCompiler_M, $t125)[1];
$t126 = $l16 + 24; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l18 = unpack('V', $__astroCompiler_M, $t126)[1];
$t127 = $l16 + 20; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$l16 = unpack('V', $__astroCompiler_M, $t127)[1];
C9985::f9985(($l2 + 124) & 0xFFFFFFFF, $l1);
do {
$t128 = $l2 + 124; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$t129 = ((unpack('V', $__astroCompiler_M, $t128)[1]) === 4294967294);
if ($t129) { break 1; }
$t130 = $l1 + 5; $t131 = $l15; if ($t130 < 0 || $t130 + 1 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255);
$t132 = $l1; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l15 = unpack('V', $__astroCompiler_M, $t132)[1];
$t133 = $l15 + 28; $t134 = $l17; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l15 + 24; $t136 = $l18; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255); $__astroCompiler_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroCompiler_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroCompiler_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l15 + 20; $t138 = $l16; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255); $__astroCompiler_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroCompiler_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroCompiler_M[$t137 + 3] = chr(($t138 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 28) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF, 36);
do {
$t139 = $l2 + 28; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$t140 = ((unpack('V', $__astroCompiler_M, $t139)[1]) !== 4294967294);
if ($t140) { break 1; }
$t141 = $l3; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
$t142 = $l2 + 104; $t143 = unpack('P', $__astroCompiler_M, $t141)[1]; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
__st64($__astroCompiler_M, $t142, $t143);
$t144 = $l3 + 8; if ($t144 < 0 || $t144 + 8 > $__astroCompiler_N) __oob($t144);
$t145 = $l2 + 112; $t146 = unpack('P', $__astroCompiler_M, $t144)[1]; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
__st64($__astroCompiler_M, $t145, $t146);
$t147 = $l2 + 32; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$l6 = unpack('V', $__astroCompiler_M, $t147)[1];
continue 6;
} while (false);
C9458::f9458(($l2 + 28) & 0xFFFFFFFF);
} while (false);
$l16 = 0;
$t148 = $l2 + 124; $t149 = 0; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255); $__astroCompiler_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroCompiler_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroCompiler_M[$t148 + 3] = chr(($t149 >> 24) & 255);
do {
do {
$t150 = ($l7 !== 4294967295);
if ($t150) { break 1; }
break 2;
} while (false);
C9457::f9457(($l2 + 124) & 0xFFFFFFFF);
$l16 = $l7;
} while (false);
$t151 = $l2 + 8; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
$t152 = $l2 + 29; $t153 = unpack('P', $__astroCompiler_M, $t151)[1]; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
__st64($__astroCompiler_M, $t152, $t153);
$t154 = $l2 + 16; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
$t155 = $l2 + 37; $t156 = unpack('P', $__astroCompiler_M, $t154)[1]; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
__st64($__astroCompiler_M, $t155, $t156);
$t157 = $l2 + 23; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$t158 = $l2 + 44; $t159 = unpack('V', $__astroCompiler_M, $t157)[1]; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$__astroCompiler_M[$t158] = chr($t159 & 255); $__astroCompiler_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroCompiler_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroCompiler_M[$t158 + 3] = chr(($t159 >> 24) & 255);
$t160 = $l2 + 28; $t161 = $l13; if ($t160 < 0 || $t160 + 1 > $__astroCompiler_N) __oob($t160);
$__astroCompiler_M[$t160] = chr($t161 & 255);
$t162 = $l2 + 124; $t163 = 1; if ($t162 < 0 || $t162 + 1 > $__astroCompiler_N) __oob($t162);
$__astroCompiler_M[$t162] = chr($t163 & 255);
$l1 = ((($l13 & 255) === 255)) ? (($l2 + 124) & 0xFFFFFFFF) : (($l2 + 28) & 0xFFFFFFFF);
$t164 = $l1; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
$t165 = $l2 + 64; $t166 = unpack('P', $__astroCompiler_M, $t164)[1]; if ($t165 < 0 || $t165 + 8 > $__astroCompiler_N) __oob($t165);
__st64($__astroCompiler_M, $t165, $t166);
$t167 = $l1 + 8; if ($t167 < 0 || $t167 + 8 > $__astroCompiler_N) __oob($t167);
$t168 = $l2 + 72; $t169 = unpack('P', $__astroCompiler_M, $t167)[1]; if ($t168 < 0 || $t168 + 8 > $__astroCompiler_N) __oob($t168);
__st64($__astroCompiler_M, $t168, $t169);
$t170 = $l1 + 16; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$t171 = $l2 + 80; $t172 = unpack('V', $__astroCompiler_M, $t170)[1]; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$__astroCompiler_M[$t171] = chr($t172 & 255); $__astroCompiler_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroCompiler_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroCompiler_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$l1 = 51;
$t173 = $l2 + 124; $t174 = 51; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$__astroCompiler_M[$t173] = chr($t174 & 255); $__astroCompiler_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroCompiler_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroCompiler_M[$t173 + 3] = chr(($t174 >> 24) & 255);
do {
$t175 = ($l6 === 4294967294);
if ($t175) { break 1; }
$t176 = $l2 + 112; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
$t177 = $l2 + 96; $t178 = unpack('P', $__astroCompiler_M, $t176)[1]; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
__st64($__astroCompiler_M, $t177, $t178);
$t179 = $l2 + 104; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
$t180 = $l2 + 88; $t181 = unpack('P', $__astroCompiler_M, $t179)[1]; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
__st64($__astroCompiler_M, $t180, $t181);
C9459::f9459(($l2 + 124) & 0xFFFFFFFF);
$l1 = $l6;
} while (false);
$t182 = $l0 + 36; $t183 = $l1; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$__astroCompiler_M[$t182] = chr($t183 & 255); $__astroCompiler_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroCompiler_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroCompiler_M[$t182 + 3] = chr(($t183 >> 24) & 255);
$t184 = $l0 + 28; $t185 = $l22; if ($t184 < 0 || $t184 + 8 > $__astroCompiler_N) __oob($t184);
__st64($__astroCompiler_M, $t184, $t185);
$t186 = $l0 + 24; $t187 = $l16; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$__astroCompiler_M[$t186] = chr($t187 & 255); $__astroCompiler_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroCompiler_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroCompiler_M[$t186 + 3] = chr(($t187 >> 24) & 255);
$t188 = $l2 + 88; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
$t189 = $l0 + 40; $t190 = unpack('P', $__astroCompiler_M, $t188)[1]; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
__st64($__astroCompiler_M, $t189, $t190);
$t191 = $l2 + 96; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
$t192 = $l0 + 48; $t193 = unpack('P', $__astroCompiler_M, $t191)[1]; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
__st64($__astroCompiler_M, $t192, $t193);
$t194 = $l2 + 64; if ($t194 < 0 || $t194 + 8 > $__astroCompiler_N) __oob($t194);
$t195 = $l0 + 56; $t196 = unpack('P', $__astroCompiler_M, $t194)[1]; if ($t195 < 0 || $t195 + 8 > $__astroCompiler_N) __oob($t195);
__st64($__astroCompiler_M, $t195, $t196);
$t197 = $l2 + 72; if ($t197 < 0 || $t197 + 8 > $__astroCompiler_N) __oob($t197);
$t198 = $l0 + 64; $t199 = unpack('P', $__astroCompiler_M, $t197)[1]; if ($t198 < 0 || $t198 + 8 > $__astroCompiler_N) __oob($t198);
__st64($__astroCompiler_M, $t198, $t199);
$t200 = $l2 + 80; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
$t201 = $l0 + 72; $t202 = unpack('V', $__astroCompiler_M, $t200)[1]; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$__astroCompiler_M[$t201] = chr($t202 & 255); $__astroCompiler_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroCompiler_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroCompiler_M[$t201 + 3] = chr(($t202 >> 24) & 255);
$l1 = (int)(($l9 === 2));
$t203 = $l0 + 20; $t204 = ($l1) ? (0.0) : $l20; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
__stb($__astroCompiler_M, $t203, pack('g', $t204));
$t205 = $l0 + 16; $t206 = ($l1) ? 0 : $l9; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$__astroCompiler_M[$t205] = chr($t206 & 255); $__astroCompiler_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroCompiler_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroCompiler_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$l1 = (int)(($l12 === 2));
$t207 = $l0 + 12; $t208 = ($l1) ? (1.0) : $l21; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
__stb($__astroCompiler_M, $t207, pack('g', $t208));
$t209 = $l0 + 8; $t210 = ($l1) ? 0 : $l12; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
$__astroCompiler_M[$t209] = chr($t210 & 255); $__astroCompiler_M[$t209 + 1] = chr(($t210 >> 8) & 255); $__astroCompiler_M[$t209 + 2] = chr(($t210 >> 16) & 255); $__astroCompiler_M[$t209 + 3] = chr(($t210 >> 24) & 255);
$l1 = (int)(($l14 === 2));
$t211 = $l0 + 4; $t212 = ($l1) ? (0.0) : $l19; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
__stb($__astroCompiler_M, $t211, pack('g', $t212));
$t213 = $l0; $t214 = ($l1) ? 0 : $l14; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$__astroCompiler_M[$t213] = chr($t214 & 255); $__astroCompiler_M[$t213 + 1] = chr(($t214 >> 8) & 255); $__astroCompiler_M[$t213 + 2] = chr(($t214 >> 16) & 255); $__astroCompiler_M[$t213 + 3] = chr(($t214 >> 24) & 255);
$t215 = $l0 + 78; $t216 = ((($l8 & 255) === 255)) ? 0 : $l8; if ($t215 < 0 || $t215 + 1 > $__astroCompiler_N) __oob($t215);
$__astroCompiler_M[$t215] = chr($t216 & 255);
$t217 = $l0 + 77; $t218 = ((($l11 & 255) === 255)) ? 0 : $l11; if ($t217 < 0 || $t217 + 1 > $__astroCompiler_N) __oob($t217);
$__astroCompiler_M[$t217] = chr($t218 & 255);
$t219 = $l0 + 76; $t220 = $l5 & 1; if ($t219 < 0 || $t219 + 1 > $__astroCompiler_N) __oob($t219);
$__astroCompiler_M[$t219] = chr($t220 & 255);
$__astroCompiler_G0 = ($l2 + 160) & 0xFFFFFFFF;
return;
} while (false);
$t221 = $l2 + 32; if ($t221 < 0 || $t221 + 1 > $__astroCompiler_N) __oob($t221);
$l11 = ord($__astroCompiler_M[$t221]);
C7435::f7435(($l2 + 28) & 0xFFFFFFFF);
continue 3;
} while (false);
$t222 = $l2 + 32; if ($t222 < 0 || $t222 + 1 > $__astroCompiler_N) __oob($t222);
$l8 = ord($__astroCompiler_M[$t222]);
C7435::f7435(($l2 + 28) & 0xFFFFFFFF);
continue 2;
} while (false);
$t223 = $l2 + 32; if ($t223 < 0 || $t223 + 1 > $__astroCompiler_N) __oob($t223);
$l10 = ord($__astroCompiler_M[$t223]);
C7435::f7435(($l2 + 28) & 0xFFFFFFFF);
$l5 = $l10;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
