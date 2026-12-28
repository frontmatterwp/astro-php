<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10407 {
public static function f10407($l0, $l1, $l2) {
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
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C10899::f10899(($l3 + 12) & 0xFFFFFFFF, $l2, $l1);
$t0 = $l3 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l10 = unpack('g', $__astroCompiler_M, $t0)[1];
$t1 = $l3 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
do {
$t2 = $l3 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l5 === 4294967294);
if ($t3) { break 1; }
$t4 = $l3 + 40; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 28; $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l3 + 32; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 20; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l3 + 24; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 12; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l0 + 8; $t14 = $l10; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
__stb($__astroCompiler_M, $t13, pack('g', $t14));
$t15 = $l0 + 4; $t16 = $l4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l5; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t19 = ($l10 != $l10);
if ($t19) { break 1; }
$t20 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = unpack('V', $__astroCompiler_M, $t20)[1];
if ($t21) { break 1; }
$t22 = $l1 + 5; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$l6 = ord($__astroCompiler_M[$t22]);
$t23 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l5 + 28; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l7 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l5 + 24; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l8 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l5 + 20; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l9 = unpack('V', $__astroCompiler_M, $t26)[1];
C7555::f7555(($l3 + 48) & 0xFFFFFFFF, $l1);
do {
$t27 = $l3 + 48; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = ((unpack('V', $__astroCompiler_M, $t27)[1]) === 4294967295);
if ($t28) { break 1; }
$t29 = $l1 + 5; $t30 = $l6; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
$t31 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l5 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l5 + 28; $t33 = $l7; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l5 + 24; $t35 = $l8; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l5 + 20; $t37 = $l9; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
} while (false);
$t38 = $l3 + 48; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l5 = unpack('V', $__astroCompiler_M, $t38)[1];
C7422::f7422(($l3 + 48) & 0xFFFFFFFF);
$t39 = ($l5 === 4294967295);
if ($t39) { break 2; }
} while (false);
$t40 = C10900::f10900($l4, $l10);
$l11 = $t40;
C10899::f10899(($l3 + 12) & 0xFFFFFFFF, $l2, $l1);
$t41 = $l3 + 20; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l10 = unpack('g', $__astroCompiler_M, $t41)[1];
$t42 = $l3 + 16; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l4 = unpack('V', $__astroCompiler_M, $t42)[1];
do {
$t43 = $l3 + 12; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l5 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = ($l5 === 4294967294);
if ($t44) { break 1; }
$t45 = $l3 + 40; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 28; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l3 + 32; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l0 + 20; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l3 + 24; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l0 + 12; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l0 + 8; $t55 = $l10; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
__stb($__astroCompiler_M, $t54, pack('g', $t55));
$t56 = $l0 + 4; $t57 = $l4; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l0; $t59 = $l5; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
break 7;
} while (false);
C10899::f10899(($l3 + 12) & 0xFFFFFFFF, $l2, $l1);
$t60 = $l3 + 12; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l1 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = ($l1 === 4294967294);
if ($t61) { break 2; }
$t62 = $l3 + 24; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l0 + 12; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l3 + 32; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 20; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l3 + 40; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l0 + 28; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l3 + 16; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l2 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l3 + 20; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = $l0 + 8; $t74 = unpack('g', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
__stb($__astroCompiler_M, $t73, pack('g', $t74));
$t75 = $l0 + 4; $t76 = $l2; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l0; $t78 = $l1; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
break 6;
} while (false);
do {
$t79 = $l4 & 1;
if ($t79) { break 1; }
C10901::f10901(($l3 + 12) & 0xFFFFFFFF, $l2, $l1);
$t80 = C11697::f11697($l10);
$l11 = $t80;
$t81 = $l3 + 16; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l10 = unpack('g', $__astroCompiler_M, $t81)[1];
do {
$t82 = $l3 + 12; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l4 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = ($l4 === 4294967294);
if ($t83) { break 1; }
$t84 = $l3 + 44; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$t85 = $l0 + 32; $t86 = unpack('V', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l3 + 36; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l0 + 24; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l3 + 28; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l0 + 16; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l3 + 20; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$t94 = $l0 + 8; $t95 = unpack('P', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l0 + 4; $t97 = $l10; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
__stb($__astroCompiler_M, $t96, pack('g', $t97));
$t98 = $l0; $t99 = $l4; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
break 7;
} while (false);
C7555::f7555(($l3 + 12) & 0xFFFFFFFF, $l1);
$t100 = C11697::f11697($l10);
$l10 = $t100;
do {
$t101 = $l3 + 12; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l4 = unpack('V', $__astroCompiler_M, $t101)[1];
$t102 = ($l4 === 4294967295);
if ($t102) { break 1; }
$t103 = $l3 + 32; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$t104 = $l0 + 24; $t105 = unpack('V', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l3 + 24; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
$t107 = $l0 + 16; $t108 = unpack('P', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
$t109 = $l3 + 16; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
$t110 = $l0 + 8; $t111 = unpack('P', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
__st64($__astroCompiler_M, $t110, $t111);
$t112 = $l3 + 36; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
$t113 = $l0 + 28; $t114 = unpack('P', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
__st64($__astroCompiler_M, $t113, $t114);
$t115 = $l0 + 4; $t116 = $l4; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l0; $t118 = 4294967295; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
break 7;
} while (false);
C10901::f10901(($l3 + 12) & 0xFFFFFFFF, $l2, $l1);
$t119 = $l3 + 16; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$l12 = unpack('g', $__astroCompiler_M, $t119)[1];
$t120 = $l3 + 12; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$l2 = unpack('V', $__astroCompiler_M, $t120)[1];
$t121 = ($l2 === 4294967294);
if ($t121) { break 3; }
$t122 = $l3 + 44; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$t123 = $l0 + 32; $t124 = unpack('V', $__astroCompiler_M, $t122)[1]; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroCompiler_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroCompiler_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l3 + 36; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
$t126 = $l0 + 24; $t127 = unpack('P', $__astroCompiler_M, $t125)[1]; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
__st64($__astroCompiler_M, $t126, $t127);
$t128 = $l3 + 28; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
$t129 = $l0 + 16; $t130 = unpack('P', $__astroCompiler_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
__st64($__astroCompiler_M, $t129, $t130);
$t131 = $l3 + 20; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
$t132 = $l0 + 8; $t133 = unpack('P', $__astroCompiler_M, $t131)[1]; if ($t132 < 0 || $t132 + 8 > $__astroCompiler_N) __oob($t132);
__st64($__astroCompiler_M, $t132, $t133);
$t134 = $l0 + 4; $t135 = $l12; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
__stb($__astroCompiler_M, $t134, pack('g', $t135));
$t136 = $l0; $t137 = $l2; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
break 6;
} while (false);
C10902::f10902(($l3 + 12) & 0xFFFFFFFF, $l2, $l1);
$t138 = C11697::f11697(__f32($l10 * (255.0)));
$l11 = $t138;
$t139 = $l3 + 16; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$l10 = unpack('g', $__astroCompiler_M, $t139)[1];
do {
$t140 = $l3 + 12; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l4 = unpack('V', $__astroCompiler_M, $t140)[1];
$t141 = ($l4 === 4294967294);
if ($t141) { break 1; }
$t142 = $l3 + 44; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$t143 = $l0 + 32; $t144 = unpack('V', $__astroCompiler_M, $t142)[1]; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l3 + 36; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
$t146 = $l0 + 24; $t147 = unpack('P', $__astroCompiler_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
__st64($__astroCompiler_M, $t146, $t147);
$t148 = $l3 + 28; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
$t149 = $l0 + 16; $t150 = unpack('P', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__st64($__astroCompiler_M, $t149, $t150);
$t151 = $l3 + 20; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
$t152 = $l0 + 8; $t153 = unpack('P', $__astroCompiler_M, $t151)[1]; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
__st64($__astroCompiler_M, $t152, $t153);
$t154 = $l0 + 4; $t155 = $l10; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
__stb($__astroCompiler_M, $t154, pack('g', $t155));
$t156 = $l0; $t157 = $l4; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$__astroCompiler_M[$t156] = chr($t157 & 255); $__astroCompiler_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroCompiler_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroCompiler_M[$t156 + 3] = chr(($t157 >> 24) & 255);
break 6;
} while (false);
C7555::f7555(($l3 + 12) & 0xFFFFFFFF, $l1);
$t158 = C11697::f11697(__f32($l10 * (255.0)));
$l10 = $t158;
do {
$t159 = $l3 + 12; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$l4 = unpack('V', $__astroCompiler_M, $t159)[1];
$t160 = ($l4 === 4294967295);
if ($t160) { break 1; }
$t161 = $l3 + 32; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$t162 = $l0 + 24; $t163 = unpack('V', $__astroCompiler_M, $t161)[1]; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$__astroCompiler_M[$t162] = chr($t163 & 255); $__astroCompiler_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroCompiler_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroCompiler_M[$t162 + 3] = chr(($t163 >> 24) & 255);
$t164 = $l3 + 24; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
$t165 = $l0 + 16; $t166 = unpack('P', $__astroCompiler_M, $t164)[1]; if ($t165 < 0 || $t165 + 8 > $__astroCompiler_N) __oob($t165);
__st64($__astroCompiler_M, $t165, $t166);
$t167 = $l3 + 16; if ($t167 < 0 || $t167 + 8 > $__astroCompiler_N) __oob($t167);
$t168 = $l0 + 8; $t169 = unpack('P', $__astroCompiler_M, $t167)[1]; if ($t168 < 0 || $t168 + 8 > $__astroCompiler_N) __oob($t168);
__st64($__astroCompiler_M, $t168, $t169);
$t170 = $l3 + 36; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
$t171 = $l0 + 28; $t172 = unpack('P', $__astroCompiler_M, $t170)[1]; if ($t171 < 0 || $t171 + 8 > $__astroCompiler_N) __oob($t171);
__st64($__astroCompiler_M, $t171, $t172);
$t173 = $l0 + 4; $t174 = $l4; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$__astroCompiler_M[$t173] = chr($t174 & 255); $__astroCompiler_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroCompiler_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroCompiler_M[$t173 + 3] = chr(($t174 >> 24) & 255);
$t175 = $l0; $t176 = 4294967295; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$__astroCompiler_M[$t175] = chr($t176 & 255); $__astroCompiler_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroCompiler_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroCompiler_M[$t175 + 3] = chr(($t176 >> 24) & 255);
break 6;
} while (false);
C10902::f10902(($l3 + 12) & 0xFFFFFFFF, $l2, $l1);
$t177 = $l3 + 16; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$l12 = unpack('g', $__astroCompiler_M, $t177)[1];
do {
$t178 = $l3 + 12; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$l2 = unpack('V', $__astroCompiler_M, $t178)[1];
$t179 = ($l2 === 4294967294);
if ($t179) { break 1; }
$t180 = $l3 + 44; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$t181 = $l0 + 32; $t182 = unpack('V', $__astroCompiler_M, $t180)[1]; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$__astroCompiler_M[$t181] = chr($t182 & 255); $__astroCompiler_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroCompiler_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroCompiler_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l3 + 36; if ($t183 < 0 || $t183 + 8 > $__astroCompiler_N) __oob($t183);
$t184 = $l0 + 24; $t185 = unpack('P', $__astroCompiler_M, $t183)[1]; if ($t184 < 0 || $t184 + 8 > $__astroCompiler_N) __oob($t184);
__st64($__astroCompiler_M, $t184, $t185);
$t186 = $l3 + 28; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
$t187 = $l0 + 16; $t188 = unpack('P', $__astroCompiler_M, $t186)[1]; if ($t187 < 0 || $t187 + 8 > $__astroCompiler_N) __oob($t187);
__st64($__astroCompiler_M, $t187, $t188);
$t189 = $l3 + 20; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
$t190 = $l0 + 8; $t191 = unpack('P', $__astroCompiler_M, $t189)[1]; if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
__st64($__astroCompiler_M, $t190, $t191);
$t192 = $l0 + 4; $t193 = $l12; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
__stb($__astroCompiler_M, $t192, pack('g', $t193));
$t194 = $l0; $t195 = $l2; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$__astroCompiler_M[$t194] = chr($t195 & 255); $__astroCompiler_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroCompiler_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroCompiler_M[$t194 + 3] = chr(($t195 >> 24) & 255);
break 6;
} while (false);
$l11 = (($l11 < (0.0))) ? (0.0) : $l11;
$l11 = (($l11 > (255.0))) ? (255.0) : $l11;
$l10 = (($l10 < (0.0))) ? (0.0) : $l10;
$l10 = (($l10 > (255.0))) ? (255.0) : $l10;
$l12 = __f32($l12 * (255.0));
break 3;
} while (false);
$t196 = C10900::f10900($l4, $l10);
$l10 = $t196;
$l2 = 0;
$t197 = $l3 + 16; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$t198 = $l3 + 20; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$t199 = C10900::f10900(unpack('V', $__astroCompiler_M, $t197)[1], unpack('g', $__astroCompiler_M, $t198)[1]);
$l12 = $t199;
break 3;
} while (false);
$l11 = (($l11 < (0.0))) ? (0.0) : $l11;
$l11 = (($l11 > (255.0))) ? (255.0) : $l11;
$l10 = (($l10 < (0.0))) ? (0.0) : $l10;
$l10 = (($l10 > (255.0))) ? (255.0) : $l10;
} while (false);
$l2 = 1;
$t200 = C11697::f11697($l12);
$l12 = $t200;
$l12 = (($l12 < (0.0))) ? (0.0) : $l12;
$l12 = (($l12 > (255.0))) ? (255.0) : $l12;
$t201 = ((int)(($l10 == $l10))) & ((int)(($l12 == $l12)));
if ($t201) { break 1; }
C7511::f7511($l3, $l1);
$t202 = $l3; if ($t202 < 0 || $t202 + 8 > $__astroCompiler_N) __oob($t202);
$t203 = $l0 + 28; $t204 = unpack('P', $__astroCompiler_M, $t202)[1]; if ($t203 < 0 || $t203 + 8 > $__astroCompiler_N) __oob($t203);
__st64($__astroCompiler_M, $t203, $t204);
$t205 = $l0; $t206 = 33; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$__astroCompiler_M[$t205] = chr($t206 & 255); $__astroCompiler_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroCompiler_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroCompiler_M[$t205 + 3] = chr(($t206 >> 24) & 255);
break 2;
} while (false);
$t207 = $l0 + 16; $t208 = $l2; if ($t207 < 0 || $t207 + 1 > $__astroCompiler_N) __oob($t207);
$__astroCompiler_M[$t207] = chr($t208 & 255);
$t209 = $l0 + 12; $t210 = $l12; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
__stb($__astroCompiler_M, $t209, pack('g', $t210));
$t211 = $l0 + 8; $t212 = $l10; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
__stb($__astroCompiler_M, $t211, pack('g', $t212));
$t213 = $l0 + 4; $t214 = $l11; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
__stb($__astroCompiler_M, $t213, pack('g', $t214));
$t215 = $l0; $t216 = 4294967294; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$__astroCompiler_M[$t215] = chr($t216 & 255); $__astroCompiler_M[$t215 + 1] = chr(($t216 >> 8) & 255); $__astroCompiler_M[$t215 + 2] = chr(($t216 >> 16) & 255); $__astroCompiler_M[$t215 + 3] = chr(($t216 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
