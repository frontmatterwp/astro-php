<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4374 {
public static function f4374($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 320) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 28; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 20; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l2 + 32; $t6 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 48; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 44; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 36; $t12 = 4; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$l4 = 0;
do {
$t13 = $l1 + 553; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l3 = __s8_32(ord($__astroCompiler_M[$t13]));
$l5 = (int)((__s32($l3) > __s32(4294967295)));
$t14 = $l5;
if ($t14) { break 1; }
$l4 = 0;
$t15 = $l1 + 540; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = C7113::f7113(unpack('V', $__astroCompiler_M, $t15)[1]);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$l4 = (int)((($l3 & 4) === 0));
} while (false);
$l6 = ($l1 + 224) & 0xFFFFFFFF;
$l7 = ((($l2 + 224) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l8 = ((($l2 + 144) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF;
$l9 = ((($l2 + 112) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l10 = ((($l2 + 224) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF;
$l11 = ((($l2 + 144) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l12 = 4;
$l13 = 0;
$l14 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t18 = $l1 + 296; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l3 = ord($__astroCompiler_M[$t18]);
$t19 = ($l3 < 2);
if ($t19) { break 1; }
$t20 = $l1 + 312; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = unpack('V', $__astroCompiler_M, $t20)[1];
if ($t21) { break 1; }
$t22 = $l5 & ((int)(($l3 === 132)));
if ($t22) { break 1; }
do {
do {
do {
$t23 = (($l4 & 1) === 0);
if ($t23) { break 1; }
$t24 = $l1 + 536; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ((ord($__astroCompiler_M[$t24])) !== 1);
if ($t25) { break 2; }
$t26 = $l1 + 553; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = $l1 + 553; $t28 = (ord($__astroCompiler_M[$t26])) | 4; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
} while (false);
$l4 = 0;
$l15 = 4294967295;
break 2;
} while (false);
$t29 = $l1 + 284; $t30 = 0; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
$t31 = $l2 + 40; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l16 = unpack('V', $__astroCompiler_M, $t31)[1];
C3612::f3612(($l2 + 224) & 0xFFFFFFFF, $l1);
$t32 = $l2 + 232; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l11 + 8; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l2 + 224; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l11; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l2 + 240; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l15 = unpack('V', $__astroCompiler_M, $t38)[1];
__copy($__astroCompiler_M, ($l2 + 52) & 0xFFFFFFFF, $l10, 60);
$t39 = $l2 + 144; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l2 + 112; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
$t42 = $l2 + 152; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l2 + 120; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l2 + 160; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l2 + 128; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l2 + 168; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l2 + 136; $t50 = unpack('V', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$l4 = 1;
} while (false);
C3554::f3554(($l2 + 8) & 0xFFFFFFFF, $l1, 0);
$t51 = $l2 + 12; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l3 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l2 + 8; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$l17 = ord($__astroCompiler_M[$t52]);
do {
$t53 = ($l15 === 4294967295);
if ($t53) { break 1; }
$t54 = $l2 + 160; $t55 = $l15; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l9 + 8; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l2 + 152; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l9; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l2 + 144; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
__copy($__astroCompiler_M, $l8, ($l2 + 52) & 0xFFFFFFFF, 60);
do {
$t62 = $l1 + 284; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$t63 = ord($__astroCompiler_M[$t62]);
if ($t63) { break 1; }
C3642::f3642(($l2 + 144) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__astroCompiler_M, $l7, ($l2 + 144) & 0xFFFFFFFF, 80);
do {
$t64 = $l1 + 232; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l15 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = $l1 + 224; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = ($l15 !== (unpack('V', $__astroCompiler_M, $t65)[1]));
if ($t66) { break 1; }
C4375::f4375($l6);
} while (false);
$t67 = $l1 + 228; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l18 = ((unpack('V', $__astroCompiler_M, $t67)[1]) + (__mul32($l15, 96))) & 0xFFFFFFFF;
$t68 = $l18; $t69 = $l16; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
__copy($__astroCompiler_M, ($l18 + 4) & 0xFFFFFFFF, ($l2 + 224) & 0xFFFFFFFF, 92);
$t70 = $l1 + 232; $t71 = ($l15 + 1) & 0xFFFFFFFF; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
} while (false);
$t72 = (($l14 & ((int)((($l17 & 255) === 6)))) === 0);
if ($t72) { break 3; }
$t73 = $l3 + 8; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$t74 = ((ord($__astroCompiler_M[$t73])) !== 5);
if ($t74) { break 3; }
$t75 = $l3; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l15 = unpack('V', $__astroCompiler_M, $t75)[1];
$t76 = $l3 + 12; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l14 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = $l14; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$t78 = ($l15 !== (unpack('V', $__astroCompiler_M, $t77)[1]));
if ($t78) { break 3; }
$t79 = $l1 + 304; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = $l1 + 308; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = $l14 + 4; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
C3087::f3087($l2, unpack('V', $__astroCompiler_M, $t79)[1], unpack('V', $__astroCompiler_M, $t80)[1], ($l15 + 1) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t81)[1]) + 4294967295) & 0xFFFFFFFF, 1115632);
$t82 = $l2 + 4; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l17 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = $l2; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l15 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = $l3 + 4; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l14 = unpack('V', $__astroCompiler_M, $t84)[1];
$t85 = $l3; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l18 = unpack('V', $__astroCompiler_M, $t85)[1];
$t86 = $l3 + 12; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
C3016::f3016(($l2 + 224) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t86)[1]);
do {
$t87 = $l2 + 28; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = ($l13 !== (unpack('V', $__astroCompiler_M, $t87)[1]));
if ($t88) { break 1; }
$t89 = C2738::f2738(($l2 + 20) & 0xFFFFFFFF, $l13, 1);
$t90 = (($t89 & 255) !== 2);
if ($t90) { break 3; }
$t91 = $l2 + 20; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$l12 = unpack('V', $__astroCompiler_M, $t91)[1];
$t92 = $l2 + 24; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l13 = unpack('V', $__astroCompiler_M, $t92)[1];
} while (false);
$l3 = ($l12 + (__mul32($l13, 52))) & 0xFFFFFFFF;
$t93 = $l3 + 4; $t94 = $l14; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l3; $t96 = $l18; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l2 + 224; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
$t98 = $l3 + 8; $t99 = unpack('P', $__astroCompiler_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
__st64($__astroCompiler_M, $t98, $t99);
$t100 = $l2 + 232; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
$t101 = $l3 + 16; $t102 = unpack('P', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
$t103 = $l2 + 240; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$t104 = $l3 + 24; $t105 = unpack('P', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
$t106 = $l2 + 248; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
$t107 = $l3 + 32; $t108 = unpack('P', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
$t109 = $l3 + 48; $t110 = 4294967295; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l3 + 44; $t112 = $l17; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l3 + 40; $t114 = $l15; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$l14 = 1;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$t115 = $l2 + 24; $t116 = $l13; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
continue 4;
} while (false);
$t117 = $l2 + 28; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
$t118 = $l0 + 8; $t119 = unpack('P', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
$t120 = $l2 + 20; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
$t121 = $l0; $t122 = unpack('P', $__astroCompiler_M, $t120)[1]; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
__st64($__astroCompiler_M, $t121, $t122);
$t123 = $l2 + 36; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
$t124 = $l0 + 16; $t125 = unpack('P', $__astroCompiler_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
__st64($__astroCompiler_M, $t124, $t125);
$t126 = $l2 + 44; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
$t127 = $l0 + 24; $t128 = unpack('P', $__astroCompiler_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
__st64($__astroCompiler_M, $t127, $t128);
$__astroCompiler_G0 = ($l2 + 320) & 0xFFFFFFFF;
return;
} while (false);
C7226::f7226(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3555::f3555(($l2 + 36) & 0xFFFFFFFF, $l17, $l3);
$l14 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
