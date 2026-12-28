<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6979 {
public static function f6979($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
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
do {
do {
do {
do {
do {
$t1 = C6920::f6920($l1, 91);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l1 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 24; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
$t5 = C6920::f6920($l1, 92);
$t6 = $t5;
if ($t6) { break 1; }
$t7 = $l1 + 24; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
break 4;
} while (false);
C6951::f6951(($l2 + 68) & 0xFFFFFFFF, $l1, $l4);
do {
$t8 = $l2 + 76; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) === 255);
if ($t9) { break 1; }
do {
do {
$t10 = $l1 + 52; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l1 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l5 + 16; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l3 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l3 < 12);
if ($t13) { break 1; }
$l3 = (($l3 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t14 = $l5; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ($l3 < (unpack('V', $__astroCompiler_M, $t14)[1]));
if ($t15) { break 1; }
$t16 = $l5 + 16; $t17 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 2;
} while (false);
$t18 = C7214::f7214($l1, 4, 12);
$l3 = $t18;
$t19 = ($l3 === 0);
if ($t19) { break 12; }
} while (false);
$t20 = $l2 + 76; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l3 + 8; $t22 = unpack('V', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l2 + 68; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l3; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$l5 = 1;
break 16;
} while (false);
C6952::f6952(($l2 + 28) & 0xFFFFFFFF, $l1, $l4);
$t26 = $l2 + 28; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l6 = unpack('V', $__astroCompiler_M, $t26)[1];
do {
$t27 = $l2 + 53; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$l5 = ord($__astroCompiler_M[$t27]);
$t28 = ($l5 !== 255);
if ($t28) { break 1; }
$l5 = 254;
$l3 = $l6;
break 6;
} while (false);
$t29 = $l2 + 45; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l2 + 93; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l2 + 40; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l2 + 88; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l2 + 32; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l2 + 80; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = ($l5 === 2);
if ($t38) { break 2; }
$t39 = $l2 + 54; if ($t39 < 0 || $t39 + 2 > $__astroCompiler_N) __oob($t39);
$l7 = (ord($__astroCompiler_M[$t39]) | (ord($__astroCompiler_M[$t39 + 1]) << 8));
do {
do {
$t40 = $l1 + 52; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l8 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l8 + 8; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l1 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l1 + 16; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l3 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = ($l3 < 28);
if ($t43) { break 1; }
$l3 = (($l3 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t44 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = ($l3 < (unpack('V', $__astroCompiler_M, $t44)[1]));
if ($t45) { break 1; }
$t46 = $l1 + 16; $t47 = $l3; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
break 2;
} while (false);
$t48 = C7214::f7214($l8, 4, 28);
$l3 = $t48;
$t49 = ($l3 === 0);
if ($t49) { break 11; }
} while (false);
$t50 = $l3; $t51 = $l6; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l2 + 80; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l3 + 4; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l2 + 88; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$t56 = $l3 + 12; $t57 = unpack('P', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$t58 = $l2 + 93; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
$t59 = $l3 + 17; $t60 = unpack('P', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
$t61 = $l3 + 26; $t62 = $l7; if ($t61 < 0 || $t61 + 2 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255);
$t63 = $l3 + 25; $t64 = $l5; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255);
$l5 = 2;
break 5;
} while (false);
$t65 = C6920::f6920($l1, 94);
$l6 = $t65;
C6975::f6975(($l2 + 28) & 0xFFFFFFFF, $l1);
$t66 = $l2 + 32; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l5 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l2 + 28; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$l7 = ord($__astroCompiler_M[$t67]);
$t68 = ($l7 === 255);
if ($t68) { break 12; }
$t69 = $l2 + 44; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l8 = unpack('V', $__astroCompiler_M, $t69)[1];
$t70 = $l2 + 64; $t71 = $l8; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l2 + 36; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$l14 = unpack('P', $__astroCompiler_M, $t72)[1];
$t73 = $l2 + 56; $t74 = $l14; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l2 + 28; $t76 = $l5; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l2 + 32; $t78 = $l14; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l2 + 40; $t80 = $l8; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
do {
$t81 = C6920::f6920($l1, 93);
$t82 = $t81;
if ($t82) { break 1; }
$l5 = 254;
$t83 = $l1 + 56; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l6 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = $l1 + 24; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$t85 = C6949::f6949(($l6 + $l3) & 0xFFFFFFFF, ($l6 + (unpack('V', $__astroCompiler_M, $t84)[1])) & 0xFFFFFFFF, 1161583, 12);
$l3 = $t85;
break 5;
} while (false);
$t86 = $l1 + 56; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$l8 = unpack('V', $__astroCompiler_M, $t86)[1];
$t87 = $l1 + 24; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l9 = ($l8 + (unpack('V', $__astroCompiler_M, $t87)[1])) & 0xFFFFFFFF;
$l8 = ($l8 + $l3) & 0xFFFFFFFF;
$t88 = C6981::f6981($l7, ($l2 + 28) & 0xFFFFFFFF);
$l4 = $t88;
$t89 = $l6 & $l4;
if ($t89) { break 3; }
do {
do {
$t90 = $l1 + 52; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$l10 = unpack('V', $__astroCompiler_M, $t90)[1];
$t91 = $l10 + 8; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$l1 = unpack('V', $__astroCompiler_M, $t91)[1];
$t92 = $l1 + 16; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l3 = unpack('V', $__astroCompiler_M, $t92)[1];
$t93 = ($l3 < 28);
if ($t93) { break 1; }
$l3 = (($l3 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t94 = $l1; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$t95 = ($l3 < (unpack('V', $__astroCompiler_M, $t94)[1]));
if ($t95) { break 1; }
$t96 = $l1 + 16; $t97 = $l3; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
break 2;
} while (false);
$t98 = C7214::f7214($l10, 4, 28);
$l3 = $t98;
$t99 = ($l3 === 0);
if ($t99) { break 10; }
} while (false);
$t100 = $l3 + 8; $t101 = $l5; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l3 + 4; $t103 = $l9; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l3; $t105 = $l8; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l2 + 56; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
$t107 = $l3 + 12; $t108 = unpack('P', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
$t109 = $l2 + 64; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$t110 = $l3 + 20; $t111 = unpack('V', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l3 + 26; $t113 = $l7; if ($t112 < 0 || $t112 + 1 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255);
$t114 = $l3 + 25; $t115 = $l4; if ($t114 < 0 || $t114 + 1 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255);
$t116 = $l3 + 24; $t117 = $l6; if ($t116 < 0 || $t116 + 1 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255);
$l5 = 4;
break 4;
} while (false);
$t118 = $l1 + 24; $t119 = $l4; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l1 + 20; $t121 = $l3; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
} while (false);
$t122 = C6946::f6946($l1, 92, 113, 123);
$t123 = $t122;
if ($t123) { break 3; }
C6982::f6982(($l2 + 28) & 0xFFFFFFFF, $l1);
$t124 = $l2 + 28; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l5 = unpack('V', $__astroCompiler_M, $t124)[1];
$t125 = $l2 + 40; if ($t125 < 0 || $t125 + 1 > $__astroCompiler_N) __oob($t125);
$l6 = ord($__astroCompiler_M[$t125]);
$t126 = ($l6 !== 254);
if ($t126) { break 4; }
$t127 = $l0; $t128 = 254; if ($t127 < 0 || $t127 + 1 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255);
$t129 = $l0 + 4; $t130 = $l5; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
break 13;
} while (false);
$t131 = $l2 + 124; $t132 = 10; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l2 + 120; $t134 = 1161884; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
C6940::f6940(($l2 + 140) & 0xFFFFFFFF, 1051071, ($l2 + 120) & 0xFFFFFFFF);
$l5 = 254;
$t135 = C6881::f6881(($l2 + 140) & 0xFFFFFFFF);
$t136 = C6877::f6877($t135, $l8, $l9);
$t137 = C6882::f6882($t136, 1163603, 74);
$l3 = $t137;
} while (false);
$t138 = ($l5 !== 254);
if ($t138) { break 10; }
break 9;
} while (false);
$t139 = $l2 + 112; $t140 = 0; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255); $__astroCompiler_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroCompiler_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroCompiler_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l2 + 104; $t142 = 4; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
__st64($__astroCompiler_M, $t141, $t142);
$t143 = $l1 + 52; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$t144 = $l2 + 116; $t145 = unpack('V', $__astroCompiler_M, $t143)[1]; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255); $__astroCompiler_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroCompiler_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroCompiler_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$l7 = ($l2 + 41) & 0xFFFFFFFF;
$l11 = ((($l2 + 104) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l10 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t146 = $l1 + 24; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$l12 = unpack('V', $__astroCompiler_M, $t146)[1];
$t147 = $l2 + 148; $t148 = 0; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l2 + 140; $t150 = 4; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__st64($__astroCompiler_M, $t149, $t150);
$t151 = $l1 + 52; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$t152 = $l2 + 152; $t153 = unpack('V', $__astroCompiler_M, $t151)[1]; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$__astroCompiler_M[$t152] = chr($t153 & 255); $__astroCompiler_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroCompiler_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroCompiler_M[$t152 + 3] = chr(($t153 >> 24) & 255);
$l9 = 4;
$l3 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C6982::f6982(($l2 + 28) & 0xFFFFFFFF, $l1);
$t154 = $l2 + 28; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$l8 = unpack('V', $__astroCompiler_M, $t154)[1];
$t155 = $l2 + 40; if ($t155 < 0 || $t155 + 1 > $__astroCompiler_N) __oob($t155);
$l6 = ord($__astroCompiler_M[$t155]);
$t156 = ($l6 === 254);
if ($t156) { break 4; }
$t157 = $l7; if ($t157 < 0 || $t157 + 2 > $__astroCompiler_N) __oob($t157);
$t158 = $l2 + 156; $t159 = (ord($__astroCompiler_M[$t157]) | (ord($__astroCompiler_M[$t157 + 1]) << 8)); if ($t158 < 0 || $t158 + 2 > $__astroCompiler_N) __oob($t158);
$__astroCompiler_M[$t158] = chr($t159 & 255); $__astroCompiler_M[$t158 + 1] = chr(($t159 >> 8) & 255);
$t160 = $l7 + 2; if ($t160 < 0 || $t160 + 1 > $__astroCompiler_N) __oob($t160);
$t161 = $l2 + 158; $t162 = ord($__astroCompiler_M[$t160]); if ($t161 < 0 || $t161 + 1 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255);
do {
$t163 = ($l6 === 255);
if ($t163) { break 1; }
$t164 = $l2 + 32; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
$l14 = unpack('P', $__astroCompiler_M, $t164)[1];
$t165 = $l2 + 158; if ($t165 < 0 || $t165 + 1 > $__astroCompiler_N) __oob($t165);
$t166 = $l2 + 30; $t167 = ord($__astroCompiler_M[$t165]); if ($t166 < 0 || $t166 + 1 > $__astroCompiler_N) __oob($t166);
$__astroCompiler_M[$t166] = chr($t167 & 255);
$t168 = $l2 + 156; if ($t168 < 0 || $t168 + 2 > $__astroCompiler_N) __oob($t168);
$t169 = $l2 + 28; $t170 = (ord($__astroCompiler_M[$t168]) | (ord($__astroCompiler_M[$t168 + 1]) << 8)); if ($t169 < 0 || $t169 + 2 > $__astroCompiler_N) __oob($t169);
$__astroCompiler_M[$t169] = chr($t170 & 255); $__astroCompiler_M[$t169 + 1] = chr(($t170 >> 8) & 255);
do {
$t171 = $l2 + 148; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$t172 = ($l3 !== (unpack('V', $__astroCompiler_M, $t171)[1]));
if ($t172) { break 1; }
$t173 = C2399::f2399(($l2 + 140) & 0xFFFFFFFF, $l3, 1);
$t174 = (($t173 & 255) !== 2);
if ($t174) { break 9; }
$t175 = $l2 + 140; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$l9 = unpack('V', $__astroCompiler_M, $t175)[1];
$t176 = $l2 + 144; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$l3 = unpack('V', $__astroCompiler_M, $t176)[1];
} while (false);
$l5 = ($l9 + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t177 = $l5 + 12; $t178 = $l6; if ($t177 < 0 || $t177 + 1 > $__astroCompiler_N) __oob($t177);
$__astroCompiler_M[$t177] = chr($t178 & 255);
$t179 = $l5 + 4; $t180 = $l14; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
__st64($__astroCompiler_M, $t179, $t180);
$t181 = $l5; $t182 = $l8; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$__astroCompiler_M[$t181] = chr($t182 & 255); $__astroCompiler_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroCompiler_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroCompiler_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l2 + 28; if ($t183 < 0 || $t183 + 2 > $__astroCompiler_N) __oob($t183);
$t184 = $l5 + 13; $t185 = (ord($__astroCompiler_M[$t183]) | (ord($__astroCompiler_M[$t183 + 1]) << 8)); if ($t184 < 0 || $t184 + 2 > $__astroCompiler_N) __oob($t184);
$__astroCompiler_M[$t184] = chr($t185 & 255); $__astroCompiler_M[$t184 + 1] = chr(($t185 >> 8) & 255);
$t186 = $l2 + 30; if ($t186 < 0 || $t186 + 1 > $__astroCompiler_N) __oob($t186);
$t187 = $l5 + 15; $t188 = ord($__astroCompiler_M[$t186]); if ($t187 < 0 || $t187 + 1 > $__astroCompiler_N) __oob($t187);
$__astroCompiler_M[$t187] = chr($t188 & 255);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t189 = $l2 + 144; $t190 = $l3; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$__astroCompiler_M[$t189] = chr($t190 & 255); $__astroCompiler_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroCompiler_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroCompiler_M[$t189 + 3] = chr(($t190 >> 24) & 255);
continue 2;
} while (false);
break;
}
$t191 = $l2 + 140; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
$t192 = $l2 + 120; $t193 = unpack('P', $__astroCompiler_M, $t191)[1]; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
__st64($__astroCompiler_M, $t192, $t193);
$t194 = $l2 + 148; if ($t194 < 0 || $t194 + 8 > $__astroCompiler_N) __oob($t194);
$t195 = $l2 + 128; $t196 = unpack('P', $__astroCompiler_M, $t194)[1]; if ($t195 < 0 || $t195 + 8 > $__astroCompiler_N) __oob($t195);
__st64($__astroCompiler_M, $t195, $t196);
$t197 = $l1 + 24; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$l8 = unpack('V', $__astroCompiler_M, $t197)[1];
$t198 = $l1 + 56; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$l6 = unpack('V', $__astroCompiler_M, $t198)[1];
do {
$t199 = $l2 + 108; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$l5 = unpack('V', $__astroCompiler_M, $t199)[1];
$t200 = $l2 + 112; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
$t201 = ($l5 !== (unpack('V', $__astroCompiler_M, $t200)[1]));
if ($t201) { break 1; }
$t202 = C4043::f4043(($l2 + 104) & 0xFFFFFFFF, $l5, 1);
$t203 = (($t202 & 255) !== 2);
if ($t203) { break 8; }
$t204 = $l2 + 108; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$l5 = unpack('V', $__astroCompiler_M, $t204)[1];
} while (false);
$l9 = (int)(($l3 !== 1));
$l10 = ($l9) ? 1 : $l10;
$t205 = $l2 + 104; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$l13 = unpack('V', $__astroCompiler_M, $t205)[1];
$l3 = ($l13 + (__mul32($l5, 28))) & 0xFFFFFFFF;
$t206 = $l3 + 4; $t207 = ($l6 + $l8) & 0xFFFFFFFF; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$__astroCompiler_M[$t206] = chr($t207 & 255); $__astroCompiler_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroCompiler_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroCompiler_M[$t206 + 3] = chr(($t207 >> 24) & 255);
$t208 = $l3; $t209 = ($l6 + $l12) & 0xFFFFFFFF; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$__astroCompiler_M[$t208] = chr($t209 & 255); $__astroCompiler_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroCompiler_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroCompiler_M[$t208 + 3] = chr(($t209 >> 24) & 255);
$t210 = $l2 + 120; if ($t210 < 0 || $t210 + 8 > $__astroCompiler_N) __oob($t210);
$t211 = $l3 + 8; $t212 = unpack('P', $__astroCompiler_M, $t210)[1]; if ($t211 < 0 || $t211 + 8 > $__astroCompiler_N) __oob($t211);
__st64($__astroCompiler_M, $t211, $t212);
$t213 = $l2 + 128; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
$t214 = $l3 + 16; $t215 = unpack('P', $__astroCompiler_M, $t213)[1]; if ($t214 < 0 || $t214 + 8 > $__astroCompiler_N) __oob($t214);
__st64($__astroCompiler_M, $t214, $t215);
$t216 = $l3 + 24; $t217 = $l9; if ($t216 < 0 || $t216 + 1 > $__astroCompiler_N) __oob($t216);
$__astroCompiler_M[$t216] = chr($t217 & 255);
$l3 = ($l5 + 1) & 0xFFFFFFFF;
$t218 = $l2 + 108; $t219 = $l3; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$__astroCompiler_M[$t218] = chr($t219 & 255); $__astroCompiler_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroCompiler_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroCompiler_M[$t218 + 3] = chr(($t219 >> 24) & 255);
$t220 = C6920::f6920($l1, 124);
$t221 = $t220;
if ($t221) { continue 1; }
break;
}
$t222 = $l11 + 8; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$t223 = $l2 + 16; $t224 = unpack('V', $__astroCompiler_M, $t222)[1]; if ($t223 < 0 || $t223 + 4 > $__astroCompiler_N) __oob($t223);
$__astroCompiler_M[$t223] = chr($t224 & 255); $__astroCompiler_M[$t223 + 1] = chr(($t224 >> 8) & 255); $__astroCompiler_M[$t223 + 2] = chr(($t224 >> 16) & 255); $__astroCompiler_M[$t223 + 3] = chr(($t224 >> 24) & 255);
$t225 = $l11; if ($t225 < 0 || $t225 + 8 > $__astroCompiler_N) __oob($t225);
$t226 = $l2 + 8; $t227 = unpack('P', $__astroCompiler_M, $t225)[1]; if ($t226 < 0 || $t226 + 8 > $__astroCompiler_N) __oob($t226);
__st64($__astroCompiler_M, $t226, $t227);
$t228 = C6920::f6920($l1, 125);
$l5 = $t228;
$t229 = $l1 + 56; if ($t229 < 0 || $t229 + 4 > $__astroCompiler_N) __oob($t229);
$l6 = unpack('V', $__astroCompiler_M, $t229)[1];
$t230 = $l1 + 24; if ($t230 < 0 || $t230 + 4 > $__astroCompiler_N) __oob($t230);
$l7 = ($l6 + (unpack('V', $__astroCompiler_M, $t230)[1])) & 0xFFFFFFFF;
$l6 = ($l6 + $l4) & 0xFFFFFFFF;
$t231 = $l5;
if ($t231) { break 3; }
$t232 = C6949::f6949($l6, $l7, 1161641, 24);
$l3 = $t232;
$t233 = $l0; $t234 = 254; if ($t233 < 0 || $t233 + 1 > $__astroCompiler_N) __oob($t233);
$__astroCompiler_M[$t233] = chr($t234 & 255);
$t235 = $l0 + 4; $t236 = $l3; if ($t235 < 0 || $t235 + 4 > $__astroCompiler_N) __oob($t235);
$__astroCompiler_M[$t235] = chr($t236 & 255); $__astroCompiler_M[$t235 + 1] = chr(($t236 >> 8) & 255); $__astroCompiler_M[$t235 + 2] = chr(($t236 >> 16) & 255); $__astroCompiler_M[$t235 + 3] = chr(($t236 >> 24) & 255);
break 10;
} while (false);
$t237 = $l2 + 41; if ($t237 < 0 || $t237 + 2 > $__astroCompiler_N) __oob($t237);
$t238 = $l2 + 24; $t239 = (ord($__astroCompiler_M[$t237]) | (ord($__astroCompiler_M[$t237 + 1]) << 8)); if ($t238 < 0 || $t238 + 2 > $__astroCompiler_N) __oob($t238);
$__astroCompiler_M[$t238] = chr($t239 & 255); $__astroCompiler_M[$t238 + 1] = chr(($t239 >> 8) & 255);
$t240 = $l2 + 43; if ($t240 < 0 || $t240 + 1 > $__astroCompiler_N) __oob($t240);
$t241 = $l2 + 26; $t242 = ord($__astroCompiler_M[$t240]); if ($t241 < 0 || $t241 + 1 > $__astroCompiler_N) __oob($t241);
$__astroCompiler_M[$t241] = chr($t242 & 255);
do {
$t243 = ($l6 === 255);
if ($t243) { break 1; }
$t244 = $l2 + 32; if ($t244 < 0 || $t244 + 8 > $__astroCompiler_N) __oob($t244);
$l14 = unpack('P', $__astroCompiler_M, $t244)[1];
do {
do {
$t245 = $l1 + 52; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$l7 = unpack('V', $__astroCompiler_M, $t245)[1];
$t246 = $l7 + 8; if ($t246 < 0 || $t246 + 4 > $__astroCompiler_N) __oob($t246);
$l1 = unpack('V', $__astroCompiler_M, $t246)[1];
$t247 = $l1 + 16; if ($t247 < 0 || $t247 + 4 > $__astroCompiler_N) __oob($t247);
$l3 = unpack('V', $__astroCompiler_M, $t247)[1];
$t248 = ($l3 < 16);
if ($t248) { break 1; }
$l3 = (($l3 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t249 = $l1; if ($t249 < 0 || $t249 + 4 > $__astroCompiler_N) __oob($t249);
$t250 = ($l3 < (unpack('V', $__astroCompiler_M, $t249)[1]));
if ($t250) { break 1; }
$t251 = $l1 + 16; $t252 = $l3; if ($t251 < 0 || $t251 + 4 > $__astroCompiler_N) __oob($t251);
$__astroCompiler_M[$t251] = chr($t252 & 255); $__astroCompiler_M[$t251 + 1] = chr(($t252 >> 8) & 255); $__astroCompiler_M[$t251 + 2] = chr(($t252 >> 16) & 255); $__astroCompiler_M[$t251 + 3] = chr(($t252 >> 24) & 255);
break 2;
} while (false);
$t253 = C7214::f7214($l7, 4, 16);
$l3 = $t253;
$t254 = ($l3 === 0);
if ($t254) { break 5; }
} while (false);
$t255 = $l3 + 12; $t256 = $l6; if ($t255 < 0 || $t255 + 1 > $__astroCompiler_N) __oob($t255);
$__astroCompiler_M[$t255] = chr($t256 & 255);
$t257 = $l3 + 4; $t258 = $l14; if ($t257 < 0 || $t257 + 8 > $__astroCompiler_N) __oob($t257);
__st64($__astroCompiler_M, $t257, $t258);
$t259 = $l3; $t260 = $l5; if ($t259 < 0 || $t259 + 4 > $__astroCompiler_N) __oob($t259);
$__astroCompiler_M[$t259] = chr($t260 & 255); $__astroCompiler_M[$t259 + 1] = chr(($t260 >> 8) & 255); $__astroCompiler_M[$t259 + 2] = chr(($t260 >> 16) & 255); $__astroCompiler_M[$t259 + 3] = chr(($t260 >> 24) & 255);
$t261 = $l2 + 24; if ($t261 < 0 || $t261 + 2 > $__astroCompiler_N) __oob($t261);
$t262 = $l3 + 13; $t263 = (ord($__astroCompiler_M[$t261]) | (ord($__astroCompiler_M[$t261 + 1]) << 8)); if ($t262 < 0 || $t262 + 2 > $__astroCompiler_N) __oob($t262);
$__astroCompiler_M[$t262] = chr($t263 & 255); $__astroCompiler_M[$t262 + 1] = chr(($t263 >> 8) & 255);
$t264 = $l2 + 26; if ($t264 < 0 || $t264 + 1 > $__astroCompiler_N) __oob($t264);
$t265 = $l3 + 15; $t266 = ord($__astroCompiler_M[$t264]); if ($t265 < 0 || $t265 + 1 > $__astroCompiler_N) __oob($t265);
$__astroCompiler_M[$t265] = chr($t266 & 255);
$t267 = $l0 + 4; $t268 = $l3; if ($t267 < 0 || $t267 + 4 > $__astroCompiler_N) __oob($t267);
$__astroCompiler_M[$t267] = chr($t268 & 255); $__astroCompiler_M[$t267 + 1] = chr(($t268 >> 8) & 255); $__astroCompiler_M[$t267 + 2] = chr(($t268 >> 16) & 255); $__astroCompiler_M[$t267 + 3] = chr(($t268 >> 24) & 255);
$t269 = $l0; $t270 = 3; if ($t269 < 0 || $t269 + 1 > $__astroCompiler_N) __oob($t269);
$__astroCompiler_M[$t269] = chr($t270 & 255);
break 10;
} while (false);
$t271 = $l0 + 4; $t272 = 0; if ($t271 < 0 || $t271 + 4 > $__astroCompiler_N) __oob($t271);
$__astroCompiler_M[$t271] = chr($t272 & 255); $__astroCompiler_M[$t271 + 1] = chr(($t272 >> 8) & 255); $__astroCompiler_M[$t271 + 2] = chr(($t272 >> 16) & 255); $__astroCompiler_M[$t271 + 3] = chr(($t272 >> 24) & 255);
$t273 = $l0; $t274 = 255; if ($t273 < 0 || $t273 + 1 > $__astroCompiler_N) __oob($t273);
$__astroCompiler_M[$t273] = chr($t274 & 255);
break 9;
} while (false);
$t275 = $l0; $t276 = 254; if ($t275 < 0 || $t275 + 1 > $__astroCompiler_N) __oob($t275);
$__astroCompiler_M[$t275] = chr($t276 & 255);
$t277 = $l0 + 4; $t278 = $l8; if ($t277 < 0 || $t277 + 4 > $__astroCompiler_N) __oob($t277);
$__astroCompiler_M[$t277] = chr($t278 & 255); $__astroCompiler_M[$t277 + 1] = chr(($t278 >> 8) & 255); $__astroCompiler_M[$t277 + 2] = chr(($t278 >> 16) & 255); $__astroCompiler_M[$t277 + 3] = chr(($t278 >> 24) & 255);
break 8;
} while (false);
do {
do {
$t279 = $l1 + 52; if ($t279 < 0 || $t279 + 4 > $__astroCompiler_N) __oob($t279);
$l8 = unpack('V', $__astroCompiler_M, $t279)[1];
$t280 = $l8 + 8; if ($t280 < 0 || $t280 + 4 > $__astroCompiler_N) __oob($t280);
$l1 = unpack('V', $__astroCompiler_M, $t280)[1];
$t281 = $l1 + 16; if ($t281 < 0 || $t281 + 4 > $__astroCompiler_N) __oob($t281);
$l5 = unpack('V', $__astroCompiler_M, $t281)[1];
$t282 = ($l5 < 28);
if ($t282) { break 1; }
$l5 = (($l5 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t283 = $l1; if ($t283 < 0 || $t283 + 4 > $__astroCompiler_N) __oob($t283);
$t284 = ($l5 < (unpack('V', $__astroCompiler_M, $t283)[1]));
if ($t284) { break 1; }
$t285 = $l1 + 16; $t286 = $l5; if ($t285 < 0 || $t285 + 4 > $__astroCompiler_N) __oob($t285);
$__astroCompiler_M[$t285] = chr($t286 & 255); $__astroCompiler_M[$t285 + 1] = chr(($t286 >> 8) & 255); $__astroCompiler_M[$t285 + 2] = chr(($t286 >> 16) & 255); $__astroCompiler_M[$t285 + 3] = chr(($t286 >> 24) & 255);
break 2;
} while (false);
$t287 = C7214::f7214($l8, 4, 28);
$l5 = $t287;
$t288 = ($l5 === 0);
if ($t288) { break 2; }
} while (false);
$t289 = $l5 + 8; $t290 = $l13; if ($t289 < 0 || $t289 + 4 > $__astroCompiler_N) __oob($t289);
$__astroCompiler_M[$t289] = chr($t290 & 255); $__astroCompiler_M[$t289 + 1] = chr(($t290 >> 8) & 255); $__astroCompiler_M[$t289 + 2] = chr(($t290 >> 16) & 255); $__astroCompiler_M[$t289 + 3] = chr(($t290 >> 24) & 255);
$t291 = $l5 + 4; $t292 = $l7; if ($t291 < 0 || $t291 + 4 > $__astroCompiler_N) __oob($t291);
$__astroCompiler_M[$t291] = chr($t292 & 255); $__astroCompiler_M[$t291 + 1] = chr(($t292 >> 8) & 255); $__astroCompiler_M[$t291 + 2] = chr(($t292 >> 16) & 255); $__astroCompiler_M[$t291 + 3] = chr(($t292 >> 24) & 255);
$t293 = $l5; $t294 = $l6; if ($t293 < 0 || $t293 + 4 > $__astroCompiler_N) __oob($t293);
$__astroCompiler_M[$t293] = chr($t294 & 255); $__astroCompiler_M[$t293 + 1] = chr(($t294 >> 8) & 255); $__astroCompiler_M[$t293 + 2] = chr(($t294 >> 16) & 255); $__astroCompiler_M[$t293 + 3] = chr(($t294 >> 24) & 255);
$t295 = $l2 + 8; if ($t295 < 0 || $t295 + 8 > $__astroCompiler_N) __oob($t295);
$t296 = $l5 + 12; $t297 = unpack('P', $__astroCompiler_M, $t295)[1]; if ($t296 < 0 || $t296 + 8 > $__astroCompiler_N) __oob($t296);
__st64($__astroCompiler_M, $t296, $t297);
$t298 = $l2 + 16; if ($t298 < 0 || $t298 + 4 > $__astroCompiler_N) __oob($t298);
$t299 = $l5 + 20; $t300 = unpack('V', $__astroCompiler_M, $t298)[1]; if ($t299 < 0 || $t299 + 4 > $__astroCompiler_N) __oob($t299);
$__astroCompiler_M[$t299] = chr($t300 & 255); $__astroCompiler_M[$t299 + 1] = chr(($t300 >> 8) & 255); $__astroCompiler_M[$t299 + 2] = chr(($t300 >> 16) & 255); $__astroCompiler_M[$t299 + 3] = chr(($t300 >> 24) & 255);
$t301 = $l5 + 24; $t302 = ($l3) ? $l10 : 1; if ($t301 < 0 || $t301 + 1 > $__astroCompiler_N) __oob($t301);
$__astroCompiler_M[$t301] = chr($t302 & 255);
$t303 = $l0 + 4; $t304 = $l5; if ($t303 < 0 || $t303 + 4 > $__astroCompiler_N) __oob($t303);
$__astroCompiler_M[$t303] = chr($t304 & 255); $__astroCompiler_M[$t303 + 1] = chr(($t304 >> 8) & 255); $__astroCompiler_M[$t303 + 2] = chr(($t304 >> 16) & 255); $__astroCompiler_M[$t303 + 3] = chr(($t304 >> 24) & 255);
$t305 = $l0; $t306 = 5; if ($t305 < 0 || $t305 + 1 > $__astroCompiler_N) __oob($t305);
$__astroCompiler_M[$t305] = chr($t306 & 255);
break 7;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7226::f7226(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7226::f7226(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = $l5;
} while (false);
$t307 = $l0; $t308 = 254; if ($t307 < 0 || $t307 + 1 > $__astroCompiler_N) __oob($t307);
$__astroCompiler_M[$t307] = chr($t308 & 255);
$t309 = $l0 + 4; $t310 = $l3; if ($t309 < 0 || $t309 + 4 > $__astroCompiler_N) __oob($t309);
$__astroCompiler_M[$t309] = chr($t310 & 255); $__astroCompiler_M[$t309 + 1] = chr(($t310 >> 8) & 255); $__astroCompiler_M[$t309 + 2] = chr(($t310 >> 16) & 255); $__astroCompiler_M[$t309 + 3] = chr(($t310 >> 24) & 255);
break 2;
} while (false);
$t311 = $l0 + 4; $t312 = $l3; if ($t311 < 0 || $t311 + 4 > $__astroCompiler_N) __oob($t311);
$__astroCompiler_M[$t311] = chr($t312 & 255); $__astroCompiler_M[$t311 + 1] = chr(($t312 >> 8) & 255); $__astroCompiler_M[$t311 + 2] = chr(($t312 >> 16) & 255); $__astroCompiler_M[$t311 + 3] = chr(($t312 >> 24) & 255);
$t313 = $l0; $t314 = $l5; if ($t313 < 0 || $t313 + 1 > $__astroCompiler_N) __oob($t313);
$__astroCompiler_M[$t313] = chr($t314 & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
