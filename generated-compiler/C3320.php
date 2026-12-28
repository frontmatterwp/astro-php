<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3320 {
public static function f3320($l0, $l1, $l2) {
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
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l3 = ($__astroCompiler_G0 - 496) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l2 + 215; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 68; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 68; $t3 = (ord($__astroCompiler_M[$t1])) ? 1 : (ord($__astroCompiler_M[$t0])); if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$t4 = $l2 + 211; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 69; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 69; $t7 = (ord($__astroCompiler_M[$t5])) ? 1 : (ord($__astroCompiler_M[$t4])); if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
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
$t8 = $l2 + 340; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l4; if ($t9 < 0 || $t9 + 2 > $__astroCompiler_N) __oob($t9);
$t10 = (((ord($__astroCompiler_M[$t9]) | (ord($__astroCompiler_M[$t9 + 1]) << 8))) !== 136);
if ($t10) { break 1; }
$t11 = $l4 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l4 + 98; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ord($__astroCompiler_M[$t12]);
if ($t13) { break 12; }
$t14 = $l4 + 96; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l5 = ord($__astroCompiler_M[$t14]);
do {
do {
$t15 = $l4 + 32; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ((unpack('V', $__astroCompiler_M, $t15)[1]) === 0);
if ($t16) { break 1; }
C3422::f3422(($l3 + 280) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
$t17 = $l3 + 280; $t18 = 0; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
do {
$t19 = $l4 + 92; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l6 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = ($l6 === 0);
if ($t20) { break 1; }
$t21 = $l4 + 56; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l7 = ord($__astroCompiler_M[$t21]);
$t22 = $l3 + 192; $t23 = 0; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l3 + 184; $t25 = 17179869184; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = 0 + 1095248; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l3 + 196; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = 0 + 1095256; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l3 + 204; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$l8 = ($l1 + 8) & 0xFFFFFFFF;
$t32 = $l1 + 8; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l9 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l1 + 12; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l10 = unpack('V', $__astroCompiler_M, $t33)[1];
$l11 = ($l9 + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l12 = ($l3 + 312) & 0xFFFFFFFF;
$l13 = ((($l3 + 184) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l4 = $l9;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
do {
do {
$t34 = ($l4 === $l11);
if ($t34) { break 1; }
$t35 = $l4; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$t36 = ord($__astroCompiler_M[$t35]);
if ($t36 === 0) { break 2; } elseif ($t36 === 1) { break 3; } elseif ($t36 === 2) { break 4; } elseif ($t36 === 3) { break 5; } elseif ($t36 === 4) { break 6; } else { break 2; }
} while (false);
$t37 = $l0 + 64; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l3 + 192; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l4 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l0 + 64; $t40 = ((unpack('V', $__astroCompiler_M, $t37)[1]) + $l4) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
do {
do {
do {
$t41 = (((((((int)(($l17 !== 0))) | $l16) | $l14) | $l15) & 1) === 0);
if ($t41) { break 1; }
$t42 = $l16 & 1;
if ($t42) { break 2; }
$t43 = $l2 + 312; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l1 = unpack('V', $__astroCompiler_M, $t43)[1];
$l4 = 0;
$l11 = 0;
break 14;
} while (false);
$l1 = ($l0 + 36) & 0xFFFFFFFF;
$t44 = ($l4 === 0);
if ($t44) { break 2; }
$t45 = $l3 + 381; $t46 = 0; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255);
$t47 = $l3 + 184; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l3 + 296; $t49 = unpack('V', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l3 + 376; $t51 = 0; if ($t50 < 0 || $t50 + 2 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255);
$t52 = $l3 + 372; $t53 = 4294967295; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l3 + 356; $t55 = 0; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l3 + 340; $t57 = 0; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l3 + 324; $t59 = 0; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l3 + 380; $t61 = $l5 ^ 1; if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255);
$t62 = $l13; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l3 + 300; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l13 + 8; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l3 + 308; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l13 + 16; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l3 + 316; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
C2953::f2953($l1, ($l3 + 296) & 0xFFFFFFFF);
break 23;
} while (false);
do {
do {
$t71 = (($l5 & 255) === 0);
if ($t71) { break 1; }
$t72 = $l3 + 280; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l4 = (unpack('V', $__astroCompiler_M, $t72)[1]) ? (($l3 + 280) & 0xFFFFFFFF) : 0;
$t73 = $l2 + 312; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l1 = unpack('V', $__astroCompiler_M, $t73)[1];
break 2;
} while (false);
$t74 = $l2 + 312; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l1 = unpack('V', $__astroCompiler_M, $t74)[1];
$l4 = 0;
$l11 = 0;
$t75 = $l3 + 280; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = unpack('V', $__astroCompiler_M, $t75)[1];
if ($t76) { break 13; }
} while (false);
C2846::f2846(($l3 + 296) & 0xFFFFFFFF, $l4, $l1, $l2);
do {
do {
$t77 = (($l5 & 255) === 0);
if ($t77) { break 1; }
$t78 = $l2 + 352; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
C1316::f1316(($l2 + 104) & 0xFFFFFFFF, ($l3 + 296) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t78)[1]);
break 2;
} while (false);
$t79 = $l3 + 296; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l3 + 280; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
$t82 = $l3 + 304; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
$t83 = $l3 + 288; $t84 = unpack('P', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
} while (false);
$t85 = $l3 + 300; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
$t86 = $l3 + 264; $t87 = unpack('P', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
$t88 = $l3 + 308; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = $l3 + 272; $t90 = unpack('V', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l3 + 296; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$l4 = unpack('V', $__astroCompiler_M, $t91)[1];
$l11 = 1;
break 12;
} while (false);
$t92 = $l3 + 381; $t93 = 0; if ($t92 < 0 || $t92 + 1 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255);
$t94 = $l3 + 376; $t95 = 0; if ($t94 < 0 || $t94 + 2 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255);
$t96 = $l3 + 372; $t97 = 4294967295; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l3 + 356; $t99 = 0; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l3 + 340; $t101 = 0; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l3 + 324; $t103 = 0; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l3 + 296; $t105 = 4294967295; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l3 + 380; $t107 = $l5 ^ 1; if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255);
C2953::f2953($l1, ($l3 + 296) & 0xFFFFFFFF);
break 12;
} while (false);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t108 = $l0 + 70; if ($t108 < 0 || $t108 + 1 > $__astroCompiler_N) __oob($t108);
$l14 = (ord($__astroCompiler_M[$t108])) | $l14;
continue 7;
} while (false);
$l18 = ($l4 + 4) & 0xFFFFFFFF;
$t109 = $l18; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l1 = unpack('V', $__astroCompiler_M, $t109)[1];
$t110 = $l1 + 24; if ($t110 < 0 || $t110 + 1 > $__astroCompiler_N) __oob($t110);
$t111 = ((ord($__astroCompiler_M[$t110])) !== 65);
if ($t111) { break 3; }
$t112 = $l1 + 43; if ($t112 < 0 || $t112 + 1 > $__astroCompiler_N) __oob($t112);
$l19 = ord($__astroCompiler_M[$t112]);
do {
do {
do {
do {
do {
do {
$t113 = $l1 + 41; if ($t113 < 0 || $t113 + 1 > $__astroCompiler_N) __oob($t113);
$t114 = ord($__astroCompiler_M[$t113]);
if ($t114 === 0) { break 1; } elseif ($t114 === 1) { break 2; } elseif ($t114 === 2) { break 3; } elseif ($t114 === 3) { break 4; } else { break 1; }
} while (false);
C11753::f11753(1094512, 40, 1098800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t115 = $l1 + 28; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$l20 = unpack('V', $__astroCompiler_M, $t115)[1];
$t116 = $l20 + 8; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$l21 = unpack('V', $__astroCompiler_M, $t116)[1];
$t117 = $l20 + 12; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$l20 = unpack('V', $__astroCompiler_M, $t117)[1];
$l22 = 0;
$l23 = 0;
break 4;
} while (false);
$t118 = $l1 + 28; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$l21 = unpack('V', $__astroCompiler_M, $t118)[1];
$t119 = $l3 + 216; $t120 = 42; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l3 + 212; $t122 = ($l21 + 8) & 0xFFFFFFFF; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
C1066::f1066(($l3 + 296) & 0xFFFFFFFF, 1048651, ($l3 + 212) & 0xFFFFFFFF);
$t123 = $l3 + 304; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$l20 = unpack('V', $__astroCompiler_M, $t123)[1];
$t124 = $l3 + 456; $t125 = $l20; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l3 + 296; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
$t127 = $l3 + 448; $t128 = unpack('P', $__astroCompiler_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
__st64($__astroCompiler_M, $t127, $t128);
$l23 = 1;
$l22 = 0;
break 2;
} while (false);
$t129 = $l1 + 28; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$l21 = unpack('V', $__astroCompiler_M, $t129)[1];
$t130 = $l3 + 216; $t131 = 42; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255); $__astroCompiler_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroCompiler_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroCompiler_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l3 + 212; $t133 = ($l21 + 8) & 0xFFFFFFFF; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
C1066::f1066(($l3 + 296) & 0xFFFFFFFF, 1048644, ($l3 + 212) & 0xFFFFFFFF);
$t134 = $l3 + 304; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$l20 = unpack('V', $__astroCompiler_M, $t134)[1];
$t135 = $l3 + 456; $t136 = $l20; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255); $__astroCompiler_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroCompiler_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroCompiler_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l3 + 296; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
$t138 = $l3 + 448; $t139 = unpack('P', $__astroCompiler_M, $t137)[1]; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
__st64($__astroCompiler_M, $t138, $t139);
$l23 = 0;
$l22 = 1;
} while (false);
$t140 = $l3 + 452; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l21 = unpack('V', $__astroCompiler_M, $t140)[1];
} while (false);
$t141 = $l2 + 316; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
C1018::f1018(($l3 + 480) & 0xFFFFFFFF, $l2, $l21, $l20, unpack('V', $__astroCompiler_M, $t141)[1], 32);
do {
do {
$t142 = $l1 + 28; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$t143 = C1208::f1208(($l3 + 184) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t142)[1]) + 8) & 0xFFFFFFFF);
$l21 = $t143;
$t144 = ($l21 === 0);
if ($t144) { break 1; }
$t145 = $l3 + 488; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
$t146 = $l21 + 8; $t147 = unpack('P', $__astroCompiler_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
__st64($__astroCompiler_M, $t146, $t147);
$t148 = $l3 + 480; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
$t149 = $l21; $t150 = unpack('P', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__st64($__astroCompiler_M, $t149, $t150);
break 2;
} while (false);
$t151 = $l1 + 28; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$l1 = unpack('V', $__astroCompiler_M, $t151)[1];
$t152 = $l1 + 8; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
$t153 = $l3 + 464; $t154 = unpack('P', $__astroCompiler_M, $t152)[1]; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
__st64($__astroCompiler_M, $t153, $t154);
$t155 = $l1 + 16; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$t156 = $l3 + 472; $t157 = unpack('V', $__astroCompiler_M, $t155)[1]; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$__astroCompiler_M[$t156] = chr($t157 & 255); $__astroCompiler_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroCompiler_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroCompiler_M[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = $l18; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$l1 = unpack('V', $__astroCompiler_M, $t158)[1];
$t159 = $l3 + 480; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
$t160 = $l12; $t161 = unpack('P', $__astroCompiler_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
__st64($__astroCompiler_M, $t160, $t161);
$t162 = $l3 + 488; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
$t163 = $l12 + 8; $t164 = unpack('P', $__astroCompiler_M, $t162)[1]; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
__st64($__astroCompiler_M, $t163, $t164);
$t165 = $l3 + 330; $t166 = 0; if ($t165 < 0 || $t165 + 1 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255);
$t167 = $l3 + 296; $t168 = 0; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l1 + 43; if ($t169 < 0 || $t169 + 1 > $__astroCompiler_N) __oob($t169);
$t170 = $l3 + 329; $t171 = ord($__astroCompiler_M[$t169]); if ($t170 < 0 || $t170 + 1 > $__astroCompiler_N) __oob($t170);
$__astroCompiler_M[$t170] = chr($t171 & 255);
$t172 = $l1 + 41; if ($t172 < 0 || $t172 + 1 > $__astroCompiler_N) __oob($t172);
$t173 = $l3 + 328; $t174 = ord($__astroCompiler_M[$t172]); if ($t173 < 0 || $t173 + 1 > $__astroCompiler_N) __oob($t173);
$__astroCompiler_M[$t173] = chr($t174 & 255);
C3041::f3041(($l3 + 212) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF, ($l3 + 464) & 0xFFFFFFFF, ($l3 + 296) & 0xFFFFFFFF);
} while (false);
$t175 = $l22;
if ($t175) { break 4; }
break 5;
} while (false);
$l1 = ($l4 + 4) & 0xFFFFFFFF;
$l18 = ($l4 + 8) & 0xFFFFFFFF;
$l4 = $l18;
$t176 = $l1; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$l1 = unpack('V', $__astroCompiler_M, $t176)[1];
$t177 = $l1 + 51; if ($t177 < 0 || $t177 + 1 > $__astroCompiler_N) __oob($t177);
$t178 = ord($__astroCompiler_M[$t177]);
if ($t178) { continue 5; }
do {
$t179 = $l1 + 24; if ($t179 < 0 || $t179 + 1 > $__astroCompiler_N) __oob($t179);
$t180 = ((ord($__astroCompiler_M[$t179])) !== 65);
if ($t180) { break 1; }
$t181 = $l1 + 28; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$l4 = unpack('V', $__astroCompiler_M, $t181)[1];
$t182 = $l4 + 8; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$t183 = $l4 + 12; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
C1315::f1315($l12, $l2, unpack('V', $__astroCompiler_M, $t182)[1], unpack('V', $__astroCompiler_M, $t183)[1]);
$t184 = $l1 + 28; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$l4 = unpack('V', $__astroCompiler_M, $t184)[1];
$t185 = $l4 + 8; if ($t185 < 0 || $t185 + 8 > $__astroCompiler_N) __oob($t185);
$t186 = $l3 + 480; $t187 = unpack('P', $__astroCompiler_M, $t185)[1]; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
__st64($__astroCompiler_M, $t186, $t187);
$t188 = $l4 + 16; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$t189 = $l3 + 488; $t190 = unpack('V', $__astroCompiler_M, $t188)[1]; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$__astroCompiler_M[$t189] = chr($t190 & 255); $__astroCompiler_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroCompiler_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroCompiler_M[$t189 + 3] = chr(($t190 >> 24) & 255);
$l4 = ($l18 + 4294967292) & 0xFFFFFFFF;
$t191 = $l4; if ($t191 < 0 || $t191 + 4 > $__astroCompiler_N) __oob($t191);
$l1 = unpack('V', $__astroCompiler_M, $t191)[1];
$t192 = $l3 + 330; $t193 = 0; if ($t192 < 0 || $t192 + 1 > $__astroCompiler_N) __oob($t192);
$__astroCompiler_M[$t192] = chr($t193 & 255);
$t194 = $l3 + 328; $t195 = 255; if ($t194 < 0 || $t194 + 1 > $__astroCompiler_N) __oob($t194);
$__astroCompiler_M[$t194] = chr($t195 & 255);
$t196 = $l3 + 296; $t197 = 0; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$__astroCompiler_M[$t196] = chr($t197 & 255); $__astroCompiler_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroCompiler_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroCompiler_M[$t196 + 3] = chr(($t197 >> 24) & 255);
$t198 = $l1 + 50; if ($t198 < 0 || $t198 + 1 > $__astroCompiler_N) __oob($t198);
$t199 = $l3 + 329; $t200 = ord($__astroCompiler_M[$t198]); if ($t199 < 0 || $t199 + 1 > $__astroCompiler_N) __oob($t199);
$__astroCompiler_M[$t199] = chr($t200 & 255);
C3041::f3041(($l3 + 212) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF, ($l3 + 480) & 0xFFFFFFFF, ($l3 + 296) & 0xFFFFFFFF);
$t201 = $l4; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$l1 = unpack('V', $__astroCompiler_M, $t201)[1];
} while (false);
$t202 = $l1 + 50; if ($t202 < 0 || $t202 + 1 > $__astroCompiler_N) __oob($t202);
$l4 = ord($__astroCompiler_M[$t202]);
$l16 = $l4 | $l16;
$l17 = ($l17 + (($l4 ^ 4294967295) & 1)) & 0xFFFFFFFF;
$l4 = $l18;
continue 5;
} while (false);
$t203 = (($l4 + 4) & 0xFFFFFFFF); if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$l1 = unpack('V', $__astroCompiler_M, $t203)[1];
$t204 = $l1 + 24; if ($t204 < 0 || $t204 + 1 > $__astroCompiler_N) __oob($t204);
$t205 = ((ord($__astroCompiler_M[$t204])) !== 65);
if ($t205) { break 1; }
$t206 = $l1 + 28; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$l18 = unpack('V', $__astroCompiler_M, $t206)[1];
$t207 = $l18 + 8; if ($t207 < 0 || $t207 + 8 > $__astroCompiler_N) __oob($t207);
$t208 = $l3 + 480; $t209 = unpack('P', $__astroCompiler_M, $t207)[1]; if ($t208 < 0 || $t208 + 8 > $__astroCompiler_N) __oob($t208);
__st64($__astroCompiler_M, $t208, $t209);
$t210 = $l18 + 16; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$t211 = $l3 + 488; $t212 = unpack('V', $__astroCompiler_M, $t210)[1]; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$__astroCompiler_M[$t211] = chr($t212 & 255); $__astroCompiler_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroCompiler_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroCompiler_M[$t211 + 3] = chr(($t212 >> 24) & 255);
$t213 = $l3 + 320; $t214 = -4294967296; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
__st64($__astroCompiler_M, $t213, $t214);
$t215 = $l3 + 312; $t216 = 1; if ($t215 < 0 || $t215 + 8 > $__astroCompiler_N) __oob($t215);
__st64($__astroCompiler_M, $t215, $t216);
$t217 = $l3 + 330; $t218 = 1; if ($t217 < 0 || $t217 + 1 > $__astroCompiler_N) __oob($t217);
$__astroCompiler_M[$t217] = chr($t218 & 255);
$t219 = $l3 + 328; $t220 = 255; if ($t219 < 0 || $t219 + 1 > $__astroCompiler_N) __oob($t219);
$__astroCompiler_M[$t219] = chr($t220 & 255);
$t221 = $l3 + 296; $t222 = 0; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$__astroCompiler_M[$t221] = chr($t222 & 255); $__astroCompiler_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroCompiler_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroCompiler_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l1 + 50; if ($t223 < 0 || $t223 + 1 > $__astroCompiler_N) __oob($t223);
$t224 = $l3 + 329; $t225 = ord($__astroCompiler_M[$t223]); if ($t224 < 0 || $t224 + 1 > $__astroCompiler_N) __oob($t224);
$__astroCompiler_M[$t224] = chr($t225 & 255);
C3041::f3041(($l3 + 212) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF, ($l3 + 480) & 0xFFFFFFFF, ($l3 + 296) & 0xFFFFFFFF);
} while (false);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 3;
} while (false);
C20::f20(($l3 + 448) & 0xFFFFFFFF);
} while (false);
$l1 = $l19 ^ 1;
do {
$t226 = ($l23 === 0);
if ($t226) { break 1; }
C20::f20(($l3 + 448) & 0xFFFFFFFF);
} while (false);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l14 = $l19 | $l14;
$l15 = $l1 | $l15;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1098784);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1094512, 40, 1098816);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t227 = $l15 & 1;
if ($t227) { break 1; }
$t228 = $l3 + 248; $t229 = 0; if ($t228 < 0 || $t228 + 4 > $__astroCompiler_N) __oob($t228);
$__astroCompiler_M[$t228] = chr($t229 & 255); $__astroCompiler_M[$t228 + 1] = chr(($t229 >> 8) & 255); $__astroCompiler_M[$t228 + 2] = chr(($t229 >> 16) & 255); $__astroCompiler_M[$t228 + 3] = chr(($t229 >> 24) & 255);
break 2;
} while (false);
$t230 = $l3 + 284; if ($t230 < 0 || $t230 + 4 > $__astroCompiler_N) __oob($t230);
$t231 = $l3 + 280; if ($t231 < 0 || $t231 + 4 > $__astroCompiler_N) __oob($t231);
$l18 = unpack('V', $__astroCompiler_M, $t231)[1];
$t232 = $l3 + 484; $t233 = ($l18) ? (unpack('V', $__astroCompiler_M, $t230)[1]) : 5; if ($t232 < 0 || $t232 + 4 > $__astroCompiler_N) __oob($t232);
$__astroCompiler_M[$t232] = chr($t233 & 255); $__astroCompiler_M[$t232 + 1] = chr(($t233 >> 8) & 255); $__astroCompiler_M[$t232 + 2] = chr(($t233 >> 16) & 255); $__astroCompiler_M[$t232 + 3] = chr(($t233 >> 24) & 255);
$t234 = $l3 + 480; $t235 = ($l18) ? $l18 : 1096224; if ($t234 < 0 || $t234 + 4 > $__astroCompiler_N) __oob($t234);
$__astroCompiler_M[$t234] = chr($t235 & 255); $__astroCompiler_M[$t234 + 1] = chr(($t235 >> 8) & 255); $__astroCompiler_M[$t234 + 2] = chr(($t235 >> 16) & 255); $__astroCompiler_M[$t234 + 3] = chr(($t235 >> 24) & 255);
$t236 = $l3 + 216; $t237 = 10; if ($t236 < 0 || $t236 + 4 > $__astroCompiler_N) __oob($t236);
$__astroCompiler_M[$t236] = chr($t237 & 255); $__astroCompiler_M[$t236 + 1] = chr(($t237 >> 8) & 255); $__astroCompiler_M[$t236 + 2] = chr(($t237 >> 16) & 255); $__astroCompiler_M[$t236 + 3] = chr(($t237 >> 24) & 255);
$t238 = $l3 + 212; $t239 = ($l3 + 480) & 0xFFFFFFFF; if ($t238 < 0 || $t238 + 4 > $__astroCompiler_N) __oob($t238);
$__astroCompiler_M[$t238] = chr($t239 & 255); $__astroCompiler_M[$t238 + 1] = chr(($t239 >> 8) & 255); $__astroCompiler_M[$t238 + 2] = chr(($t239 >> 16) & 255); $__astroCompiler_M[$t238 + 3] = chr(($t239 >> 24) & 255);
C1066::f1066(($l3 + 296) & 0xFFFFFFFF, 1075050, ($l3 + 212) & 0xFFFFFFFF);
$t240 = $l3 + 300; if ($t240 < 0 || $t240 + 4 > $__astroCompiler_N) __oob($t240);
$t241 = $l3 + 304; if ($t241 < 0 || $t241 + 4 > $__astroCompiler_N) __oob($t241);
C1315::f1315(($l3 + 248) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t240)[1], unpack('V', $__astroCompiler_M, $t241)[1]);
C20::f20(($l3 + 296) & 0xFFFFFFFF);
} while (false);
$l18 = ($l0 + 36) & 0xFFFFFFFF;
do {
do {
$t242 = $l3 + 192; if ($t242 < 0 || $t242 + 4 > $__astroCompiler_N) __oob($t242);
$l14 = unpack('V', $__astroCompiler_M, $t242)[1];
$t243 = ($l14 === 0);
if ($t243) { break 1; }
$t244 = $l3 + 184; if ($t244 < 0 || $t244 + 4 > $__astroCompiler_N) __oob($t244);
$t245 = $l3 + 296; $t246 = unpack('V', $__astroCompiler_M, $t244)[1]; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$__astroCompiler_M[$t245] = chr($t246 & 255); $__astroCompiler_M[$t245 + 1] = chr(($t246 >> 8) & 255); $__astroCompiler_M[$t245 + 2] = chr(($t246 >> 16) & 255); $__astroCompiler_M[$t245 + 3] = chr(($t246 >> 24) & 255);
$t247 = $l3 + 280; if ($t247 < 0 || $t247 + 8 > $__astroCompiler_N) __oob($t247);
$t248 = $l3 + 324; $t249 = unpack('P', $__astroCompiler_M, $t247)[1]; if ($t248 < 0 || $t248 + 8 > $__astroCompiler_N) __oob($t248);
__st64($__astroCompiler_M, $t248, $t249);
$t250 = $l3 + 288; if ($t250 < 0 || $t250 + 8 > $__astroCompiler_N) __oob($t250);
$t251 = $l3 + 332; $t252 = unpack('P', $__astroCompiler_M, $t250)[1]; if ($t251 < 0 || $t251 + 8 > $__astroCompiler_N) __oob($t251);
__st64($__astroCompiler_M, $t251, $t252);
$t253 = $l3 + 340; $t254 = $l4; if ($t253 < 0 || $t253 + 4 > $__astroCompiler_N) __oob($t253);
$__astroCompiler_M[$t253] = chr($t254 & 255); $__astroCompiler_M[$t253 + 1] = chr(($t254 >> 8) & 255); $__astroCompiler_M[$t253 + 2] = chr(($t254 >> 16) & 255); $__astroCompiler_M[$t253 + 3] = chr(($t254 >> 24) & 255);
$t255 = $l3 + 264; if ($t255 < 0 || $t255 + 8 > $__astroCompiler_N) __oob($t255);
$t256 = $l3 + 344; $t257 = unpack('P', $__astroCompiler_M, $t255)[1]; if ($t256 < 0 || $t256 + 8 > $__astroCompiler_N) __oob($t256);
__st64($__astroCompiler_M, $t256, $t257);
$t258 = $l3 + 272; if ($t258 < 0 || $t258 + 4 > $__astroCompiler_N) __oob($t258);
$t259 = $l3 + 352; $t260 = unpack('V', $__astroCompiler_M, $t258)[1]; if ($t259 < 0 || $t259 + 4 > $__astroCompiler_N) __oob($t259);
$__astroCompiler_M[$t259] = chr($t260 & 255); $__astroCompiler_M[$t259 + 1] = chr(($t260 >> 8) & 255); $__astroCompiler_M[$t259 + 2] = chr(($t260 >> 16) & 255); $__astroCompiler_M[$t259 + 3] = chr(($t260 >> 24) & 255);
$t261 = $l13; if ($t261 < 0 || $t261 + 8 > $__astroCompiler_N) __oob($t261);
$t262 = $l3 + 300; $t263 = unpack('P', $__astroCompiler_M, $t261)[1]; if ($t262 < 0 || $t262 + 8 > $__astroCompiler_N) __oob($t262);
__st64($__astroCompiler_M, $t262, $t263);
$t264 = $l13 + 8; if ($t264 < 0 || $t264 + 8 > $__astroCompiler_N) __oob($t264);
$t265 = $l3 + 308; $t266 = unpack('P', $__astroCompiler_M, $t264)[1]; if ($t265 < 0 || $t265 + 8 > $__astroCompiler_N) __oob($t265);
__st64($__astroCompiler_M, $t265, $t266);
$t267 = $l13 + 16; if ($t267 < 0 || $t267 + 8 > $__astroCompiler_N) __oob($t267);
$t268 = $l3 + 316; $t269 = unpack('P', $__astroCompiler_M, $t267)[1]; if ($t268 < 0 || $t268 + 8 > $__astroCompiler_N) __oob($t268);
__st64($__astroCompiler_M, $t268, $t269);
$t270 = $l3 + 381; $t271 = 1; if ($t270 < 0 || $t270 + 1 > $__astroCompiler_N) __oob($t270);
$__astroCompiler_M[$t270] = chr($t271 & 255);
$t272 = $l3 + 380; $t273 = $l5 ^ 1; if ($t272 < 0 || $t272 + 1 > $__astroCompiler_N) __oob($t272);
$__astroCompiler_M[$t272] = chr($t273 & 255);
$t274 = $l3 + 372; $t275 = $l1; if ($t274 < 0 || $t274 + 4 > $__astroCompiler_N) __oob($t274);
$__astroCompiler_M[$t274] = chr($t275 & 255); $__astroCompiler_M[$t274 + 1] = chr(($t275 >> 8) & 255); $__astroCompiler_M[$t274 + 2] = chr(($t275 >> 16) & 255); $__astroCompiler_M[$t274 + 3] = chr(($t275 >> 24) & 255);
$t276 = $l3 + 377; $t277 = $l11; if ($t276 < 0 || $t276 + 1 > $__astroCompiler_N) __oob($t276);
$__astroCompiler_M[$t276] = chr($t277 & 255);
$t278 = $l3 + 376; $t279 = $l5; if ($t278 < 0 || $t278 + 1 > $__astroCompiler_N) __oob($t278);
$__astroCompiler_M[$t278] = chr($t279 & 255);
$t280 = $l3 + 256; if ($t280 < 0 || $t280 + 8 > $__astroCompiler_N) __oob($t280);
$t281 = $l3 + 364; $t282 = unpack('P', $__astroCompiler_M, $t280)[1]; if ($t281 < 0 || $t281 + 8 > $__astroCompiler_N) __oob($t281);
__st64($__astroCompiler_M, $t281, $t282);
$t283 = $l3 + 248; if ($t283 < 0 || $t283 + 8 > $__astroCompiler_N) __oob($t283);
$t284 = $l3 + 356; $t285 = unpack('P', $__astroCompiler_M, $t283)[1]; if ($t284 < 0 || $t284 + 8 > $__astroCompiler_N) __oob($t284);
__st64($__astroCompiler_M, $t284, $t285);
C2953::f2953($l18, ($l3 + 296) & 0xFFFFFFFF);
$t286 = (((((int)(($l17 !== 0))) | $l15) & 1) === 0);
if ($t286) { break 12; }
break 2;
} while (false);
$t287 = $l3 + 296; $t288 = 4294967295; if ($t287 < 0 || $t287 + 4 > $__astroCompiler_N) __oob($t287);
$__astroCompiler_M[$t287] = chr($t288 & 255); $__astroCompiler_M[$t287 + 1] = chr(($t288 >> 8) & 255); $__astroCompiler_M[$t287 + 2] = chr(($t288 >> 16) & 255); $__astroCompiler_M[$t287 + 3] = chr(($t288 >> 24) & 255);
$t289 = $l3 + 280; if ($t289 < 0 || $t289 + 8 > $__astroCompiler_N) __oob($t289);
$t290 = $l3 + 324; $t291 = unpack('P', $__astroCompiler_M, $t289)[1]; if ($t290 < 0 || $t290 + 8 > $__astroCompiler_N) __oob($t290);
__st64($__astroCompiler_M, $t290, $t291);
$t292 = $l3 + 288; if ($t292 < 0 || $t292 + 8 > $__astroCompiler_N) __oob($t292);
$t293 = $l3 + 332; $t294 = unpack('P', $__astroCompiler_M, $t292)[1]; if ($t293 < 0 || $t293 + 8 > $__astroCompiler_N) __oob($t293);
__st64($__astroCompiler_M, $t293, $t294);
$t295 = $l3 + 340; $t296 = $l4; if ($t295 < 0 || $t295 + 4 > $__astroCompiler_N) __oob($t295);
$__astroCompiler_M[$t295] = chr($t296 & 255); $__astroCompiler_M[$t295 + 1] = chr(($t296 >> 8) & 255); $__astroCompiler_M[$t295 + 2] = chr(($t296 >> 16) & 255); $__astroCompiler_M[$t295 + 3] = chr(($t296 >> 24) & 255);
$t297 = $l3 + 264; if ($t297 < 0 || $t297 + 8 > $__astroCompiler_N) __oob($t297);
$t298 = $l3 + 344; $t299 = unpack('P', $__astroCompiler_M, $t297)[1]; if ($t298 < 0 || $t298 + 8 > $__astroCompiler_N) __oob($t298);
__st64($__astroCompiler_M, $t298, $t299);
$t300 = $l3 + 272; if ($t300 < 0 || $t300 + 4 > $__astroCompiler_N) __oob($t300);
$t301 = $l3 + 352; $t302 = unpack('V', $__astroCompiler_M, $t300)[1]; if ($t301 < 0 || $t301 + 4 > $__astroCompiler_N) __oob($t301);
$__astroCompiler_M[$t301] = chr($t302 & 255); $__astroCompiler_M[$t301 + 1] = chr(($t302 >> 8) & 255); $__astroCompiler_M[$t301 + 2] = chr(($t302 >> 16) & 255); $__astroCompiler_M[$t301 + 3] = chr(($t302 >> 24) & 255);
$t303 = $l3 + 248; if ($t303 < 0 || $t303 + 8 > $__astroCompiler_N) __oob($t303);
$t304 = $l3 + 356; $t305 = unpack('P', $__astroCompiler_M, $t303)[1]; if ($t304 < 0 || $t304 + 8 > $__astroCompiler_N) __oob($t304);
__st64($__astroCompiler_M, $t304, $t305);
$t306 = $l3 + 256; if ($t306 < 0 || $t306 + 8 > $__astroCompiler_N) __oob($t306);
$t307 = $l3 + 364; $t308 = unpack('P', $__astroCompiler_M, $t306)[1]; if ($t307 < 0 || $t307 + 8 > $__astroCompiler_N) __oob($t307);
__st64($__astroCompiler_M, $t307, $t308);
$t309 = $l3 + 377; $t310 = $l11; if ($t309 < 0 || $t309 + 1 > $__astroCompiler_N) __oob($t309);
$__astroCompiler_M[$t309] = chr($t310 & 255);
$t311 = $l3 + 372; $t312 = $l1; if ($t311 < 0 || $t311 + 4 > $__astroCompiler_N) __oob($t311);
$__astroCompiler_M[$t311] = chr($t312 & 255); $__astroCompiler_M[$t311 + 1] = chr(($t312 >> 8) & 255); $__astroCompiler_M[$t311 + 2] = chr(($t312 >> 16) & 255); $__astroCompiler_M[$t311 + 3] = chr(($t312 >> 24) & 255);
$t313 = $l3 + 376; $t314 = $l5; if ($t313 < 0 || $t313 + 1 > $__astroCompiler_N) __oob($t313);
$__astroCompiler_M[$t313] = chr($t314 & 255);
$t315 = $l3 + 381; $t316 = 1; if ($t315 < 0 || $t315 + 1 > $__astroCompiler_N) __oob($t315);
$__astroCompiler_M[$t315] = chr($t316 & 255);
$t317 = $l3 + 380; $t318 = $l5 ^ 1; if ($t317 < 0 || $t317 + 1 > $__astroCompiler_N) __oob($t317);
$__astroCompiler_M[$t317] = chr($t318 & 255);
C2953::f2953($l18, ($l3 + 296) & 0xFFFFFFFF);
$t319 = (((((int)(($l17 !== 0))) | $l15) & 1) === 0);
if ($t319) { break 2; }
} while (false);
$l4 = $l15 & 1;
C56::f56(($l3 + 176) & 0xFFFFFFFF, ($l17 + $l4) & 0xFFFFFFFF, 4, 8);
$t320 = $l3 + 396; $t321 = 0; if ($t320 < 0 || $t320 + 4 > $__astroCompiler_N) __oob($t320);
$__astroCompiler_M[$t320] = chr($t321 & 255); $__astroCompiler_M[$t320 + 1] = chr(($t321 >> 8) & 255); $__astroCompiler_M[$t320 + 2] = chr(($t321 >> 16) & 255); $__astroCompiler_M[$t320 + 3] = chr(($t321 >> 24) & 255);
$t322 = $l3 + 176; if ($t322 < 0 || $t322 + 8 > $__astroCompiler_N) __oob($t322);
$t323 = $l3 + 388; $t324 = unpack('P', $__astroCompiler_M, $t322)[1]; if ($t323 < 0 || $t323 + 8 > $__astroCompiler_N) __oob($t323);
__st64($__astroCompiler_M, $t323, $t324);
do {
$t325 = ($l4 === 0);
if ($t325) { break 1; }
do {
$t326 = $l18; if ($t326 < 0 || $t326 + 4 > $__astroCompiler_N) __oob($t326);
$l4 = unpack('V', $__astroCompiler_M, $t326)[1];
$t327 = $l4 + 60; if ($t327 < 0 || $t327 + 4 > $__astroCompiler_N) __oob($t327);
$t328 = ((unpack('V', $__astroCompiler_M, $t327)[1]) === 0);
if ($t328) { break 1; }
$t329 = $l2 + 352; if ($t329 < 0 || $t329 + 4 > $__astroCompiler_N) __oob($t329);
$l1 = unpack('V', $__astroCompiler_M, $t329)[1];
C2471::f2471(($l3 + 168) & 0xFFFFFFFF, $l1, 0, 0);
$t330 = $l3 + 172; if ($t330 < 0 || $t330 + 4 > $__astroCompiler_N) __oob($t330);
$l11 = unpack('V', $__astroCompiler_M, $t330)[1];
C1075::f1075(($l3 + 160) & 0xFFFFFFFF, ($l4 + 60) & 0xFFFFFFFF, $l2);
$t331 = $l3 + 304; $t332 = 7; if ($t331 < 0 || $t331 + 1 > $__astroCompiler_N) __oob($t331);
$__astroCompiler_M[$t331] = chr($t332 & 255);
$t333 = $l3 + 300; $t334 = $l11; if ($t333 < 0 || $t333 + 4 > $__astroCompiler_N) __oob($t333);
$__astroCompiler_M[$t333] = chr($t334 & 255); $__astroCompiler_M[$t333 + 1] = chr(($t334 >> 8) & 255); $__astroCompiler_M[$t333 + 2] = chr(($t334 >> 16) & 255); $__astroCompiler_M[$t333 + 3] = chr(($t334 >> 24) & 255);
$t335 = $l3 + 296; $t336 = 27; if ($t335 < 0 || $t335 + 1 > $__astroCompiler_N) __oob($t335);
$__astroCompiler_M[$t335] = chr($t336 & 255);
$t337 = $l3 + 164; if ($t337 < 0 || $t337 + 4 > $__astroCompiler_N) __oob($t337);
$t338 = $l3 + 308; $t339 = unpack('V', $__astroCompiler_M, $t337)[1]; if ($t338 < 0 || $t338 + 4 > $__astroCompiler_N) __oob($t338);
$__astroCompiler_M[$t338] = chr($t339 & 255); $__astroCompiler_M[$t338 + 1] = chr(($t339 >> 8) & 255); $__astroCompiler_M[$t338 + 2] = chr(($t339 >> 16) & 255); $__astroCompiler_M[$t338 + 3] = chr(($t339 >> 24) & 255);
C1141::f1141(($l3 + 212) & 0xFFFFFFFF, $l1, ($l3 + 296) & 0xFFFFFFFF);
C1414::f1414(($l3 + 152) & 0xFFFFFFFF, 12, 0, 0, ($l3 + 212) & 0xFFFFFFFF, $l2);
$t340 = $l3 + 156; if ($t340 < 0 || $t340 + 4 > $__astroCompiler_N) __oob($t340);
C2642::f2642(($l3 + 388) & 0xFFFFFFFF, 15, unpack('V', $__astroCompiler_M, $t340)[1]);
break 2;
} while (false);
C11809::f11809(1098752);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = ($l10 << (3 & 31)) & 0xFFFFFFFF;
$l11 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t341 = ($l4 === 0);
if ($t341) { break 1; }
$t342 = $l9; if ($t342 < 0 || $t342 + 1 > $__astroCompiler_N) __oob($t342);
$t343 = ord($__astroCompiler_M[$t342]);
if ($t343 === 0) { break 4; } elseif ($t343 === 1) { break 3; } elseif ($t343 === 2) { break 2; } elseif ($t343 === 3) { break 4; } elseif ($t343 === 4) { break 4; } else { break 4; }
} while (false);
do {
$t344 = $l3 + 396; if ($t344 < 0 || $t344 + 4 > $__astroCompiler_N) __oob($t344);
$t345 = ((unpack('V', $__astroCompiler_M, $t344)[1]) === 0);
if ($t345) { break 1; }
$t346 = ($l11 === 0);
if ($t346) { break 11; }
do {
$t347 = (($l7 & 255) !== 255);
if ($t347) { break 1; }
$t348 = C2650::f2650($l11);
$l4 = $t348;
$t349 = C3034::f3034(($l2 + 224) & 0xFFFFFFFF, $l4);
$l1 = $t349;
$l18 = 0;
$t350 = $l3 + 392; if ($t350 < 0 || $t350 + 4 > $__astroCompiler_N) __oob($t350);
$t351 = $l3 + 396; if ($t351 < 0 || $t351 + 4 > $__astroCompiler_N) __oob($t351);
$t352 = $l1 + 12; if ($t352 < 0 || $t352 + 4 > $__astroCompiler_N) __oob($t352);
C2847::f2847($l0, unpack('V', $__astroCompiler_M, $t350)[1], unpack('V', $__astroCompiler_M, $t351)[1], $l4, (unpack('V', $__astroCompiler_M, $t352)[1]) ? $l4 : 0, $l2);
break 13;
} while (false);
$t353 = $l3 + 212; $t354 = $l2; if ($t353 < 0 || $t353 + 4 > $__astroCompiler_N) __oob($t353);
$__astroCompiler_M[$t353] = chr($t354 & 255); $__astroCompiler_M[$t353 + 1] = chr(($t354 >> 8) & 255); $__astroCompiler_M[$t353 + 2] = chr(($t354 >> 16) & 255); $__astroCompiler_M[$t353 + 3] = chr(($t354 >> 24) & 255);
$t355 = $l3 + 216; $t356 = 0; if ($t355 < 0 || $t355 + 4 > $__astroCompiler_N) __oob($t355);
$__astroCompiler_M[$t355] = chr($t356 & 255); $__astroCompiler_M[$t355 + 1] = chr(($t356 >> 8) & 255); $__astroCompiler_M[$t355 + 2] = chr(($t356 >> 16) & 255); $__astroCompiler_M[$t355 + 3] = chr(($t356 >> 24) & 255);
$t357 = $l11 + 44; if ($t357 < 0 || $t357 + 4 > $__astroCompiler_N) __oob($t357);
C2139::f2139(($l3 + 212) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t357)[1]);
do {
do {
do {
$t358 = $l3 + 216; if ($t358 < 0 || $t358 + 4 > $__astroCompiler_N) __oob($t358);
$t359 = ((unpack('V', $__astroCompiler_M, $t358)[1]) === 0);
if ($t359) { break 1; }
$t360 = $l11 + 52; if ($t360 < 0 || $t360 + 4 > $__astroCompiler_N) __oob($t360);
$l4 = unpack('V', $__astroCompiler_M, $t360)[1];
$t361 = ($l4 === 0);
if ($t361) { break 3; }
C2207::f2207(($l3 + 212) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t362 = $l3 + 216; if ($t362 < 0 || $t362 + 4 > $__astroCompiler_N) __oob($t362);
$l4 = unpack('V', $__astroCompiler_M, $t362)[1];
$t363 = ($l4 === 0);
if ($t363) { break 2; }
$t364 = $l3 + 228; if ($t364 < 0 || $t364 + 4 > $__astroCompiler_N) __oob($t364);
$t365 = $l3 + 424; $t366 = unpack('V', $__astroCompiler_M, $t364)[1]; if ($t365 < 0 || $t365 + 4 > $__astroCompiler_N) __oob($t365);
$__astroCompiler_M[$t365] = chr($t366 & 255); $__astroCompiler_M[$t365 + 1] = chr(($t366 >> 8) & 255); $__astroCompiler_M[$t365 + 2] = chr(($t366 >> 16) & 255); $__astroCompiler_M[$t365 + 3] = chr(($t366 >> 24) & 255);
$t367 = $l3 + 220; if ($t367 < 0 || $t367 + 8 > $__astroCompiler_N) __oob($t367);
$t368 = $l3 + 416; $t369 = unpack('P', $__astroCompiler_M, $t367)[1]; if ($t368 < 0 || $t368 + 8 > $__astroCompiler_N) __oob($t368);
__st64($__astroCompiler_M, $t368, $t369);
$t370 = $l3 + 212; if ($t370 < 0 || $t370 + 4 > $__astroCompiler_N) __oob($t370);
$l1 = unpack('V', $__astroCompiler_M, $t370)[1];
$t371 = $l1 + 316; if ($t371 < 0 || $t371 + 4 > $__astroCompiler_N) __oob($t371);
$t372 = C3037::f3037(($l1 + 224) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t371)[1], 5);
$l17 = $t372;
$t373 = $l3 + 392; if ($t373 < 0 || $t373 + 4 > $__astroCompiler_N) __oob($t373);
$t374 = $l3 + 396; if ($t374 < 0 || $t374 + 4 > $__astroCompiler_N) __oob($t374);
C2847::f2847($l0, unpack('V', $__astroCompiler_M, $t373)[1], unpack('V', $__astroCompiler_M, $t374)[1], $l17, 0, $l2);
$t375 = $l3 + 432; $t376 = $l4; if ($t375 < 0 || $t375 + 4 > $__astroCompiler_N) __oob($t375);
$__astroCompiler_M[$t375] = chr($t376 & 255); $__astroCompiler_M[$t375 + 1] = chr(($t376 >> 8) & 255); $__astroCompiler_M[$t375 + 2] = chr(($t376 >> 16) & 255); $__astroCompiler_M[$t375 + 3] = chr(($t376 >> 24) & 255);
$t377 = $l3 + 416; if ($t377 < 0 || $t377 + 8 > $__astroCompiler_N) __oob($t377);
$t378 = $l3 + 436; $t379 = unpack('P', $__astroCompiler_M, $t377)[1]; if ($t378 < 0 || $t378 + 8 > $__astroCompiler_N) __oob($t378);
__st64($__astroCompiler_M, $t378, $t379);
$t380 = $l3 + 424; if ($t380 < 0 || $t380 + 4 > $__astroCompiler_N) __oob($t380);
$t381 = $l3 + 444; $t382 = unpack('V', $__astroCompiler_M, $t380)[1]; if ($t381 < 0 || $t381 + 4 > $__astroCompiler_N) __oob($t381);
$__astroCompiler_M[$t381] = chr($t382 & 255); $__astroCompiler_M[$t381 + 1] = chr(($t382 >> 8) & 255); $__astroCompiler_M[$t381 + 2] = chr(($t382 >> 16) & 255); $__astroCompiler_M[$t381 + 3] = chr(($t382 >> 24) & 255);
$t383 = $l3 + 388; if ($t383 < 0 || $t383 + 4 > $__astroCompiler_N) __oob($t383);
$l15 = unpack('V', $__astroCompiler_M, $t383)[1];
$t384 = $l3 + 392; if ($t384 < 0 || $t384 + 4 > $__astroCompiler_N) __oob($t384);
$l11 = unpack('V', $__astroCompiler_M, $t384)[1];
$t385 = $l3 + 396; if ($t385 < 0 || $t385 + 4 > $__astroCompiler_N) __oob($t385);
$l5 = unpack('V', $__astroCompiler_M, $t385)[1];
$t386 = $l2 + 316; if ($t386 < 0 || $t386 + 4 > $__astroCompiler_N) __oob($t386);
$t387 = C2721::f2721(($l2 + 224) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t386)[1]);
$l16 = $t387;
$t388 = $l2 + 352; if ($t388 < 0 || $t388 + 4 > $__astroCompiler_N) __oob($t388);
$l4 = unpack('V', $__astroCompiler_M, $t388)[1];
$l1 = 4;
$l9 = 0;
$t389 = $l16 & 1;
if ($t389) { break 12; }
$t390 = $l4 + 8; if ($t390 < 0 || $t390 + 4 > $__astroCompiler_N) __oob($t390);
$l9 = unpack('V', $__astroCompiler_M, $t390)[1];
$t391 = $l9 + 16; if ($t391 < 0 || $t391 + 4 > $__astroCompiler_N) __oob($t391);
$l1 = unpack('V', $__astroCompiler_M, $t391)[1];
$t392 = ($l1 < 52);
if ($t392) { break 10; }
$l1 = (($l1 + 4294967244) & 0xFFFFFFFF) & 4294967292;
$t393 = $l9; if ($t393 < 0 || $t393 + 4 > $__astroCompiler_N) __oob($t393);
$t394 = ($l1 < (unpack('V', $__astroCompiler_M, $t393)[1]));
if ($t394) { break 10; }
$t395 = $l9 + 16; $t396 = $l1; if ($t395 < 0 || $t395 + 4 > $__astroCompiler_N) __oob($t395);
$__astroCompiler_M[$t395] = chr($t396 & 255); $__astroCompiler_M[$t395 + 1] = chr(($t396 >> 8) & 255); $__astroCompiler_M[$t395 + 2] = chr(($t396 >> 16) & 255); $__astroCompiler_M[$t395 + 3] = chr(($t396 >> 24) & 255);
break 11;
} while (false);
$t397 = C2650::f2650($l11);
$l16 = $t397;
$t398 = $l3 + 304; $t399 = 0; if ($t398 < 0 || $t398 + 4 > $__astroCompiler_N) __oob($t398);
$__astroCompiler_M[$t398] = chr($t399 & 255); $__astroCompiler_M[$t398 + 1] = chr(($t399 >> 8) & 255); $__astroCompiler_M[$t398 + 2] = chr(($t399 >> 16) & 255); $__astroCompiler_M[$t398 + 3] = chr(($t399 >> 24) & 255);
$t400 = $l3 + 296; $t401 = $l16; if ($t400 < 0 || $t400 + 4 > $__astroCompiler_N) __oob($t400);
$__astroCompiler_M[$t400] = chr($t401 & 255); $__astroCompiler_M[$t400 + 1] = chr(($t401 >> 8) & 255); $__astroCompiler_M[$t400 + 2] = chr(($t401 >> 16) & 255); $__astroCompiler_M[$t400 + 3] = chr(($t401 >> 24) & 255);
$t402 = $l3 + 300; $t403 = $l2; if ($t402 < 0 || $t402 + 4 > $__astroCompiler_N) __oob($t402);
$__astroCompiler_M[$t402] = chr($t403 & 255); $__astroCompiler_M[$t402 + 1] = chr(($t403 >> 8) & 255); $__astroCompiler_M[$t402 + 2] = chr(($t403 >> 16) & 255); $__astroCompiler_M[$t402 + 3] = chr(($t403 >> 24) & 255);
do {
$t404 = $l11 + 52; if ($t404 < 0 || $t404 + 4 > $__astroCompiler_N) __oob($t404);
$l4 = unpack('V', $__astroCompiler_M, $t404)[1];
$t405 = ($l4 === 0);
if ($t405) { break 1; }
$l15 = ((($l3 + 296) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
C5931::f5931(($l3 + 56) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t406 = $l3 + 60; if ($t406 < 0 || $t406 + 4 > $__astroCompiler_N) __oob($t406);
$l1 = ((unpack('V', $__astroCompiler_M, $t406)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t407 = $l3 + 56; if ($t407 < 0 || $t407 + 4 > $__astroCompiler_N) __oob($t407);
$l4 = unpack('V', $__astroCompiler_M, $t407)[1];
$l18 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
do {
do {
$t408 = ($l1 === 0);
if ($t408) { break 1; }
$t409 = $l4; if ($t409 < 0 || $t409 + 1 > $__astroCompiler_N) __oob($t409);
$t410 = ((ord($__astroCompiler_M[$t409])) !== 6);
if ($t410) { break 8; }
$t411 = (($l4 + 4) & 0xFFFFFFFF); if ($t411 < 0 || $t411 + 4 > $__astroCompiler_N) __oob($t411);
$l9 = unpack('V', $__astroCompiler_M, $t411)[1];
$t412 = $l9 + 8; if ($t412 < 0 || $t412 + 1 > $__astroCompiler_N) __oob($t412);
$t413 = ((ord($__astroCompiler_M[$t412])) === 15);
if ($t413) { break 2; }
break 8;
} while (false);
$t414 = $l3 + 304; if ($t414 < 0 || $t414 + 4 > $__astroCompiler_N) __oob($t414);
$l18 = unpack('V', $__astroCompiler_M, $t414)[1];
$t415 = $l18;
if ($t415) { break 3; }
C3094::f3094(($l3 + 480) & 0xFFFFFFFF, ($l3 + 296) & 0xFFFFFFFF);
$t416 = $l3 + 488; if ($t416 < 0 || $t416 + 8 > $__astroCompiler_N) __oob($t416);
$t417 = $l15 + 8; $t418 = unpack('P', $__astroCompiler_M, $t416)[1]; if ($t417 < 0 || $t417 + 8 > $__astroCompiler_N) __oob($t417);
__st64($__astroCompiler_M, $t417, $t418);
$t419 = $l3 + 480; if ($t419 < 0 || $t419 + 8 > $__astroCompiler_N) __oob($t419);
$t420 = $l15; $t421 = unpack('P', $__astroCompiler_M, $t419)[1]; if ($t420 < 0 || $t420 + 8 > $__astroCompiler_N) __oob($t420);
__st64($__astroCompiler_M, $t420, $t421);
break 2;
} while (false);
$t422 = $l9 + 12; if ($t422 < 0 || $t422 + 4 > $__astroCompiler_N) __oob($t422);
$l17 = unpack('V', $__astroCompiler_M, $t422)[1];
$t423 = $l17 + 8; if ($t423 < 0 || $t423 + 1 > $__astroCompiler_N) __oob($t423);
$t424 = ((ord($__astroCompiler_M[$t423])) !== 9);
if ($t424) { break 6; }
$t425 = $l17 + 12; if ($t425 < 0 || $t425 + 4 > $__astroCompiler_N) __oob($t425);
$l4 = unpack('V', $__astroCompiler_M, $t425)[1];
$t426 = $l4 + 4; if ($t426 < 0 || $t426 + 4 > $__astroCompiler_N) __oob($t426);
$l1 = unpack('V', $__astroCompiler_M, $t426)[1];
$t427 = $l4; if ($t427 < 0 || $t427 + 4 > $__astroCompiler_N) __oob($t427);
$l4 = unpack('V', $__astroCompiler_M, $t427)[1];
C2176::f2176(($l3 + 296) & 0xFFFFFFFF, ($l17 + 20) & 0xFFFFFFFF);
do {
$t428 = $l3 + 304; if ($t428 < 0 || $t428 + 4 > $__astroCompiler_N) __oob($t428);
$t429 = ((unpack('V', $__astroCompiler_M, $t428)[1]) === 0);
if ($t429) { break 1; }
$t430 = $l9 + 12; if ($t430 < 0 || $t430 + 4 > $__astroCompiler_N) __oob($t430);
C3093::f3093(($l3 + 296) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t430)[1], $l4, $l1);
break 2;
} while (false);
$l1 = 0;
$t431 = $l3 + 296; if ($t431 < 0 || $t431 + 4 > $__astroCompiler_N) __oob($t431);
$l4 = unpack('V', $__astroCompiler_M, $t431)[1];
break 3;
} while (false);
$t432 = $l3 + 304; if ($t432 < 0 || $t432 + 4 > $__astroCompiler_N) __oob($t432);
$l18 = unpack('V', $__astroCompiler_M, $t432)[1];
} while (false);
$t433 = $l3 + 300; if ($t433 < 0 || $t433 + 4 > $__astroCompiler_N) __oob($t433);
$t434 = $l3 + 296; if ($t434 < 0 || $t434 + 4 > $__astroCompiler_N) __oob($t434);
$t435 = C3037::f3037(((unpack('V', $__astroCompiler_M, $t433)[1]) + 224) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t434)[1], 13);
$l4 = $t435;
$t436 = ($l18 === 0);
if ($t436) { break 2; }
$t437 = $l3 + 316; if ($t437 < 0 || $t437 + 4 > $__astroCompiler_N) __oob($t437);
$t438 = $l3 + 424; $t439 = unpack('V', $__astroCompiler_M, $t437)[1]; if ($t438 < 0 || $t438 + 4 > $__astroCompiler_N) __oob($t438);
$__astroCompiler_M[$t438] = chr($t439 & 255); $__astroCompiler_M[$t438 + 1] = chr(($t439 >> 8) & 255); $__astroCompiler_M[$t438 + 2] = chr(($t439 >> 16) & 255); $__astroCompiler_M[$t438 + 3] = chr(($t439 >> 24) & 255);
$t440 = $l3 + 308; if ($t440 < 0 || $t440 + 8 > $__astroCompiler_N) __oob($t440);
$t441 = $l3 + 416; $t442 = unpack('P', $__astroCompiler_M, $t440)[1]; if ($t441 < 0 || $t441 + 8 > $__astroCompiler_N) __oob($t441);
__st64($__astroCompiler_M, $t441, $t442);
$l1 = 1;
} while (false);
$t443 = C3034::f3034(($l2 + 224) & 0xFFFFFFFF, $l16);
$l9 = $t443;
$t444 = $l3 + 392; if ($t444 < 0 || $t444 + 4 > $__astroCompiler_N) __oob($t444);
$t445 = $l3 + 396; if ($t445 < 0 || $t445 + 4 > $__astroCompiler_N) __oob($t445);
$t446 = $l9 + 12; if ($t446 < 0 || $t446 + 4 > $__astroCompiler_N) __oob($t446);
C2847::f2847($l0, unpack('V', $__astroCompiler_M, $t444)[1], unpack('V', $__astroCompiler_M, $t445)[1], $l4, (unpack('V', $__astroCompiler_M, $t446)[1]) ? $l16 : 0, $l2);
$t447 = ($l1 === 0);
if ($t447) { break 19; }
$t448 = $l3 + 400; $t449 = $l18; if ($t448 < 0 || $t448 + 4 > $__astroCompiler_N) __oob($t448);
$__astroCompiler_M[$t448] = chr($t449 & 255); $__astroCompiler_M[$t448 + 1] = chr(($t449 >> 8) & 255); $__astroCompiler_M[$t448 + 2] = chr(($t449 >> 16) & 255); $__astroCompiler_M[$t448 + 3] = chr(($t449 >> 24) & 255);
$t450 = $l3 + 416; if ($t450 < 0 || $t450 + 8 > $__astroCompiler_N) __oob($t450);
$t451 = $l3 + 404; $t452 = unpack('P', $__astroCompiler_M, $t450)[1]; if ($t451 < 0 || $t451 + 8 > $__astroCompiler_N) __oob($t451);
__st64($__astroCompiler_M, $t451, $t452);
$t453 = $l3 + 424; if ($t453 < 0 || $t453 + 4 > $__astroCompiler_N) __oob($t453);
$t454 = $l3 + 412; $t455 = unpack('V', $__astroCompiler_M, $t453)[1]; if ($t454 < 0 || $t454 + 4 > $__astroCompiler_N) __oob($t454);
$__astroCompiler_M[$t454] = chr($t455 & 255); $__astroCompiler_M[$t454 + 1] = chr(($t455 >> 8) & 255); $__astroCompiler_M[$t454 + 2] = chr(($t455 >> 16) & 255); $__astroCompiler_M[$t454 + 3] = chr(($t455 >> 24) & 255);
$t456 = $l3 + 388; if ($t456 < 0 || $t456 + 4 > $__astroCompiler_N) __oob($t456);
$l18 = unpack('V', $__astroCompiler_M, $t456)[1];
$t457 = $l3 + 392; if ($t457 < 0 || $t457 + 4 > $__astroCompiler_N) __oob($t457);
$l1 = unpack('V', $__astroCompiler_M, $t457)[1];
$t458 = $l3 + 396; if ($t458 < 0 || $t458 + 4 > $__astroCompiler_N) __oob($t458);
$l9 = unpack('V', $__astroCompiler_M, $t458)[1];
C2794::f2794($l0, $l11, $l2);
C1018::f1018(($l3 + 432) & 0xFFFFFFFF, $l2, 1095464, 4, $l4, 1);
$t459 = C3176::f3176(($l3 + 432) & 0xFFFFFFFF, $l2);
$l0 = $t459;
$t460 = $l2 + 352; if ($t460 < 0 || $t460 + 4 > $__astroCompiler_N) __oob($t460);
C2471::f2471(($l3 + 48) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t460)[1], 0, 0);
$t461 = $l3 + 240; $t462 = ($l1 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t461 < 0 || $t461 + 4 > $__astroCompiler_N) __oob($t461);
$__astroCompiler_M[$t461] = chr($t462 & 255); $__astroCompiler_M[$t461 + 1] = chr(($t462 >> 8) & 255); $__astroCompiler_M[$t461 + 2] = chr(($t462 >> 16) & 255); $__astroCompiler_M[$t461 + 3] = chr(($t462 >> 24) & 255);
$t463 = $l3 + 236; $t464 = $l18; if ($t463 < 0 || $t463 + 4 > $__astroCompiler_N) __oob($t463);
$__astroCompiler_M[$t463] = chr($t464 & 255); $__astroCompiler_M[$t463 + 1] = chr(($t464 >> 8) & 255); $__astroCompiler_M[$t463 + 2] = chr(($t464 >> 16) & 255); $__astroCompiler_M[$t463 + 3] = chr(($t464 >> 24) & 255);
$t465 = $l3 + 232; $t466 = $l1; if ($t465 < 0 || $t465 + 4 > $__astroCompiler_N) __oob($t465);
$__astroCompiler_M[$t465] = chr($t466 & 255); $__astroCompiler_M[$t465 + 1] = chr(($t466 >> 8) & 255); $__astroCompiler_M[$t465 + 2] = chr(($t466 >> 16) & 255); $__astroCompiler_M[$t465 + 3] = chr(($t466 >> 24) & 255);
$t467 = $l3 + 228; $t468 = $l1; if ($t467 < 0 || $t467 + 4 > $__astroCompiler_N) __oob($t467);
$__astroCompiler_M[$t467] = chr($t468 & 255); $__astroCompiler_M[$t467 + 1] = chr(($t468 >> 8) & 255); $__astroCompiler_M[$t467 + 2] = chr(($t468 >> 16) & 255); $__astroCompiler_M[$t467 + 3] = chr(($t468 >> 24) & 255);
$t469 = $l3 + 224; $t470 = $l0; if ($t469 < 0 || $t469 + 4 > $__astroCompiler_N) __oob($t469);
$__astroCompiler_M[$t469] = chr($t470 & 255); $__astroCompiler_M[$t469 + 1] = chr(($t470 >> 8) & 255); $__astroCompiler_M[$t469 + 2] = chr(($t470 >> 16) & 255); $__astroCompiler_M[$t469 + 3] = chr(($t470 >> 24) & 255);
$t471 = $l3 + 220; $t472 = 15; if ($t471 < 0 || $t471 + 1 > $__astroCompiler_N) __oob($t471);
$__astroCompiler_M[$t471] = chr($t472 & 255);
$t473 = $l3 + 212; $t474 = 27; if ($t473 < 0 || $t473 + 1 > $__astroCompiler_N) __oob($t473);
$__astroCompiler_M[$t473] = chr($t474 & 255);
$t475 = $l3 + 52; if ($t475 < 0 || $t475 + 4 > $__astroCompiler_N) __oob($t475);
$t476 = $l3 + 216; $t477 = unpack('V', $__astroCompiler_M, $t475)[1]; if ($t476 < 0 || $t476 + 4 > $__astroCompiler_N) __oob($t476);
$__astroCompiler_M[$t476] = chr($t477 & 255); $__astroCompiler_M[$t476 + 1] = chr(($t477 >> 8) & 255); $__astroCompiler_M[$t476 + 2] = chr(($t477 >> 16) & 255); $__astroCompiler_M[$t476 + 3] = chr(($t477 >> 24) & 255);
$t478 = $l2 + 352; if ($t478 < 0 || $t478 + 4 > $__astroCompiler_N) __oob($t478);
$l1 = unpack('V', $__astroCompiler_M, $t478)[1];
C2401::f2401(($l3 + 296) & 0xFFFFFFFF, ($l3 + 212) & 0xFFFFFFFF);
$t479 = $l3 + 300; if ($t479 < 0 || $t479 + 4 > $__astroCompiler_N) __oob($t479);
$t480 = (((unpack('V', $__astroCompiler_M, $t479)[1]) & 1) ? (($l3 + 304) & 0xFFFFFFFF) : (($l3 + 296) & 0xFFFFFFFF)); if ($t480 < 0 || $t480 + 4 > $__astroCompiler_N) __oob($t480);
C1137::f1137(($l3 + 480) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t480)[1], $l1);
C1369::f1369(($l3 + 480) & 0xFFFFFFFF, ($l3 + 212) & 0xFFFFFFFF, $l4);
C2755::f2755(($l3 + 40) & 0xFFFFFFFF, $l1, 0, 0, ($l3 + 480) & 0xFFFFFFFF);
$t481 = $l2 + 352; if ($t481 < 0 || $t481 + 4 > $__astroCompiler_N) __oob($t481);
$l1 = unpack('V', $__astroCompiler_M, $t481)[1];
$t482 = $l3 + 44; if ($t482 < 0 || $t482 + 4 > $__astroCompiler_N) __oob($t482);
C1395::f1395(($l3 + 32) & 0xFFFFFFFF, $l1, 0, 0, 25, unpack('V', $__astroCompiler_M, $t482)[1]);
$t483 = $l3 + 36; if ($t483 < 0 || $t483 + 4 > $__astroCompiler_N) __oob($t483);
C1155::f1155(($l3 + 448) & 0xFFFFFFFF, $l1, 6, unpack('V', $__astroCompiler_M, $t483)[1]);
$t484 = $l2 + 352; if ($t484 < 0 || $t484 + 4 > $__astroCompiler_N) __oob($t484);
$l1 = unpack('V', $__astroCompiler_M, $t484)[1];
C1074::f1074(($l3 + 24) & 0xFFFFFFFF, ($l3 + 432) & 0xFFFFFFFF, $l2);
$t485 = $l3 + 296; $t486 = 0; if ($t485 < 0 || $t485 + 8 > $__astroCompiler_N) __oob($t485);
__st64($__astroCompiler_M, $t485, $t486);
$t487 = $l3 + 304; $t488 = 0; if ($t487 < 0 || $t487 + 1 > $__astroCompiler_N) __oob($t487);
$__astroCompiler_M[$t487] = chr($t488 & 255);
$t489 = $l3 + 312; $t490 = 4294967295; if ($t489 < 0 || $t489 + 4 > $__astroCompiler_N) __oob($t489);
$__astroCompiler_M[$t489] = chr($t490 & 255); $__astroCompiler_M[$t489 + 1] = chr(($t490 >> 8) & 255); $__astroCompiler_M[$t489 + 2] = chr(($t490 >> 16) & 255); $__astroCompiler_M[$t489 + 3] = chr(($t490 >> 24) & 255);
$t491 = $l3 + 28; if ($t491 < 0 || $t491 + 4 > $__astroCompiler_N) __oob($t491);
$t492 = $l3 + 308; $t493 = unpack('V', $__astroCompiler_M, $t491)[1]; if ($t492 < 0 || $t492 + 4 > $__astroCompiler_N) __oob($t492);
$__astroCompiler_M[$t492] = chr($t493 & 255); $__astroCompiler_M[$t492 + 1] = chr(($t493 >> 8) & 255); $__astroCompiler_M[$t492 + 2] = chr(($t493 >> 16) & 255); $__astroCompiler_M[$t492 + 3] = chr(($t493 >> 24) & 255);
$t494 = $l2 + 352; if ($t494 < 0 || $t494 + 4 > $__astroCompiler_N) __oob($t494);
$l18 = unpack('V', $__astroCompiler_M, $t494)[1];
$t495 = $l3 + 476; $t496 = $l18; if ($t495 < 0 || $t495 + 4 > $__astroCompiler_N) __oob($t495);
$__astroCompiler_M[$t495] = chr($t496 & 255); $__astroCompiler_M[$t495 + 1] = chr(($t496 >> 8) & 255); $__astroCompiler_M[$t495 + 2] = chr(($t496 >> 16) & 255); $__astroCompiler_M[$t495 + 3] = chr(($t496 >> 24) & 255);
$t497 = $l3 + 472; $t498 = 0; if ($t497 < 0 || $t497 + 4 > $__astroCompiler_N) __oob($t497);
$__astroCompiler_M[$t497] = chr($t498 & 255); $__astroCompiler_M[$t497 + 1] = chr(($t498 >> 8) & 255); $__astroCompiler_M[$t497 + 2] = chr(($t498 >> 16) & 255); $__astroCompiler_M[$t497 + 3] = chr(($t498 >> 24) & 255);
$t499 = $l3 + 464; $t500 = 4; if ($t499 < 0 || $t499 + 8 > $__astroCompiler_N) __oob($t499);
__st64($__astroCompiler_M, $t499, $t500);
$t501 = C1108::f1108($l18, ($l3 + 464) & 0xFFFFFFFF, ($l3 + 296) & 0xFFFFFFFF);
$l18 = $t501;
$t502 = $l2 + 352; if ($t502 < 0 || $t502 + 4 > $__astroCompiler_N) __oob($t502);
$l9 = unpack('V', $__astroCompiler_M, $t502)[1];
$t503 = $l3 + 476; $t504 = $l9; if ($t503 < 0 || $t503 + 4 > $__astroCompiler_N) __oob($t503);
$__astroCompiler_M[$t503] = chr($t504 & 255); $__astroCompiler_M[$t503 + 1] = chr(($t504 >> 8) & 255); $__astroCompiler_M[$t503 + 2] = chr(($t504 >> 16) & 255); $__astroCompiler_M[$t503 + 3] = chr(($t504 >> 24) & 255);
$t505 = $l3 + 472; $t506 = 0; if ($t505 < 0 || $t505 + 4 > $__astroCompiler_N) __oob($t505);
$__astroCompiler_M[$t505] = chr($t506 & 255); $__astroCompiler_M[$t505 + 1] = chr(($t506 >> 8) & 255); $__astroCompiler_M[$t505 + 2] = chr(($t506 >> 16) & 255); $__astroCompiler_M[$t505 + 3] = chr(($t506 >> 24) & 255);
$t507 = $l3 + 464; $t508 = 4; if ($t507 < 0 || $t507 + 8 > $__astroCompiler_N) __oob($t507);
__st64($__astroCompiler_M, $t507, $t508);
$t509 = C1100::f1100($l9, 2, ($l3 + 464) & 0xFFFFFFFF, $l18);
$l18 = $t509;
$t510 = $l2 + 352; if ($t510 < 0 || $t510 + 4 > $__astroCompiler_N) __oob($t510);
$l9 = unpack('V', $__astroCompiler_M, $t510)[1];
$t511 = $l3 + 308; $t512 = $l9; if ($t511 < 0 || $t511 + 4 > $__astroCompiler_N) __oob($t511);
$__astroCompiler_M[$t511] = chr($t512 & 255); $__astroCompiler_M[$t511 + 1] = chr(($t512 >> 8) & 255); $__astroCompiler_M[$t511 + 2] = chr(($t512 >> 16) & 255); $__astroCompiler_M[$t511 + 3] = chr(($t512 >> 24) & 255);
$t513 = $l3 + 304; $t514 = 0; if ($t513 < 0 || $t513 + 4 > $__astroCompiler_N) __oob($t513);
$__astroCompiler_M[$t513] = chr($t514 & 255); $__astroCompiler_M[$t513 + 1] = chr(($t514 >> 8) & 255); $__astroCompiler_M[$t513 + 2] = chr(($t514 >> 16) & 255); $__astroCompiler_M[$t513 + 3] = chr(($t514 >> 24) & 255);
$t515 = $l3 + 296; $t516 = 4; if ($t515 < 0 || $t515 + 8 > $__astroCompiler_N) __oob($t515);
__st64($__astroCompiler_M, $t515, $t516);
$t517 = C2778::f2778($l9, 0, 0, ($l3 + 296) & 0xFFFFFFFF, ($l3 + 448) & 0xFFFFFFFF);
$t518 = C1119::f1119($l1, 1, $l18, $t517, $l4);
$l1 = $t518;
$t519 = $l2 + 352; if ($t519 < 0 || $t519 + 4 > $__astroCompiler_N) __oob($t519);
$l4 = unpack('V', $__astroCompiler_M, $t519)[1];
C1074::f1074(($l3 + 16) & 0xFFFFFFFF, ($l3 + 400) & 0xFFFFFFFF, $l2);
$t520 = $l3 + 296; $t521 = 0; if ($t520 < 0 || $t520 + 8 > $__astroCompiler_N) __oob($t520);
__st64($__astroCompiler_M, $t520, $t521);
$t522 = $l3 + 304; $t523 = 0; if ($t522 < 0 || $t522 + 1 > $__astroCompiler_N) __oob($t522);
$__astroCompiler_M[$t522] = chr($t523 & 255);
$t524 = $l3 + 328; $t525 = 0; if ($t524 < 0 || $t524 + 2 > $__astroCompiler_N) __oob($t524);
$__astroCompiler_M[$t524] = chr($t525 & 255); $__astroCompiler_M[$t524 + 1] = chr(($t525 >> 8) & 255);
$t526 = $l3 + 324; $t527 = 4294967295; if ($t526 < 0 || $t526 + 4 > $__astroCompiler_N) __oob($t526);
$__astroCompiler_M[$t526] = chr($t527 & 255); $__astroCompiler_M[$t526 + 1] = chr(($t527 >> 8) & 255); $__astroCompiler_M[$t526 + 2] = chr(($t527 >> 16) & 255); $__astroCompiler_M[$t526 + 3] = chr(($t527 >> 24) & 255);
$t528 = $l3 + 320; $t529 = $l1; if ($t528 < 0 || $t528 + 4 > $__astroCompiler_N) __oob($t528);
$__astroCompiler_M[$t528] = chr($t529 & 255); $__astroCompiler_M[$t528 + 1] = chr(($t529 >> 8) & 255); $__astroCompiler_M[$t528 + 2] = chr(($t529 >> 16) & 255); $__astroCompiler_M[$t528 + 3] = chr(($t529 >> 24) & 255);
$t530 = $l3 + 316; $t531 = 11; if ($t530 < 0 || $t530 + 1 > $__astroCompiler_N) __oob($t530);
$__astroCompiler_M[$t530] = chr($t531 & 255);
$t532 = $l3 + 312; $t533 = 0; if ($t532 < 0 || $t532 + 4 > $__astroCompiler_N) __oob($t532);
$__astroCompiler_M[$t532] = chr($t533 & 255); $__astroCompiler_M[$t532 + 1] = chr(($t533 >> 8) & 255); $__astroCompiler_M[$t532 + 2] = chr(($t533 >> 16) & 255); $__astroCompiler_M[$t532 + 3] = chr(($t533 >> 24) & 255);
$t534 = $l3 + 20; if ($t534 < 0 || $t534 + 4 > $__astroCompiler_N) __oob($t534);
$t535 = $l3 + 308; $t536 = unpack('V', $__astroCompiler_M, $t534)[1]; if ($t535 < 0 || $t535 + 4 > $__astroCompiler_N) __oob($t535);
$__astroCompiler_M[$t535] = chr($t536 & 255); $__astroCompiler_M[$t535 + 1] = chr(($t536 >> 8) & 255); $__astroCompiler_M[$t535 + 2] = chr(($t536 >> 16) & 255); $__astroCompiler_M[$t535 + 3] = chr(($t536 >> 24) & 255);
C1153::f1153(($l3 + 464) & 0xFFFFFFFF, $l4, ($l3 + 296) & 0xFFFFFFFF);
$t537 = C2509::f2509($l4, 0, 0, 0, ($l3 + 464) & 0xFFFFFFFF);
$l4 = $t537;
$t538 = $l11 + 52; if ($t538 < 0 || $t538 + 4 > $__astroCompiler_N) __oob($t538);
$l1 = unpack('V', $__astroCompiler_M, $t538)[1];
$t539 = ($l1 === 0);
if ($t539) { break 2; }
C2730::f2730(($l1 + 24) & 0xFFFFFFFF, 0, 32, $l4);
break 20;
} while (false);
C11809::f11809(1101628);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1098220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C2241::f2241(($l3 + 296) & 0xFFFFFFFF, $l4);
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1101612);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1107576);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1107560);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C899::f899(($l3 + 388) & 0xFFFFFFFF);
$t540 = $l14;
if ($t540) { break 14; }
break 5;
} while (false);
$t541 = (($l9 + 4) & 0xFFFFFFFF); if ($t541 < 0 || $t541 + 4 > $__astroCompiler_N) __oob($t541);
$l1 = unpack('V', $__astroCompiler_M, $t541)[1];
$t542 = $l1 + 50; if ($t542 < 0 || $t542 + 1 > $__astroCompiler_N) __oob($t542);
$t543 = ord($__astroCompiler_M[$t542]);
if ($t543) { break 2; }
$t544 = $l1 + 51; if ($t544 < 0 || $t544 + 1 > $__astroCompiler_N) __oob($t544);
$t545 = ord($__astroCompiler_M[$t544]);
if ($t545) { break 2; }
$t546 = $l1 + 36; if ($t546 < 0 || $t546 + 1 > $__astroCompiler_N) __oob($t546);
$l17 = ord($__astroCompiler_M[$t546]);
$t547 = $l1 + 36; $t548 = 255; if ($t547 < 0 || $t547 + 1 > $__astroCompiler_N) __oob($t547);
$__astroCompiler_M[$t547] = chr($t548 & 255);
$t549 = $l1 + 40; if ($t549 < 0 || $t549 + 4 > $__astroCompiler_N) __oob($t549);
$l16 = unpack('V', $__astroCompiler_M, $t549)[1];
do {
do {
do {
do {
do {
do {
$t550 = $l1 + 24; if ($t550 < 0 || $t550 + 1 > $__astroCompiler_N) __oob($t550);
$t551 = ((ord($__astroCompiler_M[$t550])) !== 65);
if ($t551) { break 1; }
$t552 = $l1; if ($t552 < 0 || $t552 + 4 > $__astroCompiler_N) __oob($t552);
$l15 = unpack('V', $__astroCompiler_M, $t552)[1];
$t553 = $l1 + 4; if ($t553 < 0 || $t553 + 4 > $__astroCompiler_N) __oob($t553);
$l5 = unpack('V', $__astroCompiler_M, $t553)[1];
do {
$t554 = (($l17 & 255) !== 255);
if ($t554) { break 1; }
$t555 = $l2 + 352; if ($t555 < 0 || $t555 + 4 > $__astroCompiler_N) __oob($t555);
C1159::f1159(($l3 + 120) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t555)[1]);
$l17 = 28;
$t556 = $l3 + 124; if ($t556 < 0 || $t556 + 4 > $__astroCompiler_N) __oob($t556);
$l16 = unpack('V', $__astroCompiler_M, $t556)[1];
} while (false);
$t557 = $l1 + 28; if ($t557 < 0 || $t557 + 4 > $__astroCompiler_N) __oob($t557);
$l1 = unpack('V', $__astroCompiler_M, $t557)[1];
$t558 = $l0 + 69; if ($t558 < 0 || $t558 + 1 > $__astroCompiler_N) __oob($t558);
$t559 = ord($__astroCompiler_M[$t558]);
if ($t559) { break 2; }
$t560 = $l18; if ($t560 < 0 || $t560 + 4 > $__astroCompiler_N) __oob($t560);
$l13 = unpack('V', $__astroCompiler_M, $t560)[1];
$t561 = $l13; if ($t561 < 0 || $t561 + 4 > $__astroCompiler_N) __oob($t561);
$t562 = ((unpack('V', $__astroCompiler_M, $t561)[1]) === 4294967295);
if ($t562) { break 5; }
$t563 = C2656::f2656($l13, ($l1 + 8) & 0xFFFFFFFF, 1098880);
$l1 = $t563;
$t564 = $l2 + 352; if ($t564 < 0 || $t564 + 4 > $__astroCompiler_N) __oob($t564);
$l13 = unpack('V', $__astroCompiler_M, $t564)[1];
C2471::f2471(($l3 + 112) & 0xFFFFFFFF, $l13, 0, 0);
$t565 = $l3 + 116; if ($t565 < 0 || $t565 + 4 > $__astroCompiler_N) __oob($t565);
$l12 = unpack('V', $__astroCompiler_M, $t565)[1];
C1075::f1075(($l3 + 104) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF, $l2);
$t566 = $l3 + 316; $t567 = $l16; if ($t566 < 0 || $t566 + 4 > $__astroCompiler_N) __oob($t566);
$__astroCompiler_M[$t566] = chr($t567 & 255); $__astroCompiler_M[$t566 + 1] = chr(($t567 >> 8) & 255); $__astroCompiler_M[$t566 + 2] = chr(($t567 >> 16) & 255); $__astroCompiler_M[$t566 + 3] = chr(($t567 >> 24) & 255);
$t568 = $l3 + 312; $t569 = $l17; if ($t568 < 0 || $t568 + 1 > $__astroCompiler_N) __oob($t568);
$__astroCompiler_M[$t568] = chr($t569 & 255);
$t570 = $l3 + 304; $t571 = 7; if ($t570 < 0 || $t570 + 1 > $__astroCompiler_N) __oob($t570);
$__astroCompiler_M[$t570] = chr($t571 & 255);
$t572 = $l3 + 300; $t573 = $l12; if ($t572 < 0 || $t572 + 4 > $__astroCompiler_N) __oob($t572);
$__astroCompiler_M[$t572] = chr($t573 & 255); $__astroCompiler_M[$t572 + 1] = chr(($t573 >> 8) & 255); $__astroCompiler_M[$t572 + 2] = chr(($t573 >> 16) & 255); $__astroCompiler_M[$t572 + 3] = chr(($t573 >> 24) & 255);
$t574 = $l3 + 296; $t575 = 27; if ($t574 < 0 || $t574 + 1 > $__astroCompiler_N) __oob($t574);
$__astroCompiler_M[$t574] = chr($t575 & 255);
$t576 = $l3 + 108; if ($t576 < 0 || $t576 + 4 > $__astroCompiler_N) __oob($t576);
$t577 = $l3 + 308; $t578 = unpack('V', $__astroCompiler_M, $t576)[1]; if ($t577 < 0 || $t577 + 4 > $__astroCompiler_N) __oob($t577);
$__astroCompiler_M[$t577] = chr($t578 & 255); $__astroCompiler_M[$t577 + 1] = chr(($t578 >> 8) & 255); $__astroCompiler_M[$t577 + 2] = chr(($t578 >> 16) & 255); $__astroCompiler_M[$t577 + 3] = chr(($t578 >> 24) & 255);
C1142::f1142(($l3 + 212) & 0xFFFFFFFF, $l13, ($l3 + 296) & 0xFFFFFFFF);
C1414::f1414(($l3 + 96) & 0xFFFFFFFF, 11, $l15, $l5, ($l3 + 212) & 0xFFFFFFFF, $l2);
$t579 = $l3 + 100; if ($t579 < 0 || $t579 + 4 > $__astroCompiler_N) __oob($t579);
$l1 = unpack('V', $__astroCompiler_M, $t579)[1];
$l17 = 15;
break 6;
} while (false);
$t580 = (($l17 & 255) === 255);
if ($t580) { break 2; }
$t581 = $l2 + 352; if ($t581 < 0 || $t581 + 4 > $__astroCompiler_N) __oob($t581);
$l15 = unpack('V', $__astroCompiler_M, $t581)[1];
break 3;
} while (false);
$t582 = $l2 + 352; if ($t582 < 0 || $t582 + 4 > $__astroCompiler_N) __oob($t582);
C2471::f2471(($l3 + 88) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t582)[1], 0, 0);
$t583 = $l3 + 92; if ($t583 < 0 || $t583 + 4 > $__astroCompiler_N) __oob($t583);
C2659::f2659(($l3 + 80) & 0xFFFFFFFF, $l0, $l1, $l17, $l16, 27, unpack('V', $__astroCompiler_M, $t583)[1], $l15, $l5, $l2);
$l17 = 15;
$t584 = $l3 + 84; if ($t584 < 0 || $t584 + 4 > $__astroCompiler_N) __oob($t584);
$l1 = unpack('V', $__astroCompiler_M, $t584)[1];
break 4;
} while (false);
do {
$t585 = $l0 + 68; if ($t585 < 0 || $t585 + 1 > $__astroCompiler_N) __oob($t585);
$t586 = ((ord($__astroCompiler_M[$t585])) !== 1);
if ($t586) { break 1; }
$t587 = $l0 + 71; if ($t587 < 0 || $t587 + 1 > $__astroCompiler_N) __oob($t587);
$t588 = (ord($__astroCompiler_M[$t587])) & 1;
if ($t588) { break 6; }
} while (false);
$t589 = $l2 + 352; if ($t589 < 0 || $t589 + 4 > $__astroCompiler_N) __oob($t589);
$l15 = unpack('V', $__astroCompiler_M, $t589)[1];
C1159::f1159(($l3 + 144) & 0xFFFFFFFF, $l15);
$l17 = 28;
$t590 = $l3 + 148; if ($t590 < 0 || $t590 + 4 > $__astroCompiler_N) __oob($t590);
$l16 = unpack('V', $__astroCompiler_M, $t590)[1];
} while (false);
C2471::f2471(($l3 + 136) & 0xFFFFFFFF, $l15, 0, 0);
$t591 = $l3 + 140; if ($t591 < 0 || $t591 + 4 > $__astroCompiler_N) __oob($t591);
C2652::f2652(($l3 + 128) & 0xFFFFFFFF, $l0, $l1, $l17, $l16, 27, unpack('V', $__astroCompiler_M, $t591)[1], 0, $l2);
$t592 = $l3 + 132; if ($t592 < 0 || $t592 + 4 > $__astroCompiler_N) __oob($t592);
$l1 = unpack('V', $__astroCompiler_M, $t592)[1];
$t593 = $l3 + 128; if ($t593 < 0 || $t593 + 1 > $__astroCompiler_N) __oob($t593);
$l17 = ord($__astroCompiler_M[$t593]);
break 2;
} while (false);
C11809::f11809(1098864);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C2642::f2642(($l3 + 388) & 0xFFFFFFFF, $l17, $l1);
break 2;
} while (false);
$t594 = (($l9 + 4) & 0xFFFFFFFF); if ($t594 < 0 || $t594 + 4 > $__astroCompiler_N) __oob($t594);
$l1 = unpack('V', $__astroCompiler_M, $t594)[1];
$t595 = $l1 + 41; if ($t595 < 0 || $t595 + 1 > $__astroCompiler_N) __oob($t595);
$t596 = ord($__astroCompiler_M[$t595]);
if ($t596) { break 1; }
$t597 = $l1 + 32; if ($t597 < 0 || $t597 + 4 > $__astroCompiler_N) __oob($t597);
$l1 = unpack('V', $__astroCompiler_M, $t597)[1];
$t598 = $l1 + 52; if ($t598 < 0 || $t598 + 4 > $__astroCompiler_N) __oob($t598);
$l11 = (unpack('V', $__astroCompiler_M, $t598)[1]) ? $l1 : $l11;
} while (false);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1521::f1521(($l3 + 184) & 0xFFFFFFFF);
break 9;
} while (false);
$t599 = C7214::f7214($l4, 4, 52);
$l1 = $t599;
$t600 = ($l1 === 0);
if ($t600) { break 3; }
} while (false);
$t601 = $l1 + 8; $t602 = 0; if ($t601 < 0 || $t601 + 8 > $__astroCompiler_N) __oob($t601);
__st64($__astroCompiler_M, $t601, $t602);
$t603 = $l1; $t604 = 0; if ($t603 < 0 || $t603 + 8 > $__astroCompiler_N) __oob($t603);
__st64($__astroCompiler_M, $t603, $t604);
$t605 = $l1 + 44; $t606 = -4294967286; if ($t605 < 0 || $t605 + 8 > $__astroCompiler_N) __oob($t605);
__st64($__astroCompiler_M, $t605, $t606);
$t607 = $l1 + 40; $t608 = 1098984; if ($t607 < 0 || $t607 + 4 > $__astroCompiler_N) __oob($t607);
$__astroCompiler_M[$t607] = chr($t608 & 255); $__astroCompiler_M[$t607 + 1] = chr(($t608 >> 8) & 255); $__astroCompiler_M[$t607 + 2] = chr(($t608 >> 16) & 255); $__astroCompiler_M[$t607 + 3] = chr(($t608 >> 24) & 255);
$t609 = $l1 + 36; $t610 = 0; if ($t609 < 0 || $t609 + 1 > $__astroCompiler_N) __oob($t609);
$__astroCompiler_M[$t609] = chr($t610 & 255);
$t611 = $l1 + 32; $t612 = 4294967295; if ($t611 < 0 || $t611 + 4 > $__astroCompiler_N) __oob($t611);
$__astroCompiler_M[$t611] = chr($t612 & 255); $__astroCompiler_M[$t611 + 1] = chr(($t612 >> 8) & 255); $__astroCompiler_M[$t611 + 2] = chr(($t612 >> 16) & 255); $__astroCompiler_M[$t611 + 3] = chr(($t612 >> 24) & 255);
$t613 = $l1 + 20; $t614 = 10; if ($t613 < 0 || $t613 + 8 > $__astroCompiler_N) __oob($t613);
__st64($__astroCompiler_M, $t613, $t614);
$t615 = $l1 + 16; $t616 = 1098984; if ($t615 < 0 || $t615 + 4 > $__astroCompiler_N) __oob($t615);
$__astroCompiler_M[$t615] = chr($t616 & 255); $__astroCompiler_M[$t615 + 1] = chr(($t616 >> 8) & 255); $__astroCompiler_M[$t615 + 2] = chr(($t616 >> 16) & 255); $__astroCompiler_M[$t615 + 3] = chr(($t616 >> 24) & 255);
$l9 = 1;
} while (false);
$t617 = $l3 + 460; $t618 = $l4; if ($t617 < 0 || $t617 + 4 > $__astroCompiler_N) __oob($t617);
$__astroCompiler_M[$t617] = chr($t618 & 255); $__astroCompiler_M[$t617 + 1] = chr(($t618 >> 8) & 255); $__astroCompiler_M[$t617 + 2] = chr(($t618 >> 16) & 255); $__astroCompiler_M[$t617 + 3] = chr(($t618 >> 24) & 255);
$t619 = $l3 + 456; $t620 = $l9; if ($t619 < 0 || $t619 + 4 > $__astroCompiler_N) __oob($t619);
$__astroCompiler_M[$t619] = chr($t620 & 255); $__astroCompiler_M[$t619 + 1] = chr(($t620 >> 8) & 255); $__astroCompiler_M[$t619 + 2] = chr(($t620 >> 16) & 255); $__astroCompiler_M[$t619 + 3] = chr(($t620 >> 24) & 255);
$t621 = $l3 + 452; $t622 = $l9; if ($t621 < 0 || $t621 + 4 > $__astroCompiler_N) __oob($t621);
$__astroCompiler_M[$t621] = chr($t622 & 255); $__astroCompiler_M[$t621 + 1] = chr(($t622 >> 8) & 255); $__astroCompiler_M[$t621 + 2] = chr(($t622 >> 16) & 255); $__astroCompiler_M[$t621 + 3] = chr(($t622 >> 24) & 255);
$t623 = $l3 + 448; $t624 = $l1; if ($t623 < 0 || $t623 + 4 > $__astroCompiler_N) __oob($t623);
$__astroCompiler_M[$t623] = chr($t624 & 255); $__astroCompiler_M[$t623 + 1] = chr(($t624 >> 8) & 255); $__astroCompiler_M[$t623 + 2] = chr(($t624 >> 16) & 255); $__astroCompiler_M[$t623 + 3] = chr(($t624 >> 24) & 255);
C2471::f2471(($l3 + 72) & 0xFFFFFFFF, $l4, 0, 0);
$t625 = $l3 + 76; if ($t625 < 0 || $t625 + 4 > $__astroCompiler_N) __oob($t625);
C2773::f2773(($l3 + 64) & 0xFFFFFFFF, $l4, 0, 0, 27, unpack('V', $__astroCompiler_M, $t625)[1]);
$t626 = $l3 + 332; $t627 = $l4; if ($t626 < 0 || $t626 + 4 > $__astroCompiler_N) __oob($t626);
$__astroCompiler_M[$t626] = chr($t627 & 255); $__astroCompiler_M[$t626 + 1] = chr(($t627 >> 8) & 255); $__astroCompiler_M[$t626 + 2] = chr(($t627 >> 16) & 255); $__astroCompiler_M[$t626 + 3] = chr(($t627 >> 24) & 255);
$t628 = $l3 + 328; $t629 = ($l11 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t628 < 0 || $t628 + 4 > $__astroCompiler_N) __oob($t628);
$__astroCompiler_M[$t628] = chr($t629 & 255); $__astroCompiler_M[$t628 + 1] = chr(($t629 >> 8) & 255); $__astroCompiler_M[$t628 + 2] = chr(($t629 >> 16) & 255); $__astroCompiler_M[$t628 + 3] = chr(($t629 >> 24) & 255);
$t630 = $l3 + 324; $t631 = $l15; if ($t630 < 0 || $t630 + 4 > $__astroCompiler_N) __oob($t630);
$__astroCompiler_M[$t630] = chr($t631 & 255); $__astroCompiler_M[$t630 + 1] = chr(($t631 >> 8) & 255); $__astroCompiler_M[$t630 + 2] = chr(($t631 >> 16) & 255); $__astroCompiler_M[$t630 + 3] = chr(($t631 >> 24) & 255);
$t632 = $l3 + 320; $t633 = $l11; if ($t632 < 0 || $t632 + 4 > $__astroCompiler_N) __oob($t632);
$__astroCompiler_M[$t632] = chr($t633 & 255); $__astroCompiler_M[$t632 + 1] = chr(($t633 >> 8) & 255); $__astroCompiler_M[$t632 + 2] = chr(($t633 >> 16) & 255); $__astroCompiler_M[$t632 + 3] = chr(($t633 >> 24) & 255);
$t634 = $l3 + 316; $t635 = $l11; if ($t634 < 0 || $t634 + 4 > $__astroCompiler_N) __oob($t634);
$__astroCompiler_M[$t634] = chr($t635 & 255); $__astroCompiler_M[$t634 + 1] = chr(($t635 >> 8) & 255); $__astroCompiler_M[$t634 + 2] = chr(($t635 >> 16) & 255); $__astroCompiler_M[$t634 + 3] = chr(($t635 >> 24) & 255);
$t636 = $l3 + 304; $t637 = 51539607553; if ($t636 < 0 || $t636 + 8 > $__astroCompiler_N) __oob($t636);
__st64($__astroCompiler_M, $t636, $t637);
$t638 = $l3 + 296; $t639 = 1; if ($t638 < 0 || $t638 + 8 > $__astroCompiler_N) __oob($t638);
__st64($__astroCompiler_M, $t638, $t639);
$t640 = $l3 + 68; if ($t640 < 0 || $t640 + 4 > $__astroCompiler_N) __oob($t640);
$t641 = $l3 + 312; $t642 = unpack('V', $__astroCompiler_M, $t640)[1]; if ($t641 < 0 || $t641 + 4 > $__astroCompiler_N) __oob($t641);
$__astroCompiler_M[$t641] = chr($t642 & 255); $__astroCompiler_M[$t641 + 1] = chr(($t642 >> 8) & 255); $__astroCompiler_M[$t641 + 2] = chr(($t642 >> 16) & 255); $__astroCompiler_M[$t641 + 3] = chr(($t642 >> 24) & 255);
C2408::f2408(($l3 + 212) & 0xFFFFFFFF, ($l3 + 296) & 0xFFFFFFFF);
$t643 = $l3 + 216; if ($t643 < 0 || $t643 + 4 > $__astroCompiler_N) __oob($t643);
$t644 = (((unpack('V', $__astroCompiler_M, $t643)[1]) & 1) ? (($l3 + 220) & 0xFFFFFFFF) : (($l3 + 212) & 0xFFFFFFFF)); if ($t644 < 0 || $t644 + 4 > $__astroCompiler_N) __oob($t644);
C1137::f1137(($l3 + 480) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t644)[1], $l4);
C1449::f1449(($l3 + 480) & 0xFFFFFFFF, ($l3 + 296) & 0xFFFFFFFF, $l4);
$t645 = $l3 + 220; $t646 = 0; if ($t645 < 0 || $t645 + 4 > $__astroCompiler_N) __oob($t645);
$__astroCompiler_M[$t645] = chr($t646 & 255); $__astroCompiler_M[$t645 + 1] = chr(($t646 >> 8) & 255); $__astroCompiler_M[$t645 + 2] = chr(($t646 >> 16) & 255); $__astroCompiler_M[$t645 + 3] = chr(($t646 >> 24) & 255);
$t647 = $l3 + 476; $t648 = $l4; if ($t647 < 0 || $t647 + 4 > $__astroCompiler_N) __oob($t647);
$__astroCompiler_M[$t647] = chr($t648 & 255); $__astroCompiler_M[$t647 + 1] = chr(($t648 >> 8) & 255); $__astroCompiler_M[$t647 + 2] = chr(($t648 >> 16) & 255); $__astroCompiler_M[$t647 + 3] = chr(($t648 >> 24) & 255);
$t649 = $l3 + 472; $t650 = 0; if ($t649 < 0 || $t649 + 4 > $__astroCompiler_N) __oob($t649);
$__astroCompiler_M[$t649] = chr($t650 & 255); $__astroCompiler_M[$t649 + 1] = chr(($t650 >> 8) & 255); $__astroCompiler_M[$t649 + 2] = chr(($t650 >> 16) & 255); $__astroCompiler_M[$t649 + 3] = chr(($t650 >> 24) & 255);
$t651 = $l3 + 464; $t652 = 4; if ($t651 < 0 || $t651 + 8 > $__astroCompiler_N) __oob($t651);
__st64($__astroCompiler_M, $t651, $t652);
$t653 = C1101::f1101($l4, 0, ($l3 + 464) & 0xFFFFFFFF);
$t654 = C2778::f2778($l4, 0, 0, ($l3 + 448) & 0xFFFFFFFF, ($l3 + 480) & 0xFFFFFFFF);
$t655 = C1118::f1118($l4, 0, 0, ($l3 + 212) & 0xFFFFFFFF, $t653, $t654, $l17);
$l1 = $t655;
$l11 = 19;
do {
$t656 = $l18; if ($t656 < 0 || $t656 + 4 > $__astroCompiler_N) __oob($t656);
$t657 = (unpack('V', $__astroCompiler_M, $t656)[1]) + 84; if ($t657 < 0 || $t657 + 1 > $__astroCompiler_N) __oob($t657);
$t658 = ord($__astroCompiler_M[$t657]);
if ($t658) { break 1; }
$t659 = C2657::f2657(($l3 + 432) & 0xFFFFFFFF, 19, $l1, $l2);
C2642::f2642(($l0 + 12) & 0xFFFFFFFF, 12, $t659);
$t660 = $l2 + 352; if ($t660 < 0 || $t660 + 4 > $__astroCompiler_N) __oob($t660);
$l4 = unpack('V', $__astroCompiler_M, $t660)[1];
$l11 = 255;
$l1 = 0;
} while (false);
C3147::f3147(($l2 + 104) & 0xFFFFFFFF, ($l3 + 432) & 0xFFFFFFFF, $l11, $l1, $l4);
break 4;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t661 = C3037::f3037(($l2 + 224) & 0xFFFFFFFF, $l6, 69);
$l1 = $t661;
$t662 = $l3 + 392; if ($t662 < 0 || $t662 + 4 > $__astroCompiler_N) __oob($t662);
$t663 = $l3 + 396; if ($t663 < 0 || $t663 + 4 > $__astroCompiler_N) __oob($t663);
C2847::f2847($l0, unpack('V', $__astroCompiler_M, $t662)[1], unpack('V', $__astroCompiler_M, $t663)[1], $l1, 0, $l2);
$t664 = $l3 + 392; if ($t664 < 0 || $t664 + 4 > $__astroCompiler_N) __oob($t664);
$l4 = unpack('V', $__astroCompiler_M, $t664)[1];
$t665 = $l3 + 388; if ($t665 < 0 || $t665 + 4 > $__astroCompiler_N) __oob($t665);
$l9 = unpack('V', $__astroCompiler_M, $t665)[1];
$t666 = $l3 + 396; if ($t666 < 0 || $t666 + 4 > $__astroCompiler_N) __oob($t666);
$l0 = unpack('V', $__astroCompiler_M, $t666)[1];
$l17 = (int)((($l7 & 255) !== 255));
$t667 = $l2 + 352; if ($t667 < 0 || $t667 + 4 > $__astroCompiler_N) __oob($t667);
$l11 = unpack('V', $__astroCompiler_M, $t667)[1];
C1137::f1137(($l3 + 212) & 0xFFFFFFFF, ($l0 + $l17) & 0xFFFFFFFF, $l11);
$l18 = 0;
do {
$t668 = ($l17 === 0);
if ($t668) { break 1; }
C1018::f1018(($l3 + 464) & 0xFFFFFFFF, $l2, 1095464, 4, $l1, 1);
C1074::f1074(($l3 + 8) & 0xFFFFFFFF, ($l3 + 464) & 0xFFFFFFFF, $l2);
$t669 = $l3 + 296; $t670 = 0; if ($t669 < 0 || $t669 + 8 > $__astroCompiler_N) __oob($t669);
__st64($__astroCompiler_M, $t669, $t670);
$t671 = $l3 + 304; $t672 = 0; if ($t671 < 0 || $t671 + 1 > $__astroCompiler_N) __oob($t671);
$__astroCompiler_M[$t671] = chr($t672 & 255);
$t673 = $l3 + 312; $t674 = 4294967295; if ($t673 < 0 || $t673 + 4 > $__astroCompiler_N) __oob($t673);
$__astroCompiler_M[$t673] = chr($t674 & 255); $__astroCompiler_M[$t673 + 1] = chr(($t674 >> 8) & 255); $__astroCompiler_M[$t673 + 2] = chr(($t674 >> 16) & 255); $__astroCompiler_M[$t673 + 3] = chr(($t674 >> 24) & 255);
$t675 = $l3 + 12; if ($t675 < 0 || $t675 + 4 > $__astroCompiler_N) __oob($t675);
$t676 = $l3 + 308; $t677 = unpack('V', $__astroCompiler_M, $t675)[1]; if ($t676 < 0 || $t676 + 4 > $__astroCompiler_N) __oob($t676);
$__astroCompiler_M[$t676] = chr($t677 & 255); $__astroCompiler_M[$t676 + 1] = chr(($t677 >> 8) & 255); $__astroCompiler_M[$t676 + 2] = chr(($t677 >> 16) & 255); $__astroCompiler_M[$t676 + 3] = chr(($t677 >> 24) & 255);
$t678 = $l2 + 352; if ($t678 < 0 || $t678 + 4 > $__astroCompiler_N) __oob($t678);
$l11 = unpack('V', $__astroCompiler_M, $t678)[1];
$t679 = $l3 + 492; $t680 = $l11; if ($t679 < 0 || $t679 + 4 > $__astroCompiler_N) __oob($t679);
$__astroCompiler_M[$t679] = chr($t680 & 255); $__astroCompiler_M[$t679 + 1] = chr(($t680 >> 8) & 255); $__astroCompiler_M[$t679 + 2] = chr(($t680 >> 16) & 255); $__astroCompiler_M[$t679 + 3] = chr(($t680 >> 24) & 255);
$t681 = $l3 + 488; $t682 = 0; if ($t681 < 0 || $t681 + 4 > $__astroCompiler_N) __oob($t681);
$__astroCompiler_M[$t681] = chr($t682 & 255); $__astroCompiler_M[$t681 + 1] = chr(($t682 >> 8) & 255); $__astroCompiler_M[$t681 + 2] = chr(($t682 >> 16) & 255); $__astroCompiler_M[$t681 + 3] = chr(($t682 >> 24) & 255);
$t683 = $l3 + 480; $t684 = 4; if ($t683 < 0 || $t683 + 8 > $__astroCompiler_N) __oob($t683);
__st64($__astroCompiler_M, $t683, $t684);
$t685 = C1108::f1108($l11, ($l3 + 480) & 0xFFFFFFFF, ($l3 + 296) & 0xFFFFFFFF);
$l18 = $t685;
$t686 = $l2 + 352; if ($t686 < 0 || $t686 + 4 > $__astroCompiler_N) __oob($t686);
$t687 = unpack('V', $__astroCompiler_M, $t686)[1];
$t688 = C3176::f3176(($l3 + 464) & 0xFFFFFFFF, $l2);
C1395::f1395($l3, $t687, 0, 0, 15, $t688);
$t689 = $l3 + 4; if ($t689 < 0 || $t689 + 4 > $__astroCompiler_N) __oob($t689);
C2734::f2734(($l3 + 212) & 0xFFFFFFFF, 6, unpack('V', $__astroCompiler_M, $t689)[1]);
$t690 = $l2 + 352; if ($t690 < 0 || $t690 + 4 > $__astroCompiler_N) __oob($t690);
$l11 = unpack('V', $__astroCompiler_M, $t690)[1];
} while (false);
$t691 = $l3 + 312; $t692 = $l11; if ($t691 < 0 || $t691 + 4 > $__astroCompiler_N) __oob($t691);
$__astroCompiler_M[$t691] = chr($t692 & 255); $__astroCompiler_M[$t691 + 1] = chr(($t692 >> 8) & 255); $__astroCompiler_M[$t691 + 2] = chr(($t692 >> 16) & 255); $__astroCompiler_M[$t691 + 3] = chr(($t692 >> 24) & 255);
$t693 = $l3 + 304; $t694 = $l9; if ($t693 < 0 || $t693 + 4 > $__astroCompiler_N) __oob($t693);
$__astroCompiler_M[$t693] = chr($t694 & 255); $__astroCompiler_M[$t693 + 1] = chr(($t694 >> 8) & 255); $__astroCompiler_M[$t693 + 2] = chr(($t694 >> 16) & 255); $__astroCompiler_M[$t693 + 3] = chr(($t694 >> 24) & 255);
$t695 = $l3 + 300; $t696 = $l4; if ($t695 < 0 || $t695 + 4 > $__astroCompiler_N) __oob($t695);
$__astroCompiler_M[$t695] = chr($t696 & 255); $__astroCompiler_M[$t695 + 1] = chr(($t696 >> 8) & 255); $__astroCompiler_M[$t695 + 2] = chr(($t696 >> 16) & 255); $__astroCompiler_M[$t695 + 3] = chr(($t696 >> 24) & 255);
$t697 = $l3 + 296; $t698 = $l4; if ($t697 < 0 || $t697 + 4 > $__astroCompiler_N) __oob($t697);
$__astroCompiler_M[$t697] = chr($t698 & 255); $__astroCompiler_M[$t697 + 1] = chr(($t698 >> 8) & 255); $__astroCompiler_M[$t697 + 2] = chr(($t698 >> 16) & 255); $__astroCompiler_M[$t697 + 3] = chr(($t698 >> 24) & 255);
$t699 = $l3 + 308; $t700 = ($l4 + (($l0 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t699 < 0 || $t699 + 4 > $__astroCompiler_N) __oob($t699);
$__astroCompiler_M[$t699] = chr($t700 & 255); $__astroCompiler_M[$t699 + 1] = chr(($t700 >> 8) & 255); $__astroCompiler_M[$t699 + 2] = chr(($t700 >> 16) & 255); $__astroCompiler_M[$t699 + 3] = chr(($t700 >> 24) & 255);
C1445::f1445(($l3 + 212) & 0xFFFFFFFF, ($l3 + 296) & 0xFFFFFFFF, $l4);
$t701 = $l2 + 352; if ($t701 < 0 || $t701 + 4 > $__astroCompiler_N) __oob($t701);
$l4 = unpack('V', $__astroCompiler_M, $t701)[1];
$t702 = $l3 + 308; $t703 = $l4; if ($t702 < 0 || $t702 + 4 > $__astroCompiler_N) __oob($t702);
$__astroCompiler_M[$t702] = chr($t703 & 255); $__astroCompiler_M[$t702 + 1] = chr(($t703 >> 8) & 255); $__astroCompiler_M[$t702 + 2] = chr(($t703 >> 16) & 255); $__astroCompiler_M[$t702 + 3] = chr(($t703 >> 24) & 255);
$t704 = $l3 + 304; $t705 = 0; if ($t704 < 0 || $t704 + 4 > $__astroCompiler_N) __oob($t704);
$__astroCompiler_M[$t704] = chr($t705 & 255); $__astroCompiler_M[$t704 + 1] = chr(($t705 >> 8) & 255); $__astroCompiler_M[$t704 + 2] = chr(($t705 >> 16) & 255); $__astroCompiler_M[$t704 + 3] = chr(($t705 >> 24) & 255);
$t706 = $l3 + 296; $t707 = 4; if ($t706 < 0 || $t706 + 8 > $__astroCompiler_N) __oob($t706);
__st64($__astroCompiler_M, $t706, $t707);
$t708 = C1100::f1100($l4, 0, ($l3 + 296) & 0xFFFFFFFF, $l18);
$t709 = C3178::f3178(($l3 + 212) & 0xFFFFFFFF, $t708, $l1, $l2);
C2730::f2730($l8, 0, 1, $t709);
break 2;
} while (false);
$t710 = $l3 + 396; if ($t710 < 0 || $t710 + 4 > $__astroCompiler_N) __oob($t710);
$l1 = unpack('V', $__astroCompiler_M, $t710)[1];
$t711 = $l3 + 392; if ($t711 < 0 || $t711 + 4 > $__astroCompiler_N) __oob($t711);
$l4 = unpack('V', $__astroCompiler_M, $t711)[1];
$t712 = $l3 + 388; if ($t712 < 0 || $t712 + 4 > $__astroCompiler_N) __oob($t712);
$l9 = unpack('V', $__astroCompiler_M, $t712)[1];
C2794::f2794($l0, $l11, $l2);
$t713 = $l11 + 52; if ($t713 < 0 || $t713 + 4 > $__astroCompiler_N) __oob($t713);
$l11 = unpack('V', $__astroCompiler_M, $t713)[1];
$t714 = ($l11 === 0);
if ($t714) { break 2; }
$t715 = $l2 + 352; if ($t715 < 0 || $t715 + 4 > $__astroCompiler_N) __oob($t715);
$l0 = unpack('V', $__astroCompiler_M, $t715)[1];
C1038::f1038(($l3 + 296) & 0xFFFFFFFF, ($l11 + 24) & 0xFFFFFFFF, $l18, $l18);
$t716 = $l3 + 332; $t717 = $l0; if ($t716 < 0 || $t716 + 4 > $__astroCompiler_N) __oob($t716);
$__astroCompiler_M[$t716] = chr($t717 & 255); $__astroCompiler_M[$t716 + 1] = chr(($t717 >> 8) & 255); $__astroCompiler_M[$t716 + 2] = chr(($t717 >> 16) & 255); $__astroCompiler_M[$t716 + 3] = chr(($t717 >> 24) & 255);
$t718 = $l3 + 328; $t719 = ($l4 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t718 < 0 || $t718 + 4 > $__astroCompiler_N) __oob($t718);
$__astroCompiler_M[$t718] = chr($t719 & 255); $__astroCompiler_M[$t718 + 1] = chr(($t719 >> 8) & 255); $__astroCompiler_M[$t718 + 2] = chr(($t719 >> 16) & 255); $__astroCompiler_M[$t718 + 3] = chr(($t719 >> 24) & 255);
$t720 = $l3 + 324; $t721 = $l9; if ($t720 < 0 || $t720 + 4 > $__astroCompiler_N) __oob($t720);
$__astroCompiler_M[$t720] = chr($t721 & 255); $__astroCompiler_M[$t720 + 1] = chr(($t721 >> 8) & 255); $__astroCompiler_M[$t720 + 2] = chr(($t721 >> 16) & 255); $__astroCompiler_M[$t720 + 3] = chr(($t721 >> 24) & 255);
$t722 = $l3 + 320; $t723 = $l4; if ($t722 < 0 || $t722 + 4 > $__astroCompiler_N) __oob($t722);
$__astroCompiler_M[$t722] = chr($t723 & 255); $__astroCompiler_M[$t722 + 1] = chr(($t723 >> 8) & 255); $__astroCompiler_M[$t722 + 2] = chr(($t723 >> 16) & 255); $__astroCompiler_M[$t722 + 3] = chr(($t723 >> 24) & 255);
$t724 = $l3 + 316; $t725 = $l4; if ($t724 < 0 || $t724 + 4 > $__astroCompiler_N) __oob($t724);
$__astroCompiler_M[$t724] = chr($t725 & 255); $__astroCompiler_M[$t724 + 1] = chr(($t725 >> 8) & 255); $__astroCompiler_M[$t724 + 2] = chr(($t725 >> 16) & 255); $__astroCompiler_M[$t724 + 3] = chr(($t725 >> 24) & 255);
C3224::f3224(($l3 + 296) & 0xFFFFFFFF);
C1519::f1519(($l3 + 296) & 0xFFFFFFFF);
C1333::f1333(($l3 + 316) & 0xFFFFFFFF);
} while (false);
$t726 = $l14;
if ($t726) { break 2; }
C1521::f1521(($l3 + 184) & 0xFFFFFFFF);
break 2;
} while (false);
C11809::f11809(1098236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 496) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
