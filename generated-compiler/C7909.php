<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7909 {
public static function f7909($l0, $l1) {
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
$l11 = 0.0;
$l2 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C7887::f7887(($l2 + 28) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l2 + 28; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 4294967294);
if ($t1) { break 1; }
$l3 = 4;
$t2 = $l2 + 36; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
do {
$t3 = $l2 + 32; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l4 !== 4);
if ($t4) { break 1; }
$t5 = $l2 + 24; $t6 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) === 5);
if ($t8) { break 2; }
$l4 = $l1;
break 3;
} while (false);
$t9 = $l2 + 40; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 12; $t11 = unpack('V', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 8; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 4; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = 4294967294; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 4;
} while (false);
$t18 = $l1 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l0 + 12; $t20 = unpack('V', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l4 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l1 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l3 = unpack('V', $__astroCompiler_M, $t22)[1];
C7544::f7544(($l2 + 24) & 0xFFFFFFFF);
} while (false);
$t23 = $l0 + 8; $t24 = $l4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 4; $t26 = $l3; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0; $t28 = 4294967294; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
break 2;
} while (false);
C7888::f7888(($l2 + 28) & 0xFFFFFFFF);
$t29 = $l1 + 5; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$l4 = ord($__astroCompiler_M[$t29]);
$t30 = $l1; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l3 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l3 + 28; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l5 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l3 + 24; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l6 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l3 + 20; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l7 = unpack('V', $__astroCompiler_M, $t33)[1];
C7546::f7546(($l2 + 64) & 0xFFFFFFFF, $l1);
do {
$t34 = $l2 + 64; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = ((unpack('V', $__astroCompiler_M, $t34)[1]) === 4294967295);
if ($t35) { break 1; }
$t36 = $l1 + 5; $t37 = $l4; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255);
$t38 = $l1; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l3 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l3 + 28; $t40 = $l5; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l3 + 24; $t42 = $l6; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l3 + 20; $t44 = $l7; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
} while (false);
$t45 = $l2 + 64; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l3 = unpack('V', $__astroCompiler_M, $t45)[1];
C7422::f7422(($l2 + 64) & 0xFFFFFFFF);
do {
do {
do {
$t46 = ($l3 === 4294967295);
if ($t46) { break 1; }
$t47 = $l1 + 5; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$l4 = ord($__astroCompiler_M[$t47]);
$t48 = $l1; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l3 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l3 + 28; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l5 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l3 + 24; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l6 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l3 + 20; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l7 = unpack('V', $__astroCompiler_M, $t51)[1];
C7547::f7547(($l2 + 96) & 0xFFFFFFFF, $l1);
do {
$t52 = $l2 + 96; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = ((unpack('V', $__astroCompiler_M, $t52)[1]) === 4294967295);
if ($t53) { break 1; }
$t54 = $l1 + 5; $t55 = $l4; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255);
$t56 = $l1; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l3 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l3 + 28; $t58 = $l5; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l3 + 24; $t60 = $l6; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l3 + 20; $t62 = $l7; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
} while (false);
$t63 = $l2 + 96; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = ((unpack('V', $__astroCompiler_M, $t63)[1]) === 4294967295);
if ($t64) { break 2; }
C7422::f7422(($l2 + 96) & 0xFFFFFFFF);
C7548::f7548(($l2 + 28) & 0xFFFFFFFF, $l1);
$t65 = $l2 + 28; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = ((unpack('V', $__astroCompiler_M, $t65)[1]) === 4294967294);
if ($t66) { break 3; }
C7435::f7435(($l2 + 28) & 0xFFFFFFFF);
C7511::f7511(($l2 + 16) & 0xFFFFFFFF, $l1);
$t67 = $l1 + 5; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$l4 = ord($__astroCompiler_M[$t67]);
$t68 = $l1; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l3 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = $l3 + 20; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l5 = unpack('V', $__astroCompiler_M, $t69)[1];
$t70 = $l3 + 24; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l6 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = $l3 + 28; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l7 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l2 + 20; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l8 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = $l2 + 16; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l9 = unpack('V', $__astroCompiler_M, $t73)[1];
C7549::f7549(($l2 + 128) & 0xFFFFFFFF, $l1);
do {
$t74 = $l2 + 128; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = ((unpack('V', $__astroCompiler_M, $t74)[1]) === 4294967295);
if ($t75) { break 1; }
$t76 = $l1 + 5; $t77 = $l4; if ($t76 < 0 || $t76 + 1 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255);
$t78 = $l1; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l3 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = $l3 + 28; $t80 = $l7; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l3 + 24; $t82 = $l6; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l3 + 20; $t84 = $l5; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
} while (false);
do {
$t85 = $l2 + 128; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = ((unpack('V', $__astroCompiler_M, $t85)[1]) !== 4294967295);
if ($t86) { break 1; }
$t87 = $l2 + 132; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l2 + 28; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
C7514::f7514(($l2 + 8) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$t90 = $l2 + 8; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$l10 = unpack('P', $__astroCompiler_M, $t90)[1];
$t91 = $l0 + 32; $t92 = $l8; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l0 + 28; $t94 = $l9; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l0 + 8; $t96 = $l10; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l0; $t98 = 12884901887; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
C305::f305(($l2 + 28) & 0xFFFFFFFF);
break 5;
} while (false);
C7550::f7550(($l2 + 128) & 0xFFFFFFFF);
C7889::f7889(($l2 + 28) & 0xFFFFFFFF, $l1);
$t99 = $l2 + 36; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l11 = unpack('g', $__astroCompiler_M, $t99)[1];
$t100 = $l2 + 32; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l1 = unpack('V', $__astroCompiler_M, $t100)[1];
do {
$t101 = $l2 + 28; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l3 = unpack('V', $__astroCompiler_M, $t101)[1];
$t102 = ($l3 === 4294967294);
if ($t102) { break 1; }
$t103 = $l2 + 56; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$t104 = $l0 + 28; $t105 = unpack('P', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
$t106 = $l2 + 48; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
$t107 = $l0 + 20; $t108 = unpack('P', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
$t109 = $l2 + 40; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
$t110 = $l0 + 12; $t111 = unpack('P', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
__st64($__astroCompiler_M, $t110, $t111);
$t112 = $l0 + 8; $t113 = $l11; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
__stb($__astroCompiler_M, $t112, pack('g', $t113));
$t114 = $l0 + 4; $t115 = $l1; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l0; $t117 = $l3; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
break 5;
} while (false);
$t118 = C7522::f7522(8);
$l3 = $t118;
$t119 = $l3 + 4; $t120 = $l11; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
__stb($__astroCompiler_M, $t119, pack('g', $t120));
$t121 = $l3; $t122 = $l1; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l0 + 8; $t124 = $l3; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroCompiler_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroCompiler_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l0; $t126 = 4294967294; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
__st64($__astroCompiler_M, $t125, $t126);
break 4;
} while (false);
C7910::f7910($l0, $l1, $l2);
break 3;
} while (false);
$t127 = $l2 + 100; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$t128 = $l0 + 8; $t129 = unpack('g', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
__stb($__astroCompiler_M, $t128, pack('g', $t129));
$t130 = $l0; $t131 = 8589934590; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
__st64($__astroCompiler_M, $t130, $t131);
C7422::f7422(($l2 + 96) & 0xFFFFFFFF);
break 2;
} while (false);
$t132 = $l2 + 32; if ($t132 < 0 || $t132 + 1 > $__astroCompiler_N) __oob($t132);
$t133 = C7552::f7552(ord($__astroCompiler_M[$t132]));
$t134 = $l0 + 8; $t135 = $t133; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
__stb($__astroCompiler_M, $t134, pack('g', $t135));
$t136 = $l0; $t137 = 8589934590; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
__st64($__astroCompiler_M, $t136, $t137);
C7435::f7435(($l2 + 28) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
