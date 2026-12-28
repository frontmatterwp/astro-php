<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3058 {
public static function f3058($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l6 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l7 = ord($__astroCompiler_M[$t0]);
$t1 = ($l7 + 4294967291) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } else { break 1; }
} while (false);
do {
$t2 = ($l7 + 4294967232) & 0xFFFFFFFF;
if ($t2 === 0) { break 5; } elseif ($t2 === 1) { break 1; } else { break 4; }
} while (false);
$t3 = $l0; $t4 = 255; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255);
break 10;
} while (false);
$t5 = $l5 + 352; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l1 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C1105::f1105(($l6 + 72) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1], unpack('V', $__astroCompiler_M, $t9)[1], unpack('V', $__astroCompiler_M, $t10)[1]);
$t11 = $l6 + 76; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 4; $t13 = unpack('V', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = 5; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
break 9;
} while (false);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l7 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = C6154::f6154($l7);
$t18 = $t17;
if ($t18) { break 3; }
} while (false);
$t19 = C2639::f2639($l1);
$l1 = $t19;
$t20 = $l1;
if ($t20) { break 3; }
$t21 = $l0; $t22 = 255; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
break 7;
} while (false);
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l1 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l1 + 8; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l6 + 120; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l1 + 16; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l6 + 128; $t29 = unpack('V', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l5 + 352; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l1 + 4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
C1106::f1106(($l6 + 64) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t30)[1], unpack('V', $__astroCompiler_M, $t31)[1], unpack('V', $__astroCompiler_M, $t32)[1], ($l6 + 120) & 0xFFFFFFFF);
$t33 = $l6 + 68; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l0 + 4; $t35 = unpack('V', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0; $t37 = 5; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255);
break 6;
} while (false);
$t38 = $l5 + 352; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l5 = unpack('V', $__astroCompiler_M, $t38)[1];
C5931::f5931(($l6 + 80) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
$t39 = $l6 + 84; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = ((unpack('V', $__astroCompiler_M, $t39)[1]) === 0);
if ($t40) { break 2; }
$t41 = $l6 + 80; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
C3059::f3059(($l6 + 120) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t41)[1]);
do {
do {
$t42 = $l5 + 8; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l4 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l4 + 16; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l1 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = ($l1 < 32);
if ($t44) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t45 = $l4; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = ($l1 < (unpack('V', $__astroCompiler_M, $t45)[1]));
if ($t46) { break 1; }
$t47 = $l4 + 16; $t48 = $l1; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
break 2;
} while (false);
$t49 = C7214::f7214($l5, 4, 32);
$l1 = $t49;
$t50 = ($l1 === 0);
if ($t50) { break 4; }
} while (false);
$t51 = $l6 + 144; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l1 + 24; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l6 + 136; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l1 + 16; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l6 + 128; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l1 + 8; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l6 + 120; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l1; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l6 + 116; $t64 = $l5; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l6 + 108; $t66 = 4294967297; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l6 + 104; $t68 = $l1; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l6 + 132; $t70 = $l5; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l6 + 128; $t72 = 0; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l6 + 120; $t74 = 4; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l7; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = $l7 + 4; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = C2778::f2778($l5, unpack('V', $__astroCompiler_M, $t75)[1], unpack('V', $__astroCompiler_M, $t76)[1], ($l6 + 104) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF);
$t78 = $l0 + 4; $t79 = $t77; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l0; $t81 = 6; if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255);
break 5;
} while (false);
do {
do {
$t82 = $l1; if ($t82 < 0 || $t82 + 1 > $__astroCompiler_N) __oob($t82);
$t83 = ((ord($__astroCompiler_M[$t82])) < 6);
if ($t83) { break 1; }
$t84 = $l3; $t85 = 0; if ($t84 < 0 || $t84 + 1 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255);
$t86 = $l1; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$t87 = ((ord($__astroCompiler_M[$t86])) !== 7);
if ($t87) { break 2; }
$t88 = $l1 + 4; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
C1090::f1090(($l6 + 120) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t88)[1], $l5);
C3424::f3424(($l6 + 88) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF);
$t89 = $l6 + 88; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = ((unpack('V', $__astroCompiler_M, $t89)[1]) === 0);
if ($t90) { break 2; }
C1075::f1075(($l6 + 56) & 0xFFFFFFFF, ($l6 + 88) & 0xFFFFFFFF, $l5);
$t91 = $l6 + 60; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 4; $t93 = unpack('V', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l0; $t95 = 7; if ($t94 < 0 || $t94 + 1 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255);
break 6;
} while (false);
C6306::f6306(($l6 + 24) & 0xFFFFFFFF, $l1);
$t96 = $l6 + 28; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l7 = unpack('V', $__astroCompiler_M, $t96)[1];
$t97 = $l6 + 24; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$l4 = unpack('V', $__astroCompiler_M, $t97)[1];
C2443::f2443(($l6 + 120) & 0xFFFFFFFF, $l1, 1);
$t98 = $l6 + 120; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$t99 = ((unpack('V', $__astroCompiler_M, $t98)[1]) === 4294967294);
if ($t99) { break 4; }
$t100 = $l6 + 128; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$t101 = $l6 + 112; $t102 = unpack('V', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l6 + 120; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$l9 = unpack('P', $__astroCompiler_M, $t103)[1];
$t104 = $l6 + 104; $t105 = $l9; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
$t106 = $l5 + 352; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l1 = unpack('V', $__astroCompiler_M, $t106)[1];
do {
do {
$t107 = ((($l9 & 0xFFFFFFFF)) === 4294967295);
if ($t107) { break 1; }
$t108 = $l6 + 108; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$t109 = $l6 + 112; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
C2474::f2474(($l6 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t108)[1], unpack('V', $__astroCompiler_M, $t109)[1], $l1);
$t110 = $l6 + 20; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l5 = unpack('V', $__astroCompiler_M, $t110)[1];
$t111 = $l6 + 16; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l3 = unpack('V', $__astroCompiler_M, $t111)[1];
break 2;
} while (false);
$t112 = $l6 + 112; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$l5 = unpack('V', $__astroCompiler_M, $t112)[1];
$t113 = $l6 + 108; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$l3 = unpack('V', $__astroCompiler_M, $t113)[1];
} while (false);
C1105::f1105(($l6 + 8) & 0xFFFFFFFF, $l1, $l4, $l7, $l3, $l5);
$t114 = $l6 + 12; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$t115 = $l0 + 4; $t116 = unpack('V', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l0; $t118 = 5; if ($t117 < 0 || $t117 + 1 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255);
C1510::f1510(($l6 + 104) & 0xFFFFFFFF);
break 5;
} while (false);
$t119 = $l4; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$t120 = $l4 + 4; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
C1016::f1016(($l6 + 104) & 0xFFFFFFFF, $l5, $l1, unpack('V', $__astroCompiler_M, $t119)[1], unpack('V', $__astroCompiler_M, $t120)[1]);
C1074::f1074(($l6 + 48) & 0xFFFFFFFF, ($l6 + 104) & 0xFFFFFFFF, $l5);
$t121 = $l6 + 52; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$l7 = unpack('V', $__astroCompiler_M, $t121)[1];
C1075::f1075(($l6 + 40) & 0xFFFFFFFF, ($l6 + 104) & 0xFFFFFFFF, $l5);
$t122 = $l1 + 4; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l3 = unpack('V', $__astroCompiler_M, $t122)[1];
$t123 = $l6 + 44; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$t124 = $l1 + 4; $t125 = unpack('V', $__astroCompiler_M, $t123)[1]; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l1; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l8 = unpack('V', $__astroCompiler_M, $t126)[1];
$t127 = $l1; $t128 = 7; if ($t127 < 0 || $t127 + 1 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255);
$t129 = $l6 + 120; $t130 = 0; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
__st64($__astroCompiler_M, $t129, $t130);
$t131 = $l6 + 128; $t132 = 0; if ($t131 < 0 || $t131 + 1 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255);
$t133 = $l6 + 153; $t134 = 0; if ($t133 < 0 || $t133 + 1 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255);
$t135 = $l6 + 148; $t136 = 4294967295; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255); $__astroCompiler_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroCompiler_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroCompiler_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l6 + 144; $t138 = $l3; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255); $__astroCompiler_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroCompiler_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroCompiler_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$t139 = $l6 + 140; $t140 = $l8; if ($t139 < 0 || $t139 + 1 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255);
$t141 = $l6 + 136; $t142 = 0; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255); $__astroCompiler_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroCompiler_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroCompiler_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l6 + 132; $t144 = $l7; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l4 + 8; if ($t145 < 0 || $t145 + 1 > $__astroCompiler_N) __oob($t145);
$t146 = $l6 + 152; $t147 = ord($__astroCompiler_M[$t145]); if ($t146 < 0 || $t146 + 1 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255);
C2912::f2912($l2, ($l6 + 120) & 0xFFFFFFFF);
C1075::f1075(($l6 + 32) & 0xFFFFFFFF, ($l6 + 104) & 0xFFFFFFFF, $l5);
$t148 = $l6 + 36; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$t149 = $l0 + 4; $t150 = unpack('V', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$__astroCompiler_M[$t149] = chr($t150 & 255); $__astroCompiler_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroCompiler_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroCompiler_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l0; $t152 = 7; if ($t151 < 0 || $t151 + 1 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255);
break 4;
} while (false);
C11779::f11779(0, 0, 1101676);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1101692);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l6 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
