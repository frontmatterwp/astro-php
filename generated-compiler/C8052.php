<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8052 {
public static function f8052($l0, $l1, $l2) {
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
$l12 = 0;
$l3 = ($__astroCompiler_G0 - 176) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 28; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
C8032::f8032(($l3 + 40) & 0xFFFFFFFF, $l1);
do {
do {
$t2 = $l3 + 40; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) !== 4294967294);
if ($t3) { break 1; }
$l2 = 4;
$t4 = $l3 + 48; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
do {
do {
$t5 = $l3 + 44; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l4 !== 4);
if ($t6) { break 1; }
$t7 = $l3 + 32; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((unpack('V', $__astroCompiler_M, $t9)[1]) === 5);
if ($t10) { break 2; }
$l4 = $l1;
break 3;
} while (false);
$t11 = $l3 + 52; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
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
C7544::f7544(($l3 + 32) & 0xFFFFFFFF);
} while (false);
$t25 = $l0 + 8; $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0 + 4; $t28 = $l2; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0; $t30 = 4294967294; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
break 2;
} while (false);
C8033::f8033(($l3 + 40) & 0xFFFFFFFF);
$t31 = $l1 + 5; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$l5 = ord($__astroCompiler_M[$t31]);
$t32 = $l1; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l4 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l4 + 28; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l6 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l4 + 24; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l7 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l4 + 20; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l8 = unpack('V', $__astroCompiler_M, $t35)[1];
C7546::f7546(($l3 + 76) & 0xFFFFFFFF, $l1);
do {
$t36 = $l3 + 76; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = ((unpack('V', $__astroCompiler_M, $t36)[1]) === 4294967295);
if ($t37) { break 1; }
$t38 = $l1 + 5; $t39 = $l5; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
$t40 = $l1; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l4 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l4 + 28; $t42 = $l6; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l4 + 24; $t44 = $l7; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l4 + 20; $t46 = $l8; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
} while (false);
$t47 = $l3 + 76; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l4 = unpack('V', $__astroCompiler_M, $t47)[1];
C7422::f7422(($l3 + 76) & 0xFFFFFFFF);
do {
do {
do {
$t48 = ($l4 === 4294967295);
if ($t48) { break 1; }
$t49 = $l1 + 5; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$l5 = ord($__astroCompiler_M[$t49]);
$t50 = $l1; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l4 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l4 + 28; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l6 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l4 + 24; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l7 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l4 + 20; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l8 = unpack('V', $__astroCompiler_M, $t53)[1];
C7547::f7547(($l3 + 108) & 0xFFFFFFFF, $l1);
do {
$t54 = $l3 + 108; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = ((unpack('V', $__astroCompiler_M, $t54)[1]) === 4294967295);
if ($t55) { break 1; }
$t56 = $l1 + 5; $t57 = $l5; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
$t58 = $l1; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l4 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l4 + 28; $t60 = $l6; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l4 + 24; $t62 = $l7; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l4 + 20; $t64 = $l8; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
} while (false);
$t65 = $l3 + 108; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = ((unpack('V', $__astroCompiler_M, $t65)[1]) === 4294967295);
if ($t66) { break 2; }
C7422::f7422(($l3 + 108) & 0xFFFFFFFF);
C7548::f7548(($l3 + 40) & 0xFFFFFFFF, $l1);
$t67 = $l3 + 40; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = ((unpack('V', $__astroCompiler_M, $t67)[1]) === 4294967294);
if ($t68) { break 3; }
C7435::f7435(($l3 + 40) & 0xFFFFFFFF);
C7511::f7511(($l3 + 16) & 0xFFFFFFFF, $l1);
$t69 = $l1 + 5; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$l5 = ord($__astroCompiler_M[$t69]);
$t70 = $l1; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l4 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = $l4 + 20; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l6 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l4 + 24; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l7 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = $l4 + 28; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l8 = unpack('V', $__astroCompiler_M, $t73)[1];
$t74 = $l3 + 20; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l9 = unpack('V', $__astroCompiler_M, $t74)[1];
$t75 = $l3 + 16; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l10 = unpack('V', $__astroCompiler_M, $t75)[1];
C7549::f7549(($l3 + 140) & 0xFFFFFFFF, $l1);
do {
$t76 = $l3 + 140; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = ((unpack('V', $__astroCompiler_M, $t76)[1]) === 4294967295);
if ($t77) { break 1; }
$t78 = $l1 + 5; $t79 = $l5; if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255);
$t80 = $l1; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l4 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = $l4 + 28; $t82 = $l8; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l4 + 24; $t84 = $l7; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l4 + 20; $t86 = $l6; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
} while (false);
do {
$t87 = $l3 + 140; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = ((unpack('V', $__astroCompiler_M, $t87)[1]) !== 4294967295);
if ($t88) { break 1; }
$t89 = $l3 + 148; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$l1 = unpack('V', $__astroCompiler_M, $t89)[1];
$t90 = $l3 + 36; $t91 = $l1; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l3 + 144; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l4 = unpack('V', $__astroCompiler_M, $t92)[1];
$t93 = $l3 + 32; $t94 = $l4; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
do {
$t95 = ($l1 !== 4294967295);
if ($t95) { break 1; }
$t96 = $l4 + 8; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l1 = unpack('V', $__astroCompiler_M, $t96)[1];
$t97 = $l4 + 4; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$l4 = unpack('V', $__astroCompiler_M, $t97)[1];
} while (false);
C8034::f8034(($l3 + 40) & 0xFFFFFFFF, $l2, $l4, $l1);
do {
do {
$t98 = $l3 + 40; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l1 = unpack('V', $__astroCompiler_M, $t98)[1];
$t99 = ($l1 === 4294967295);
if ($t99) { break 1; }
do {
do {
do {
do {
$t100 = $l1;
if ($t100 === 0) { break 2; } elseif ($t100 === 1) { break 1; } else { break 4; }
} while (false);
$t101 = $l3 + 44; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l2 = unpack('V', $__astroCompiler_M, $t101)[1];
C8007::f8007(($l3 + 40) & 0xFFFFFFFF);
break 2;
} while (false);
$t102 = $l3 + 44; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$l2 = unpack('V', $__astroCompiler_M, $t102)[1];
$t103 = $l3 + 172; $t104 = $l2; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l2; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$l4 = unpack('V', $__astroCompiler_M, $t105)[1];
$t106 = $l2 + 4; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l11 = unpack('g', $__astroCompiler_M, $t106)[1];
$t107 = C7522::f7522(8);
$l2 = $t107;
$t108 = $l2 + 4; $t109 = $l11; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
__stb($__astroCompiler_M, $t108, pack('g', $t109));
$t110 = $l2; $t111 = $l4; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
C8035::f8035(($l3 + 172) & 0xFFFFFFFF);
} while (false);
$t112 = $l0 + 8; $t113 = $l2; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l0 + 4; $t115 = $l1; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l0; $t117 = 4294967294; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
break 3;
} while (false);
C8007::f8007(($l3 + 40) & 0xFFFFFFFF);
} while (false);
C7514::f7514(($l3 + 8) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
$t118 = $l3 + 8; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
$l12 = unpack('P', $__astroCompiler_M, $t118)[1];
$t119 = $l0 + 32; $t120 = $l9; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l0 + 28; $t122 = $l10; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l0 + 8; $t124 = $l12; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
__st64($__astroCompiler_M, $t123, $t124);
$t125 = $l0; $t126 = 12884901887; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
__st64($__astroCompiler_M, $t125, $t126);
} while (false);
C305::f305(($l3 + 32) & 0xFFFFFFFF);
break 5;
} while (false);
C7550::f7550(($l3 + 140) & 0xFFFFFFFF);
C8036::f8036(($l3 + 40) & 0xFFFFFFFF, $l1);
$t127 = $l3 + 48; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$l11 = unpack('g', $__astroCompiler_M, $t127)[1];
$t128 = $l3 + 44; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$l1 = unpack('V', $__astroCompiler_M, $t128)[1];
do {
$t129 = $l3 + 40; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$l2 = unpack('V', $__astroCompiler_M, $t129)[1];
$t130 = ($l2 === 4294967294);
if ($t130) { break 1; }
$t131 = $l3 + 68; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
$t132 = $l0 + 28; $t133 = unpack('P', $__astroCompiler_M, $t131)[1]; if ($t132 < 0 || $t132 + 8 > $__astroCompiler_N) __oob($t132);
__st64($__astroCompiler_M, $t132, $t133);
$t134 = $l3 + 60; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
$t135 = $l0 + 20; $t136 = unpack('P', $__astroCompiler_M, $t134)[1]; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
__st64($__astroCompiler_M, $t135, $t136);
$t137 = $l3 + 52; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
$t138 = $l0 + 12; $t139 = unpack('P', $__astroCompiler_M, $t137)[1]; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
__st64($__astroCompiler_M, $t138, $t139);
$t140 = $l0 + 8; $t141 = $l11; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
__stb($__astroCompiler_M, $t140, pack('g', $t141));
$t142 = $l0 + 4; $t143 = $l1; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l0; $t145 = $l2; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255); $__astroCompiler_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroCompiler_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroCompiler_M[$t144 + 3] = chr(($t145 >> 24) & 255);
break 5;
} while (false);
$t146 = C7522::f7522(8);
$l2 = $t146;
$t147 = $l2 + 4; $t148 = $l11; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
__stb($__astroCompiler_M, $t147, pack('g', $t148));
$t149 = $l2; $t150 = $l1; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$__astroCompiler_M[$t149] = chr($t150 & 255); $__astroCompiler_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroCompiler_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroCompiler_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l0 + 8; $t152 = $l2; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l0; $t154 = 4294967294; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
__st64($__astroCompiler_M, $t153, $t154);
break 4;
} while (false);
C8053::f8053($l0, $l1, ($l3 + 28) & 0xFFFFFFFF);
break 3;
} while (false);
$t155 = $l3 + 112; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$t156 = $l0 + 8; $t157 = unpack('g', $__astroCompiler_M, $t155)[1]; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
__stb($__astroCompiler_M, $t156, pack('g', $t157));
$t158 = $l0; $t159 = 8589934590; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
__st64($__astroCompiler_M, $t158, $t159);
C7422::f7422(($l3 + 108) & 0xFFFFFFFF);
break 2;
} while (false);
$t160 = $l3 + 44; if ($t160 < 0 || $t160 + 1 > $__astroCompiler_N) __oob($t160);
$t161 = C7552::f7552(ord($__astroCompiler_M[$t160]));
$t162 = $l0 + 8; $t163 = $t161; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
__stb($__astroCompiler_M, $t162, pack('g', $t163));
$t164 = $l0; $t165 = 8589934590; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
__st64($__astroCompiler_M, $t164, $t165);
C7435::f7435(($l3 + 40) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l3 + 176) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
