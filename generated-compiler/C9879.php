<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9879 {
public static function f9879($l0, $l1) {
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
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l2 = ($__astroCompiler_G0 - 240) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = C9754::f9754($l3);
$l3 = $t3;
$t4 = $l2 + 21; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 16; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = $l3 & 255;
$t9 = $l2 + 20; $t10 = 2113664 >> ((($l5 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
C9176::f9176(($l2 + 204) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF, 1215624, 2);
$l1 = 4294967295;
do {
do {
do {
do {
$t11 = $l2 + 204; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l3 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l3 === 4294967295);
if ($t12) { break 1; }
$t13 = $l2 + 216; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l2 + 24; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l2 + 224; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l2 + 32; $t18 = unpack('V', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 2;
} while (false);
C9880::f9880(($l2 + 204) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
do {
$t19 = $l2 + 204; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l1 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = ($l1 === 4294967294);
if ($t20) { break 1; }
$t21 = $l2 + 220; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l2 + 24; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l2 + 228; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l2 + 32; $t26 = unpack('V', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l2 + 212; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$l12 = unpack('P', $__astroCompiler_M, $t27)[1];
$t28 = $l2 + 208; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l3 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l2 + 232; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l6 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l2 + 236; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l7 = unpack('V', $__astroCompiler_M, $t30)[1];
break 3;
} while (false);
do {
do {
$t31 = $l2 + 208; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$l6 = ord($__astroCompiler_M[$t31]);
$t32 = ($l6 > 6);
if ($t32) { break 1; }
$t33 = $l2 + 36; $t34 = 4294967294; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l7 = 0;
$t35 = $l2 + 40; $t36 = 0; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255);
break 2;
} while (false);
$t37 = $l2 + 16; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l1 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l1 + 28; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l3 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l1 + 24; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l7 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l1 + 20; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l1 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l2 + 21; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$l8 = ord($__astroCompiler_M[$t41]);
C9881::f9881(($l2 + 204) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
do {
$t42 = $l2 + 204; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = ((unpack('V', $__astroCompiler_M, $t42)[1]) === 4294967294);
if ($t43) { break 1; }
$t44 = $l2 + 16; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l9 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l9 + 28; $t46 = $l3; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l9 + 24; $t48 = $l7; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l9 + 20; $t50 = $l1; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l2 + 21; $t52 = $l8; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 72) & 0xFFFFFFFF, ($l2 + 204) & 0xFFFFFFFF, 36);
do {
$t53 = $l2 + 72; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = ((unpack('V', $__astroCompiler_M, $t53)[1]) !== 4294967294);
if ($t54) { break 1; }
C9176::f9176(($l2 + 204) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF, 1211087, 3);
$l1 = 4294967295;
$t55 = $l2 + 204; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l3 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = ($l3 === 4294967295);
if ($t56) { break 1; }
$t57 = $l2 + 216; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l2 + 24; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l2 + 224; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = $l2 + 32; $t62 = unpack('V', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l2 + 208; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$l12 = unpack('P', $__astroCompiler_M, $t63)[1];
$t64 = $l2 + 228; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l6 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = $l2 + 232; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l7 = unpack('V', $__astroCompiler_M, $t65)[1];
C7435::f7435(($l2 + 72) & 0xFFFFFFFF);
break 4;
} while (false);
__copy($__astroCompiler_M, ($l2 + 36) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF, 36);
do {
$t66 = $l2 + 36; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = ((unpack('V', $__astroCompiler_M, $t66)[1]) !== 4294967294);
if ($t67) { break 1; }
$t68 = $l2 + 40; if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$l7 = ord($__astroCompiler_M[$t68]);
break 2;
} while (false);
C7435::f7435(($l2 + 36) & 0xFFFFFFFF);
$l7 = 0;
} while (false);
C7555::f7555(($l2 + 204) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
$l1 = 4294967295;
do {
$t69 = $l2 + 204; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l3 = unpack('V', $__astroCompiler_M, $t69)[1];
$t70 = ($l3 === 4294967295);
if ($t70) { break 1; }
$t71 = $l2 + 216; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l2 + 24; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l2 + 224; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = $l2 + 32; $t76 = unpack('V', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
break 2;
} while (false);
$t77 = $l2 + 16; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l1 = unpack('V', $__astroCompiler_M, $t77)[1];
$t78 = $l1 + 28; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l3 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = $l1 + 24; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l8 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l1 + 20; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l1 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = $l2 + 21; if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$l9 = ord($__astroCompiler_M[$t81]);
C9882::f9882(($l2 + 204) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
do {
$t82 = $l2 + 204; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = ((unpack('V', $__astroCompiler_M, $t82)[1]) === 4294967295);
if ($t83) { break 1; }
$t84 = $l2 + 16; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l10 = unpack('V', $__astroCompiler_M, $t84)[1];
$t85 = $l10 + 28; $t86 = $l3; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l10 + 24; $t88 = $l8; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l10 + 20; $t90 = $l1; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l2 + 21; $t92 = $l9; if ($t91 < 0 || $t91 + 1 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255);
} while (false);
$t93 = $l2 + 228; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$t94 = $l2 + 136; $t95 = unpack('P', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l2 + 220; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
$t97 = $l2 + 128; $t98 = unpack('P', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = $l2 + 212; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
$t100 = $l2 + 120; $t101 = unpack('P', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
__st64($__astroCompiler_M, $t100, $t101);
$t102 = $l2 + 204; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
$t103 = $l2 + 112; $t104 = unpack('P', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
C7437::f7437(($l2 + 204) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
$t105 = $l2 + 212; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$l12 = unpack('P', $__astroCompiler_M, $t105)[1];
$t106 = $l2 + 208; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l3 = unpack('V', $__astroCompiler_M, $t106)[1];
do {
$t107 = $l2 + 204; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$l1 = unpack('V', $__astroCompiler_M, $t107)[1];
$t108 = ($l1 === 4294967294);
if ($t108) { break 1; }
$t109 = $l2 + 228; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$t110 = $l2 + 32; $t111 = unpack('V', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l2 + 220; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
$t113 = $l2 + 24; $t114 = unpack('P', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
__st64($__astroCompiler_M, $t113, $t114);
$t115 = $l2 + 232; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$l6 = unpack('V', $__astroCompiler_M, $t115)[1];
$t116 = $l2 + 236; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$l7 = unpack('V', $__astroCompiler_M, $t116)[1];
C7422::f7422(($l2 + 112) & 0xFFFFFFFF);
break 3;
} while (false);
$t117 = $l2 + 152; $t118 = $l12; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
__st64($__astroCompiler_M, $t117, $t118);
$t119 = $l2 + 148; $t120 = $l3; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
do {
do {
$t121 = $l2 + 112; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$t122 = ((unpack('V', $__astroCompiler_M, $t121)[1]) === 4294967295);
if ($t122) { break 1; }
$t123 = $l2 + 16; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$l1 = unpack('V', $__astroCompiler_M, $t123)[1];
$t124 = $l1 + 28; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l3 = unpack('V', $__astroCompiler_M, $t124)[1];
$t125 = $l1 + 24; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$l8 = unpack('V', $__astroCompiler_M, $t125)[1];
$t126 = $l1 + 20; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l1 = unpack('V', $__astroCompiler_M, $t126)[1];
$t127 = $l2 + 21; if ($t127 < 0 || $t127 + 1 > $__astroCompiler_N) __oob($t127);
$l9 = ord($__astroCompiler_M[$t127]);
C9882::f9882(($l2 + 204) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
do {
$t128 = $l2 + 204; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$t129 = ((unpack('V', $__astroCompiler_M, $t128)[1]) === 4294967295);
if ($t129) { break 1; }
$t130 = $l2 + 16; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l10 = unpack('V', $__astroCompiler_M, $t130)[1];
$t131 = $l10 + 28; $t132 = $l3; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l10 + 24; $t134 = $l8; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l10 + 20; $t136 = $l1; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255); $__astroCompiler_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroCompiler_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroCompiler_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l2 + 21; $t138 = $l9; if ($t137 < 0 || $t137 + 1 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255);
} while (false);
$t139 = $l2 + 228; if ($t139 < 0 || $t139 + 8 > $__astroCompiler_N) __oob($t139);
$t140 = $l2 + 96; $t141 = unpack('P', $__astroCompiler_M, $t139)[1]; if ($t140 < 0 || $t140 + 8 > $__astroCompiler_N) __oob($t140);
__st64($__astroCompiler_M, $t140, $t141);
$t142 = $l2 + 220; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
$t143 = $l2 + 88; $t144 = unpack('P', $__astroCompiler_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
__st64($__astroCompiler_M, $t143, $t144);
$t145 = $l2 + 212; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
$t146 = $l2 + 80; $t147 = unpack('P', $__astroCompiler_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
__st64($__astroCompiler_M, $t146, $t147);
$t148 = $l2 + 204; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
$t149 = $l2 + 72; $t150 = unpack('P', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__st64($__astroCompiler_M, $t149, $t150);
C9205::f9205(($l2 + 112) & 0xFFFFFFFF);
break 2;
} while (false);
$t151 = $l2 + 116; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$l13 = unpack('g', $__astroCompiler_M, $t151)[1];
$t152 = $l2 + 72; $t153 = 4294967295; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$__astroCompiler_M[$t152] = chr($t153 & 255); $__astroCompiler_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroCompiler_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroCompiler_M[$t152 + 3] = chr(($t153 >> 24) & 255);
$t154 = $l2 + 76; $t155 = $l13; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
__stb($__astroCompiler_M, $t154, pack('g', $t155));
} while (false);
C9883::f9883(($l2 + 8) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
$t156 = $l2 + 12; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$l13 = unpack('g', $__astroCompiler_M, $t156)[1];
$t157 = $l2 + 8; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$l8 = unpack('V', $__astroCompiler_M, $t157)[1];
C7555::f7555(($l2 + 204) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
$l1 = 4294967295;
do {
do {
do {
do {
do {
$t158 = $l2 + 204; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$l3 = unpack('V', $__astroCompiler_M, $t158)[1];
$t159 = ($l3 === 4294967295);
if ($t159) { break 1; }
$t160 = $l2 + 216; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
$t161 = $l2 + 24; $t162 = unpack('P', $__astroCompiler_M, $t160)[1]; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
__st64($__astroCompiler_M, $t161, $t162);
$t163 = $l2 + 224; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$t164 = $l2 + 32; $t165 = unpack('V', $__astroCompiler_M, $t163)[1]; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$__astroCompiler_M[$t164] = chr($t165 & 255); $__astroCompiler_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroCompiler_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroCompiler_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l2 + 208; if ($t166 < 0 || $t166 + 8 > $__astroCompiler_N) __oob($t166);
$l12 = unpack('P', $__astroCompiler_M, $t166)[1];
$t167 = $l2 + 228; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$l6 = unpack('V', $__astroCompiler_M, $t167)[1];
$t168 = $l2 + 232; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$l7 = unpack('V', $__astroCompiler_M, $t168)[1];
break 2;
} while (false);
$t169 = $l2 + 16; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$l1 = unpack('V', $__astroCompiler_M, $t169)[1];
$t170 = $l1 + 28; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$l3 = unpack('V', $__astroCompiler_M, $t170)[1];
$t171 = $l1 + 24; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$l9 = unpack('V', $__astroCompiler_M, $t171)[1];
$t172 = $l1 + 20; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$l1 = unpack('V', $__astroCompiler_M, $t172)[1];
$t173 = $l2 + 21; if ($t173 < 0 || $t173 + 1 > $__astroCompiler_N) __oob($t173);
$l10 = ord($__astroCompiler_M[$t173]);
C9882::f9882(($l2 + 204) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
do {
$t174 = $l2 + 204; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$t175 = ((unpack('V', $__astroCompiler_M, $t174)[1]) === 4294967295);
if ($t175) { break 1; }
$t176 = $l2 + 16; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$l11 = unpack('V', $__astroCompiler_M, $t176)[1];
$t177 = $l11 + 28; $t178 = $l3; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$__astroCompiler_M[$t177] = chr($t178 & 255); $__astroCompiler_M[$t177 + 1] = chr(($t178 >> 8) & 255); $__astroCompiler_M[$t177 + 2] = chr(($t178 >> 16) & 255); $__astroCompiler_M[$t177 + 3] = chr(($t178 >> 24) & 255);
$t179 = $l11 + 24; $t180 = $l9; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$__astroCompiler_M[$t179] = chr($t180 & 255); $__astroCompiler_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroCompiler_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroCompiler_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l11 + 20; $t182 = $l1; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$__astroCompiler_M[$t181] = chr($t182 & 255); $__astroCompiler_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroCompiler_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroCompiler_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l2 + 21; $t184 = $l10; if ($t183 < 0 || $t183 + 1 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255);
} while (false);
$t185 = $l2 + 228; if ($t185 < 0 || $t185 + 8 > $__astroCompiler_N) __oob($t185);
$t186 = $l2 + 184; $t187 = unpack('P', $__astroCompiler_M, $t185)[1]; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
__st64($__astroCompiler_M, $t186, $t187);
$t188 = $l2 + 220; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
$t189 = $l2 + 176; $t190 = unpack('P', $__astroCompiler_M, $t188)[1]; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
__st64($__astroCompiler_M, $t189, $t190);
$t191 = $l2 + 212; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
$t192 = $l2 + 168; $t193 = unpack('P', $__astroCompiler_M, $t191)[1]; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
__st64($__astroCompiler_M, $t192, $t193);
$t194 = $l2 + 204; if ($t194 < 0 || $t194 + 8 > $__astroCompiler_N) __oob($t194);
$t195 = $l2 + 160; $t196 = unpack('P', $__astroCompiler_M, $t194)[1]; if ($t195 < 0 || $t195 + 8 > $__astroCompiler_N) __oob($t195);
__st64($__astroCompiler_M, $t195, $t196);
C7437::f7437(($l2 + 204) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
$t197 = $l2 + 212; if ($t197 < 0 || $t197 + 8 > $__astroCompiler_N) __oob($t197);
$l12 = unpack('P', $__astroCompiler_M, $t197)[1];
$t198 = $l2 + 208; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$l3 = unpack('V', $__astroCompiler_M, $t198)[1];
do {
$t199 = $l2 + 204; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$l1 = unpack('V', $__astroCompiler_M, $t199)[1];
$t200 = ($l1 === 4294967294);
if ($t200) { break 1; }
$t201 = $l2 + 228; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$t202 = $l2 + 32; $t203 = unpack('V', $__astroCompiler_M, $t201)[1]; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$__astroCompiler_M[$t202] = chr($t203 & 255); $__astroCompiler_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroCompiler_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroCompiler_M[$t202 + 3] = chr(($t203 >> 24) & 255);
$t204 = $l2 + 220; if ($t204 < 0 || $t204 + 8 > $__astroCompiler_N) __oob($t204);
$t205 = $l2 + 24; $t206 = unpack('P', $__astroCompiler_M, $t204)[1]; if ($t205 < 0 || $t205 + 8 > $__astroCompiler_N) __oob($t205);
__st64($__astroCompiler_M, $t205, $t206);
$t207 = $l2 + 232; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$l6 = unpack('V', $__astroCompiler_M, $t207)[1];
$t208 = $l2 + 236; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$l7 = unpack('V', $__astroCompiler_M, $t208)[1];
C7422::f7422(($l2 + 160) & 0xFFFFFFFF);
break 2;
} while (false);
$t209 = $l2 + 196; $t210 = $l12; if ($t209 < 0 || $t209 + 8 > $__astroCompiler_N) __oob($t209);
__st64($__astroCompiler_M, $t209, $t210);
$t211 = $l2 + 192; $t212 = $l3; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$__astroCompiler_M[$t211] = chr($t212 & 255); $__astroCompiler_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroCompiler_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroCompiler_M[$t211 + 3] = chr(($t212 >> 24) & 255);
do {
do {
$t213 = $l2 + 160; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$t214 = ((unpack('V', $__astroCompiler_M, $t213)[1]) === 4294967295);
if ($t214) { break 1; }
$t215 = $l2 + 16; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$l1 = unpack('V', $__astroCompiler_M, $t215)[1];
$t216 = $l1 + 28; if ($t216 < 0 || $t216 + 4 > $__astroCompiler_N) __oob($t216);
$l3 = unpack('V', $__astroCompiler_M, $t216)[1];
$t217 = $l1 + 24; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$l9 = unpack('V', $__astroCompiler_M, $t217)[1];
$t218 = $l1 + 20; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$l1 = unpack('V', $__astroCompiler_M, $t218)[1];
$t219 = $l2 + 21; if ($t219 < 0 || $t219 + 1 > $__astroCompiler_N) __oob($t219);
$l10 = ord($__astroCompiler_M[$t219]);
C9882::f9882(($l2 + 204) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
do {
$t220 = $l2 + 204; if ($t220 < 0 || $t220 + 4 > $__astroCompiler_N) __oob($t220);
$t221 = ((unpack('V', $__astroCompiler_M, $t220)[1]) === 4294967295);
if ($t221) { break 1; }
$t222 = $l2 + 16; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$l11 = unpack('V', $__astroCompiler_M, $t222)[1];
$t223 = $l11 + 28; $t224 = $l3; if ($t223 < 0 || $t223 + 4 > $__astroCompiler_N) __oob($t223);
$__astroCompiler_M[$t223] = chr($t224 & 255); $__astroCompiler_M[$t223 + 1] = chr(($t224 >> 8) & 255); $__astroCompiler_M[$t223 + 2] = chr(($t224 >> 16) & 255); $__astroCompiler_M[$t223 + 3] = chr(($t224 >> 24) & 255);
$t225 = $l11 + 24; $t226 = $l9; if ($t225 < 0 || $t225 + 4 > $__astroCompiler_N) __oob($t225);
$__astroCompiler_M[$t225] = chr($t226 & 255); $__astroCompiler_M[$t225 + 1] = chr(($t226 >> 8) & 255); $__astroCompiler_M[$t225 + 2] = chr(($t226 >> 16) & 255); $__astroCompiler_M[$t225 + 3] = chr(($t226 >> 24) & 255);
$t227 = $l11 + 20; $t228 = $l1; if ($t227 < 0 || $t227 + 4 > $__astroCompiler_N) __oob($t227);
$__astroCompiler_M[$t227] = chr($t228 & 255); $__astroCompiler_M[$t227 + 1] = chr(($t228 >> 8) & 255); $__astroCompiler_M[$t227 + 2] = chr(($t228 >> 16) & 255); $__astroCompiler_M[$t227 + 3] = chr(($t228 >> 24) & 255);
$t229 = $l2 + 21; $t230 = $l10; if ($t229 < 0 || $t229 + 1 > $__astroCompiler_N) __oob($t229);
$__astroCompiler_M[$t229] = chr($t230 & 255);
} while (false);
$t231 = $l2 + 228; if ($t231 < 0 || $t231 + 8 > $__astroCompiler_N) __oob($t231);
$t232 = $l2 + 96; $t233 = unpack('P', $__astroCompiler_M, $t231)[1]; if ($t232 < 0 || $t232 + 8 > $__astroCompiler_N) __oob($t232);
__st64($__astroCompiler_M, $t232, $t233);
$t234 = $l2 + 220; if ($t234 < 0 || $t234 + 8 > $__astroCompiler_N) __oob($t234);
$t235 = $l2 + 88; $t236 = unpack('P', $__astroCompiler_M, $t234)[1]; if ($t235 < 0 || $t235 + 8 > $__astroCompiler_N) __oob($t235);
__st64($__astroCompiler_M, $t235, $t236);
$t237 = $l2 + 212; if ($t237 < 0 || $t237 + 8 > $__astroCompiler_N) __oob($t237);
$t238 = $l2 + 80; $t239 = unpack('P', $__astroCompiler_M, $t237)[1]; if ($t238 < 0 || $t238 + 8 > $__astroCompiler_N) __oob($t238);
__st64($__astroCompiler_M, $t238, $t239);
$t240 = $l2 + 204; if ($t240 < 0 || $t240 + 8 > $__astroCompiler_N) __oob($t240);
$t241 = $l2 + 72; $t242 = unpack('P', $__astroCompiler_M, $t240)[1]; if ($t241 < 0 || $t241 + 8 > $__astroCompiler_N) __oob($t241);
__st64($__astroCompiler_M, $t241, $t242);
C9205::f9205(($l2 + 160) & 0xFFFFFFFF);
break 2;
} while (false);
$t243 = $l2 + 164; if ($t243 < 0 || $t243 + 4 > $__astroCompiler_N) __oob($t243);
$l14 = unpack('g', $__astroCompiler_M, $t243)[1];
$t244 = $l2 + 72; $t245 = 4294967295; if ($t244 < 0 || $t244 + 4 > $__astroCompiler_N) __oob($t244);
$__astroCompiler_M[$t244] = chr($t245 & 255); $__astroCompiler_M[$t244 + 1] = chr(($t245 >> 8) & 255); $__astroCompiler_M[$t244 + 2] = chr(($t245 >> 16) & 255); $__astroCompiler_M[$t244 + 3] = chr(($t245 >> 24) & 255);
$t246 = $l2 + 76; $t247 = $l14; if ($t246 < 0 || $t246 + 4 > $__astroCompiler_N) __oob($t246);
__stb($__astroCompiler_M, $t246, pack('g', $t247));
} while (false);
C9883::f9883($l2, ($l2 + 72) & 0xFFFFFFFF);
$l14 = 0.5;
$l15 = 0.5;
do {
$t248 = $l2; if ($t248 < 0 || $t248 + 4 > $__astroCompiler_N) __oob($t248);
$l1 = unpack('V', $__astroCompiler_M, $t248)[1];
$t249 = (($l8 | $l1) === 0);
if ($t249) { break 1; }
do {
$t250 = $l1 & 1;
if ($t250) { break 1; }
$t251 = (($l8 & 1) === 0);
if ($t251) { break 6; }
$l15 = __f32((1.0) - $l13);
$l14 = $l13;
break 2;
} while (false);
$t252 = $l2 + 4; if ($t252 < 0 || $t252 + 4 > $__astroCompiler_N) __oob($t252);
$l15 = unpack('g', $__astroCompiler_M, $t252)[1];
$l14 = ($l8 & 1) ? $l13 : (__f32((1.0) - $l15));
} while (false);
do {
$t253 = ((__f32($l14 + $l15)) == (0.0));
if ($t253) { break 1; }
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
$t254 = $l6;
if ($t254 === 0) { break 1; } elseif ($t254 === 1) { break 2; } elseif ($t254 === 2) { break 3; } elseif ($t254 === 3) { break 4; } elseif ($t254 === 4) { break 5; } elseif ($t254 === 5) { break 6; } elseif ($t254 === 6) { break 5; } elseif ($t254 === 7) { break 7; } elseif ($t254 === 8) { break 8; } elseif ($t254 === 9) { break 9; } elseif ($t254 === 10) { break 10; } else { break 1; }
} while (false);
C8945::f8945(($l2 + 204) & 0xFFFFFFFF, ($l2 + 148) & 0xFFFFFFFF, $l14, ($l2 + 192) & 0xFFFFFFFF, $l15, $l7);
break 10;
} while (false);
C8921::f8921(($l2 + 204) & 0xFFFFFFFF, ($l2 + 148) & 0xFFFFFFFF, $l14, ($l2 + 192) & 0xFFFFFFFF, $l15, $l7);
break 9;
} while (false);
C8938::f8938(($l2 + 204) & 0xFFFFFFFF, ($l2 + 148) & 0xFFFFFFFF, $l14, ($l2 + 192) & 0xFFFFFFFF, $l15, $l7);
break 8;
} while (false);
C8949::f8949(($l2 + 204) & 0xFFFFFFFF, ($l2 + 148) & 0xFFFFFFFF, $l14, ($l2 + 192) & 0xFFFFFFFF, $l15, $l7);
break 7;
} while (false);
C8958::f8958(($l2 + 204) & 0xFFFFFFFF, ($l2 + 148) & 0xFFFFFFFF, $l14, ($l2 + 192) & 0xFFFFFFFF, $l15, $l7);
break 6;
} while (false);
C8955::f8955(($l2 + 204) & 0xFFFFFFFF, ($l2 + 148) & 0xFFFFFFFF, $l14, ($l2 + 192) & 0xFFFFFFFF, $l15, $l7);
break 5;
} while (false);
C8929::f8929(($l2 + 204) & 0xFFFFFFFF, ($l2 + 148) & 0xFFFFFFFF, $l14, ($l2 + 192) & 0xFFFFFFFF, $l15, $l7);
break 4;
} while (false);
C8935::f8935(($l2 + 204) & 0xFFFFFFFF, ($l2 + 148) & 0xFFFFFFFF, $l14, ($l2 + 192) & 0xFFFFFFFF, $l15, $l7);
break 3;
} while (false);
C8941::f8941(($l2 + 204) & 0xFFFFFFFF, ($l2 + 148) & 0xFFFFFFFF, $l14, ($l2 + 192) & 0xFFFFFFFF, $l15, $l7);
break 2;
} while (false);
C8952::f8952(($l2 + 204) & 0xFFFFFFFF, ($l2 + 148) & 0xFFFFFFFF, $l14, ($l2 + 192) & 0xFFFFFFFF, $l15, $l7);
} while (false);
$t255 = $l2 + 204; if ($t255 < 0 || $t255 + 1 > $__astroCompiler_N) __oob($t255);
$l8 = ord($__astroCompiler_M[$t255]);
$t256 = ($l8 !== 255);
if ($t256) { break 3; }
$t257 = $l2 + 16; if ($t257 < 0 || $t257 + 4 > $__astroCompiler_N) __oob($t257);
$l1 = unpack('V', $__astroCompiler_M, $t257)[1];
$t258 = $l1 + 20; if ($t258 < 0 || $t258 + 4 > $__astroCompiler_N) __oob($t258);
$t259 = $l1 + 24; if ($t259 < 0 || $t259 + 4 > $__astroCompiler_N) __oob($t259);
$l7 = ((((unpack('V', $__astroCompiler_M, $t258)[1]) - (unpack('V', $__astroCompiler_M, $t259)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t260 = $l1 + 28; if ($t260 < 0 || $t260 + 4 > $__astroCompiler_N) __oob($t260);
$l6 = unpack('V', $__astroCompiler_M, $t260)[1];
$l1 = 33;
break 4;
} while (false);
$t261 = $l2 + 16; if ($t261 < 0 || $t261 + 4 > $__astroCompiler_N) __oob($t261);
$l1 = unpack('V', $__astroCompiler_M, $t261)[1];
$t262 = $l1 + 20; if ($t262 < 0 || $t262 + 4 > $__astroCompiler_N) __oob($t262);
$t263 = $l1 + 24; if ($t263 < 0 || $t263 + 4 > $__astroCompiler_N) __oob($t263);
$l7 = ((((unpack('V', $__astroCompiler_M, $t262)[1]) - (unpack('V', $__astroCompiler_M, $t263)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t264 = $l1 + 28; if ($t264 < 0 || $t264 + 4 > $__astroCompiler_N) __oob($t264);
$l6 = unpack('V', $__astroCompiler_M, $t264)[1];
C8883::f8883(($l2 + 192) & 0xFFFFFFFF);
$l1 = 33;
} while (false);
C8883::f8883(($l2 + 148) & 0xFFFFFFFF);
break 5;
} while (false);
$l1 = 4294967294;
$t265 = $l2 + 208; if ($t265 < 0 || $t265 + 8 > $__astroCompiler_N) __oob($t265);
$l12 = unpack('P', $__astroCompiler_M, $t265)[1];
$t266 = $l2 + 204; if ($t266 < 0 || $t266 + 4 > $__astroCompiler_N) __oob($t266);
$l3 = unpack('V', $__astroCompiler_M, $t266)[1];
} while (false);
C8883::f8883(($l2 + 192) & 0xFFFFFFFF);
C8883::f8883(($l2 + 148) & 0xFFFFFFFF);
$t267 = ($l8 === 255);
if ($t267) { break 3; }
$t268 = $l2 + 76; $t269 = $l12; if ($t268 < 0 || $t268 + 8 > $__astroCompiler_N) __oob($t268);
__st64($__astroCompiler_M, $t268, $t269);
$t270 = $l2 + 72; $t271 = $l3; if ($t270 < 0 || $t270 + 4 > $__astroCompiler_N) __oob($t270);
$__astroCompiler_M[$t270] = chr($t271 & 255); $__astroCompiler_M[$t270 + 1] = chr(($t271 >> 8) & 255); $__astroCompiler_M[$t270 + 2] = chr(($t271 >> 16) & 255); $__astroCompiler_M[$t270 + 3] = chr(($t271 >> 24) & 255);
C9721::f9721(($l2 + 204) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
do {
$t272 = $l2 + 204; if ($t272 < 0 || $t272 + 4 > $__astroCompiler_N) __oob($t272);
$l1 = unpack('V', $__astroCompiler_M, $t272)[1];
$t273 = ($l1 === 4294967295);
if ($t273) { break 1; }
$t274 = $l2 + 224; if ($t274 < 0 || $t274 + 4 > $__astroCompiler_N) __oob($t274);
$t275 = $l0 + 24; $t276 = unpack('V', $__astroCompiler_M, $t274)[1]; if ($t275 < 0 || $t275 + 4 > $__astroCompiler_N) __oob($t275);
$__astroCompiler_M[$t275] = chr($t276 & 255); $__astroCompiler_M[$t275 + 1] = chr(($t276 >> 8) & 255); $__astroCompiler_M[$t275 + 2] = chr(($t276 >> 16) & 255); $__astroCompiler_M[$t275 + 3] = chr(($t276 >> 24) & 255);
$t277 = $l2 + 216; if ($t277 < 0 || $t277 + 8 > $__astroCompiler_N) __oob($t277);
$t278 = $l0 + 16; $t279 = unpack('P', $__astroCompiler_M, $t277)[1]; if ($t278 < 0 || $t278 + 8 > $__astroCompiler_N) __oob($t278);
__st64($__astroCompiler_M, $t278, $t279);
$t280 = $l2 + 208; if ($t280 < 0 || $t280 + 8 > $__astroCompiler_N) __oob($t280);
$t281 = $l0 + 8; $t282 = unpack('P', $__astroCompiler_M, $t280)[1]; if ($t281 < 0 || $t281 + 8 > $__astroCompiler_N) __oob($t281);
__st64($__astroCompiler_M, $t281, $t282);
$t283 = $l2 + 228; if ($t283 < 0 || $t283 + 8 > $__astroCompiler_N) __oob($t283);
$t284 = $l0 + 28; $t285 = unpack('P', $__astroCompiler_M, $t283)[1]; if ($t284 < 0 || $t284 + 8 > $__astroCompiler_N) __oob($t284);
__st64($__astroCompiler_M, $t284, $t285);
$t286 = $l0 + 4; $t287 = $l1; if ($t286 < 0 || $t286 + 4 > $__astroCompiler_N) __oob($t286);
$__astroCompiler_M[$t286] = chr($t287 & 255); $__astroCompiler_M[$t286 + 1] = chr(($t287 >> 8) & 255); $__astroCompiler_M[$t286 + 2] = chr(($t287 >> 16) & 255); $__astroCompiler_M[$t286 + 3] = chr(($t287 >> 24) & 255);
$t288 = $l0; $t289 = 4294967295; if ($t288 < 0 || $t288 + 4 > $__astroCompiler_N) __oob($t288);
$__astroCompiler_M[$t288] = chr($t289 & 255); $__astroCompiler_M[$t288 + 1] = chr(($t289 >> 8) & 255); $__astroCompiler_M[$t288 + 2] = chr(($t289 >> 16) & 255); $__astroCompiler_M[$t288 + 3] = chr(($t289 >> 24) & 255);
C8883::f8883(($l2 + 72) & 0xFFFFFFFF);
break 5;
} while (false);
$t290 = $l2 + 80; if ($t290 < 0 || $t290 + 4 > $__astroCompiler_N) __oob($t290);
$t291 = $l0 + 12; $t292 = unpack('V', $__astroCompiler_M, $t290)[1]; if ($t291 < 0 || $t291 + 4 > $__astroCompiler_N) __oob($t291);
$__astroCompiler_M[$t291] = chr($t292 & 255); $__astroCompiler_M[$t291 + 1] = chr(($t292 >> 8) & 255); $__astroCompiler_M[$t291 + 2] = chr(($t292 >> 16) & 255); $__astroCompiler_M[$t291 + 3] = chr(($t292 >> 24) & 255);
$t293 = $l2 + 72; if ($t293 < 0 || $t293 + 8 > $__astroCompiler_N) __oob($t293);
$t294 = $l0 + 4; $t295 = unpack('P', $__astroCompiler_M, $t293)[1]; if ($t294 < 0 || $t294 + 8 > $__astroCompiler_N) __oob($t294);
__st64($__astroCompiler_M, $t294, $t295);
$t296 = $l0; $t297 = 4294967294; if ($t296 < 0 || $t296 + 4 > $__astroCompiler_N) __oob($t296);
$__astroCompiler_M[$t296] = chr($t297 & 255); $__astroCompiler_M[$t296 + 1] = chr(($t297 >> 8) & 255); $__astroCompiler_M[$t296 + 2] = chr(($t297 >> 16) & 255); $__astroCompiler_M[$t296 + 3] = chr(($t297 >> 24) & 255);
break 4;
} while (false);
C11809::f11809(1211464);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t298 = $l2 + 208; if ($t298 < 0 || $t298 + 8 > $__astroCompiler_N) __oob($t298);
$l12 = unpack('P', $__astroCompiler_M, $t298)[1];
$t299 = $l2 + 228; if ($t299 < 0 || $t299 + 4 > $__astroCompiler_N) __oob($t299);
$l6 = unpack('V', $__astroCompiler_M, $t299)[1];
$t300 = $l2 + 232; if ($t300 < 0 || $t300 + 4 > $__astroCompiler_N) __oob($t300);
$l7 = unpack('V', $__astroCompiler_M, $t300)[1];
} while (false);
$t301 = $l0 + 8; $t302 = $l12; if ($t301 < 0 || $t301 + 8 > $__astroCompiler_N) __oob($t301);
__st64($__astroCompiler_M, $t301, $t302);
$t303 = $l0 + 4; $t304 = $l3; if ($t303 < 0 || $t303 + 4 > $__astroCompiler_N) __oob($t303);
$__astroCompiler_M[$t303] = chr($t304 & 255); $__astroCompiler_M[$t303 + 1] = chr(($t304 >> 8) & 255); $__astroCompiler_M[$t303 + 2] = chr(($t304 >> 16) & 255); $__astroCompiler_M[$t303 + 3] = chr(($t304 >> 24) & 255);
$t305 = $l0; $t306 = $l1; if ($t305 < 0 || $t305 + 4 > $__astroCompiler_N) __oob($t305);
$__astroCompiler_M[$t305] = chr($t306 & 255); $__astroCompiler_M[$t305 + 1] = chr(($t306 >> 8) & 255); $__astroCompiler_M[$t305 + 2] = chr(($t306 >> 16) & 255); $__astroCompiler_M[$t305 + 3] = chr(($t306 >> 24) & 255);
$t307 = $l2 + 24; if ($t307 < 0 || $t307 + 8 > $__astroCompiler_N) __oob($t307);
$t308 = $l0 + 16; $t309 = unpack('P', $__astroCompiler_M, $t307)[1]; if ($t308 < 0 || $t308 + 8 > $__astroCompiler_N) __oob($t308);
__st64($__astroCompiler_M, $t308, $t309);
$t310 = $l2 + 32; if ($t310 < 0 || $t310 + 4 > $__astroCompiler_N) __oob($t310);
$t311 = $l0 + 24; $t312 = unpack('V', $__astroCompiler_M, $t310)[1]; if ($t311 < 0 || $t311 + 4 > $__astroCompiler_N) __oob($t311);
$__astroCompiler_M[$t311] = chr($t312 & 255); $__astroCompiler_M[$t311 + 1] = chr(($t312 >> 8) & 255); $__astroCompiler_M[$t311 + 2] = chr(($t312 >> 16) & 255); $__astroCompiler_M[$t311 + 3] = chr(($t312 >> 24) & 255);
$t313 = $l0 + 32; $t314 = $l7; if ($t313 < 0 || $t313 + 4 > $__astroCompiler_N) __oob($t313);
$__astroCompiler_M[$t313] = chr($t314 & 255); $__astroCompiler_M[$t313 + 1] = chr(($t314 >> 8) & 255); $__astroCompiler_M[$t313 + 2] = chr(($t314 >> 16) & 255); $__astroCompiler_M[$t313 + 3] = chr(($t314 >> 24) & 255);
$t315 = $l0 + 28; $t316 = $l6; if ($t315 < 0 || $t315 + 4 > $__astroCompiler_N) __oob($t315);
$__astroCompiler_M[$t315] = chr($t316 & 255); $__astroCompiler_M[$t315 + 1] = chr(($t316 >> 8) & 255); $__astroCompiler_M[$t315 + 2] = chr(($t316 >> 16) & 255); $__astroCompiler_M[$t315 + 3] = chr(($t316 >> 24) & 255);
} while (false);
do {
$t317 = $l2 + 21; if ($t317 < 0 || $t317 + 1 > $__astroCompiler_N) __oob($t317);
$l0 = ord($__astroCompiler_M[$t317]);
$t318 = ($l0 === 255);
if ($t318) { break 1; }
$t319 = $l2 + 16; if ($t319 < 0 || $t319 + 4 > $__astroCompiler_N) __oob($t319);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t319)[1]);
} while (false);
C11463::f11463($l5, $l4);
$__astroCompiler_G0 = ($l2 + 240) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
