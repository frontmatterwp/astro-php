<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2898 {
public static function f2898($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l7 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
$t0 = $l7 + 68; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l8 = 2;
$l9 = 1;
$l10 = 0;
do {
do {
$t2 = $l4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l11 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l11 === 0);
if ($t3) { break 1; }
$t4 = $l7 + 104; $t5 = $l11; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l7 + 116; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 4; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l7 + 108; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = C1169::f1169(($l0 + 72) & 0xFFFFFFFF, ($l7 + 116) & 0xFFFFFFFF);
$t13 = $t12;
if ($t13) { break 1; }
C1389::f1389($l1, ($l7 + 104) & 0xFFFFFFFF, $l6);
$t14 = $l6 + 352; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C2507::f2507(($l7 + 88) & 0xFFFFFFFF, 1096320, 9, unpack('V', $__astroCompiler_M, $t14)[1]);
$l4 = 1;
$l9 = 0;
C2720::f2720(($l7 + 56) & 0xFFFFFFFF, $l6, 0, 0, ($l7 + 88) & 0xFFFFFFFF, 1);
$t15 = $l7 + 60; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l12 = unpack('V', $__astroCompiler_M, $t15)[1];
$l13 = 7;
do {
$t16 = ($l1 !== 4294967295);
if ($t16) { break 1; }
$t17 = $l6 + 352; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C2507::f2507(($l7 + 88) & 0xFFFFFFFF, 1096320, 9, unpack('V', $__astroCompiler_M, $t17)[1]);
C2720::f2720(($l7 + 48) & 0xFFFFFFFF, $l6, 0, 0, ($l7 + 88) & 0xFFFFFFFF, 1);
$t18 = $l6 + 352; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l7 + 52; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = C2771::f2771(unpack('V', $__astroCompiler_M, $t18)[1], 4, 7, unpack('V', $__astroCompiler_M, $t19)[1]);
$l11 = $t20;
$t21 = $l6 + 352; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = C1107::f1107(unpack('V', $__astroCompiler_M, $t21)[1], 1095967, 9);
$l8 = $t22;
$t23 = $l6 + 352; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C2774::f2774(($l7 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t23)[1], 0, 0, 28, $l11, 2, 5, $l8);
$t24 = $l7 + 44; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l11 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l6 + 352; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l8 = unpack('V', $__astroCompiler_M, $t25)[1];
C1159::f1159(($l7 + 32) & 0xFFFFFFFF, $l8);
$t26 = $l7 + 36; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C2781::f2781(($l7 + 24) & 0xFFFFFFFF, $l8, 0, 0, 14, $l11, 28, unpack('V', $__astroCompiler_M, $t26)[1], 7, $l12);
$l13 = 18;
$t27 = $l7 + 28; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l12 = unpack('V', $__astroCompiler_M, $t27)[1];
} while (false);
C1074::f1074(($l7 + 16) & 0xFFFFFFFF, ($l7 + 104) & 0xFFFFFFFF, $l6);
$t28 = $l7 + 72; $t29 = 0; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l7 + 80; $t31 = 0; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
$t32 = $l7 + 20; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l14 = unpack('V', $__astroCompiler_M, $t32)[1];
$l8 = 0;
break 2;
} while (false);
$l4 = 0;
} while (false);
do {
$t33 = $l5; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l11 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = ($l11 === 4294967295);
if ($t34) { break 1; }
$t35 = $l5 + 8; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l10 = unpack('V', $__astroCompiler_M, $t35)[1];
} while (false);
do {
do {
$t36 = $l3; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = ($l10 + $l4) & 0xFFFFFFFF;
$l4 = unpack('V', $__astroCompiler_M, $t36)[1];
$l10 = ($t37 + ((int)(($l4 !== 0)))) & 0xFFFFFFFF;
$t38 = $l10;
if ($t38) { break 1; }
$t39 = ($l11 === 4294967295);
if ($t39) { break 2; }
C1524::f1524($l5);
break 2;
} while (false);
$t40 = $l6 + 352; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
C1133::f1133(($l7 + 144) & 0xFFFFFFFF, $l10, unpack('V', $__astroCompiler_M, $t40)[1]);
do {
$t41 = $l9;
if ($t41) { break 1; }
$t42 = $l7 + 80; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l7 + 112; $t44 = unpack('V', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l7 + 72; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l7 + 104; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l7 + 137; $t49 = $l8; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255);
$t50 = $l7 + 136; $t51 = 0; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255);
$t52 = $l7 + 132; $t53 = 4294967295; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l7 + 128; $t55 = $l12; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l7 + 124; $t57 = $l13; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
$t58 = $l7 + 120; $t59 = 0; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l7 + 116; $t61 = $l14; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
C1453::f1453(($l7 + 144) & 0xFFFFFFFF, ($l7 + 104) & 0xFFFFFFFF);
} while (false);
do {
$t62 = ($l11 === 4294967295);
if ($t62) { break 1; }
C2899::f2899(($l7 + 104) & 0xFFFFFFFF, $l5);
$t63 = $l7 + 124; $t64 = $l6; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l7 + 120; $t66 = ($l7 + 68) & 0xFFFFFFFF; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
C1387::f1387(($l7 + 144) & 0xFFFFFFFF, ($l7 + 104) & 0xFFFFFFFF, $l7);
} while (false);
do {
$t67 = ($l4 === 0);
if ($t67) { break 1; }
$t68 = $l3 + 8; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l7 + 96; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l3; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l7 + 88; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
do {
do {
$t74 = C2721::f2721(($l6 + 224) & 0xFFFFFFFF, $l1);
$t75 = (($t74 & 64) === 0);
if ($t75) { break 1; }
$t76 = $l0 + 48; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = (unpack('V', $__astroCompiler_M, $t76)[1]); if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$t78 = ((ord($__astroCompiler_M[$t77])) !== 1);
if ($t78) { break 1; }
$t79 = $l7 + 108; $t80 = $l6; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l7 + 104; $t82 = ($l7 + 88) & 0xFFFFFFFF; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
C2189::f2189(($l7 + 104) & 0xFFFFFFFF, $l2);
$l4 = 255;
$l5 = 0;
break 2;
} while (false);
$t83 = $l6 + 352; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
C2471::f2471(($l7 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t83)[1], 0, 0);
$l4 = 27;
$t84 = $l7 + 12; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l5 = unpack('V', $__astroCompiler_M, $t84)[1];
} while (false);
C1389::f1389($l1, ($l7 + 88) & 0xFFFFFFFF, $l6);
C1074::f1074($l7, ($l7 + 88) & 0xFFFFFFFF, $l6);
$t85 = $l7 + 104; $t86 = 0; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l7 + 112; $t88 = 0; if ($t87 < 0 || $t87 + 1 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255);
$t89 = $l7 + 136; $t90 = 0; if ($t89 < 0 || $t89 + 2 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255);
$t91 = $l7 + 132; $t92 = 4294967295; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l7 + 128; $t94 = $l5; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l7 + 124; $t96 = $l4; if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255);
$t97 = $l7 + 120; $t98 = 0; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l7 + 4; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$t100 = $l7 + 116; $t101 = unpack('V', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
C1453::f1453(($l7 + 144) & 0xFFFFFFFF, ($l7 + 104) & 0xFFFFFFFF);
} while (false);
$t102 = $l6 + 352; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$t103 = C2780::f2780(unpack('V', $__astroCompiler_M, $t102)[1], 0, 0, 0, ($l7 + 144) & 0xFFFFFFFF);
C2730::f2730($l2, 0, 32, $t103);
} while (false);
$__astroCompiler_G0 = ($l7 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
