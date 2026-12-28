<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9945 {
public static function f9945($l0, $l1) {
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
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l2 = ($__astroCompiler_G0 - 224) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 176; $t1 = 255; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$t2 = $l2; $t3 = 4294967294; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 16; $t5 = 4294967295; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$l3 = ((($l2 + 40) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l4 = ($l2 + 196) & 0xFFFFFFFF;
$l5 = ((($l2 + 112) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l6 = ((($l2 + 188) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l7 = ($l2 + 181) & 0xFFFFFFFF;
$l8 = 255;
$l9 = 4294967294;
$l10 = 255;
$l11 = 255;
$l12 = 255;
$l13 = 255;
$l14 = 255;
$l15 = 255;
$l16 = 255;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t6 = (($l8 & 255) !== 255);
if ($t6) { break 1; }
C9090::f9090(($l2 + 40) & 0xFFFFFFFF, $l1);
do {
$t7 = $l2 + 40; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) !== 4294967294);
if ($t8) { break 1; }
C8879::f8879(($l2 + 176) & 0xFFFFFFFF);
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l2 + 184; $t11 = unpack('V', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$l26 = unpack('P', $__astroCompiler_M, $t12)[1];
$t13 = $l2 + 176; $t14 = $l26; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$l8 = ($l26 & 0xFFFFFFFF);
continue 3;
} while (false);
C7439::f7439(($l2 + 40) & 0xFFFFFFFF);
} while (false);
do {
$t15 = ($l9 !== 4294967294);
if ($t15) { break 1; }
$t16 = $l1 + 5; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l17 = ord($__astroCompiler_M[$t16]);
$t17 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l18 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l18 + 28; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l19 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l18 + 24; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l20 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l18 + 20; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l18 = unpack('V', $__astroCompiler_M, $t20)[1];
C9954::f9954(($l2 + 188) & 0xFFFFFFFF, $l1);
do {
$t21 = $l2 + 188; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) === 4294967294);
if ($t22) { break 1; }
$t23 = $l1 + 5; $t24 = $l17; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$t25 = $l1; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l17 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l17 + 28; $t27 = $l19; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l17 + 24; $t29 = $l20; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l17 + 20; $t31 = $l18; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 76) & 0xFFFFFFFF, ($l2 + 188) & 0xFFFFFFFF, 36);
do {
$t32 = $l2 + 76; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = ((unpack('V', $__astroCompiler_M, $t32)[1]) !== 4294967294);
if ($t33) { break 1; }
$t34 = $l2 + 100; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l21 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l2 + 96; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l22 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l2 + 92; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l23 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l2 + 84; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$l27 = unpack('P', $__astroCompiler_M, $t37)[1];
$t38 = $l2 + 80; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l9 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l1 + 5; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$l17 = ord($__astroCompiler_M[$t39]);
$t40 = $l1; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l18 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l18 + 28; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l19 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l18 + 24; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l20 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l18 + 20; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l24 = unpack('V', $__astroCompiler_M, $t43)[1];
C9203::f9203(($l2 + 112) & 0xFFFFFFFF, $l1, 47);
do {
do {
do {
$t44 = $l2 + 112; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l18 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = ($l18 === 4294967295);
if ($t45) { break 1; }
$t46 = $l5 + 16; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l4 + 16; $t48 = unpack('V', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l5 + 8; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l4 + 8; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l5; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l4; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l2 + 136; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$t56 = $l2 + 216; $t57 = unpack('P', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$t58 = $l2 + 192; $t59 = $l18; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l2 + 188; $t61 = 4294967295; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
break 2;
} while (false);
C9949::f9949(($l2 + 188) & 0xFFFFFFFF, $l1);
$t62 = $l2 + 188; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = ((unpack('V', $__astroCompiler_M, $t62)[1]) === 4294967294);
if ($t63) { break 2; }
} while (false);
$t64 = $l1 + 5; $t65 = $l17; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255);
$t66 = $l1; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l18 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l18 + 28; $t68 = $l19; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l18 + 24; $t70 = $l20; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l18 + 20; $t72 = $l24; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 112) & 0xFFFFFFFF, ($l2 + 188) & 0xFFFFFFFF, 36);
C10452::f10452(($l2 + 188) & 0xFFFFFFFF, ($l2 + 112) & 0xFFFFFFFF);
C9291::f9291($l2);
$t73 = $l2 + 196; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l2 + 8; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l2 + 188; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l2; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
continue 3;
} while (false);
C9379::f9379(($l2 + 76) & 0xFFFFFFFF);
} while (false);
do {
$t79 = $l2 + 16; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = ((unpack('V', $__astroCompiler_M, $t79)[1]) !== 4294967295);
if ($t80) { break 1; }
C9093::f9093(($l2 + 188) & 0xFFFFFFFF, $l1);
do {
$t81 = $l2 + 188; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$t82 = ((unpack('V', $__astroCompiler_M, $t81)[1]) !== 4294967294);
if ($t82) { break 1; }
$t83 = $l6 + 16; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$t84 = $l2 + 128; $t85 = unpack('V', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l6 + 8; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
$t87 = $l2 + 120; $t88 = unpack('P', $__astroCompiler_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
$t89 = $l6; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
$t90 = $l2 + 112; $t91 = unpack('P', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
__st64($__astroCompiler_M, $t90, $t91);
C9273::f9273(($l2 + 16) & 0xFFFFFFFF);
$t92 = $l2 + 128; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$t93 = $l2 + 32; $t94 = unpack('V', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l2 + 120; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l2 + 24; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l2 + 112; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
$t99 = $l2 + 16; $t100 = unpack('P', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
$t101 = $l2 + 188; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = ((unpack('V', $__astroCompiler_M, $t101)[1]) === 4294967294);
if ($t102) { continue 3; }
C9474::f9474(($l2 + 188) & 0xFFFFFFFF);
continue 3;
} while (false);
C9474::f9474(($l2 + 188) & 0xFFFFFFFF);
} while (false);
do {
$t103 = (($l13 & 255) !== 255);
if ($t103) { break 1; }
C9050::f9050(($l2 + 188) & 0xFFFFFFFF, $l1);
do {
$t104 = $l2 + 188; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$t105 = ((unpack('V', $__astroCompiler_M, $t104)[1]) !== 4294967294);
if ($t105) { break 1; }
$t106 = $l2 + 193; if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$l25 = ord($__astroCompiler_M[$t106]);
$t107 = $l2 + 192; if ($t107 < 0 || $t107 + 1 > $__astroCompiler_N) __oob($t107);
$l13 = ord($__astroCompiler_M[$t107]);
C7435::f7435(($l2 + 188) & 0xFFFFFFFF);
$l16 = $l13;
continue 3;
} while (false);
C7435::f7435(($l2 + 188) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t108 = (($l12 & 255) !== 255);
if ($t108) { break 1; }
$t109 = $l1 + 5; if ($t109 < 0 || $t109 + 1 > $__astroCompiler_N) __oob($t109);
$l17 = ord($__astroCompiler_M[$t109]);
$t110 = $l1; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l18 = unpack('V', $__astroCompiler_M, $t110)[1];
$t111 = $l18 + 28; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l19 = unpack('V', $__astroCompiler_M, $t111)[1];
$t112 = $l18 + 24; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$l20 = unpack('V', $__astroCompiler_M, $t112)[1];
$t113 = $l18 + 20; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$l18 = unpack('V', $__astroCompiler_M, $t113)[1];
C9956::f9956(($l2 + 188) & 0xFFFFFFFF, $l1);
do {
$t114 = $l2 + 188; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$t115 = ((unpack('V', $__astroCompiler_M, $t114)[1]) === 4294967294);
if ($t115) { break 1; }
$t116 = $l1 + 5; $t117 = $l17; if ($t116 < 0 || $t116 + 1 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255);
$t118 = $l1; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$l17 = unpack('V', $__astroCompiler_M, $t118)[1];
$t119 = $l17 + 28; $t120 = $l19; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l17 + 24; $t122 = $l20; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l17 + 20; $t124 = $l18; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroCompiler_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroCompiler_M[$t123 + 3] = chr(($t124 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 112) & 0xFFFFFFFF, ($l2 + 188) & 0xFFFFFFFF, 36);
$t125 = $l2 + 112; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$t126 = ((unpack('V', $__astroCompiler_M, $t125)[1]) === 4294967294);
if ($t126) { break 2; }
C7435::f7435(($l2 + 112) & 0xFFFFFFFF);
} while (false);
do {
$t127 = (($l11 & 255) !== 255);
if ($t127) { break 1; }
$t128 = $l1 + 5; if ($t128 < 0 || $t128 + 1 > $__astroCompiler_N) __oob($t128);
$l17 = ord($__astroCompiler_M[$t128]);
$t129 = $l1; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$l18 = unpack('V', $__astroCompiler_M, $t129)[1];
$t130 = $l18 + 28; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l19 = unpack('V', $__astroCompiler_M, $t130)[1];
$t131 = $l18 + 24; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l20 = unpack('V', $__astroCompiler_M, $t131)[1];
$t132 = $l18 + 20; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l18 = unpack('V', $__astroCompiler_M, $t132)[1];
C9951::f9951(($l2 + 188) & 0xFFFFFFFF, $l1);
do {
$t133 = $l2 + 188; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$t134 = ((unpack('V', $__astroCompiler_M, $t133)[1]) === 4294967294);
if ($t134) { break 1; }
$t135 = $l1 + 5; $t136 = $l17; if ($t135 < 0 || $t135 + 1 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255);
$t137 = $l1; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$l17 = unpack('V', $__astroCompiler_M, $t137)[1];
$t138 = $l17 + 28; $t139 = $l19; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l17 + 24; $t141 = $l20; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l17 + 20; $t143 = $l18; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 112) & 0xFFFFFFFF, ($l2 + 188) & 0xFFFFFFFF, 36);
$t144 = $l2 + 112; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$t145 = ((unpack('V', $__astroCompiler_M, $t144)[1]) === 4294967294);
if ($t145) { break 3; }
C7435::f7435(($l2 + 112) & 0xFFFFFFFF);
} while (false);
do {
$t146 = (($l10 & 255) !== 255);
if ($t146) { break 1; }
$t147 = $l1 + 5; if ($t147 < 0 || $t147 + 1 > $__astroCompiler_N) __oob($t147);
$l17 = ord($__astroCompiler_M[$t147]);
$t148 = $l1; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$l18 = unpack('V', $__astroCompiler_M, $t148)[1];
$t149 = $l18 + 28; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$l19 = unpack('V', $__astroCompiler_M, $t149)[1];
$t150 = $l18 + 24; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$l20 = unpack('V', $__astroCompiler_M, $t150)[1];
$t151 = $l18 + 20; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$l18 = unpack('V', $__astroCompiler_M, $t151)[1];
C9947::f9947(($l2 + 188) & 0xFFFFFFFF, $l1);
do {
$t152 = $l2 + 188; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$t153 = ((unpack('V', $__astroCompiler_M, $t152)[1]) === 4294967294);
if ($t153) { break 1; }
$t154 = $l1 + 5; $t155 = $l17; if ($t154 < 0 || $t154 + 1 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255);
$t156 = $l1; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$l17 = unpack('V', $__astroCompiler_M, $t156)[1];
$t157 = $l17 + 28; $t158 = $l19; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255); $__astroCompiler_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroCompiler_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroCompiler_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l17 + 24; $t160 = $l20; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$__astroCompiler_M[$t159] = chr($t160 & 255); $__astroCompiler_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroCompiler_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroCompiler_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l17 + 20; $t162 = $l18; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 112) & 0xFFFFFFFF, ($l2 + 188) & 0xFFFFFFFF, 36);
$t163 = $l2 + 112; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$t164 = ((unpack('V', $__astroCompiler_M, $t163)[1]) === 4294967294);
if ($t164) { break 4; }
C7435::f7435(($l2 + 112) & 0xFFFFFFFF);
$l10 = $l14;
} while (false);
$l1 = 0;
$l6 = 0;
do {
$t165 = $l2 + 16; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$l18 = unpack('V', $__astroCompiler_M, $t165)[1];
$t166 = ($l18 === 4294967295);
if ($t166) { break 1; }
$t167 = $l2 + 28; if ($t167 < 0 || $t167 + 8 > $__astroCompiler_N) __oob($t167);
$t168 = $l2 + 160; $t169 = unpack('P', $__astroCompiler_M, $t167)[1]; if ($t168 < 0 || $t168 + 8 > $__astroCompiler_N) __oob($t168);
__st64($__astroCompiler_M, $t168, $t169);
$t170 = $l2 + 20; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
$t171 = $l2 + 152; $t172 = unpack('P', $__astroCompiler_M, $t170)[1]; if ($t171 < 0 || $t171 + 8 > $__astroCompiler_N) __oob($t171);
__st64($__astroCompiler_M, $t171, $t172);
$l6 = $l18;
} while (false);
do {
do {
$t173 = (($l8 & 255) !== 255);
if ($t173) { break 1; }
$l8 = 1;
break 2;
} while (false);
$t174 = $l7; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$t175 = $l2 + 168; $t176 = unpack('V', $__astroCompiler_M, $t174)[1]; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$__astroCompiler_M[$t175] = chr($t176 & 255); $__astroCompiler_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroCompiler_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroCompiler_M[$t175 + 3] = chr(($t176 >> 24) & 255);
$t177 = $l7 + 3; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$t178 = $l2 + 171; $t179 = unpack('V', $__astroCompiler_M, $t177)[1]; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$__astroCompiler_M[$t178] = chr($t179 & 255); $__astroCompiler_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroCompiler_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroCompiler_M[$t178 + 3] = chr(($t179 >> 24) & 255);
$t180 = $l2 + 177; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$l1 = unpack('V', $__astroCompiler_M, $t180)[1];
} while (false);
do {
$t181 = ($l9 !== 4294967294);
if ($t181) { break 1; }
$l21 = 0;
$l22 = 49;
$l9 = 52;
$l27 = 49;
$l23 = 52;
} while (false);
do {
do {
$t182 = $l2; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$l18 = unpack('V', $__astroCompiler_M, $t182)[1];
$t183 = ($l18 === 4294967294);
if ($t183) { break 1; }
$t184 = $l2 + 12; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$l17 = unpack('V', $__astroCompiler_M, $t184)[1];
$t185 = $l2 + 8; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$l19 = unpack('V', $__astroCompiler_M, $t185)[1];
$t186 = $l2 + 4; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$l20 = unpack('V', $__astroCompiler_M, $t186)[1];
break 2;
} while (false);
$l18 = 4294967295;
$l19 = 4294967295;
} while (false);
$t187 = $l0; $t188 = $l6; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$__astroCompiler_M[$t187] = chr($t188 & 255); $__astroCompiler_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroCompiler_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroCompiler_M[$t187 + 3] = chr(($t188 >> 24) & 255);
$t189 = $l2 + 152; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
$t190 = $l0 + 4; $t191 = unpack('P', $__astroCompiler_M, $t189)[1]; if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
__st64($__astroCompiler_M, $t190, $t191);
$t192 = $l2 + 160; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
$t193 = $l0 + 12; $t194 = unpack('P', $__astroCompiler_M, $t192)[1]; if ($t193 < 0 || $t193 + 8 > $__astroCompiler_N) __oob($t193);
__st64($__astroCompiler_M, $t193, $t194);
$t195 = $l0 + 61; $t196 = $l1; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$__astroCompiler_M[$t195] = chr($t196 & 255); $__astroCompiler_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroCompiler_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroCompiler_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l0 + 60; $t198 = $l8; if ($t197 < 0 || $t197 + 1 > $__astroCompiler_N) __oob($t197);
$__astroCompiler_M[$t197] = chr($t198 & 255);
$t199 = $l0 + 56; $t200 = $l17; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$__astroCompiler_M[$t199] = chr($t200 & 255); $__astroCompiler_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroCompiler_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroCompiler_M[$t199 + 3] = chr(($t200 >> 24) & 255);
$t201 = $l0 + 52; $t202 = $l19; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$__astroCompiler_M[$t201] = chr($t202 & 255); $__astroCompiler_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroCompiler_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroCompiler_M[$t201 + 3] = chr(($t202 >> 24) & 255);
$t203 = $l0 + 48; $t204 = $l20; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$__astroCompiler_M[$t203] = chr($t204 & 255); $__astroCompiler_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroCompiler_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroCompiler_M[$t203 + 3] = chr(($t204 >> 24) & 255);
$t205 = $l0 + 44; $t206 = $l18; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$__astroCompiler_M[$t205] = chr($t206 & 255); $__astroCompiler_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroCompiler_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroCompiler_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$t207 = $l0 + 40; $t208 = $l21; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$__astroCompiler_M[$t207] = chr($t208 & 255); $__astroCompiler_M[$t207 + 1] = chr(($t208 >> 8) & 255); $__astroCompiler_M[$t207 + 2] = chr(($t208 >> 16) & 255); $__astroCompiler_M[$t207 + 3] = chr(($t208 >> 24) & 255);
$t209 = $l0 + 36; $t210 = $l22; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
$__astroCompiler_M[$t209] = chr($t210 & 255); $__astroCompiler_M[$t209 + 1] = chr(($t210 >> 8) & 255); $__astroCompiler_M[$t209 + 2] = chr(($t210 >> 16) & 255); $__astroCompiler_M[$t209 + 3] = chr(($t210 >> 24) & 255);
$t211 = $l0 + 32; $t212 = $l23; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$__astroCompiler_M[$t211] = chr($t212 & 255); $__astroCompiler_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroCompiler_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroCompiler_M[$t211 + 3] = chr(($t212 >> 24) & 255);
$t213 = $l0 + 24; $t214 = $l27; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
__st64($__astroCompiler_M, $t213, $t214);
$t215 = $l0 + 20; $t216 = $l9; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$__astroCompiler_M[$t215] = chr($t216 & 255); $__astroCompiler_M[$t215 + 1] = chr(($t216 >> 8) & 255); $__astroCompiler_M[$t215 + 2] = chr(($t216 >> 16) & 255); $__astroCompiler_M[$t215 + 3] = chr(($t216 >> 24) & 255);
$t217 = $l2 + 168; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$t218 = $l0 + 65; $t219 = unpack('V', $__astroCompiler_M, $t217)[1]; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$__astroCompiler_M[$t218] = chr($t219 & 255); $__astroCompiler_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroCompiler_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroCompiler_M[$t218 + 3] = chr(($t219 >> 24) & 255);
$t220 = $l2 + 171; if ($t220 < 0 || $t220 + 4 > $__astroCompiler_N) __oob($t220);
$t221 = $l0 + 68; $t222 = unpack('V', $__astroCompiler_M, $t220)[1]; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$__astroCompiler_M[$t221] = chr($t222 & 255); $__astroCompiler_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroCompiler_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroCompiler_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l0 + 76; $t224 = ((($l10 & 255) === 255)) ? 0 : $l10; if ($t223 < 0 || $t223 + 1 > $__astroCompiler_N) __oob($t223);
$__astroCompiler_M[$t223] = chr($t224 & 255);
$t225 = $l0 + 75; $t226 = ((($l14 & 255) === 255)) ? 1 : $l14; if ($t225 < 0 || $t225 + 1 > $__astroCompiler_N) __oob($t225);
$__astroCompiler_M[$t225] = chr($t226 & 255);
$t227 = $l0 + 74; $t228 = ((($l15 & 255) === 255)) ? 0 : $l15; if ($t227 < 0 || $t227 + 1 > $__astroCompiler_N) __oob($t227);
$__astroCompiler_M[$t227] = chr($t228 & 255);
$l1 = (int)((($l16 & 255) === 255));
$t229 = $l0 + 73; $t230 = ($l1) ? 0 : $l25; if ($t229 < 0 || $t229 + 1 > $__astroCompiler_N) __oob($t229);
$__astroCompiler_M[$t229] = chr($t230 & 255);
$t231 = $l0 + 72; $t232 = ($l1) ? 0 : $l16; if ($t231 < 0 || $t231 + 1 > $__astroCompiler_N) __oob($t231);
$__astroCompiler_M[$t231] = chr($t232 & 255);
$__astroCompiler_G0 = ($l2 + 224) & 0xFFFFFFFF;
return;
} while (false);
$t233 = $l2 + 116; if ($t233 < 0 || $t233 + 1 > $__astroCompiler_N) __oob($t233);
$l12 = ord($__astroCompiler_M[$t233]);
C7435::f7435(($l2 + 112) & 0xFFFFFFFF);
$l15 = $l12;
continue 3;
} while (false);
$t234 = $l2 + 116; if ($t234 < 0 || $t234 + 1 > $__astroCompiler_N) __oob($t234);
$l11 = ord($__astroCompiler_M[$t234]);
C7435::f7435(($l2 + 112) & 0xFFFFFFFF);
$l14 = $l11;
continue 2;
} while (false);
$t235 = $l2 + 116; if ($t235 < 0 || $t235 + 1 > $__astroCompiler_N) __oob($t235);
$l10 = ord($__astroCompiler_M[$t235]);
C7435::f7435(($l2 + 112) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
