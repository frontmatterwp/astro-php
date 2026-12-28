<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8191 {
public static function f8191($l0, $l1, $l2) {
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
$l11 = 0.0;
$l3 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 16; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
C8032::f8032(($l3 + 28) & 0xFFFFFFFF, $l1);
do {
do {
$t2 = $l3 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) !== 4294967294);
if ($t3) { break 1; }
$l2 = 4;
$t4 = $l3 + 36; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
do {
do {
$t5 = $l3 + 32; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l4 !== 4);
if ($t6) { break 1; }
$t7 = $l3 + 20; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((unpack('V', $__astroCompiler_M, $t9)[1]) === 5);
if ($t10) { break 2; }
$l4 = $l1;
break 3;
} while (false);
$t11 = $l3 + 40; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 12; $t13 = unpack('V', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 8; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 4; $t17 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0; $t19 = 4294967294; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 4;
} while (false);
$t20 = $l1 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 12; $t22 = unpack('V', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l4 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l1 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l2 = unpack('V', $__astroCompiler_M, $t24)[1];
C7544::f7544(($l3 + 20) & 0xFFFFFFFF);
} while (false);
$t25 = $l0 + 8; $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0 + 4; $t28 = $l2; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0; $t30 = 4294967294; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
break 2;
} while (false);
C8033::f8033(($l3 + 28) & 0xFFFFFFFF);
$t31 = $l1 + 5; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$l4 = ord($__astroCompiler_M[$t31]);
$t32 = $l1; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l2 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l2 + 28; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l5 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l2 + 24; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l6 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l2 + 20; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l7 = unpack('V', $__astroCompiler_M, $t35)[1];
C7546::f7546(($l3 + 64) & 0xFFFFFFFF, $l1);
do {
$t36 = $l3 + 64; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = ((unpack('V', $__astroCompiler_M, $t36)[1]) === 4294967295);
if ($t37) { break 1; }
$t38 = $l1 + 5; $t39 = $l4; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
$t40 = $l1; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l2 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l2 + 28; $t42 = $l5; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 24; $t44 = $l6; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l2 + 20; $t46 = $l7; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
} while (false);
$t47 = $l3 + 64; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l2 = unpack('V', $__astroCompiler_M, $t47)[1];
C7422::f7422(($l3 + 64) & 0xFFFFFFFF);
do {
do {
do {
$t48 = ($l2 === 4294967295);
if ($t48) { break 1; }
$t49 = $l1 + 5; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$l4 = ord($__astroCompiler_M[$t49]);
$t50 = $l1; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l2 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l2 + 28; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l5 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l2 + 24; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l6 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l2 + 20; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l7 = unpack('V', $__astroCompiler_M, $t53)[1];
C7547::f7547(($l3 + 96) & 0xFFFFFFFF, $l1);
do {
$t54 = $l3 + 96; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = ((unpack('V', $__astroCompiler_M, $t54)[1]) === 4294967295);
if ($t55) { break 1; }
$t56 = $l1 + 5; $t57 = $l4; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
$t58 = $l1; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l2 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l2 + 28; $t60 = $l5; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l2 + 24; $t62 = $l6; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l2 + 20; $t64 = $l7; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
} while (false);
$t65 = $l3 + 96; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = ((unpack('V', $__astroCompiler_M, $t65)[1]) === 4294967295);
if ($t66) { break 2; }
C7422::f7422(($l3 + 96) & 0xFFFFFFFF);
C7548::f7548(($l3 + 28) & 0xFFFFFFFF, $l1);
$t67 = $l3 + 28; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = ((unpack('V', $__astroCompiler_M, $t67)[1]) === 4294967294);
if ($t68) { break 3; }
C7435::f7435(($l3 + 28) & 0xFFFFFFFF);
C7511::f7511(($l3 + 8) & 0xFFFFFFFF, $l1);
$t69 = $l1 + 5; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$l4 = ord($__astroCompiler_M[$t69]);
$t70 = $l1; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l2 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = $l2 + 20; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l5 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l2 + 24; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l6 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = $l2 + 28; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l7 = unpack('V', $__astroCompiler_M, $t73)[1];
$t74 = $l3 + 12; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l8 = unpack('V', $__astroCompiler_M, $t74)[1];
$t75 = $l3 + 8; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l9 = unpack('V', $__astroCompiler_M, $t75)[1];
C7549::f7549(($l3 + 128) & 0xFFFFFFFF, $l1);
do {
$t76 = $l3 + 128; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = ((unpack('V', $__astroCompiler_M, $t76)[1]) === 4294967295);
if ($t77) { break 1; }
$t78 = $l1 + 5; $t79 = $l4; if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255);
$t80 = $l1; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l2 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = $l2 + 28; $t82 = $l7; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l2 + 24; $t84 = $l6; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l2 + 20; $t86 = $l5; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
} while (false);
do {
$t87 = $l3 + 128; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = ((unpack('V', $__astroCompiler_M, $t87)[1]) !== 4294967295);
if ($t88) { break 1; }
$t89 = $l3 + 136; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$l1 = unpack('V', $__astroCompiler_M, $t89)[1];
$t90 = $l3 + 24; $t91 = $l1; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l3 + 132; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l2 = unpack('V', $__astroCompiler_M, $t92)[1];
$t93 = $l3 + 20; $t94 = $l2; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
do {
$t95 = ($l1 !== 4294967295);
if ($t95) { break 1; }
$t96 = $l2 + 8; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l1 = unpack('V', $__astroCompiler_M, $t96)[1];
$t97 = $l2 + 4; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$l2 = unpack('V', $__astroCompiler_M, $t97)[1];
} while (false);
C8034::f8034(($l3 + 28) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, $l2, $l1);
do {
do {
$t98 = $l3 + 28; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$t99 = ((unpack('V', $__astroCompiler_M, $t98)[1]) === 4294967295);
if ($t99) { break 1; }
$t100 = $l3 + 36; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$t101 = $l0 + 12; $t102 = unpack('V', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l3 + 28; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$t104 = $l0 + 4; $t105 = unpack('P', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
$l1 = 4294967294;
break 2;
} while (false);
C7514::f7514($l3, ($l3 + 20) & 0xFFFFFFFF);
$t106 = $l3; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
$l10 = unpack('P', $__astroCompiler_M, $t106)[1];
$t107 = $l0 + 32; $t108 = $l8; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l0 + 28; $t110 = $l9; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l0 + 8; $t112 = $l10; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
__st64($__astroCompiler_M, $t111, $t112);
$t113 = $l0 + 4; $t114 = 2; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$l1 = 4294967295;
} while (false);
$t115 = $l0; $t116 = $l1; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
C305::f305(($l3 + 20) & 0xFFFFFFFF);
break 5;
} while (false);
C7550::f7550(($l3 + 128) & 0xFFFFFFFF);
C8036::f8036(($l3 + 28) & 0xFFFFFFFF, $l1);
$t117 = $l3 + 36; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$l11 = unpack('g', $__astroCompiler_M, $t117)[1];
$t118 = $l3 + 32; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$l1 = unpack('V', $__astroCompiler_M, $t118)[1];
do {
$t119 = $l3 + 28; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$l2 = unpack('V', $__astroCompiler_M, $t119)[1];
$t120 = ($l2 === 4294967294);
if ($t120) { break 1; }
$t121 = $l3 + 56; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
$t122 = $l0 + 28; $t123 = unpack('P', $__astroCompiler_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
__st64($__astroCompiler_M, $t122, $t123);
$t124 = $l3 + 48; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
$t125 = $l0 + 20; $t126 = unpack('P', $__astroCompiler_M, $t124)[1]; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
__st64($__astroCompiler_M, $t125, $t126);
$t127 = $l3 + 40; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
$t128 = $l0 + 12; $t129 = unpack('P', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
__st64($__astroCompiler_M, $t128, $t129);
$t130 = $l0 + 8; $t131 = $l11; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
__stb($__astroCompiler_M, $t130, pack('g', $t131));
$t132 = $l0 + 4; $t133 = $l1; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l0; $t135 = $l2; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
break 5;
} while (false);
$t136 = C7522::f7522(8);
$l2 = $t136;
$t137 = $l2 + 4; $t138 = $l11; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
__stb($__astroCompiler_M, $t137, pack('g', $t138));
$t139 = $l2; $t140 = $l1; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255); $__astroCompiler_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroCompiler_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroCompiler_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l0 + 8; $t142 = $l2; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255); $__astroCompiler_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroCompiler_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroCompiler_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l0; $t144 = 4294967294; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
__st64($__astroCompiler_M, $t143, $t144);
break 4;
} while (false);
C8192::f8192($l0, $l1, ($l3 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
$t145 = $l3 + 100; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$t146 = $l0 + 8; $t147 = unpack('g', $__astroCompiler_M, $t145)[1]; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
__stb($__astroCompiler_M, $t146, pack('g', $t147));
$t148 = $l0; $t149 = 8589934590; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
__st64($__astroCompiler_M, $t148, $t149);
C7422::f7422(($l3 + 96) & 0xFFFFFFFF);
break 2;
} while (false);
$t150 = $l3 + 32; if ($t150 < 0 || $t150 + 1 > $__astroCompiler_N) __oob($t150);
$t151 = C7552::f7552(ord($__astroCompiler_M[$t150]));
$t152 = $l0 + 8; $t153 = $t151; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
__stb($__astroCompiler_M, $t152, pack('g', $t153));
$t154 = $l0; $t155 = 8589934590; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
__st64($__astroCompiler_M, $t154, $t155);
C7435::f7435(($l3 + 28) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l3 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
