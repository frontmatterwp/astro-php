<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11157 {
public static function f11157($l0, $l1) {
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
$l8 = 0.0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C7511::f7511(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
C11460::f11460(($l2 + 16) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
$t3 = $l2 + 16; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l5 === 4294967295);
if ($t4) { break 1; }
$t5 = $l2 + 32; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 20; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l2 + 24; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 12; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l2 + 40; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 28; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l0 + 8; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 4; $t17 = $l5; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0; $t19 = 4294967295; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 2;
} while (false);
do {
do {
do {
$t20 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = (((($l5 > 1)) ? (($l5 + 4294967294) & 0xFFFFFFFF) : 9) + 4294967289) & 0xFFFFFFFF;
if ($t21 === 0) { break 2; } elseif ($t21 === 1) { break 1; } elseif ($t21 === 2) { break 3; } else { break 1; }
} while (false);
C7582::f7582(($l0 + 4) & 0xFFFFFFFF, $l1);
$t22 = $l0 + 32; $t23 = $l3; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 28; $t25 = $l4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0; $t27 = 4294967295; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
break 3;
} while (false);
$t28 = $l0; $t29 = 4294967294; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l1 + 12; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l0 + 8; $t32 = unpack('g', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
__stb($__astroCompiler_M, $t31, pack('g', $t32));
break 2;
} while (false);
$t33 = $l1 + 16; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l8 = unpack('g', $__astroCompiler_M, $t33)[1];
C244::f244($l2, ($l1 + 8) & 0xFFFFFFFF);
do {
do {
do {
$t34 = $l2; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l6 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l2 + 4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l7 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = C9172::f9172($l6, $l7, 1219848, 2);
$t37 = ($t36 === 0);
if ($t37) { break 1; }
$l5 = 0;
break 2;
} while (false);
do {
$t38 = C9172::f9172($l6, $l7, 1219850, 2);
$t39 = ($t38 === 0);
if ($t39) { break 1; }
$l5 = 1;
break 2;
} while (false);
$l5 = 2;
$t40 = C9172::f9172($l6, $l7, 1219852, 2);
$t41 = $t40;
if ($t41) { break 1; }
do {
$t42 = C9172::f9172($l6, $l7, 1219854, 2);
$t43 = ($t42 === 0);
if ($t43) { break 1; }
$l5 = 3;
break 2;
} while (false);
do {
$t44 = C9172::f9172($l6, $l7, 1219352, 1);
$t45 = ($t44 === 0);
if ($t45) { break 1; }
$l5 = 4;
break 2;
} while (false);
do {
$t46 = C9172::f9172($l6, $l7, 1219856, 2);
$t47 = ($t46 === 0);
if ($t47) { break 1; }
$l5 = 5;
break 2;
} while (false);
do {
$t48 = C9172::f9172($l6, $l7, 1219858, 2);
$t49 = ($t48 === 0);
if ($t49) { break 1; }
$l5 = 6;
break 2;
} while (false);
do {
$t50 = C9172::f9172($l6, $l7, 1219860, 2);
$t51 = ($t50 === 0);
if ($t51) { break 1; }
$l5 = 7;
break 2;
} while (false);
do {
$t52 = C9172::f9172($l6, $l7, 1219862, 3);
$t53 = ($t52 === 0);
if ($t53) { break 1; }
$l5 = 8;
break 2;
} while (false);
do {
$t54 = C9172::f9172($l6, $l7, 1219865, 2);
$t55 = ($t54 === 0);
if ($t55) { break 1; }
$l5 = 9;
break 2;
} while (false);
do {
$t56 = C9172::f9172($l6, $l7, 1219867, 3);
$t57 = ($t56 === 0);
if ($t57) { break 1; }
$l5 = 10;
break 2;
} while (false);
do {
$t58 = C9172::f9172($l6, $l7, 1219870, 2);
$t59 = ($t58 === 0);
if ($t59) { break 1; }
$l5 = 11;
break 2;
} while (false);
do {
$t60 = C9172::f9172($l6, $l7, 1219872, 3);
$t61 = ($t60 === 0);
if ($t61) { break 1; }
$l5 = 12;
break 2;
} while (false);
do {
$t62 = C9172::f9172($l6, $l7, 1219875, 3);
$t63 = ($t62 === 0);
if ($t63) { break 1; }
$l5 = 13;
break 2;
} while (false);
do {
$t64 = C9172::f9172($l6, $l7, 1219878, 4);
$t65 = ($t64 === 0);
if ($t65) { break 1; }
$l5 = 14;
break 2;
} while (false);
do {
$t66 = C9172::f9172($l6, $l7, 1219882, 2);
$t67 = ($t66 === 0);
if ($t67) { break 1; }
$l5 = 15;
break 2;
} while (false);
do {
$t68 = C9172::f9172($l6, $l7, 1219884, 3);
$t69 = ($t68 === 0);
if ($t69) { break 1; }
$l5 = 16;
break 2;
} while (false);
do {
$t70 = C9172::f9172($l6, $l7, 1219887, 2);
$t71 = ($t70 === 0);
if ($t71) { break 1; }
$l5 = 17;
break 2;
} while (false);
do {
$t72 = C9172::f9172($l6, $l7, 1219889, 3);
$t73 = ($t72 === 0);
if ($t73) { break 1; }
$l5 = 18;
break 2;
} while (false);
do {
$t74 = C9172::f9172($l6, $l7, 1219892, 2);
$t75 = ($t74 === 0);
if ($t75) { break 1; }
$l5 = 19;
break 2;
} while (false);
do {
$t76 = C9172::f9172($l6, $l7, 1219894, 3);
$t77 = ($t76 === 0);
if ($t77) { break 1; }
$l5 = 20;
break 2;
} while (false);
do {
$t78 = C9172::f9172($l6, $l7, 1219897, 3);
$t79 = ($t78 === 0);
if ($t79) { break 1; }
$l5 = 21;
break 2;
} while (false);
do {
$t80 = C9172::f9172($l6, $l7, 1219900, 3);
$t81 = ($t80 === 0);
if ($t81) { break 1; }
$l5 = 22;
break 2;
} while (false);
do {
$t82 = C9172::f9172($l6, $l7, 1219903, 3);
$t83 = ($t82 === 0);
if ($t83) { break 1; }
$l5 = 23;
break 2;
} while (false);
do {
$t84 = C9172::f9172($l6, $l7, 1219906, 2);
$t85 = ($t84 === 0);
if ($t85) { break 1; }
$l5 = 24;
break 2;
} while (false);
do {
$t86 = C9172::f9172($l6, $l7, 1219908, 3);
$t87 = ($t86 === 0);
if ($t87) { break 1; }
$l5 = 25;
break 2;
} while (false);
do {
$t88 = C9172::f9172($l6, $l7, 1219911, 3);
$t89 = ($t88 === 0);
if ($t89) { break 1; }
$l5 = 26;
break 2;
} while (false);
do {
$t90 = C9172::f9172($l6, $l7, 1219914, 3);
$t91 = ($t90 === 0);
if ($t91) { break 1; }
$l5 = 27;
break 2;
} while (false);
do {
$t92 = C9172::f9172($l6, $l7, 1219917, 3);
$t93 = ($t92 === 0);
if ($t93) { break 1; }
$l5 = 28;
break 2;
} while (false);
do {
$t94 = C9172::f9172($l6, $l7, 1219920, 2);
$t95 = ($t94 === 0);
if ($t95) { break 1; }
$l5 = 29;
break 2;
} while (false);
do {
$t96 = C9172::f9172($l6, $l7, 1219922, 3);
$t97 = ($t96 === 0);
if ($t97) { break 1; }
$l5 = 30;
break 2;
} while (false);
do {
$t98 = C9172::f9172($l6, $l7, 1219925, 3);
$t99 = ($t98 === 0);
if ($t99) { break 1; }
$l5 = 31;
break 2;
} while (false);
do {
$t100 = C9172::f9172($l6, $l7, 1219928, 3);
$t101 = ($t100 === 0);
if ($t101) { break 1; }
$l5 = 32;
break 2;
} while (false);
do {
$t102 = C9172::f9172($l6, $l7, 1219931, 3);
$t103 = ($t102 === 0);
if ($t103) { break 1; }
$l5 = 33;
break 2;
} while (false);
do {
$t104 = C9172::f9172($l6, $l7, 1219934, 2);
$t105 = ($t104 === 0);
if ($t105) { break 1; }
$l5 = 34;
break 2;
} while (false);
do {
$t106 = C9172::f9172($l6, $l7, 1219936, 3);
$t107 = ($t106 === 0);
if ($t107) { break 1; }
$l5 = 35;
break 2;
} while (false);
do {
$t108 = C9172::f9172($l6, $l7, 1219939, 3);
$t109 = ($t108 === 0);
if ($t109) { break 1; }
$l5 = 36;
break 2;
} while (false);
do {
$t110 = C9172::f9172($l6, $l7, 1219942, 3);
$t111 = ($t110 === 0);
if ($t111) { break 1; }
$l5 = 37;
break 2;
} while (false);
do {
$t112 = C9172::f9172($l6, $l7, 1219945, 3);
$t113 = ($t112 === 0);
if ($t113) { break 1; }
$l5 = 38;
break 2;
} while (false);
do {
$t114 = C9172::f9172($l6, $l7, 1219948, 4);
$t115 = ($t114 === 0);
if ($t115) { break 1; }
$l5 = 39;
break 2;
} while (false);
do {
$t116 = C9172::f9172($l6, $l7, 1219952, 5);
$t117 = ($t116 === 0);
if ($t117) { break 1; }
$l5 = 40;
break 2;
} while (false);
do {
$t118 = C9172::f9172($l6, $l7, 1219957, 5);
$t119 = ($t118 === 0);
if ($t119) { break 1; }
$l5 = 41;
break 2;
} while (false);
do {
$t120 = C9172::f9172($l6, $l7, 1219962, 5);
$t121 = ($t120 === 0);
if ($t121) { break 1; }
$l5 = 42;
break 2;
} while (false);
do {
$t122 = C9172::f9172($l6, $l7, 1219967, 5);
$t123 = ($t122 === 0);
if ($t123) { break 1; }
$l5 = 43;
break 2;
} while (false);
do {
$t124 = C9172::f9172($l6, $l7, 1219972, 4);
$t125 = ($t124 === 0);
if ($t125) { break 1; }
$l5 = 44;
break 2;
} while (false);
do {
$t126 = C9172::f9172($l6, $l7, 1219976, 5);
$t127 = ($t126 === 0);
if ($t127) { break 1; }
$l5 = 45;
break 2;
} while (false);
do {
$t128 = C9172::f9172($l6, $l7, 1219981, 5);
$t129 = ($t128 === 0);
if ($t129) { break 1; }
$l5 = 46;
break 2;
} while (false);
do {
$t130 = C9172::f9172($l6, $l7, 1219986, 5);
$t131 = ($t130 === 0);
if ($t131) { break 1; }
$l5 = 47;
break 2;
} while (false);
$t132 = C9172::f9172($l6, $l7, 1219991, 5);
$t133 = ($t132 === 0);
if ($t133) { break 2; }
$l5 = 48;
} while (false);
$t134 = $l0 + 8; $t135 = $l8; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
__stb($__astroCompiler_M, $t134, pack('g', $t135));
$t136 = $l0 + 4; $t137 = $l5; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l0; $t139 = 4294967294; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
break 2;
} while (false);
C7582::f7582(($l0 + 4) & 0xFFFFFFFF, $l1);
$t140 = $l0 + 32; $t141 = $l3; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l0 + 28; $t143 = $l4; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l0; $t145 = 4294967295; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255); $__astroCompiler_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroCompiler_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroCompiler_M[$t144 + 3] = chr(($t145 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
