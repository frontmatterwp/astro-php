<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2908 {
public static function f2908($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 272) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 12);
if ($t1) { break 1; }
do {
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$l5 = ($l4 + 8) & 0xFFFFFFFF;
$t3 = C2905::f2905($l5);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
do {
do {
$t5 = $l5; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) !== 9);
if ($t6) { break 1; }
$t7 = $l4 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (unpack('V', $__astroCompiler_M, $t7)[1]) + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = unpack('V', $__astroCompiler_M, $t8)[1];
if ($t9) { break 2; }
} while (false);
$t10 = $l3 + 224; $t11 = 0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 216; $t13 = 17179869184; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l3 + 240; $t15 = 0; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3 + 232; $t17 = 17179869184; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
C2909::f2909($l5, ($l3 + 216) & 0xFFFFFFFF, ($l3 + 232) & 0xFFFFFFFF, $l2);
C3449::f3449(($l3 + 16) & 0xFFFFFFFF, ($l2 + 340) & 0xFFFFFFFF);
$t18 = $l3 + 20; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l6 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l3 + 16; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('V', $__astroCompiler_M, $t19)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = (int)(($l6 === $l5));
$t20 = $l7;
if ($t20) { break 2; }
$l6 = ($l6 + 4294967288) & 0xFFFFFFFF;
$t21 = $l6; if ($t21 < 0 || $t21 + 2 > $__astroCompiler_N) __oob($t21);
$t22 = (((ord($__astroCompiler_M[$t21]) | (ord($__astroCompiler_M[$t21 + 1]) << 8))) !== 62);
if ($t22) { continue 1; }
break;
}
$t23 = (($l6 + 4) & 0xFFFFFFFF); if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l2 + 352; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l6 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l3 + 224; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l3 + 120; $t27 = unpack('V', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l3 + 216; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l3 + 112; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
C1132::f1132(($l3 + 168) & 0xFFFFFFFF, $l6, ($l3 + 112) & 0xFFFFFFFF);
$t31 = C2780::f2780($l6, 0, 0, 0, ($l3 + 168) & 0xFFFFFFFF);
C2910::f2910(($l2 + 128) & 0xFFFFFFFF, $l5, 32, $t31);
} while (false);
$t32 = $l2 + 352; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l5 = unpack('V', $__astroCompiler_M, $t32)[1];
C2616::f2616(($l3 + 8) & 0xFFFFFFFF, $l1, $l5);
$t33 = $l3 + 12; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l8 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l3 + 8; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$l0 = ord($__astroCompiler_M[$t34]);
do {
do {
$t35 = $l5 + 8; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l9 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l9 + 16; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l6 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = ($l6 < 8);
if ($t37) { break 1; }
$l6 = (($l6 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t38 = $l9; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = ($l6 < (unpack('V', $__astroCompiler_M, $t38)[1]));
if ($t39) { break 1; }
$t40 = $l9 + 16; $t41 = $l6; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
break 2;
} while (false);
$t42 = C7214::f7214($l5, 4, 8);
$l6 = $t42;
$t43 = ($l6 === 0);
if ($t43) { break 5; }
} while (false);
$t44 = $l6 + 4; $t45 = $l8; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l6; $t47 = $l0 & 255; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l3 + 124; $t49 = $l5; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l3 + 116; $t51 = 4294967297; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l3 + 112; $t53 = $l6; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l3 + 240; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l5 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l3 + 236; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l6 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l3 + 232; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = $l3 + 176; $t58 = unpack('V', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l3 + 168; $t60 = $l6; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l3 + 172; $t62 = $l6; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l3 + 180; $t64 = ($l6 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
C1358::f1358(($l3 + 112) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF, $l3);
$t65 = $l2 + 352; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
C2755::f2755($l3, unpack('V', $__astroCompiler_M, $t65)[1], 0, 0, ($l3 + 112) & 0xFFFFFFFF);
$t66 = $l3 + 4; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = $l1 + 4; $t68 = unpack('V', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1; $t70 = 25; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255);
$t71 = ($l7 === 0);
if ($t71) { break 2; }
C910::f910(($l3 + 216) & 0xFFFFFFFF);
break 2;
} while (false);
$l10 = 1;
$t72 = $l2 + 308; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l6 = unpack('V', $__astroCompiler_M, $t72)[1];
C2911::f2911(($l3 + 112) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF, 1, $l6, 1, $l2);
$t73 = $l3 + 148; $t74 = 1; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l3 + 152; $t76 = 0; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255);
$t77 = $l3 + 144; $t78 = $l6; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l3 + 164; $t80 = 0; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l3 + 156; $t82 = 17179869184; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l3 + 112; if ($t83 < 0 || $t83 + 1 > $__astroCompiler_N) __oob($t83);
$l6 = ord($__astroCompiler_M[$t83]);
$t84 = $l3 + 112; $t85 = 255; if ($t84 < 0 || $t84 + 1 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255);
do {
$t86 = ($l6 === 255);
if ($t86) { break 1; }
$t87 = $l3 + 116; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l7 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = $l3 + 200; $t89 = 0; if ($t88 < 0 || $t88 + 2 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255);
$t90 = $l3 + 192; $t91 = -4294967296; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
__st64($__astroCompiler_M, $t90, $t91);
$t92 = $l3 + 188; $t93 = 255; if ($t92 < 0 || $t92 + 1 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255);
$t94 = $l3 + 184; $t95 = 0; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l3 + 180; $t97 = $l7; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l3 + 176; $t99 = $l6; if ($t98 < 0 || $t98 + 1 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255);
$t100 = $l3 + 168; $t101 = 0; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
__st64($__astroCompiler_M, $t100, $t101);
C2912::f2912(($l3 + 156) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF);
} while (false);
C2906::f2906(($l3 + 204) & 0xFFFFFFFF, $l5, ($l3 + 156) & 0xFFFFFFFF, ($l3 + 144) & 0xFFFFFFFF, $l2);
do {
$t102 = $l3 + 164; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$t103 = ((unpack('V', $__astroCompiler_M, $t102)[1]) === 0);
if ($t103) { break 1; }
C3449::f3449(($l3 + 104) & 0xFFFFFFFF, ($l2 + 340) & 0xFFFFFFFF);
$t104 = $l3 + 108; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l6 = unpack('V', $__astroCompiler_M, $t104)[1];
$t105 = $l3 + 104; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$l7 = unpack('V', $__astroCompiler_M, $t105)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t106 = ($l6 === $l7);
if ($t106) { break 2; }
$l6 = ($l6 + 4294967288) & 0xFFFFFFFF;
$t107 = $l6; if ($t107 < 0 || $t107 + 2 > $__astroCompiler_N) __oob($t107);
$t108 = (((ord($__astroCompiler_M[$t107]) | (ord($__astroCompiler_M[$t107 + 1]) << 8))) !== 62);
if ($t108) { continue 1; }
break;
}
$t109 = (($l6 + 4) & 0xFFFFFFFF); if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l7 = unpack('V', $__astroCompiler_M, $t109)[1];
$t110 = $l2 + 352; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l6 = unpack('V', $__astroCompiler_M, $t110)[1];
$t111 = $l3 + 164; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$t112 = $l3 + 240; $t113 = unpack('V', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l3 + 156; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
$t115 = $l3 + 232; $t116 = unpack('P', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
C1132::f1132(($l3 + 168) & 0xFFFFFFFF, $l6, ($l3 + 232) & 0xFFFFFFFF);
$l10 = 0;
$t117 = C2780::f2780($l6, 0, 0, 0, ($l3 + 168) & 0xFFFFFFFF);
C2910::f2910(($l2 + 128) & 0xFFFFFFFF, $l7, 32, $t117);
} while (false);
$t118 = $l3 + 264; $t119 = 0; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l3 + 256; $t121 = 4; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
__st64($__astroCompiler_M, $t120, $t121);
$t122 = $l2 + 352; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l6 = unpack('V', $__astroCompiler_M, $t122)[1];
$t123 = $l3 + 268; $t124 = $l6; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroCompiler_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroCompiler_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l3 + 120; if ($t125 < 0 || $t125 + 1 > $__astroCompiler_N) __oob($t125);
$l7 = ord($__astroCompiler_M[$t125]);
$t126 = $l3 + 120; $t127 = 255; if ($t126 < 0 || $t126 + 1 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255);
do {
$t128 = ($l7 === 255);
if ($t128) { break 1; }
$t129 = $l3 + 124; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$l9 = unpack('V', $__astroCompiler_M, $t129)[1];
C1083::f1083(($l3 + 96) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF, $l2);
$t130 = $l3 + 100; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
C1394::f1394(($l3 + 88) & 0xFFFFFFFF, $l6, 0, 0, 0, unpack('V', $__astroCompiler_M, $t130)[1], $l7, $l9);
$t131 = $l3 + 92; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
C2565::f2565(($l3 + 256) & 0xFFFFFFFF, 12, unpack('V', $__astroCompiler_M, $t131)[1]);
$t132 = $l2 + 352; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l6 = unpack('V', $__astroCompiler_M, $t132)[1];
} while (false);
C2619::f2619(($l3 + 80) & 0xFFFFFFFF, $l5, $l6);
$t133 = $l3 + 84; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$l5 = unpack('V', $__astroCompiler_M, $t133)[1];
$t134 = $l3 + 80; if ($t134 < 0 || $t134 + 1 > $__astroCompiler_N) __oob($t134);
$l7 = ord($__astroCompiler_M[$t134]);
C2913::f2913(($l3 + 72) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF, $l2);
$t135 = $l3 + 72; if ($t135 < 0 || $t135 + 1 > $__astroCompiler_N) __oob($t135);
$t136 = $l3 + 76; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
C1394::f1394(($l3 + 64) & 0xFFFFFFFF, $l6, 0, 0, $l7, $l5, ord($__astroCompiler_M[$t135]), unpack('V', $__astroCompiler_M, $t136)[1]);
$t137 = $l3 + 68; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
C2565::f2565(($l3 + 256) & 0xFFFFFFFF, 12, unpack('V', $__astroCompiler_M, $t137)[1]);
$t138 = $l3 + 212; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$l5 = unpack('V', $__astroCompiler_M, $t138)[1];
$t139 = $l3 + 208; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$l6 = unpack('V', $__astroCompiler_M, $t139)[1];
$t140 = $l3 + 204; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$t141 = $l3 + 224; $t142 = unpack('V', $__astroCompiler_M, $t140)[1]; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255); $__astroCompiler_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroCompiler_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroCompiler_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l3 + 220; $t144 = $l6; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l3 + 216; $t146 = $l6; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$l7 = ($l5 << (5 & 31)) & 0xFFFFFFFF;
$t147 = $l3 + 228; $t148 = ($l6 + $l7) & 0xFFFFFFFF; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$l5 = ($l3 + 172) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t149 = ($l7 === 0);
if ($t149) { break 2; }
$l9 = ($l6 + 32) & 0xFFFFFFFF;
$t150 = $l3 + 220; $t151 = $l9; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$__astroCompiler_M[$t150] = chr($t151 & 255); $__astroCompiler_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroCompiler_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroCompiler_M[$t150 + 3] = chr(($t151 >> 24) & 255);
$t152 = $l6; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$l8 = unpack('V', $__astroCompiler_M, $t152)[1];
$t153 = ($l8 === 2);
if ($t153) { break 2; }
$t154 = $l6 + 4; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
$t155 = $l5; $t156 = unpack('P', $__astroCompiler_M, $t154)[1]; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
__st64($__astroCompiler_M, $t155, $t156);
$t157 = $l6 + 12; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
$t158 = $l5 + 8; $t159 = unpack('P', $__astroCompiler_M, $t157)[1]; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
__st64($__astroCompiler_M, $t158, $t159);
$t160 = $l6 + 20; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
$t161 = $l5 + 16; $t162 = unpack('P', $__astroCompiler_M, $t160)[1]; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
__st64($__astroCompiler_M, $t161, $t162);
$t163 = $l6 + 28; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$t164 = $l5 + 24; $t165 = unpack('V', $__astroCompiler_M, $t163)[1]; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$__astroCompiler_M[$t164] = chr($t165 & 255); $__astroCompiler_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroCompiler_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroCompiler_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l3 + 168; $t167 = $l8; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$__astroCompiler_M[$t166] = chr($t167 & 255); $__astroCompiler_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroCompiler_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroCompiler_M[$t166 + 3] = chr(($t167 >> 24) & 255);
C2914::f2914(($l3 + 232) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF, $l0, $l2);
do {
$t168 = $l3 + 232; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$t169 = (((unpack('V', $__astroCompiler_M, $t168)[1]) & 1) === 0);
if ($t169) { break 1; }
$t170 = $l2 + 352; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$t171 = $l3 + 236; if ($t171 < 0 || $t171 + 1 > $__astroCompiler_N) __oob($t171);
$t172 = $l3 + 240; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$t173 = $l3 + 244; if ($t173 < 0 || $t173 + 1 > $__astroCompiler_N) __oob($t173);
$t174 = $l3 + 248; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
C1394::f1394(($l3 + 56) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t170)[1], 0, 0, ord($__astroCompiler_M[$t171]), unpack('V', $__astroCompiler_M, $t172)[1], ord($__astroCompiler_M[$t173]), unpack('V', $__astroCompiler_M, $t174)[1]);
$t175 = $l3 + 60; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
C2565::f2565(($l3 + 256) & 0xFFFFFFFF, 12, unpack('V', $__astroCompiler_M, $t175)[1]);
} while (false);
$l7 = ($l7 + 4294967264) & 0xFFFFFFFF;
$l6 = $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C2915::f2915(($l3 + 216) & 0xFFFFFFFF);
C3449::f3449(($l3 + 48) & 0xFFFFFFFF, ($l2 + 340) & 0xFFFFFFFF);
$t176 = $l3 + 48; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
$t177 = $l3 + 168; $t178 = unpack('P', $__astroCompiler_M, $t176)[1]; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
__st64($__astroCompiler_M, $t177, $t178);
C2465::f2465(($l3 + 40) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF);
do {
$t179 = $l3 + 40; if ($t179 < 0 || $t179 + 2 > $__astroCompiler_N) __oob($t179);
$t180 = (((ord($__astroCompiler_M[$t179]) | (ord($__astroCompiler_M[$t179 + 1]) << 8))) === 62);
if ($t180) { break 1; }
C2913::f2913(($l3 + 32) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF, $l2);
$t181 = $l3 + 32; if ($t181 < 0 || $t181 + 1 > $__astroCompiler_N) __oob($t181);
$t182 = $l3 + 36; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
C2565::f2565(($l3 + 256) & 0xFFFFFFFF, ord($__astroCompiler_M[$t181]), unpack('V', $__astroCompiler_M, $t182)[1]);
} while (false);
$t183 = $l2 + 352; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$t184 = $l4; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$t185 = $l4 + 4; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
C2755::f2755(($l3 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t183)[1], unpack('V', $__astroCompiler_M, $t184)[1], unpack('V', $__astroCompiler_M, $t185)[1], ($l3 + 256) & 0xFFFFFFFF);
$t186 = $l3 + 28; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$t187 = $l1 + 4; $t188 = unpack('V', $__astroCompiler_M, $t186)[1]; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$__astroCompiler_M[$t187] = chr($t188 & 255); $__astroCompiler_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroCompiler_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroCompiler_M[$t187 + 3] = chr(($t188 >> 24) & 255);
$t189 = $l1; $t190 = 25; if ($t189 < 0 || $t189 + 1 > $__astroCompiler_N) __oob($t189);
$__astroCompiler_M[$t189] = chr($t190 & 255);
$t191 = ($l10 === 0);
if ($t191) { break 1; }
C910::f910(($l3 + 156) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l3 + 272) & 0xFFFFFFFF;
return;
} while (false);
C11753::f11753(1094512, 40, 1099592);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
