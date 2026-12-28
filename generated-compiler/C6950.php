<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6950 {
public static function f6950($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
do {
do {
$t1 = C6920::f6920($l1, 45);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l1 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
C6937::f6937(($l2 + 16) & 0xFFFFFFFF, $l1);
do {
$t4 = $l2 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) !== 1);
if ($t5) { break 1; }
$t6 = $l2 + 20; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ((($l4 + 4294967204) & 0xFFFFFFFF) < 2);
if ($t7) { break 1; }
$t8 = ($l4 === 45);
if ($t8) { break 1; }
$l5 = 8;
do {
$t9 = $l1 + 20; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = ($l6 >= (unpack('V', $__astroCompiler_M, $t10)[1]));
if ($t11) { break 1; }
$t12 = $l1 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = (((unpack('V', $__astroCompiler_M, $t12)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 12; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l5 = 67848 >> ((((ord($__astroCompiler_M[$t13])) << (3 & 31)) & 0xFFFFFFFF) & 31);
} while (false);
C6938::f6938($l1);
$t14 = $l1 + 24; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l7 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l1 + 56; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l6 = unpack('V', $__astroCompiler_M, $t15)[1];
do {
do {
$t16 = $l1 + 52; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l8 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l8 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l9 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l9 + 16; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l1 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = ($l1 < 16);
if ($t19) { break 1; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t20 = $l9; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = ($l1 < (unpack('V', $__astroCompiler_M, $t20)[1]));
if ($t21) { break 1; }
$t22 = $l9 + 16; $t23 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
break 2;
} while (false);
$t24 = C7214::f7214($l8, 4, 16);
$l1 = $t24;
$t25 = ($l1 === 0);
if ($t25) { break 5; }
} while (false);
$t26 = $l1 + 12; $t27 = $l5; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
$t28 = $l1 + 8; $t29 = $l4; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 4; $t31 = ($l6 + $l7) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1; $t33 = ($l6 + $l3) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 4; $t35 = $l1; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0; $t37 = 3; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255);
break 7;
} while (false);
do {
$t38 = C6920::f6920($l1, 92);
$t39 = $t38;
if ($t39) { break 1; }
$t40 = $l0 + 4; $t41 = 0; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0; $t43 = 255; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
break 7;
} while (false);
C6937::f6937(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t44 = $l2 + 8; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = ((unpack('V', $__astroCompiler_M, $t44)[1]) !== 1);
if ($t45) { break 1; }
$t46 = $l2 + 12; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = ((unpack('V', $__astroCompiler_M, $t46)[1]) === 99);
if ($t47) { break 2; }
} while (false);
do {
do {
do {
do {
do {
$t48 = C6920::f6920($l1, 98);
$t49 = $t48;
if ($t49) { break 1; }
$t50 = $l1 + 48; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$t51 = ((ord($__astroCompiler_M[$t50])) === 0);
if ($t51) { break 5; }
$t52 = C6920::f6920($l1, 45);
$t53 = ($t52 === 0);
if ($t53) { break 4; }
$t54 = $l1 + 24; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l9 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l1 + 56; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l4 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l1 + 52; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l5 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l5 + 8; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l6 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l6 + 16; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l1 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = ($l1 < 16);
if ($t59) { break 2; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t60 = $l6; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = ($l1 < (unpack('V', $__astroCompiler_M, $t60)[1]));
if ($t61) { break 2; }
$t62 = $l6 + 16; $t63 = $l1; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
break 3;
} while (false);
$t64 = $l1 + 24; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l9 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = $l1 + 56; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l4 = unpack('V', $__astroCompiler_M, $t65)[1];
do {
do {
$t66 = $l1 + 52; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l5 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l5 + 8; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l6 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = $l6 + 16; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l1 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = ($l1 < 16);
if ($t69) { break 1; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t70 = $l6; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = ($l1 < (unpack('V', $__astroCompiler_M, $t70)[1]));
if ($t71) { break 1; }
$t72 = $l6 + 16; $t73 = $l1; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
break 2;
} while (false);
$t74 = C7214::f7214($l5, 4, 16);
$l1 = $t74;
$t75 = ($l1 === 0);
if ($t75) { break 9; }
} while (false);
$t76 = $l1 + 12; $t77 = 7; if ($t76 < 0 || $t76 + 1 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255);
$t78 = $l1 + 8; $t79 = 8; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l1 + 4; $t81 = ($l4 + $l9) & 0xFFFFFFFF; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l1; $t83 = ($l4 + $l3) & 0xFFFFFFFF; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
break 9;
} while (false);
$t84 = C7214::f7214($l5, 4, 16);
$l1 = $t84;
$t85 = ($l1 === 0);
if ($t85) { break 7; }
} while (false);
$t86 = $l1 + 12; $t87 = 7; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255);
$t88 = $l1 + 8; $t89 = 45; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l1 + 4; $t91 = ($l4 + $l9) & 0xFFFFFFFF; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l1; $t93 = ($l4 + $l3) & 0xFFFFFFFF; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
break 7;
} while (false);
$t94 = $l1 + 48; if ($t94 < 0 || $t94 + 1 > $__astroCompiler_N) __oob($t94);
$t95 = ord($__astroCompiler_M[$t94]);
if ($t95) { break 4; }
} while (false);
$t96 = $l1 + 24; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l4 = unpack('V', $__astroCompiler_M, $t96)[1];
$t97 = $l1 + 20; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$l6 = unpack('V', $__astroCompiler_M, $t97)[1];
$t98 = C6920::f6920($l1, 99);
$t99 = ($t98 === 0);
if ($t99) { break 3; }
C6937::f6937($l2, $l1);
do {
$t100 = $l2; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$t101 = ((unpack('V', $__astroCompiler_M, $t100)[1]) !== 1);
if ($t101) { break 1; }
do {
$t102 = $l2 + 4; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$l9 = unpack('V', $__astroCompiler_M, $t102)[1];
$t103 = ($l9 === 45);
if ($t103) { break 1; }
$t104 = ((((int)((((($l9 ^ 55296) + 4294965248) & 0xFFFFFFFF) < 1112064))) & ((int)(((($l9 + 4294967248) & 0xFFFFFFFF) < 10)))) === 0);
if ($t104) { break 2; }
} while (false);
C6938::f6938($l1);
$t105 = $l1 + 24; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$l5 = unpack('V', $__astroCompiler_M, $t105)[1];
$t106 = $l1 + 56; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l4 = unpack('V', $__astroCompiler_M, $t106)[1];
do {
do {
$t107 = $l1 + 52; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$l7 = unpack('V', $__astroCompiler_M, $t107)[1];
$t108 = $l7 + 8; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$l6 = unpack('V', $__astroCompiler_M, $t108)[1];
$t109 = $l6 + 16; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l1 = unpack('V', $__astroCompiler_M, $t109)[1];
$t110 = ($l1 < 16);
if ($t110) { break 1; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t111 = $l6; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$t112 = ($l1 < (unpack('V', $__astroCompiler_M, $t111)[1]));
if ($t112) { break 1; }
$t113 = $l6 + 16; $t114 = $l1; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
break 2;
} while (false);
$t115 = C7214::f7214($l7, 4, 16);
$l1 = $t115;
$t116 = ($l1 === 0);
if ($t116) { break 6; }
} while (false);
$t117 = $l1 + 12; $t118 = 0; if ($t117 < 0 || $t117 + 1 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255);
$t119 = $l1 + 8; $t120 = $l9; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l1 + 4; $t122 = ($l4 + $l5) & 0xFFFFFFFF; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l1; $t124 = ($l4 + $l3) & 0xFFFFFFFF; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroCompiler_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroCompiler_M[$t123 + 3] = chr(($t124 >> 24) & 255);
break 6;
} while (false);
$t125 = $l1 + 24; $t126 = $l4; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l1 + 20; $t128 = $l6; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
break 3;
} while (false);
$t129 = $l1 + 24; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$l9 = unpack('V', $__astroCompiler_M, $t129)[1];
$t130 = $l1 + 56; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l4 = unpack('V', $__astroCompiler_M, $t130)[1];
do {
do {
$t131 = $l1 + 52; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l5 = unpack('V', $__astroCompiler_M, $t131)[1];
$t132 = $l5 + 8; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l6 = unpack('V', $__astroCompiler_M, $t132)[1];
$t133 = $l6 + 16; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$l1 = unpack('V', $__astroCompiler_M, $t133)[1];
$t134 = ($l1 < 16);
if ($t134) { break 1; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t135 = $l6; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$t136 = ($l1 < (unpack('V', $__astroCompiler_M, $t135)[1]));
if ($t136) { break 1; }
$t137 = $l6 + 16; $t138 = $l1; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255); $__astroCompiler_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroCompiler_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroCompiler_M[$t137 + 3] = chr(($t138 >> 24) & 255);
break 2;
} while (false);
$t139 = C7214::f7214($l5, 4, 16);
$l1 = $t139;
$t140 = ($l1 === 0);
if ($t140) { break 4; }
} while (false);
$t141 = $l1 + 12; $t142 = 8; if ($t141 < 0 || $t141 + 1 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255);
$t143 = $l1 + 8; $t144 = 92; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l1 + 4; $t146 = ($l4 + $l9) & 0xFFFFFFFF; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l1; $t148 = ($l4 + $l3) & 0xFFFFFFFF; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l0 + 4; $t150 = $l1; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$__astroCompiler_M[$t149] = chr($t150 & 255); $__astroCompiler_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroCompiler_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroCompiler_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l0; $t152 = 3; if ($t151 < 0 || $t151 + 1 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255);
break 6;
} while (false);
$t153 = $l1 + 24; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$l9 = unpack('V', $__astroCompiler_M, $t153)[1];
$t154 = $l1 + 56; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$l4 = unpack('V', $__astroCompiler_M, $t154)[1];
do {
do {
$t155 = $l1 + 52; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$l5 = unpack('V', $__astroCompiler_M, $t155)[1];
$t156 = $l5 + 8; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$l6 = unpack('V', $__astroCompiler_M, $t156)[1];
$t157 = $l6 + 16; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$l1 = unpack('V', $__astroCompiler_M, $t157)[1];
$t158 = ($l1 < 16);
if ($t158) { break 1; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t159 = $l6; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$t160 = ($l1 < (unpack('V', $__astroCompiler_M, $t159)[1]));
if ($t160) { break 1; }
$t161 = $l6 + 16; $t162 = $l1; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
break 2;
} while (false);
$t163 = C7214::f7214($l5, 4, 16);
$l1 = $t163;
$t164 = ($l1 === 0);
if ($t164) { break 3; }
} while (false);
$t165 = $l1 + 12; $t166 = 8; if ($t165 < 0 || $t165 + 1 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255);
$t167 = $l1 + 8; $t168 = 45; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l1 + 4; $t170 = ($l4 + $l9) & 0xFFFFFFFF; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$__astroCompiler_M[$t169] = chr($t170 & 255); $__astroCompiler_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroCompiler_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroCompiler_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l1; $t172 = ($l4 + $l3) & 0xFFFFFFFF; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$__astroCompiler_M[$t171] = chr($t172 & 255); $__astroCompiler_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroCompiler_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroCompiler_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$t173 = $l0 + 4; $t174 = $l1; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$__astroCompiler_M[$t173] = chr($t174 & 255); $__astroCompiler_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroCompiler_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroCompiler_M[$t173 + 3] = chr(($t174 >> 24) & 255);
$t175 = $l0; $t176 = 3; if ($t175 < 0 || $t175 + 1 > $__astroCompiler_N) __oob($t175);
$__astroCompiler_M[$t175] = chr($t176 & 255);
break 5;
} while (false);
C6951::f6951(($l2 + 52) & 0xFFFFFFFF, $l1, $l3);
do {
$t177 = $l2 + 60; if ($t177 < 0 || $t177 + 1 > $__astroCompiler_N) __oob($t177);
$t178 = ((ord($__astroCompiler_M[$t177])) === 255);
if ($t178) { break 1; }
do {
do {
$t179 = $l1 + 52; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$l4 = unpack('V', $__astroCompiler_M, $t179)[1];
$t180 = $l4 + 8; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$l3 = unpack('V', $__astroCompiler_M, $t180)[1];
$t181 = $l3 + 16; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$l1 = unpack('V', $__astroCompiler_M, $t181)[1];
$t182 = ($l1 < 12);
if ($t182) { break 1; }
$l1 = (($l1 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t183 = $l3; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$t184 = ($l1 < (unpack('V', $__astroCompiler_M, $t183)[1]));
if ($t184) { break 1; }
$t185 = $l3 + 16; $t186 = $l1; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$__astroCompiler_M[$t185] = chr($t186 & 255); $__astroCompiler_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroCompiler_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroCompiler_M[$t185 + 3] = chr(($t186 >> 24) & 255);
break 2;
} while (false);
$t187 = C7214::f7214($l4, 4, 12);
$l1 = $t187;
$t188 = ($l1 === 0);
if ($t188) { break 3; }
} while (false);
$t189 = $l2 + 60; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$t190 = $l1 + 8; $t191 = unpack('V', $__astroCompiler_M, $t189)[1]; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
$__astroCompiler_M[$t190] = chr($t191 & 255); $__astroCompiler_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroCompiler_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroCompiler_M[$t190 + 3] = chr(($t191 >> 24) & 255);
$t192 = $l2 + 52; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
$t193 = $l1; $t194 = unpack('P', $__astroCompiler_M, $t192)[1]; if ($t193 < 0 || $t193 + 8 > $__astroCompiler_N) __oob($t193);
__st64($__astroCompiler_M, $t193, $t194);
$l3 = 1;
break 4;
} while (false);
C6952::f6952(($l2 + 24) & 0xFFFFFFFF, $l1, $l3);
$t195 = $l2 + 24; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$l4 = unpack('V', $__astroCompiler_M, $t195)[1];
do {
do {
$t196 = $l2 + 49; if ($t196 < 0 || $t196 + 1 > $__astroCompiler_N) __oob($t196);
$l6 = ord($__astroCompiler_M[$t196]);
$t197 = ($l6 === 255);
if ($t197) { break 1; }
$t198 = $l2 + 41; if ($t198 < 0 || $t198 + 8 > $__astroCompiler_N) __oob($t198);
$t199 = $l2 + 77; $t200 = unpack('P', $__astroCompiler_M, $t198)[1]; if ($t199 < 0 || $t199 + 8 > $__astroCompiler_N) __oob($t199);
__st64($__astroCompiler_M, $t199, $t200);
$t201 = $l2 + 36; if ($t201 < 0 || $t201 + 8 > $__astroCompiler_N) __oob($t201);
$t202 = $l2 + 72; $t203 = unpack('P', $__astroCompiler_M, $t201)[1]; if ($t202 < 0 || $t202 + 8 > $__astroCompiler_N) __oob($t202);
__st64($__astroCompiler_M, $t202, $t203);
$t204 = $l2 + 28; if ($t204 < 0 || $t204 + 8 > $__astroCompiler_N) __oob($t204);
$t205 = $l2 + 64; $t206 = unpack('P', $__astroCompiler_M, $t204)[1]; if ($t205 < 0 || $t205 + 8 > $__astroCompiler_N) __oob($t205);
__st64($__astroCompiler_M, $t205, $t206);
do {
$t207 = ($l6 === 2);
if ($t207) { break 1; }
$t208 = $l2 + 50; if ($t208 < 0 || $t208 + 2 > $__astroCompiler_N) __oob($t208);
$l9 = (ord($__astroCompiler_M[$t208]) | (ord($__astroCompiler_M[$t208 + 1]) << 8));
do {
do {
$t209 = $l1 + 52; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
$l5 = unpack('V', $__astroCompiler_M, $t209)[1];
$t210 = $l5 + 8; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$l3 = unpack('V', $__astroCompiler_M, $t210)[1];
$t211 = $l3 + 16; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$l1 = unpack('V', $__astroCompiler_M, $t211)[1];
$t212 = ($l1 < 28);
if ($t212) { break 1; }
$l1 = (($l1 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t213 = $l3; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$t214 = ($l1 < (unpack('V', $__astroCompiler_M, $t213)[1]));
if ($t214) { break 1; }
$t215 = $l3 + 16; $t216 = $l1; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$__astroCompiler_M[$t215] = chr($t216 & 255); $__astroCompiler_M[$t215 + 1] = chr(($t216 >> 8) & 255); $__astroCompiler_M[$t215 + 2] = chr(($t216 >> 16) & 255); $__astroCompiler_M[$t215 + 3] = chr(($t216 >> 24) & 255);
break 2;
} while (false);
$t217 = C7214::f7214($l5, 4, 28);
$l1 = $t217;
$t218 = ($l1 === 0);
if ($t218) { break 5; }
} while (false);
$t219 = $l1; $t220 = $l4; if ($t219 < 0 || $t219 + 4 > $__astroCompiler_N) __oob($t219);
$__astroCompiler_M[$t219] = chr($t220 & 255); $__astroCompiler_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroCompiler_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroCompiler_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$t221 = $l2 + 64; if ($t221 < 0 || $t221 + 8 > $__astroCompiler_N) __oob($t221);
$t222 = $l1 + 4; $t223 = unpack('P', $__astroCompiler_M, $t221)[1]; if ($t222 < 0 || $t222 + 8 > $__astroCompiler_N) __oob($t222);
__st64($__astroCompiler_M, $t222, $t223);
$t224 = $l2 + 72; if ($t224 < 0 || $t224 + 8 > $__astroCompiler_N) __oob($t224);
$t225 = $l1 + 12; $t226 = unpack('P', $__astroCompiler_M, $t224)[1]; if ($t225 < 0 || $t225 + 8 > $__astroCompiler_N) __oob($t225);
__st64($__astroCompiler_M, $t225, $t226);
$t227 = $l2 + 77; if ($t227 < 0 || $t227 + 8 > $__astroCompiler_N) __oob($t227);
$t228 = $l1 + 17; $t229 = unpack('P', $__astroCompiler_M, $t227)[1]; if ($t228 < 0 || $t228 + 8 > $__astroCompiler_N) __oob($t228);
__st64($__astroCompiler_M, $t228, $t229);
$t230 = $l1 + 26; $t231 = $l9; if ($t230 < 0 || $t230 + 2 > $__astroCompiler_N) __oob($t230);
$__astroCompiler_M[$t230] = chr($t231 & 255); $__astroCompiler_M[$t230 + 1] = chr(($t231 >> 8) & 255);
$t232 = $l1 + 25; $t233 = $l6; if ($t232 < 0 || $t232 + 1 > $__astroCompiler_N) __oob($t232);
$__astroCompiler_M[$t232] = chr($t233 & 255);
$l3 = 2;
break 6;
} while (false);
C6953::f6953(($l2 + 24) & 0xFFFFFFFF, $l1, $l3);
$t234 = $l2 + 24; if ($t234 < 0 || $t234 + 4 > $__astroCompiler_N) __oob($t234);
$l4 = unpack('V', $__astroCompiler_M, $t234)[1];
$t235 = $l2 + 36; if ($t235 < 0 || $t235 + 1 > $__astroCompiler_N) __oob($t235);
$l6 = ord($__astroCompiler_M[$t235]);
$t236 = ($l6 === 254);
if ($t236) { break 1; }
$t237 = $l2 + 37; if ($t237 < 0 || $t237 + 2 > $__astroCompiler_N) __oob($t237);
$t238 = $l2 + 92; $t239 = (ord($__astroCompiler_M[$t237]) | (ord($__astroCompiler_M[$t237 + 1]) << 8)); if ($t238 < 0 || $t238 + 2 > $__astroCompiler_N) __oob($t238);
$__astroCompiler_M[$t238] = chr($t239 & 255); $__astroCompiler_M[$t238 + 1] = chr(($t239 >> 8) & 255);
$t240 = $l2 + 39; if ($t240 < 0 || $t240 + 1 > $__astroCompiler_N) __oob($t240);
$t241 = $l2 + 94; $t242 = ord($__astroCompiler_M[$t240]); if ($t241 < 0 || $t241 + 1 > $__astroCompiler_N) __oob($t241);
$__astroCompiler_M[$t241] = chr($t242 & 255);
$t243 = ($l6 === 255);
if ($t243) { break 2; }
$t244 = $l2 + 28; if ($t244 < 0 || $t244 + 8 > $__astroCompiler_N) __oob($t244);
$l10 = unpack('P', $__astroCompiler_M, $t244)[1];
do {
do {
$t245 = $l1 + 52; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$l9 = unpack('V', $__astroCompiler_M, $t245)[1];
$t246 = $l9 + 8; if ($t246 < 0 || $t246 + 4 > $__astroCompiler_N) __oob($t246);
$l3 = unpack('V', $__astroCompiler_M, $t246)[1];
$t247 = $l3 + 16; if ($t247 < 0 || $t247 + 4 > $__astroCompiler_N) __oob($t247);
$l1 = unpack('V', $__astroCompiler_M, $t247)[1];
$t248 = ($l1 < 16);
if ($t248) { break 1; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t249 = $l3; if ($t249 < 0 || $t249 + 4 > $__astroCompiler_N) __oob($t249);
$t250 = ($l1 < (unpack('V', $__astroCompiler_M, $t249)[1]));
if ($t250) { break 1; }
$t251 = $l3 + 16; $t252 = $l1; if ($t251 < 0 || $t251 + 4 > $__astroCompiler_N) __oob($t251);
$__astroCompiler_M[$t251] = chr($t252 & 255); $__astroCompiler_M[$t251 + 1] = chr(($t252 >> 8) & 255); $__astroCompiler_M[$t251 + 2] = chr(($t252 >> 16) & 255); $__astroCompiler_M[$t251 + 3] = chr(($t252 >> 24) & 255);
break 2;
} while (false);
$t253 = C7214::f7214($l9, 4, 16);
$l1 = $t253;
$t254 = ($l1 === 0);
if ($t254) { break 4; }
} while (false);
$t255 = $l1 + 12; $t256 = $l6; if ($t255 < 0 || $t255 + 1 > $__astroCompiler_N) __oob($t255);
$__astroCompiler_M[$t255] = chr($t256 & 255);
$t257 = $l1 + 4; $t258 = $l10; if ($t257 < 0 || $t257 + 8 > $__astroCompiler_N) __oob($t257);
__st64($__astroCompiler_M, $t257, $t258);
$t259 = $l1; $t260 = $l4; if ($t259 < 0 || $t259 + 4 > $__astroCompiler_N) __oob($t259);
$__astroCompiler_M[$t259] = chr($t260 & 255); $__astroCompiler_M[$t259 + 1] = chr(($t260 >> 8) & 255); $__astroCompiler_M[$t259 + 2] = chr(($t260 >> 16) & 255); $__astroCompiler_M[$t259 + 3] = chr(($t260 >> 24) & 255);
$t261 = $l2 + 92; if ($t261 < 0 || $t261 + 2 > $__astroCompiler_N) __oob($t261);
$t262 = $l1 + 13; $t263 = (ord($__astroCompiler_M[$t261]) | (ord($__astroCompiler_M[$t261 + 1]) << 8)); if ($t262 < 0 || $t262 + 2 > $__astroCompiler_N) __oob($t262);
$__astroCompiler_M[$t262] = chr($t263 & 255); $__astroCompiler_M[$t262 + 1] = chr(($t263 >> 8) & 255);
$t264 = $l2 + 94; if ($t264 < 0 || $t264 + 1 > $__astroCompiler_N) __oob($t264);
$t265 = $l1 + 15; $t266 = ord($__astroCompiler_M[$t264]); if ($t265 < 0 || $t265 + 1 > $__astroCompiler_N) __oob($t265);
$__astroCompiler_M[$t265] = chr($t266 & 255);
break 4;
} while (false);
$t267 = $l0; $t268 = 254; if ($t267 < 0 || $t267 + 1 > $__astroCompiler_N) __oob($t267);
$__astroCompiler_M[$t267] = chr($t268 & 255);
$t269 = $l0 + 4; $t270 = $l4; if ($t269 < 0 || $t269 + 4 > $__astroCompiler_N) __oob($t269);
$__astroCompiler_M[$t269] = chr($t270 & 255); $__astroCompiler_M[$t269 + 1] = chr(($t270 >> 8) & 255); $__astroCompiler_M[$t269 + 2] = chr(($t270 >> 16) & 255); $__astroCompiler_M[$t269 + 3] = chr(($t270 >> 24) & 255);
break 5;
} while (false);
$t271 = $l1 + 56; if ($t271 < 0 || $t271 + 4 > $__astroCompiler_N) __oob($t271);
$l4 = unpack('V', $__astroCompiler_M, $t271)[1];
$t272 = $l1 + 24; if ($t272 < 0 || $t272 + 4 > $__astroCompiler_N) __oob($t272);
$l1 = unpack('V', $__astroCompiler_M, $t272)[1];
$t273 = $l2 + 68; $t274 = 10; if ($t273 < 0 || $t273 + 4 > $__astroCompiler_N) __oob($t273);
$__astroCompiler_M[$t273] = chr($t274 & 255); $__astroCompiler_M[$t273 + 1] = chr(($t274 >> 8) & 255); $__astroCompiler_M[$t273 + 2] = chr(($t274 >> 16) & 255); $__astroCompiler_M[$t273 + 3] = chr(($t274 >> 24) & 255);
$t275 = $l2 + 64; $t276 = 1161884; if ($t275 < 0 || $t275 + 4 > $__astroCompiler_N) __oob($t275);
$__astroCompiler_M[$t275] = chr($t276 & 255); $__astroCompiler_M[$t275 + 1] = chr(($t276 >> 8) & 255); $__astroCompiler_M[$t275 + 2] = chr(($t276 >> 16) & 255); $__astroCompiler_M[$t275 + 3] = chr(($t276 >> 24) & 255);
C6940::f6940(($l2 + 24) & 0xFFFFFFFF, 1074149, ($l2 + 64) & 0xFFFFFFFF);
$t277 = C6881::f6881(($l2 + 24) & 0xFFFFFFFF);
$t278 = C6877::f6877($t277, ($l4 + $l3) & 0xFFFFFFFF, ($l4 + $l1) & 0xFFFFFFFF);
$t279 = C6882::f6882($t278, 1162097, 71);
$l1 = $t279;
$t280 = $l0; $t281 = 254; if ($t280 < 0 || $t280 + 1 > $__astroCompiler_N) __oob($t280);
$__astroCompiler_M[$t280] = chr($t281 & 255);
$t282 = $l0 + 4; $t283 = $l1; if ($t282 < 0 || $t282 + 4 > $__astroCompiler_N) __oob($t282);
$__astroCompiler_M[$t282] = chr($t283 & 255); $__astroCompiler_M[$t282 + 1] = chr(($t283 >> 8) & 255); $__astroCompiler_M[$t282 + 2] = chr(($t283 >> 16) & 255); $__astroCompiler_M[$t282 + 3] = chr(($t283 >> 24) & 255);
break 4;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 3;
} while (false);
$t284 = $l0 + 4; $t285 = $l1; if ($t284 < 0 || $t284 + 4 > $__astroCompiler_N) __oob($t284);
$__astroCompiler_M[$t284] = chr($t285 & 255); $__astroCompiler_M[$t284 + 1] = chr(($t285 >> 8) & 255); $__astroCompiler_M[$t284 + 2] = chr(($t285 >> 16) & 255); $__astroCompiler_M[$t284 + 3] = chr(($t285 >> 24) & 255);
$t286 = $l0; $t287 = $l3; if ($t286 < 0 || $t286 + 1 > $__astroCompiler_N) __oob($t286);
$__astroCompiler_M[$t286] = chr($t287 & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
