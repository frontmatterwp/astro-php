<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9958 {
public static function f9958($l0, $l1) {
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
$l19 = 0;
$l2 = ($__astroCompiler_G0 - 224) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 80; $t1 = 4294967294; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 112; $t3 = 255; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$l3 = ((($l2 + 8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l4 = ((($l2 + 44) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l5 = ($l2 + 156) & 0xFFFFFFFF;
$l6 = ($l2 + 148) & 0xFFFFFFFF;
$l7 = ((($l2 + 180) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l8 = ((($l2 + 128) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l9 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l10 = $l9 & 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t4 = $l10;
if ($t4) { break 1; }
$t5 = $l1 + 5; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l11 = ord($__astroCompiler_M[$t5]);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l12 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l12 + 28; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l13 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l12 + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l14 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l12 + 20; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l15 = unpack('V', $__astroCompiler_M, $t9)[1];
C9176::f9176(($l2 + 180) & 0xFFFFFFFF, $l1, 1199413, 5);
do {
$t10 = $l2 + 180; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = ((unpack('V', $__astroCompiler_M, $t10)[1]) === 4294967295);
if ($t11) { break 1; }
$t12 = $l1 + 5; $t13 = $l11; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
$t14 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l12 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l12 + 28; $t16 = $l13; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l12 + 24; $t18 = $l14; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l12 + 20; $t20 = $l15; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
$t21 = $l2 + 204; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l2 + 152; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l2 + 196; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l2 + 144; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l2 + 188; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l2 + 136; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l2 + 180; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$l16 = unpack('P', $__astroCompiler_M, $t30)[1];
$t31 = $l2 + 128; $t32 = $l16; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
C7422::f7422(($l2 + 128) & 0xFFFFFFFF);
$t33 = ((($l16 & 0xFFFFFFFF)) !== 4294967295);
if ($t33) { break 1; }
$l9 = 1;
continue 3;
} while (false);
do {
$t34 = $l2 + 80; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = ((unpack('V', $__astroCompiler_M, $t34)[1]) !== 4294967294);
if ($t35) { break 1; }
$t36 = $l1 + 5; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$l11 = ord($__astroCompiler_M[$t36]);
$t37 = $l1; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l12 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l12 + 28; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l13 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l12 + 24; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l14 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l12 + 20; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l15 = unpack('V', $__astroCompiler_M, $t40)[1];
C9100::f9100(($l2 + 180) & 0xFFFFFFFF, $l1);
$t41 = $l2 + 184; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$l16 = unpack('P', $__astroCompiler_M, $t41)[1];
do {
do {
do {
do {
$t42 = $l2 + 180; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l12 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = ($l12 === 4294967294);
if ($t43) { break 1; }
$t44 = $l7 + 16; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l8 + 16; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l7 + 8; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l8 + 8; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l7; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l8; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l2 + 132; $t54 = $l16; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l2 + 128; $t56 = $l12; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
break 2;
} while (false);
$t57 = $l2 + 168; $t58 = $l16; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
C9100::f9100(($l2 + 180) & 0xFFFFFFFF, $l1);
$t59 = $l2 + 184; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$l17 = unpack('P', $__astroCompiler_M, $t59)[1];
$t60 = $l2 + 180; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l12 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = ($l12 === 4294967294);
if ($t61) { break 2; }
$t62 = $l7 + 16; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l8 + 16; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l7 + 8; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l8 + 8; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l7; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l8; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l2 + 132; $t72 = $l17; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$t73 = $l2 + 128; $t74 = $l12; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
C9478::f9478(($l2 + 168) & 0xFFFFFFFF);
} while (false);
$t75 = $l1 + 5; $t76 = $l11; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255);
$t77 = $l1; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l12 = unpack('V', $__astroCompiler_M, $t77)[1];
$t78 = $l12 + 28; $t79 = $l13; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l12 + 24; $t81 = $l14; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l12 + 20; $t83 = $l15; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
break 2;
} while (false);
C8420::f8420(($l2 + 180) & 0xFFFFFFFF, $l1);
$t84 = $l2 + 216; $t85 = 0; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
C9835::f9835($l6, ($l2 + 180) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF);
C8420::f8420(($l2 + 180) & 0xFFFFFFFF, $l1);
$t86 = $l2 + 216; $t87 = 0; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
C9835::f9835($l5, ($l2 + 180) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF);
$t88 = $l2 + 140; $t89 = $l17; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l2 + 132; $t91 = $l16; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
__st64($__astroCompiler_M, $t90, $t91);
$t92 = $l2 + 128; $t93 = 4294967294; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF, 36);
do {
$t94 = $l2 + 8; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$t95 = ((unpack('V', $__astroCompiler_M, $t94)[1]) !== 4294967294);
if ($t95) { break 1; }
C9326::f9326(($l2 + 80) & 0xFFFFFFFF);
$t96 = $l3 + 24; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
$t97 = $l2 + 104; $t98 = unpack('P', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = $l3 + 16; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
$t100 = $l2 + 96; $t101 = unpack('P', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
__st64($__astroCompiler_M, $t100, $t101);
$t102 = $l3 + 8; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
$t103 = $l2 + 88; $t104 = unpack('P', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
$t105 = $l3; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$t106 = $l2 + 80; $t107 = unpack('P', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
continue 3;
} while (false);
C9488::f9488(($l2 + 8) & 0xFFFFFFFF);
} while (false);
$t108 = $l2 + 112; if ($t108 < 0 || $t108 + 1 > $__astroCompiler_N) __oob($t108);
$t109 = ((ord($__astroCompiler_M[$t108])) !== 255);
if ($t109) { break 3; }
C9090::f9090(($l2 + 44) & 0xFFFFFFFF, $l1);
do {
$t110 = $l2 + 44; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$t111 = ((unpack('V', $__astroCompiler_M, $t110)[1]) !== 4294967294);
if ($t111) { break 1; }
C8879::f8879(($l2 + 112) & 0xFFFFFFFF);
$t112 = $l4 + 8; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$t113 = $l2 + 120; $t114 = unpack('V', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l4; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
$t116 = $l2 + 112; $t117 = unpack('P', $__astroCompiler_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
__st64($__astroCompiler_M, $t116, $t117);
continue 2;
} while (false);
break;
}
break;
}
C7439::f7439(($l2 + 44) & 0xFFFFFFFF);
} while (false);
C7511::f7511($l2, $l1);
$t118 = $l2 + 180; $t119 = 158913789951; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
$t120 = $l2; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
$t121 = $l2 + 208; $t122 = unpack('P', $__astroCompiler_M, $t120)[1]; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
__st64($__astroCompiler_M, $t121, $t122);
C7407::f7407(($l2 + 128) & 0xFFFFFFFF, ($l2 + 80) & 0xFFFFFFFF, ($l2 + 180) & 0xFFFFFFFF);
$t123 = $l2 + 132; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
$l16 = unpack('P', $__astroCompiler_M, $t123)[1];
$t124 = $l2 + 140; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
$l17 = unpack('P', $__astroCompiler_M, $t124)[1];
$t125 = $l2 + 148; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
$l18 = unpack('P', $__astroCompiler_M, $t125)[1];
$t126 = $l2 + 156; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
$l19 = unpack('P', $__astroCompiler_M, $t126)[1];
do {
do {
$t127 = $l2 + 128; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$l1 = unpack('V', $__astroCompiler_M, $t127)[1];
$t128 = ($l1 === 4294967294);
if ($t128) { break 1; }
$t129 = $l0 + 32; $t130 = $l19; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
__st64($__astroCompiler_M, $t129, $t130);
$t131 = $l0 + 4; $t132 = $l1; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l0; $t134 = 4294967294; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
C8879::f8879(($l2 + 112) & 0xFFFFFFFF);
break 2;
} while (false);
$t135 = $l2 + 180; $t136 = 0; if ($t135 < 0 || $t135 + 1 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255);
C10446::f10446(($l0 + 32) & 0xFFFFFFFF, ($l2 + 112) & 0xFFFFFFFF, ($l2 + 180) & 0xFFFFFFFF);
$t137 = $l0 + 44; $t138 = $l9; if ($t137 < 0 || $t137 + 1 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255);
$t139 = $l0; $t140 = $l16; if ($t139 < 0 || $t139 + 8 > $__astroCompiler_N) __oob($t139);
__st64($__astroCompiler_M, $t139, $t140);
$l16 = $l17;
$l17 = $l18;
$l18 = $l19;
} while (false);
$t141 = $l0 + 24; $t142 = $l18; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
__st64($__astroCompiler_M, $t141, $t142);
$t143 = $l0 + 16; $t144 = $l17; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
__st64($__astroCompiler_M, $t143, $t144);
$t145 = $l0 + 8; $t146 = $l16; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
__st64($__astroCompiler_M, $t145, $t146);
$__astroCompiler_G0 = ($l2 + 224) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
