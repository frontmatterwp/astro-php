<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4551 {
public static function f4551($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 480) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C4541::f4541(($l2 + 20) & 0xFFFFFFFF, $l1);
$t0 = $l1 + 312; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = 0;
$t1 = $l1 + 312; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$t4 = $l1 + 316; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l2 + 300; $t6 = $l4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 296; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = ($l1 + 320) & 0xFFFFFFFF;
C3997::f3997($l5, $l4);
do {
do {
$t9 = $l1 + 160; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((unpack('V', $__astroCompiler_M, $t9)[1]) === 0);
if ($t10) { break 1; }
$t11 = $l1 + 296; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ord($__astroCompiler_M[$t11]);
if ($t12) { break 1; }
$t13 = $l1 + 544; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C6265::f6265(($l2 + 20) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t13)[1]);
$t14 = $l1 + 540; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l2 + 112; $t16 = unpack('V', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1 + 304; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l2 + 28; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
C3761::f3761(($l2 + 296) & 0xFFFFFFFF);
break 2;
} while (false);
C3573::f3573($l5, $l3);
$t20 = $l1 + 544; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C6265::f6265(($l2 + 20) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t20)[1]);
$t21 = $l1 + 540; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l2 + 112; $t23 = unpack('V', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1 + 304; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l2 + 28; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
} while (false);
$l4 = 1;
} while (false);
C4546::f4546($l1);
do {
$t27 = C4543::f4543($l1);
$l3 = $t27;
$t28 = ($l3 === 0);
if ($t28) { break 1; }
C3996::f3996(($l1 + 152) & 0xFFFFFFFF);
$l4 = ($l1 + 320) & 0xFFFFFFFF;
C3996::f3996($l4);
C3573::f3573($l4, $l3);
$l4 = 1;
} while (false);
$l6 = 0;
$t29 = $l2 + 124; $t30 = 0; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 116; $t32 = 17179869184; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
do {
do {
$t33 = $l1 + 160; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = unpack('V', $__astroCompiler_M, $t33)[1];
if ($t34) { break 1; }
$t35 = $l1 + 328; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = ((unpack('V', $__astroCompiler_M, $t35)[1]) === 0);
if ($t36) { break 2; }
} while (false);
$t37 = C4539::f4539($l1);
$l3 = $t37;
$t38 = ($l3 === 0);
if ($t38) { break 1; }
C3573::f3573(($l2 + 116) & 0xFFFFFFFF, $l3);
$l6 = 1;
} while (false);
$l7 = ($l1 + 152) & 0xFFFFFFFF;
__copy($__astroCompiler_M, ($l2 + 296) & 0xFFFFFFFF, ($l1 + 360) & 0xFFFFFFFF, 180);
C3966::f3966(($l2 + 144) & 0xFFFFFFFF, ($l2 + 296) & 0xFFFFFFFF);
$t39 = $l2 + 280; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$l8 = ord($__astroCompiler_M[$t39]);
$t40 = $l2 + 292; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l2 + 136; $t42 = unpack('V', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 284; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l2 + 128; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$l5 = 1;
do {
$t46 = $l2 + 124; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = ((unpack('V', $__astroCompiler_M, $t46)[1]) === 1);
if ($t47) { break 1; }
$t48 = $l1 + 328; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l1 + 160; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = $l2 + 136; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
C4552::f4552(($l2 + 116) & 0xFFFFFFFF, ((((unpack('V', $__astroCompiler_M, $t48)[1]) + (unpack('V', $__astroCompiler_M, $t49)[1])) & 0xFFFFFFFF) + (unpack('V', $__astroCompiler_M, $t50)[1])) & 0xFFFFFFFF);
C4553::f4553(($l2 + 116) & 0xFFFFFFFF, $l7);
C4553::f4553(($l2 + 116) & 0xFFFFFFFF, ($l1 + 320) & 0xFFFFFFFF);
C4553::f4553(($l2 + 116) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF);
} while (false);
$l3 = ($l2 + 281) & 0xFFFFFFFF;
$t51 = $l1 + 196; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l9 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l1 + 196; $t53 = 0; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 188; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$l14 = unpack('P', $__astroCompiler_M, $t54)[1];
$t55 = $l1 + 188; $t56 = 17179869184; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l2 + 304; $t58 = $l9; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l2 + 296; $t60 = $l14; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
$l9 = ($l1 + 188) & 0xFFFFFFFF;
C4554::f4554(($l2 + 8) & 0xFFFFFFFF, ($l2 + 296) & 0xFFFFFFFF);
$t61 = $l2 + 12; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l10 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l2 + 8; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l11 = unpack('V', $__astroCompiler_M, $t62)[1];
do {
$t63 = $l2 + 112; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l12 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = C7113::f7113($l12);
$t65 = ($t64 === 0);
if ($t65) { break 1; }
$l12 = $l12 & 4294902015;
$l5 = 1;
do {
$t66 = $l8 & 1;
if ($t66) { break 1; }
$t67 = $l2 + 112; $t68 = $l12; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1 + 340; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l2 + 304; $t71 = unpack('V', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l1 + 332; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$t73 = $l2 + 296; $t74 = unpack('P', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
C3930::f3930(($l2 + 116) & 0xFFFFFFFF, ($l2 + 296) & 0xFFFFFFFF);
$l5 = 0;
break 2;
} while (false);
$t75 = $l2 + 112; $t76 = $l12 | 256; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
C4553::f4553(($l2 + 116) & 0xFFFFFFFF, ($l1 + 164) & 0xFFFFFFFF);
} while (false);
$l12 = ($l1 + 312) & 0xFFFFFFFF;
$t77 = $l2 + 116; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l2 + 124; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = $l0 + 8; $t82 = unpack('V', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = (($l1 + (($l4) ? 544 : 216)) & 0xFFFFFFFF); if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l13 = unpack('V', $__astroCompiler_M, $t83)[1];
__copy($__astroCompiler_M, ($l0 + 152) & 0xFFFFFFFF, ($l2 + 20) & 0xFFFFFFFF, 96);
__copy($__astroCompiler_M, ($l0 + 12) & 0xFFFFFFFF, ($l2 + 144) & 0xFFFFFFFF, 136);
$t84 = $l0 + 148; $t85 = $l8; if ($t84 < 0 || $t84 + 1 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255);
$t86 = $l0 + 273; $t87 = $l6; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255);
$t88 = $l0 + 272; $t89 = $l4; if ($t88 < 0 || $t88 + 1 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255);
$t90 = $l0 + 268; $t91 = $l13; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l0 + 264; $t93 = 0; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l0 + 256; $t95 = 16; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l0 + 252; $t97 = $l10; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l0 + 248; $t99 = $l11; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l3; if ($t100 < 0 || $t100 + 2 > $__astroCompiler_N) __oob($t100);
$t101 = $l0 + 149; $t102 = (ord($__astroCompiler_M[$t100]) | (ord($__astroCompiler_M[$t100 + 1]) << 8)); if ($t101 < 0 || $t101 + 2 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255);
$t103 = $l3 + 2; if ($t103 < 0 || $t103 + 1 > $__astroCompiler_N) __oob($t103);
$t104 = $l0 + 151; $t105 = ord($__astroCompiler_M[$t103]); if ($t104 < 0 || $t104 + 1 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255);
C3763::f3763(($l2 + 128) & 0xFFFFFFFF);
C3763::f3763($l7);
C3763::f3763(($l1 + 164) & 0xFFFFFFFF);
C292::f292(($l1 + 176) & 0xFFFFFFFF);
C899::f899($l9);
C3768::f3768($l1);
C3768::f3768(($l1 + 16) & 0xFFFFFFFF);
C3762::f3762(($l1 + 80) & 0xFFFFFFFF);
C3763::f3763(($l1 + 320) & 0xFFFFFFFF);
do {
$t106 = ($l5 === 0);
if ($t106) { break 1; }
C3763::f3763(($l1 + 332) & 0xFFFFFFFF);
} while (false);
C3760::f3760($l12);
C3766::f3766(($l1 + 224) & 0xFFFFFFFF);
C301::f301(($l1 + 344) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l2 + 480) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
