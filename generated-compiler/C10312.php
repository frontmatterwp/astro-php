<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10312 {
public static function f10312($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l1 + 44; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C8874::f8874($l3, $l2, 1209132, 6);
$t2 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l4 === 4294967294);
if ($t3) { break 1; }
$t4 = $l3 + 28; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 28; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l3 + 20; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 20; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l3 + 12; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 12; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l3 + 4; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 4; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
break 2;
} while (false);
C10136::f10136($l3, $l1, $l2);
do {
$t16 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l4 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l4 === 4294967294);
if ($t17) { break 1; }
$t18 = $l3 + 28; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l0 + 28; $t20 = unpack('V', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3 + 20; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 20; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l3 + 12; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l0 + 12; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l3 + 4; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l0 + 4; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
break 2;
} while (false);
C7486::f7486($l3, $l2, 32);
do {
$t30 = $l3; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l4 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l4 === 4294967294);
if ($t31) { break 1; }
$t32 = $l3 + 28; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 28; $t34 = unpack('V', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l3 + 20; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 20; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l3 + 12; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 12; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l3 + 4; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l0 + 4; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
break 2;
} while (false);
C10136::f10136($l3, ($l1 + 8) & 0xFFFFFFFF, $l2);
do {
$t44 = $l3; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l4 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = ($l4 === 4294967294);
if ($t45) { break 1; }
$t46 = $l3 + 28; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 28; $t48 = unpack('V', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l3 + 20; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l0 + 20; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l3 + 12; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l0 + 12; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l3 + 4; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$t56 = $l0 + 4; $t57 = unpack('P', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
break 2;
} while (false);
$t58 = $l3; $t59 = 0; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$l5 = ($l1 + 16) & 0xFFFFFFFF;
$t60 = C10230::f10230($l5, $l3);
$l4 = $t60;
C9478::f9478($l3);
do {
do {
$t61 = $l4;
if ($t61) { break 1; }
$t62 = $l3; $t63 = 0; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__st64($__astroCompiler_M, $t62, $t63);
$t64 = C10230::f10230(($l1 + 24) & 0xFFFFFFFF, $l3);
$l4 = $t64;
C9478::f9478($l3);
$t65 = ($l4 === 0);
if ($t65) { break 2; }
} while (false);
C7486::f7486($l3, $l2, 32);
do {
$t66 = $l3; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l4 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = ($l4 === 4294967294);
if ($t67) { break 1; }
$t68 = $l3 + 28; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = $l0 + 28; $t70 = unpack('V', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l3 + 20; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 20; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l3 + 12; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 12; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l3 + 4; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 4; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
break 3;
} while (false);
C10136::f10136($l3, $l5, $l2);
do {
$t80 = $l3; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l4 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = ($l4 === 4294967294);
if ($t81) { break 1; }
$t82 = $l3 + 28; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = $l0 + 28; $t84 = unpack('V', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l3 + 20; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
$t86 = $l0 + 20; $t87 = unpack('P', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
$t88 = $l3 + 12; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l0 + 12; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l3 + 4; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 4; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
break 3;
} while (false);
$t94 = $l3; $t95 = 0; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$l5 = ($l1 + 24) & 0xFFFFFFFF;
$t96 = C10230::f10230($l5, $l3);
$l4 = $t96;
C9478::f9478($l3);
$t97 = ($l4 === 0);
if ($t97) { break 1; }
C7486::f7486($l3, $l2, 32);
do {
$t98 = $l3; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l4 = unpack('V', $__astroCompiler_M, $t98)[1];
$t99 = ($l4 === 4294967294);
if ($t99) { break 1; }
$t100 = $l3 + 28; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$t101 = $l0 + 28; $t102 = unpack('V', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l3 + 20; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$t104 = $l0 + 20; $t105 = unpack('P', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
$t106 = $l3 + 12; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
$t107 = $l0 + 12; $t108 = unpack('P', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
$t109 = $l3 + 4; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
$t110 = $l0 + 4; $t111 = unpack('P', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
__st64($__astroCompiler_M, $t110, $t111);
break 3;
} while (false);
C10136::f10136($l3, $l5, $l2);
$t112 = $l3; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$l4 = unpack('V', $__astroCompiler_M, $t112)[1];
$t113 = ($l4 === 4294967294);
if ($t113) { break 1; }
$t114 = $l3 + 28; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$t115 = $l0 + 28; $t116 = unpack('V', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l3 + 20; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
$t118 = $l0 + 20; $t119 = unpack('P', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
$t120 = $l3 + 12; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
$t121 = $l0 + 12; $t122 = unpack('P', $__astroCompiler_M, $t120)[1]; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
__st64($__astroCompiler_M, $t121, $t122);
$t123 = $l3 + 4; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
$t124 = $l0 + 4; $t125 = unpack('P', $__astroCompiler_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
__st64($__astroCompiler_M, $t124, $t125);
break 2;
} while (false);
$t126 = $l3; $t127 = 0; if ($t126 < 0 || $t126 + 1 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255);
$l5 = ($l1 + 32) & 0xFFFFFFFF;
$t128 = C10231::f10231($l5, $l3);
$l1 = $t128;
C8883::f8883($l3);
$l4 = 4294967294;
$t129 = ($l1 === 0);
if ($t129) { break 1; }
C7486::f7486($l3, $l2, 32);
do {
$t130 = $l3; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l4 = unpack('V', $__astroCompiler_M, $t130)[1];
$t131 = ($l4 === 4294967294);
if ($t131) { break 1; }
$t132 = $l3 + 28; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$t133 = $l0 + 28; $t134 = unpack('V', $__astroCompiler_M, $t132)[1]; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l3 + 20; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
$t136 = $l0 + 20; $t137 = unpack('P', $__astroCompiler_M, $t135)[1]; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
__st64($__astroCompiler_M, $t136, $t137);
$t138 = $l3 + 12; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
$t139 = $l0 + 12; $t140 = unpack('P', $__astroCompiler_M, $t138)[1]; if ($t139 < 0 || $t139 + 8 > $__astroCompiler_N) __oob($t139);
__st64($__astroCompiler_M, $t139, $t140);
$t141 = $l3 + 4; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
$t142 = $l0 + 4; $t143 = unpack('P', $__astroCompiler_M, $t141)[1]; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
__st64($__astroCompiler_M, $t142, $t143);
break 2;
} while (false);
C8686::f8686($l3, $l5, $l2);
do {
$t144 = $l3; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$l4 = unpack('V', $__astroCompiler_M, $t144)[1];
$t145 = ($l4 === 4294967294);
if ($t145) { break 1; }
$t146 = $l3 + 28; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$t147 = $l0 + 28; $t148 = unpack('V', $__astroCompiler_M, $t146)[1]; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l3 + 20; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
$t150 = $l0 + 20; $t151 = unpack('P', $__astroCompiler_M, $t149)[1]; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
__st64($__astroCompiler_M, $t150, $t151);
$t152 = $l3 + 12; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
$t153 = $l0 + 12; $t154 = unpack('P', $__astroCompiler_M, $t152)[1]; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
__st64($__astroCompiler_M, $t153, $t154);
$t155 = $l3 + 4; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
$t156 = $l0 + 4; $t157 = unpack('P', $__astroCompiler_M, $t155)[1]; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
__st64($__astroCompiler_M, $t156, $t157);
break 2;
} while (false);
$l4 = 4294967294;
} while (false);
$t158 = $l0; $t159 = $l4; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$__astroCompiler_M[$t158] = chr($t159 & 255); $__astroCompiler_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroCompiler_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroCompiler_M[$t158 + 3] = chr(($t159 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
