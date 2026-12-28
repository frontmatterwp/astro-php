<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9871 {
public static function f9871($l0, $l1, $l2, $l3) {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l4 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l5 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = C9754::f9754($l5);
$l5 = $t3;
$t4 = $l4 + 41; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4 + 36; $t8 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l7 = $l5 & 255;
$t9 = $l4 + 40; $t10 = 2113664 >> ((($l7 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
C244::f244(($l4 + 24) & 0xFFFFFFFF, $l2);
$t11 = $l4 + 24; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l4 + 28; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C7513::f7513(($l4 + 16) & 0xFFFFFFFF, ($l4 + 44) & 0xFFFFFFFF, 12, unpack('V', $__astroCompiler_M, $t11)[1], unpack('V', $__astroCompiler_M, $t12)[1]);
do {
do {
do {
do {
do {
do {
$t13 = $l4 + 16; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
$l5 = ($l1) ? $l1 : 1198568;
$t14 = $l4 + 20; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l1 = ($l1) ? (unpack('V', $__astroCompiler_M, $t14)[1]) : 1;
$t15 = C716::f716($l5, $l1, 1211763, 12);
$t16 = $t15;
if ($t16) { break 1; }
do {
$t17 = C716::f716($l5, $l1, 1211775, 5);
$t18 = $t17;
if ($t18) { break 1; }
$t19 = $l3 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l8 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l3 = unpack('V', $__astroCompiler_M, $t20)[1];
C7514::f7514(($l4 + 8) & 0xFFFFFFFF, $l2);
$l2 = 4294967295;
$l5 = 2;
$l9 = 0;
$t21 = $l4 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l10 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l4 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l11 = unpack('V', $__astroCompiler_M, $t22)[1];
$l1 = 0;
break 6;
} while (false);
C9109::f9109(($l4 + 56) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
$t23 = $l4 + 60; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l1 = unpack('V', $__astroCompiler_M, $t23)[1];
do {
$t24 = $l4 + 56; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l2 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = ($l2 === 4294967294);
if ($t25) { break 1; }
$l9 = $l1 & 4294901760;
break 5;
} while (false);
$t26 = $l4 + 36; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l2 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l2 + 28; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l5 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l2 + 24; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l8 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l2 + 20; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l3 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l4 + 41; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$l9 = ord($__astroCompiler_M[$t30]);
C7555::f7555(($l4 + 56) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
do {
$t31 = $l4 + 56; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l2 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = ($l2 === 4294967295);
if ($t32) { break 1; }
$t33 = $l4 + 76; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l4 + 116; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
$t36 = $l4 + 68; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l4 + 108; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = $l4 + 60; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l4 + 100; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
$t42 = $l4 + 84; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l4 + 124; $t44 = unpack('V', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l4 + 96; $t46 = $l2; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l4 + 92; $t48 = 4294967295; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
break 3;
} while (false);
C9872::f9872(($l4 + 92) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
$t49 = $l4 + 92; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = ((unpack('V', $__astroCompiler_M, $t49)[1]) !== 4294967294);
if ($t50) { break 2; }
$t51 = $l4 + 96; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$l2 = (((ord($__astroCompiler_M[$t51])) << (8 & 31)) & 0xFFFFFFFF) | 6;
break 3;
} while (false);
C9107::f9107(($l4 + 56) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
$t52 = $l4 + 60; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l13 = unpack('g', $__astroCompiler_M, $t52)[1];
do {
$t53 = $l4 + 56; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l2 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = ($l2 === 4294967294);
if ($t54) { break 1; }
$l1 = unpack('V', pack('g', $l13))[1];
$l9 = $l1 & 4294901760;
break 4;
} while (false);
C7555::f7555(($l4 + 56) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
$l2 = 4294967295;
do {
$t55 = $l4 + 56; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l5 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = ($l5 !== 4294967295);
if ($t56) { break 1; }
C9107::f9107(($l4 + 56) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
$t57 = $l4 + 60; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l14 = unpack('g', $__astroCompiler_M, $t57)[1];
do {
$t58 = $l4 + 56; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l2 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = ($l2 === 4294967294);
if ($t59) { break 1; }
$l1 = unpack('V', pack('g', $l14))[1];
$l9 = $l1 & 4294901760;
break 5;
} while (false);
C7555::f7555(($l4 + 56) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
$l2 = 4294967295;
$t60 = $l4 + 56; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l5 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = ($l5 !== 4294967295);
if ($t61) { break 1; }
C9107::f9107(($l4 + 56) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
$t62 = $l4 + 60; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l1 = unpack('V', $__astroCompiler_M, $t62)[1];
do {
$t63 = $l4 + 56; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l2 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = ($l2 === 4294967294);
if ($t64) { break 1; }
$l9 = $l1 & 4294901760;
break 5;
} while (false);
C7555::f7555(($l4 + 56) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
$l2 = 4294967295;
$t65 = $l4 + 56; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l5 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = ($l5 !== 4294967295);
if ($t66) { break 1; }
C9107::f9107(($l4 + 56) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
$t67 = $l4 + 60; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l5 = unpack('V', $__astroCompiler_M, $t67)[1];
do {
$t68 = $l4 + 56; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l2 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = ($l2 === 4294967294);
if ($t69) { break 1; }
$l9 = $l5 & 4294901760;
$t70 = $l4 + 88; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l8 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = $l4 + 84; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l3 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l4 + 80; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l12 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = $l4 + 76; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l13 = unpack('g', $__astroCompiler_M, $t73)[1];
$t74 = $l4 + 72; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l14 = unpack('g', $__astroCompiler_M, $t74)[1];
$t75 = $l4 + 68; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l11 = unpack('V', $__astroCompiler_M, $t75)[1];
$t76 = $l4 + 64; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l10 = unpack('V', $__astroCompiler_M, $t76)[1];
$l1 = $l5;
break 6;
} while (false);
$l3 = unpack('V', pack('g', $l14))[1];
$l2 = 5;
$l8 = $l1;
$l1 = unpack('V', pack('g', $l13))[1];
break 3;
} while (false);
$t77 = $l4 + 84; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l8 = unpack('V', $__astroCompiler_M, $t77)[1];
$t78 = $l4 + 80; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l3 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = $l4 + 76; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l12 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l4 + 72; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l13 = unpack('g', $__astroCompiler_M, $t80)[1];
$t81 = $l4 + 68; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l14 = unpack('g', $__astroCompiler_M, $t81)[1];
$t82 = $l4 + 64; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l11 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = $l4 + 60; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l10 = unpack('V', $__astroCompiler_M, $t83)[1];
$l9 = 0;
$l1 = 0;
break 4;
} while (false);
$t84 = $l4 + 36; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l2 = unpack('V', $__astroCompiler_M, $t84)[1];
$t85 = $l2 + 28; $t86 = $l5; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l2 + 24; $t88 = $l8; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l2 + 20; $t90 = $l3; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l4 + 41; $t92 = $l9; if ($t91 < 0 || $t91 + 1 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255);
C7408::f7408(($l4 + 92) & 0xFFFFFFFF);
$l2 = 262;
} while (false);
C9721::f9721(($l4 + 92) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
do {
$t93 = $l4 + 92; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l9 = unpack('V', $__astroCompiler_M, $t93)[1];
$t94 = ($l9 === 4294967295);
if ($t94) { break 1; }
$t95 = $l4 + 112; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$t96 = $l0 + 24; $t97 = unpack('V', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l4 + 104; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
$t99 = $l0 + 16; $t100 = unpack('P', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
$t101 = $l4 + 96; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
$t102 = $l0 + 8; $t103 = unpack('P', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
__st64($__astroCompiler_M, $t102, $t103);
$t104 = $l4 + 116; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
$t105 = $l0 + 28; $t106 = unpack('P', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
__st64($__astroCompiler_M, $t105, $t106);
$t107 = $l0 + 4; $t108 = $l9; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l0; $t110 = 4294967295; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
break 4;
} while (false);
$t111 = $l0 + 20; $t112 = $l5; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l0 + 16; $t114 = $l8; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l0 + 12; $t116 = $l3; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l0 + 8; $t118 = $l1; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l0 + 4; $t120 = $l2; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l0; $t122 = 4294967294; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
break 3;
} while (false);
$t123 = $l4 + 88; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$l8 = unpack('V', $__astroCompiler_M, $t123)[1];
$t124 = $l4 + 84; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l3 = unpack('V', $__astroCompiler_M, $t124)[1];
$t125 = $l4 + 80; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$l12 = unpack('V', $__astroCompiler_M, $t125)[1];
$t126 = $l4 + 76; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l13 = unpack('g', $__astroCompiler_M, $t126)[1];
$t127 = $l4 + 72; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$l14 = unpack('g', $__astroCompiler_M, $t127)[1];
$t128 = $l4 + 68; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$l11 = unpack('V', $__astroCompiler_M, $t128)[1];
$t129 = $l4 + 64; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$l10 = unpack('V', $__astroCompiler_M, $t129)[1];
$l5 = $l1;
} while (false);
$t130 = $l0 + 32; $t131 = $l8; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255); $__astroCompiler_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroCompiler_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroCompiler_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l0 + 28; $t133 = $l3; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l0 + 24; $t135 = $l12; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l0 + 20; $t137 = $l13; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
__stb($__astroCompiler_M, $t136, pack('g', $t137));
$t138 = $l0 + 16; $t139 = $l14; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
__stb($__astroCompiler_M, $t138, pack('g', $t139));
$t140 = $l0 + 12; $t141 = $l11; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l0 + 8; $t143 = $l10; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l0; $t145 = $l2; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255); $__astroCompiler_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroCompiler_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroCompiler_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l0 + 4; $t147 = (($l1 & 65280) | $l9) | ($l5 & 255); if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
} while (false);
do {
$t148 = $l4 + 41; if ($t148 < 0 || $t148 + 1 > $__astroCompiler_N) __oob($t148);
$l0 = ord($__astroCompiler_M[$t148]);
$t149 = ($l0 === 255);
if ($t149) { break 1; }
$t150 = $l4 + 36; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t150)[1]);
} while (false);
C11463::f11463($l7, $l6);
$__astroCompiler_G0 = ($l4 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
