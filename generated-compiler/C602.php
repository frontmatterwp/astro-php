<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C602 {
public static function f602($l0, $l1, $l2) {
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
$l11 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C8874::f8874($l3, $l2, 1081744, 5);
do {
do {
$t0 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l4 === 4294967294);
if ($t1) { break 1; }
$t2 = $l3 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 28; $t4 = unpack('V', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l3 + 20; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 20; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l3 + 12; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 12; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l3 + 4; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 4; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l0; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
break 2;
} while (false);
do {
$t16 = $l1 + 8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l5 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l5 === 0);
if ($t17) { break 1; }
$t18 = $l1 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
do {
do {
$t19 = $l2 + 228; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) === 0);
if ($t20) { break 1; }
$t21 = $l4 + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) === 0);
if ($t22) { break 2; }
} while (false);
C7486::f7486($l3, $l2, 32);
$t23 = $l3; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l6 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = ($l6 === 4294967294);
if ($t24) { break 1; }
$t25 = $l3 + 28; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l0 + 28; $t27 = unpack('V', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l3 + 20; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l0 + 20; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l3 + 12; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l0 + 12; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l3 + 4; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l0 + 4; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l0; $t38 = $l6; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
break 3;
} while (false);
$l5 = __mul32($l5, 20);
$l6 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t39 = ($l5 === 0);
if ($t39) { break 2; }
do {
$t40 = $l6 & 1;
if ($t40) { break 1; }
C7476::f7476($l3, $l2, 44, 0);
$t41 = $l3; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l6 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = ($l6 === 4294967294);
if ($t42) { break 1; }
$t43 = $l3 + 28; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l0 + 28; $t45 = unpack('V', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l3 + 20; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 20; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l3 + 12; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l0 + 12; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l3 + 4; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l0 + 4; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l0; $t56 = $l6; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
break 4;
} while (false);
C652::f652($l3, $l4, $l2);
do {
$t57 = $l3; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l6 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = ($l6 === 4294967294);
if ($t58) { break 1; }
$t59 = $l3 + 28; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = $l0 + 28; $t61 = unpack('V', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l3 + 20; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l0 + 20; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l3 + 12; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 12; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l3 + 4; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l0 + 4; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l0; $t72 = $l6; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
break 4;
} while (false);
$l4 = ($l4 + 20) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967276) & 0xFFFFFFFF;
$l6 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7427::f7427($l3, $l2);
do {
$t73 = $l3; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l4 = unpack('V', $__astroCompiler_M, $t73)[1];
$t74 = ($l4 === 4294967294);
if ($t74) { break 1; }
$t75 = $l3 + 28; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = $l0 + 28; $t77 = unpack('V', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l3 + 20; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
$t79 = $l0 + 20; $t80 = unpack('P', $__astroCompiler_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
$t81 = $l3 + 12; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
$t82 = $l0 + 12; $t83 = unpack('P', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
__st64($__astroCompiler_M, $t82, $t83);
$t84 = $l3 + 4; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$t85 = $l0 + 4; $t86 = unpack('P', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l0; $t88 = $l4; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
break 2;
} while (false);
C7486::f7486($l3, $l2, 123);
do {
$t89 = $l3; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$l4 = unpack('V', $__astroCompiler_M, $t89)[1];
$t90 = ($l4 === 4294967294);
if ($t90) { break 1; }
$t91 = $l3 + 28; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 28; $t93 = unpack('V', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l3 + 20; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$t95 = $l0 + 20; $t96 = unpack('P', $__astroCompiler_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l3 + 12; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
$t98 = $l0 + 12; $t99 = unpack('P', $__astroCompiler_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
__st64($__astroCompiler_M, $t98, $t99);
$t100 = $l3 + 4; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
$t101 = $l0 + 4; $t102 = unpack('P', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
$t103 = $l0; $t104 = $l4; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
break 2;
} while (false);
$t105 = $l2 + 231; if ($t105 < 0 || $t105 + 1 > $__astroCompiler_N) __oob($t105);
$t106 = $l2 + 231; $t107 = ((ord($__astroCompiler_M[$t105])) + 2) & 0xFFFFFFFF; if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255);
$l7 = ($l1 + 12) & 0xFFFFFFFF;
$t108 = C10422::f10422($l7);
$l8 = $t108;
$t109 = $l1 + 32; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l9 = unpack('V', $__astroCompiler_M, $t109)[1];
$l4 = ($l9 << (7 & 31)) & 0xFFFFFFFF;
$t110 = $l1 + 44; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l10 = unpack('V', $__astroCompiler_M, $t110)[1];
$l6 = ((($l8 + $l10) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t111 = $l1 + 28; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l5 = unpack('V', $__astroCompiler_M, $t111)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t112 = ($l4 === 0);
if ($t112) { break 1; }
C8876::f8876($l3, $l2);
$t113 = $l3; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$l11 = unpack('V', $__astroCompiler_M, $t113)[1];
$t114 = ($l11 === 4294967294);
if ($t114) { break 2; }
$t115 = $l3 + 28; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$t116 = $l0 + 28; $t117 = unpack('V', $__astroCompiler_M, $t115)[1]; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l3 + 20; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
$t119 = $l0 + 20; $t120 = unpack('P', $__astroCompiler_M, $t118)[1]; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
__st64($__astroCompiler_M, $t119, $t120);
$t121 = $l3 + 12; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
$t122 = $l0 + 12; $t123 = unpack('P', $__astroCompiler_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
__st64($__astroCompiler_M, $t122, $t123);
$t124 = $l3 + 4; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
$t125 = $l0 + 4; $t126 = unpack('P', $__astroCompiler_M, $t124)[1]; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
__st64($__astroCompiler_M, $t125, $t126);
$t127 = $l0; $t128 = $l11; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
break 6;
} while (false);
$l6 = ((($l9 - $l8) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t129 = $l1 + 20; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$l4 = ((unpack('V', $__astroCompiler_M, $t129)[1]) << (7 & 31)) & 0xFFFFFFFF;
$t130 = $l1 + 16; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l5 = unpack('V', $__astroCompiler_M, $t130)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t131 = ($l4 === 0);
if ($t131) { break 1; }
C8876::f8876($l3, $l2);
$t132 = $l3; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l11 = unpack('V', $__astroCompiler_M, $t132)[1];
$t133 = ($l11 === 4294967294);
if ($t133) { break 2; }
$t134 = $l3 + 28; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$t135 = $l0 + 28; $t136 = unpack('V', $__astroCompiler_M, $t134)[1]; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255); $__astroCompiler_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroCompiler_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroCompiler_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l3 + 20; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
$t138 = $l0 + 20; $t139 = unpack('P', $__astroCompiler_M, $t137)[1]; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
__st64($__astroCompiler_M, $t138, $t139);
$t140 = $l3 + 12; if ($t140 < 0 || $t140 + 8 > $__astroCompiler_N) __oob($t140);
$t141 = $l0 + 12; $t142 = unpack('P', $__astroCompiler_M, $t140)[1]; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
__st64($__astroCompiler_M, $t141, $t142);
$t143 = $l3 + 4; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
$t144 = $l0 + 4; $t145 = unpack('P', $__astroCompiler_M, $t143)[1]; if ($t144 < 0 || $t144 + 8 > $__astroCompiler_N) __oob($t144);
__st64($__astroCompiler_M, $t144, $t145);
$t146 = $l0; $t147 = $l11; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
break 8;
} while (false);
$t148 = ($l10 === 0);
if ($t148) { break 6; }
$t149 = $l2 + 228; if ($t149 < 0 || $t149 + 1 > $__astroCompiler_N) __oob($t149);
$t150 = ord($__astroCompiler_M[$t149]);
if ($t150) { break 5; }
$t151 = C10422::f10422($l7);
$t152 = ($t151 === 0);
if ($t152) { break 5; }
C7486::f7486($l3, $l2, 10);
$t153 = $l3; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$l4 = unpack('V', $__astroCompiler_M, $t153)[1];
$t154 = ($l4 === 4294967294);
if ($t154) { break 5; }
$t155 = $l3 + 28; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$t156 = $l0 + 28; $t157 = unpack('V', $__astroCompiler_M, $t155)[1]; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$__astroCompiler_M[$t156] = chr($t157 & 255); $__astroCompiler_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroCompiler_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroCompiler_M[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = $l3 + 20; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
$t159 = $l0 + 20; $t160 = unpack('P', $__astroCompiler_M, $t158)[1]; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
__st64($__astroCompiler_M, $t159, $t160);
$t161 = $l3 + 12; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
$t162 = $l0 + 12; $t163 = unpack('P', $__astroCompiler_M, $t161)[1]; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
__st64($__astroCompiler_M, $t162, $t163);
$t164 = $l3 + 4; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
$t165 = $l0 + 4; $t166 = unpack('P', $__astroCompiler_M, $t164)[1]; if ($t165 < 0 || $t165 + 8 > $__astroCompiler_N) __oob($t165);
__st64($__astroCompiler_M, $t165, $t166);
$t167 = $l0; $t168 = $l4; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
break 7;
} while (false);
C8869::f8869($l3, $l5, $l2, 1);
do {
$t169 = $l3; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$l11 = unpack('V', $__astroCompiler_M, $t169)[1];
$t170 = ($l11 === 4294967294);
if ($t170) { break 1; }
$t171 = $l3 + 28; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$t172 = $l0 + 28; $t173 = unpack('V', $__astroCompiler_M, $t171)[1]; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$__astroCompiler_M[$t172] = chr($t173 & 255); $__astroCompiler_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroCompiler_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroCompiler_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$t174 = $l3 + 20; if ($t174 < 0 || $t174 + 8 > $__astroCompiler_N) __oob($t174);
$t175 = $l0 + 20; $t176 = unpack('P', $__astroCompiler_M, $t174)[1]; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
__st64($__astroCompiler_M, $t175, $t176);
$t177 = $l3 + 12; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
$t178 = $l0 + 12; $t179 = unpack('P', $__astroCompiler_M, $t177)[1]; if ($t178 < 0 || $t178 + 8 > $__astroCompiler_N) __oob($t178);
__st64($__astroCompiler_M, $t178, $t179);
$t180 = $l3 + 4; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
$t181 = $l0 + 4; $t182 = unpack('P', $__astroCompiler_M, $t180)[1]; if ($t181 < 0 || $t181 + 8 > $__astroCompiler_N) __oob($t181);
__st64($__astroCompiler_M, $t181, $t182);
$t183 = $l0; $t184 = $l11; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255); $__astroCompiler_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroCompiler_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroCompiler_M[$t183 + 3] = chr(($t184 >> 24) & 255);
break 7;
} while (false);
do {
do {
$t185 = ($l10 !== $l6);
if ($t185) { break 1; }
$t186 = $l2 + 228; if ($t186 < 0 || $t186 + 1 > $__astroCompiler_N) __oob($t186);
$t187 = (ord($__astroCompiler_M[$t186])) & 1;
if ($t187) { break 2; }
} while (false);
C7486::f7486($l3, $l2, 59);
$t188 = $l3; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$l11 = unpack('V', $__astroCompiler_M, $t188)[1];
$t189 = ($l11 === 4294967294);
if ($t189) { break 1; }
$t190 = $l3 + 28; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
$t191 = $l0 + 28; $t192 = unpack('V', $__astroCompiler_M, $t190)[1]; if ($t191 < 0 || $t191 + 4 > $__astroCompiler_N) __oob($t191);
$__astroCompiler_M[$t191] = chr($t192 & 255); $__astroCompiler_M[$t191 + 1] = chr(($t192 >> 8) & 255); $__astroCompiler_M[$t191 + 2] = chr(($t192 >> 16) & 255); $__astroCompiler_M[$t191 + 3] = chr(($t192 >> 24) & 255);
$t193 = $l3 + 20; if ($t193 < 0 || $t193 + 8 > $__astroCompiler_N) __oob($t193);
$t194 = $l0 + 20; $t195 = unpack('P', $__astroCompiler_M, $t193)[1]; if ($t194 < 0 || $t194 + 8 > $__astroCompiler_N) __oob($t194);
__st64($__astroCompiler_M, $t194, $t195);
$t196 = $l3 + 12; if ($t196 < 0 || $t196 + 8 > $__astroCompiler_N) __oob($t196);
$t197 = $l0 + 12; $t198 = unpack('P', $__astroCompiler_M, $t196)[1]; if ($t197 < 0 || $t197 + 8 > $__astroCompiler_N) __oob($t197);
__st64($__astroCompiler_M, $t197, $t198);
$t199 = $l3 + 4; if ($t199 < 0 || $t199 + 8 > $__astroCompiler_N) __oob($t199);
$t200 = $l0 + 4; $t201 = unpack('P', $__astroCompiler_M, $t199)[1]; if ($t200 < 0 || $t200 + 8 > $__astroCompiler_N) __oob($t200);
__st64($__astroCompiler_M, $t200, $t201);
$t202 = $l0; $t203 = $l11; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$__astroCompiler_M[$t202] = chr($t203 & 255); $__astroCompiler_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroCompiler_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroCompiler_M[$t202 + 3] = chr(($t203 >> 24) & 255);
break 7;
} while (false);
$l5 = ($l5 + 128) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967168) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C8869::f8869($l3, $l5, $l2, 0);
do {
$t204 = $l3; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$l11 = unpack('V', $__astroCompiler_M, $t204)[1];
$t205 = ($l11 === 4294967294);
if ($t205) { break 1; }
$t206 = $l3 + 28; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$t207 = $l0 + 28; $t208 = unpack('V', $__astroCompiler_M, $t206)[1]; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$__astroCompiler_M[$t207] = chr($t208 & 255); $__astroCompiler_M[$t207 + 1] = chr(($t208 >> 8) & 255); $__astroCompiler_M[$t207 + 2] = chr(($t208 >> 16) & 255); $__astroCompiler_M[$t207 + 3] = chr(($t208 >> 24) & 255);
$t209 = $l3 + 20; if ($t209 < 0 || $t209 + 8 > $__astroCompiler_N) __oob($t209);
$t210 = $l0 + 20; $t211 = unpack('P', $__astroCompiler_M, $t209)[1]; if ($t210 < 0 || $t210 + 8 > $__astroCompiler_N) __oob($t210);
__st64($__astroCompiler_M, $t210, $t211);
$t212 = $l3 + 12; if ($t212 < 0 || $t212 + 8 > $__astroCompiler_N) __oob($t212);
$t213 = $l0 + 12; $t214 = unpack('P', $__astroCompiler_M, $t212)[1]; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
__st64($__astroCompiler_M, $t213, $t214);
$t215 = $l3 + 4; if ($t215 < 0 || $t215 + 8 > $__astroCompiler_N) __oob($t215);
$t216 = $l0 + 4; $t217 = unpack('P', $__astroCompiler_M, $t215)[1]; if ($t216 < 0 || $t216 + 8 > $__astroCompiler_N) __oob($t216);
__st64($__astroCompiler_M, $t216, $t217);
$t218 = $l0; $t219 = $l11; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$__astroCompiler_M[$t218] = chr($t219 & 255); $__astroCompiler_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroCompiler_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroCompiler_M[$t218 + 3] = chr(($t219 >> 24) & 255);
break 5;
} while (false);
do {
do {
$t220 = $l6;
if ($t220) { break 1; }
$t221 = $l2 + 228; if ($t221 < 0 || $t221 + 1 > $__astroCompiler_N) __oob($t221);
$t222 = (ord($__astroCompiler_M[$t221])) & 1;
if ($t222) { break 2; }
} while (false);
C7486::f7486($l3, $l2, 59);
$t223 = $l3; if ($t223 < 0 || $t223 + 4 > $__astroCompiler_N) __oob($t223);
$l11 = unpack('V', $__astroCompiler_M, $t223)[1];
$t224 = ($l11 === 4294967294);
if ($t224) { break 1; }
$t225 = $l3 + 28; if ($t225 < 0 || $t225 + 4 > $__astroCompiler_N) __oob($t225);
$t226 = $l0 + 28; $t227 = unpack('V', $__astroCompiler_M, $t225)[1]; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$__astroCompiler_M[$t226] = chr($t227 & 255); $__astroCompiler_M[$t226 + 1] = chr(($t227 >> 8) & 255); $__astroCompiler_M[$t226 + 2] = chr(($t227 >> 16) & 255); $__astroCompiler_M[$t226 + 3] = chr(($t227 >> 24) & 255);
$t228 = $l3 + 20; if ($t228 < 0 || $t228 + 8 > $__astroCompiler_N) __oob($t228);
$t229 = $l0 + 20; $t230 = unpack('P', $__astroCompiler_M, $t228)[1]; if ($t229 < 0 || $t229 + 8 > $__astroCompiler_N) __oob($t229);
__st64($__astroCompiler_M, $t229, $t230);
$t231 = $l3 + 12; if ($t231 < 0 || $t231 + 8 > $__astroCompiler_N) __oob($t231);
$t232 = $l0 + 12; $t233 = unpack('P', $__astroCompiler_M, $t231)[1]; if ($t232 < 0 || $t232 + 8 > $__astroCompiler_N) __oob($t232);
__st64($__astroCompiler_M, $t232, $t233);
$t234 = $l3 + 4; if ($t234 < 0 || $t234 + 8 > $__astroCompiler_N) __oob($t234);
$t235 = $l0 + 4; $t236 = unpack('P', $__astroCompiler_M, $t234)[1]; if ($t235 < 0 || $t235 + 8 > $__astroCompiler_N) __oob($t235);
__st64($__astroCompiler_M, $t235, $t236);
$t237 = $l0; $t238 = $l11; if ($t237 < 0 || $t237 + 4 > $__astroCompiler_N) __oob($t237);
$__astroCompiler_M[$t237] = chr($t238 & 255); $__astroCompiler_M[$t237 + 1] = chr(($t238 >> 8) & 255); $__astroCompiler_M[$t237 + 2] = chr(($t238 >> 16) & 255); $__astroCompiler_M[$t237 + 3] = chr(($t238 >> 24) & 255);
break 5;
} while (false);
$l5 = ($l5 + 128) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967168) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C8876::f8876($l3, $l2);
do {
$t239 = $l3; if ($t239 < 0 || $t239 + 4 > $__astroCompiler_N) __oob($t239);
$l4 = unpack('V', $__astroCompiler_M, $t239)[1];
$t240 = ($l4 === 4294967294);
if ($t240) { break 1; }
$t241 = $l3 + 28; if ($t241 < 0 || $t241 + 4 > $__astroCompiler_N) __oob($t241);
$t242 = $l0 + 28; $t243 = unpack('V', $__astroCompiler_M, $t241)[1]; if ($t242 < 0 || $t242 + 4 > $__astroCompiler_N) __oob($t242);
$__astroCompiler_M[$t242] = chr($t243 & 255); $__astroCompiler_M[$t242 + 1] = chr(($t243 >> 8) & 255); $__astroCompiler_M[$t242 + 2] = chr(($t243 >> 16) & 255); $__astroCompiler_M[$t242 + 3] = chr(($t243 >> 24) & 255);
$t244 = $l3 + 20; if ($t244 < 0 || $t244 + 8 > $__astroCompiler_N) __oob($t244);
$t245 = $l0 + 20; $t246 = unpack('P', $__astroCompiler_M, $t244)[1]; if ($t245 < 0 || $t245 + 8 > $__astroCompiler_N) __oob($t245);
__st64($__astroCompiler_M, $t245, $t246);
$t247 = $l3 + 12; if ($t247 < 0 || $t247 + 8 > $__astroCompiler_N) __oob($t247);
$t248 = $l0 + 12; $t249 = unpack('P', $__astroCompiler_M, $t247)[1]; if ($t248 < 0 || $t248 + 8 > $__astroCompiler_N) __oob($t248);
__st64($__astroCompiler_M, $t248, $t249);
$t250 = $l3 + 4; if ($t250 < 0 || $t250 + 8 > $__astroCompiler_N) __oob($t250);
$t251 = $l0 + 4; $t252 = unpack('P', $__astroCompiler_M, $t250)[1]; if ($t251 < 0 || $t251 + 8 > $__astroCompiler_N) __oob($t251);
__st64($__astroCompiler_M, $t251, $t252);
$t253 = $l0; $t254 = $l4; if ($t253 < 0 || $t253 + 4 > $__astroCompiler_N) __oob($t253);
$__astroCompiler_M[$t253] = chr($t254 & 255); $__astroCompiler_M[$t253 + 1] = chr(($t254 >> 8) & 255); $__astroCompiler_M[$t253 + 2] = chr(($t254 >> 16) & 255); $__astroCompiler_M[$t253 + 3] = chr(($t254 >> 24) & 255);
break 3;
} while (false);
$l4 = __mul32($l10, 40);
$t255 = $l1 + 40; if ($t255 < 0 || $t255 + 4 > $__astroCompiler_N) __oob($t255);
$l5 = unpack('V', $__astroCompiler_M, $t255)[1];
$l6 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t256 = ($l4 === 0);
if ($t256) { break 2; }
do {
$t257 = $l6 & 1;
if ($t257) { break 1; }
do {
$t258 = $l2 + 228; if ($t258 < 0 || $t258 + 1 > $__astroCompiler_N) __oob($t258);
$t259 = ord($__astroCompiler_M[$t258]);
if ($t259) { break 1; }
C7486::f7486($l3, $l2, 10);
$t260 = $l3; if ($t260 < 0 || $t260 + 4 > $__astroCompiler_N) __oob($t260);
$l6 = unpack('V', $__astroCompiler_M, $t260)[1];
$t261 = ($l6 === 4294967294);
if ($t261) { break 1; }
$t262 = $l3 + 28; if ($t262 < 0 || $t262 + 4 > $__astroCompiler_N) __oob($t262);
$t263 = $l0 + 28; $t264 = unpack('V', $__astroCompiler_M, $t262)[1]; if ($t263 < 0 || $t263 + 4 > $__astroCompiler_N) __oob($t263);
$__astroCompiler_M[$t263] = chr($t264 & 255); $__astroCompiler_M[$t263 + 1] = chr(($t264 >> 8) & 255); $__astroCompiler_M[$t263 + 2] = chr(($t264 >> 16) & 255); $__astroCompiler_M[$t263 + 3] = chr(($t264 >> 24) & 255);
$t265 = $l3 + 20; if ($t265 < 0 || $t265 + 8 > $__astroCompiler_N) __oob($t265);
$t266 = $l0 + 20; $t267 = unpack('P', $__astroCompiler_M, $t265)[1]; if ($t266 < 0 || $t266 + 8 > $__astroCompiler_N) __oob($t266);
__st64($__astroCompiler_M, $t266, $t267);
$t268 = $l3 + 12; if ($t268 < 0 || $t268 + 8 > $__astroCompiler_N) __oob($t268);
$t269 = $l0 + 12; $t270 = unpack('P', $__astroCompiler_M, $t268)[1]; if ($t269 < 0 || $t269 + 8 > $__astroCompiler_N) __oob($t269);
__st64($__astroCompiler_M, $t269, $t270);
$t271 = $l3 + 4; if ($t271 < 0 || $t271 + 8 > $__astroCompiler_N) __oob($t271);
$t272 = $l0 + 4; $t273 = unpack('P', $__astroCompiler_M, $t271)[1]; if ($t272 < 0 || $t272 + 8 > $__astroCompiler_N) __oob($t272);
__st64($__astroCompiler_M, $t272, $t273);
$t274 = $l0; $t275 = $l6; if ($t274 < 0 || $t274 + 4 > $__astroCompiler_N) __oob($t274);
$__astroCompiler_M[$t274] = chr($t275 & 255); $__astroCompiler_M[$t274 + 1] = chr(($t275 >> 8) & 255); $__astroCompiler_M[$t274 + 2] = chr(($t275 >> 16) & 255); $__astroCompiler_M[$t274 + 3] = chr(($t275 >> 24) & 255);
break 5;
} while (false);
C8876::f8876($l3, $l2);
$t276 = $l3; if ($t276 < 0 || $t276 + 4 > $__astroCompiler_N) __oob($t276);
$l6 = unpack('V', $__astroCompiler_M, $t276)[1];
$t277 = ($l6 === 4294967294);
if ($t277) { break 1; }
$t278 = $l3 + 28; if ($t278 < 0 || $t278 + 4 > $__astroCompiler_N) __oob($t278);
$t279 = $l0 + 28; $t280 = unpack('V', $__astroCompiler_M, $t278)[1]; if ($t279 < 0 || $t279 + 4 > $__astroCompiler_N) __oob($t279);
$__astroCompiler_M[$t279] = chr($t280 & 255); $__astroCompiler_M[$t279 + 1] = chr(($t280 >> 8) & 255); $__astroCompiler_M[$t279 + 2] = chr(($t280 >> 16) & 255); $__astroCompiler_M[$t279 + 3] = chr(($t280 >> 24) & 255);
$t281 = $l3 + 20; if ($t281 < 0 || $t281 + 8 > $__astroCompiler_N) __oob($t281);
$t282 = $l0 + 20; $t283 = unpack('P', $__astroCompiler_M, $t281)[1]; if ($t282 < 0 || $t282 + 8 > $__astroCompiler_N) __oob($t282);
__st64($__astroCompiler_M, $t282, $t283);
$t284 = $l3 + 12; if ($t284 < 0 || $t284 + 8 > $__astroCompiler_N) __oob($t284);
$t285 = $l0 + 12; $t286 = unpack('P', $__astroCompiler_M, $t284)[1]; if ($t285 < 0 || $t285 + 8 > $__astroCompiler_N) __oob($t285);
__st64($__astroCompiler_M, $t285, $t286);
$t287 = $l3 + 4; if ($t287 < 0 || $t287 + 8 > $__astroCompiler_N) __oob($t287);
$t288 = $l0 + 4; $t289 = unpack('P', $__astroCompiler_M, $t287)[1]; if ($t288 < 0 || $t288 + 8 > $__astroCompiler_N) __oob($t288);
__st64($__astroCompiler_M, $t288, $t289);
$t290 = $l0; $t291 = $l6; if ($t290 < 0 || $t290 + 4 > $__astroCompiler_N) __oob($t290);
$__astroCompiler_M[$t290] = chr($t291 & 255); $__astroCompiler_M[$t290 + 1] = chr(($t291 >> 8) & 255); $__astroCompiler_M[$t290 + 2] = chr(($t291 >> 16) & 255); $__astroCompiler_M[$t290 + 3] = chr(($t291 >> 24) & 255);
break 4;
} while (false);
C653::f653($l3, $l5, $l2);
do {
$t292 = $l3; if ($t292 < 0 || $t292 + 4 > $__astroCompiler_N) __oob($t292);
$l6 = unpack('V', $__astroCompiler_M, $t292)[1];
$t293 = ($l6 === 4294967294);
if ($t293) { break 1; }
$t294 = $l3 + 28; if ($t294 < 0 || $t294 + 4 > $__astroCompiler_N) __oob($t294);
$t295 = $l0 + 28; $t296 = unpack('V', $__astroCompiler_M, $t294)[1]; if ($t295 < 0 || $t295 + 4 > $__astroCompiler_N) __oob($t295);
$__astroCompiler_M[$t295] = chr($t296 & 255); $__astroCompiler_M[$t295 + 1] = chr(($t296 >> 8) & 255); $__astroCompiler_M[$t295 + 2] = chr(($t296 >> 16) & 255); $__astroCompiler_M[$t295 + 3] = chr(($t296 >> 24) & 255);
$t297 = $l3 + 20; if ($t297 < 0 || $t297 + 8 > $__astroCompiler_N) __oob($t297);
$t298 = $l0 + 20; $t299 = unpack('P', $__astroCompiler_M, $t297)[1]; if ($t298 < 0 || $t298 + 8 > $__astroCompiler_N) __oob($t298);
__st64($__astroCompiler_M, $t298, $t299);
$t300 = $l3 + 12; if ($t300 < 0 || $t300 + 8 > $__astroCompiler_N) __oob($t300);
$t301 = $l0 + 12; $t302 = unpack('P', $__astroCompiler_M, $t300)[1]; if ($t301 < 0 || $t301 + 8 > $__astroCompiler_N) __oob($t301);
__st64($__astroCompiler_M, $t301, $t302);
$t303 = $l3 + 4; if ($t303 < 0 || $t303 + 8 > $__astroCompiler_N) __oob($t303);
$t304 = $l0 + 4; $t305 = unpack('P', $__astroCompiler_M, $t303)[1]; if ($t304 < 0 || $t304 + 8 > $__astroCompiler_N) __oob($t304);
__st64($__astroCompiler_M, $t304, $t305);
$t306 = $l0; $t307 = $l6; if ($t306 < 0 || $t306 + 4 > $__astroCompiler_N) __oob($t306);
$__astroCompiler_M[$t306] = chr($t307 & 255); $__astroCompiler_M[$t306 + 1] = chr(($t307 >> 8) & 255); $__astroCompiler_M[$t306 + 2] = chr(($t307 >> 16) & 255); $__astroCompiler_M[$t306 + 3] = chr(($t307 >> 24) & 255);
break 4;
} while (false);
$l5 = ($l5 + 40) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967256) & 0xFFFFFFFF;
$l6 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t308 = $l2 + 231; if ($t308 < 0 || $t308 + 1 > $__astroCompiler_N) __oob($t308);
$t309 = $l2 + 231; $t310 = ((ord($__astroCompiler_M[$t308])) + 4294967294) & 0xFFFFFFFF; if ($t309 < 0 || $t309 + 1 > $__astroCompiler_N) __oob($t309);
$__astroCompiler_M[$t309] = chr($t310 & 255);
C8876::f8876($l3, $l2);
do {
$t311 = $l3; if ($t311 < 0 || $t311 + 4 > $__astroCompiler_N) __oob($t311);
$l4 = unpack('V', $__astroCompiler_M, $t311)[1];
$t312 = ($l4 === 4294967294);
if ($t312) { break 1; }
$t313 = $l3 + 28; if ($t313 < 0 || $t313 + 4 > $__astroCompiler_N) __oob($t313);
$t314 = $l0 + 28; $t315 = unpack('V', $__astroCompiler_M, $t313)[1]; if ($t314 < 0 || $t314 + 4 > $__astroCompiler_N) __oob($t314);
$__astroCompiler_M[$t314] = chr($t315 & 255); $__astroCompiler_M[$t314 + 1] = chr(($t315 >> 8) & 255); $__astroCompiler_M[$t314 + 2] = chr(($t315 >> 16) & 255); $__astroCompiler_M[$t314 + 3] = chr(($t315 >> 24) & 255);
$t316 = $l3 + 20; if ($t316 < 0 || $t316 + 8 > $__astroCompiler_N) __oob($t316);
$t317 = $l0 + 20; $t318 = unpack('P', $__astroCompiler_M, $t316)[1]; if ($t317 < 0 || $t317 + 8 > $__astroCompiler_N) __oob($t317);
__st64($__astroCompiler_M, $t317, $t318);
$t319 = $l3 + 12; if ($t319 < 0 || $t319 + 8 > $__astroCompiler_N) __oob($t319);
$t320 = $l0 + 12; $t321 = unpack('P', $__astroCompiler_M, $t319)[1]; if ($t320 < 0 || $t320 + 8 > $__astroCompiler_N) __oob($t320);
__st64($__astroCompiler_M, $t320, $t321);
$t322 = $l3 + 4; if ($t322 < 0 || $t322 + 8 > $__astroCompiler_N) __oob($t322);
$t323 = $l0 + 4; $t324 = unpack('P', $__astroCompiler_M, $t322)[1]; if ($t323 < 0 || $t323 + 8 > $__astroCompiler_N) __oob($t323);
__st64($__astroCompiler_M, $t323, $t324);
$t325 = $l0; $t326 = $l4; if ($t325 < 0 || $t325 + 4 > $__astroCompiler_N) __oob($t325);
$__astroCompiler_M[$t325] = chr($t326 & 255); $__astroCompiler_M[$t325 + 1] = chr(($t326 >> 8) & 255); $__astroCompiler_M[$t325 + 2] = chr(($t326 >> 16) & 255); $__astroCompiler_M[$t325 + 3] = chr(($t326 >> 24) & 255);
break 2;
} while (false);
C7486::f7486($l0, $l2, 125);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
