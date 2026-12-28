<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C101 {
public static function f101($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$l7 = ($l2 + 136) & 0xFFFFFFFF;
$t0 = C10422::f10422($l1);
$l8 = ($t0 + 4294967295) & 0xFFFFFFFF;
$t1 = $l1 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l9 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l1 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l10 = ($l9 + (((unpack('V', $__astroCompiler_M, $t2)[1]) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l11 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t3 = ($l9 === $l10);
if ($t3) { break 1; }
do {
$t4 = $l9; if ($t4 < 0 || $t4 + 2 > $__astroCompiler_N) __oob($t4);
$t5 = (((ord($__astroCompiler_M[$t4]) | (ord($__astroCompiler_M[$t4 + 1]) << 8))) !== 286);
if ($t5) { break 1; }
$t6 = $l2 + 136; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l12 = unpack('V', $__astroCompiler_M, $t6)[1];
do {
$t7 = $l2 + 231; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) < 3);
if ($t8) { break 1; }
$t9 = ($l12 !== 4294967295);
if ($t9) { break 4; }
} while (false);
$t10 = ($l12 !== 4294967295);
if ($t10) { break 4; }
} while (false);
$t11 = ($l11 === 0);
if ($t11) { break 4; }
C8876::f8876(($l6 + 16) & 0xFFFFFFFF, $l2);
$t12 = $l6 + 16; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l12 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l12 === 4294967294);
if ($t13) { break 4; }
$t14 = $l6 + 44; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 28; $t16 = unpack('V', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l6 + 36; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 20; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l6 + 28; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 12; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l6 + 20; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 4; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l0; $t27 = $l12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
break 6;
} while (false);
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l9 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l1 + 8; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l10 = ($l9 + (((unpack('V', $__astroCompiler_M, $t29)[1]) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t30 = ($l9 === $l10);
if ($t30) { break 1; }
do {
$t31 = $l9; if ($t31 < 0 || $t31 + 2 > $__astroCompiler_N) __oob($t31);
$t32 = (((ord($__astroCompiler_M[$t31]) | (ord($__astroCompiler_M[$t31 + 1]) << 8))) !== 286);
if ($t32) { break 1; }
$t33 = $l2 + 136; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l12 = unpack('V', $__astroCompiler_M, $t33)[1];
do {
$t34 = $l2 + 231; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = ((ord($__astroCompiler_M[$t34])) < 3);
if ($t35) { break 1; }
$t36 = ($l12 !== 4294967295);
if ($t36) { break 4; }
} while (false);
$t37 = ($l12 !== 4294967295);
if ($t37) { break 4; }
} while (false);
$t38 = ($l11 === 0);
if ($t38) { break 4; }
C8876::f8876(($l6 + 16) & 0xFFFFFFFF, $l2);
$t39 = $l6 + 16; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l12 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = ($l12 === 4294967294);
if ($t40) { break 4; }
$t41 = $l6 + 44; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = $l0 + 28; $t43 = unpack('V', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l6 + 36; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l0 + 20; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l6 + 28; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l0 + 12; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l6 + 20; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l0 + 4; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l0; $t54 = $l12; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
break 10;
} while (false);
$t55 = $l0; $t56 = 4294967294; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
break 9;
} while (false);
$t57 = $l6 + 16; $t58 = 2147483649; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = (($l9 + 28) & 0xFFFFFFFF); if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = (($l9 + 32) & 0xFFFFFFFF); if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
C9010::f9010($l0, $l2, ($l6 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t59)[1], unpack('V', $__astroCompiler_M, $t60)[1]);
break 8;
} while (false);
C10506::f10506(($l6 + 4) & 0xFFFFFFFF, $l7, $l4, ($l9 + 4) & 0xFFFFFFFF, $l5);
do {
$t61 = $l6 + 4; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = ((unpack('V', $__astroCompiler_M, $t61)[1]) === 4294967295);
if ($t62) { break 1; }
$t63 = (($l9 + 28) & 0xFFFFFFFF); if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = (($l9 + 32) & 0xFFFFFFFF); if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
C9010::f9010(($l6 + 16) & 0xFFFFFFFF, $l2, ($l6 + 4) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t63)[1], unpack('V', $__astroCompiler_M, $t64)[1]);
$t65 = $l6 + 16; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l12 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = ($l12 === 4294967294);
if ($t66) { break 1; }
$t67 = $l6 + 44; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = $l0 + 28; $t69 = unpack('V', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l6 + 36; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$t71 = $l0 + 20; $t72 = unpack('P', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$t73 = $l6 + 28; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l0 + 12; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l6 + 20; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l0 + 4; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l0; $t80 = $l12; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
break 8;
} while (false);
$l9 = ($l9 + 128) & 0xFFFFFFFF;
continue 2;
} while (false);
C8869::f8869(($l6 + 16) & 0xFFFFFFFF, $l9, $l2, 1);
do {
$t81 = $l6 + 16; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l12 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = ($l12 === 4294967294);
if ($t82) { break 1; }
$t83 = $l6 + 44; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$t84 = $l0 + 28; $t85 = unpack('V', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l6 + 36; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
$t87 = $l0 + 20; $t88 = unpack('P', $__astroCompiler_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
$t89 = $l6 + 28; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
$t90 = $l0 + 12; $t91 = unpack('P', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
__st64($__astroCompiler_M, $t90, $t91);
$t92 = $l6 + 20; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
$t93 = $l0 + 4; $t94 = unpack('P', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
__st64($__astroCompiler_M, $t93, $t94);
$t95 = $l0; $t96 = $l12; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
break 7;
} while (false);
do {
do {
$t97 = ($l11 !== $l8);
if ($t97) { break 1; }
$t98 = $l3;
if ($t98) { break 1; }
$t99 = $l2 + 228; if ($t99 < 0 || $t99 + 1 > $__astroCompiler_N) __oob($t99);
$t100 = (ord($__astroCompiler_M[$t99])) & 1;
if ($t100) { break 2; }
} while (false);
C7486::f7486(($l6 + 16) & 0xFFFFFFFF, $l2, 59);
$t101 = $l6 + 16; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l12 = unpack('V', $__astroCompiler_M, $t101)[1];
$t102 = ($l12 === 4294967294);
if ($t102) { break 1; }
$t103 = $l6 + 44; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$t104 = $l0 + 28; $t105 = unpack('V', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l6 + 36; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
$t107 = $l0 + 20; $t108 = unpack('P', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
$t109 = $l6 + 28; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
$t110 = $l0 + 12; $t111 = unpack('P', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
__st64($__astroCompiler_M, $t110, $t111);
$t112 = $l6 + 20; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
$t113 = $l0 + 4; $t114 = unpack('P', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
__st64($__astroCompiler_M, $t113, $t114);
$t115 = $l0; $t116 = $l12; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
break 7;
} while (false);
$l9 = ($l9 + 128) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t117 = $l6 + 16; $t118 = 2147483649; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = (($l9 + 28) & 0xFFFFFFFF); if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$t120 = (($l9 + 32) & 0xFFFFFFFF); if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
C9010::f9010($l0, $l2, ($l6 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t119)[1], unpack('V', $__astroCompiler_M, $t120)[1]);
break 4;
} while (false);
C10506::f10506(($l6 + 4) & 0xFFFFFFFF, $l7, $l4, ($l9 + 4) & 0xFFFFFFFF, $l5);
do {
$t121 = $l6 + 4; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$t122 = ((unpack('V', $__astroCompiler_M, $t121)[1]) === 4294967295);
if ($t122) { break 1; }
$t123 = (($l9 + 28) & 0xFFFFFFFF); if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$t124 = (($l9 + 32) & 0xFFFFFFFF); if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
C9010::f9010(($l6 + 16) & 0xFFFFFFFF, $l2, ($l6 + 4) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t123)[1], unpack('V', $__astroCompiler_M, $t124)[1]);
$t125 = $l6 + 16; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$l12 = unpack('V', $__astroCompiler_M, $t125)[1];
$t126 = ($l12 === 4294967294);
if ($t126) { break 1; }
$t127 = $l6 + 44; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$t128 = $l0 + 28; $t129 = unpack('V', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255); $__astroCompiler_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroCompiler_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroCompiler_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l6 + 36; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
$t131 = $l0 + 20; $t132 = unpack('P', $__astroCompiler_M, $t130)[1]; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
__st64($__astroCompiler_M, $t131, $t132);
$t133 = $l6 + 28; if ($t133 < 0 || $t133 + 8 > $__astroCompiler_N) __oob($t133);
$t134 = $l0 + 12; $t135 = unpack('P', $__astroCompiler_M, $t133)[1]; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
__st64($__astroCompiler_M, $t134, $t135);
$t136 = $l6 + 20; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
$t137 = $l0 + 4; $t138 = unpack('P', $__astroCompiler_M, $t136)[1]; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
__st64($__astroCompiler_M, $t137, $t138);
$t139 = $l0; $t140 = $l12; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255); $__astroCompiler_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroCompiler_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroCompiler_M[$t139 + 3] = chr(($t140 >> 24) & 255);
break 4;
} while (false);
$l9 = ($l9 + 128) & 0xFFFFFFFF;
continue 2;
} while (false);
C8869::f8869(($l6 + 16) & 0xFFFFFFFF, $l9, $l2, 0);
do {
$t141 = $l6 + 16; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$l12 = unpack('V', $__astroCompiler_M, $t141)[1];
$t142 = ($l12 === 4294967294);
if ($t142) { break 1; }
$t143 = $l6 + 44; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$t144 = $l0 + 28; $t145 = unpack('V', $__astroCompiler_M, $t143)[1]; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255); $__astroCompiler_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroCompiler_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroCompiler_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l6 + 36; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
$t147 = $l0 + 20; $t148 = unpack('P', $__astroCompiler_M, $t146)[1]; if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
__st64($__astroCompiler_M, $t147, $t148);
$t149 = $l6 + 28; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
$t150 = $l0 + 12; $t151 = unpack('P', $__astroCompiler_M, $t149)[1]; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
__st64($__astroCompiler_M, $t150, $t151);
$t152 = $l6 + 20; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
$t153 = $l0 + 4; $t154 = unpack('P', $__astroCompiler_M, $t152)[1]; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
__st64($__astroCompiler_M, $t153, $t154);
$t155 = $l0; $t156 = $l12; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255); $__astroCompiler_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroCompiler_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroCompiler_M[$t155 + 3] = chr(($t156 >> 24) & 255);
break 3;
} while (false);
do {
do {
$t157 = ($l11 !== $l8);
if ($t157) { break 1; }
$t158 = $l3;
if ($t158) { break 1; }
$t159 = $l2 + 228; if ($t159 < 0 || $t159 + 1 > $__astroCompiler_N) __oob($t159);
$t160 = (ord($__astroCompiler_M[$t159])) & 1;
if ($t160) { break 2; }
} while (false);
C7486::f7486(($l6 + 16) & 0xFFFFFFFF, $l2, 59);
$t161 = $l6 + 16; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$l12 = unpack('V', $__astroCompiler_M, $t161)[1];
$t162 = ($l12 === 4294967294);
if ($t162) { break 1; }
$t163 = $l6 + 44; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$t164 = $l0 + 28; $t165 = unpack('V', $__astroCompiler_M, $t163)[1]; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$__astroCompiler_M[$t164] = chr($t165 & 255); $__astroCompiler_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroCompiler_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroCompiler_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l6 + 36; if ($t166 < 0 || $t166 + 8 > $__astroCompiler_N) __oob($t166);
$t167 = $l0 + 20; $t168 = unpack('P', $__astroCompiler_M, $t166)[1]; if ($t167 < 0 || $t167 + 8 > $__astroCompiler_N) __oob($t167);
__st64($__astroCompiler_M, $t167, $t168);
$t169 = $l6 + 28; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
$t170 = $l0 + 12; $t171 = unpack('P', $__astroCompiler_M, $t169)[1]; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
__st64($__astroCompiler_M, $t170, $t171);
$t172 = $l6 + 20; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
$t173 = $l0 + 4; $t174 = unpack('P', $__astroCompiler_M, $t172)[1]; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
__st64($__astroCompiler_M, $t173, $t174);
$t175 = $l0; $t176 = $l12; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$__astroCompiler_M[$t175] = chr($t176 & 255); $__astroCompiler_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroCompiler_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroCompiler_M[$t175 + 3] = chr(($t176 >> 24) & 255);
break 3;
} while (false);
$l9 = ($l9 + 128) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l6 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
