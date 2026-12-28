<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C729 {
public static function f729($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = (($l4 > 1)) ? (($l4 + 4294967294) & 0xFFFFFFFF) : 6;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 7; } elseif ($t1 === 2) { break 6; } elseif ($t1 === 3) { break 5; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 3; } elseif ($t1 === 6) { break 2; } else { break 1; }
} while (false);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1082795, 3);
do {
$t2 = $l3 + 16; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l4 === 4294967294);
if ($t3) { break 1; }
$t4 = $l3 + 44; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 28; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l3 + 36; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 20; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l3 + 28; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 12; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l3 + 20; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 4; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l0; $t17 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 8;
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 58, 0);
do {
$t18 = $l3 + 16; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = ($l4 === 4294967294);
if ($t19) { break 1; }
$t20 = $l3 + 44; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 28; $t22 = unpack('V', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3 + 36; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 20; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l3 + 28; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 12; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = $l3 + 20; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 4; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l0; $t33 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
break 8;
} while (false);
$t34 = $l1 + 12; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l5 = unpack('V', $__astroCompiler_M, $t34)[1];
$l4 = __mul32($l5, 40);
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t35 = $l1 + 8; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l1 = unpack('V', $__astroCompiler_M, $t35)[1];
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t36 = ($l4 === 0);
if ($t36) { break 1; }
C715::f715(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
$t37 = $l3 + 16; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l7 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = ($l7 === 4294967294);
if ($t38) { break 2; }
$t39 = $l3 + 44; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l0 + 28; $t41 = unpack('V', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l3 + 36; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l0 + 20; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l3 + 28; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 12; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l3 + 20; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l0 + 4; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l0; $t52 = $l7; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
break 10;
} while (false);
$t53 = $l0; $t54 = 4294967294; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
break 9;
} while (false);
do {
$t55 = ($l5 >= $l6);
if ($t55) { break 1; }
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 44, 0);
$t56 = $l3 + 16; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l7 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = ($l7 === 4294967294);
if ($t57) { break 1; }
$t58 = $l3 + 44; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = $l0 + 28; $t60 = unpack('V', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l3 + 36; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$t62 = $l0 + 20; $t63 = unpack('P', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__st64($__astroCompiler_M, $t62, $t63);
$t64 = $l3 + 28; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l0 + 12; $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l3 + 20; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l0 + 4; $t69 = unpack('P', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l0; $t71 = $l7; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
break 9;
} while (false);
$l1 = ($l1 + 40) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967256) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C244::f244(($l3 + 8) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t72 = $l3 + 8; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = $l3 + 12; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t72)[1], unpack('V', $__astroCompiler_M, $t73)[1]);
do {
$t74 = $l3 + 16; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l4 = unpack('V', $__astroCompiler_M, $t74)[1];
$t75 = ($l4 === 4294967294);
if ($t75) { break 1; }
$t76 = $l3 + 44; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = $l0 + 28; $t78 = unpack('V', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l3 + 36; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l0 + 20; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
$t82 = $l3 + 28; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
$t83 = $l0 + 12; $t84 = unpack('P', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = $l3 + 20; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
$t86 = $l0 + 4; $t87 = unpack('P', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
$t88 = $l0; $t89 = $l4; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
break 7;
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 58, 0);
do {
$t90 = $l3 + 16; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$l4 = unpack('V', $__astroCompiler_M, $t90)[1];
$t91 = ($l4 === 4294967294);
if ($t91) { break 1; }
$t92 = $l3 + 44; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$t93 = $l0 + 28; $t94 = unpack('V', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l3 + 36; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l0 + 20; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l3 + 28; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
$t99 = $l0 + 12; $t100 = unpack('P', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
$t101 = $l3 + 20; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
$t102 = $l0 + 4; $t103 = unpack('P', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
__st64($__astroCompiler_M, $t102, $t103);
$t104 = $l0; $t105 = $l4; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
break 7;
} while (false);
C8868::f8868($l0, ($l1 + 12) & 0xFFFFFFFF, $l2, 1);
break 6;
} while (false);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1082831, 13);
do {
$t106 = $l3 + 16; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l4 = unpack('V', $__astroCompiler_M, $t106)[1];
$t107 = ($l4 === 4294967294);
if ($t107) { break 1; }
$t108 = $l3 + 44; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$t109 = $l0 + 28; $t110 = unpack('V', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l3 + 36; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l0 + 20; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = $l3 + 28; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
$t115 = $l0 + 12; $t116 = unpack('P', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
$t117 = $l3 + 20; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
$t118 = $l0 + 4; $t119 = unpack('P', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
$t120 = $l0; $t121 = $l4; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
break 6;
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 58, 0);
do {
$t122 = $l3 + 16; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l4 = unpack('V', $__astroCompiler_M, $t122)[1];
$t123 = ($l4 === 4294967294);
if ($t123) { break 1; }
$t124 = $l3 + 44; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$t125 = $l0 + 28; $t126 = unpack('V', $__astroCompiler_M, $t124)[1]; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l3 + 36; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
$t128 = $l0 + 20; $t129 = unpack('P', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
__st64($__astroCompiler_M, $t128, $t129);
$t130 = $l3 + 28; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
$t131 = $l0 + 12; $t132 = unpack('P', $__astroCompiler_M, $t130)[1]; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
__st64($__astroCompiler_M, $t131, $t132);
$t133 = $l3 + 20; if ($t133 < 0 || $t133 + 8 > $__astroCompiler_N) __oob($t133);
$t134 = $l0 + 4; $t135 = unpack('P', $__astroCompiler_M, $t133)[1]; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
__st64($__astroCompiler_M, $t134, $t135);
$t136 = $l0; $t137 = $l4; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
break 6;
} while (false);
C647::f647($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 5;
} while (false);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1082819, 12);
do {
$t138 = $l3 + 16; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$l4 = unpack('V', $__astroCompiler_M, $t138)[1];
$t139 = ($l4 === 4294967294);
if ($t139) { break 1; }
$t140 = $l3 + 44; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$t141 = $l0 + 28; $t142 = unpack('V', $__astroCompiler_M, $t140)[1]; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255); $__astroCompiler_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroCompiler_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroCompiler_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l3 + 36; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
$t144 = $l0 + 20; $t145 = unpack('P', $__astroCompiler_M, $t143)[1]; if ($t144 < 0 || $t144 + 8 > $__astroCompiler_N) __oob($t144);
__st64($__astroCompiler_M, $t144, $t145);
$t146 = $l3 + 28; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
$t147 = $l0 + 12; $t148 = unpack('P', $__astroCompiler_M, $t146)[1]; if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
__st64($__astroCompiler_M, $t147, $t148);
$t149 = $l3 + 20; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
$t150 = $l0 + 4; $t151 = unpack('P', $__astroCompiler_M, $t149)[1]; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
__st64($__astroCompiler_M, $t150, $t151);
$t152 = $l0; $t153 = $l4; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$__astroCompiler_M[$t152] = chr($t153 & 255); $__astroCompiler_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroCompiler_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroCompiler_M[$t152 + 3] = chr(($t153 >> 24) & 255);
break 5;
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 58, 0);
do {
$t154 = $l3 + 16; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$l4 = unpack('V', $__astroCompiler_M, $t154)[1];
$t155 = ($l4 === 4294967294);
if ($t155) { break 1; }
$t156 = $l3 + 44; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$t157 = $l0 + 28; $t158 = unpack('V', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255); $__astroCompiler_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroCompiler_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroCompiler_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l3 + 36; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
$t160 = $l0 + 20; $t161 = unpack('P', $__astroCompiler_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
__st64($__astroCompiler_M, $t160, $t161);
$t162 = $l3 + 28; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
$t163 = $l0 + 12; $t164 = unpack('P', $__astroCompiler_M, $t162)[1]; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
__st64($__astroCompiler_M, $t163, $t164);
$t165 = $l3 + 20; if ($t165 < 0 || $t165 + 8 > $__astroCompiler_N) __oob($t165);
$t166 = $l0 + 4; $t167 = unpack('P', $__astroCompiler_M, $t165)[1]; if ($t166 < 0 || $t166 + 8 > $__astroCompiler_N) __oob($t166);
__st64($__astroCompiler_M, $t166, $t167);
$t168 = $l0; $t169 = $l4; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$__astroCompiler_M[$t168] = chr($t169 & 255); $__astroCompiler_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroCompiler_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroCompiler_M[$t168 + 3] = chr(($t169 >> 24) & 255);
break 5;
} while (false);
C718::f718($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 4;
} while (false);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1082808, 11);
do {
$t170 = $l3 + 16; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$l4 = unpack('V', $__astroCompiler_M, $t170)[1];
$t171 = ($l4 === 4294967294);
if ($t171) { break 1; }
$t172 = $l3 + 44; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$t173 = $l0 + 28; $t174 = unpack('V', $__astroCompiler_M, $t172)[1]; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$__astroCompiler_M[$t173] = chr($t174 & 255); $__astroCompiler_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroCompiler_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroCompiler_M[$t173 + 3] = chr(($t174 >> 24) & 255);
$t175 = $l3 + 36; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
$t176 = $l0 + 20; $t177 = unpack('P', $__astroCompiler_M, $t175)[1]; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
__st64($__astroCompiler_M, $t176, $t177);
$t178 = $l3 + 28; if ($t178 < 0 || $t178 + 8 > $__astroCompiler_N) __oob($t178);
$t179 = $l0 + 12; $t180 = unpack('P', $__astroCompiler_M, $t178)[1]; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
__st64($__astroCompiler_M, $t179, $t180);
$t181 = $l3 + 20; if ($t181 < 0 || $t181 + 8 > $__astroCompiler_N) __oob($t181);
$t182 = $l0 + 4; $t183 = unpack('P', $__astroCompiler_M, $t181)[1]; if ($t182 < 0 || $t182 + 8 > $__astroCompiler_N) __oob($t182);
__st64($__astroCompiler_M, $t182, $t183);
$t184 = $l0; $t185 = $l4; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$__astroCompiler_M[$t184] = chr($t185 & 255); $__astroCompiler_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroCompiler_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroCompiler_M[$t184 + 3] = chr(($t185 >> 24) & 255);
break 4;
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 58, 0);
do {
$t186 = $l3 + 16; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$l4 = unpack('V', $__astroCompiler_M, $t186)[1];
$t187 = ($l4 === 4294967294);
if ($t187) { break 1; }
$t188 = $l3 + 44; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$t189 = $l0 + 28; $t190 = unpack('V', $__astroCompiler_M, $t188)[1]; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$__astroCompiler_M[$t189] = chr($t190 & 255); $__astroCompiler_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroCompiler_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroCompiler_M[$t189 + 3] = chr(($t190 >> 24) & 255);
$t191 = $l3 + 36; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
$t192 = $l0 + 20; $t193 = unpack('P', $__astroCompiler_M, $t191)[1]; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
__st64($__astroCompiler_M, $t192, $t193);
$t194 = $l3 + 28; if ($t194 < 0 || $t194 + 8 > $__astroCompiler_N) __oob($t194);
$t195 = $l0 + 12; $t196 = unpack('P', $__astroCompiler_M, $t194)[1]; if ($t195 < 0 || $t195 + 8 > $__astroCompiler_N) __oob($t195);
__st64($__astroCompiler_M, $t195, $t196);
$t197 = $l3 + 20; if ($t197 < 0 || $t197 + 8 > $__astroCompiler_N) __oob($t197);
$t198 = $l0 + 4; $t199 = unpack('P', $__astroCompiler_M, $t197)[1]; if ($t198 < 0 || $t198 + 8 > $__astroCompiler_N) __oob($t198);
__st64($__astroCompiler_M, $t198, $t199);
$t200 = $l0; $t201 = $l4; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
$__astroCompiler_M[$t200] = chr($t201 & 255); $__astroCompiler_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroCompiler_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroCompiler_M[$t200 + 3] = chr(($t201 >> 24) & 255);
break 4;
} while (false);
C717::f717($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 3;
} while (false);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1082798, 10);
do {
$t202 = $l3 + 16; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$l4 = unpack('V', $__astroCompiler_M, $t202)[1];
$t203 = ($l4 === 4294967294);
if ($t203) { break 1; }
$t204 = $l3 + 44; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$t205 = $l0 + 28; $t206 = unpack('V', $__astroCompiler_M, $t204)[1]; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$__astroCompiler_M[$t205] = chr($t206 & 255); $__astroCompiler_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroCompiler_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroCompiler_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$t207 = $l3 + 36; if ($t207 < 0 || $t207 + 8 > $__astroCompiler_N) __oob($t207);
$t208 = $l0 + 20; $t209 = unpack('P', $__astroCompiler_M, $t207)[1]; if ($t208 < 0 || $t208 + 8 > $__astroCompiler_N) __oob($t208);
__st64($__astroCompiler_M, $t208, $t209);
$t210 = $l3 + 28; if ($t210 < 0 || $t210 + 8 > $__astroCompiler_N) __oob($t210);
$t211 = $l0 + 12; $t212 = unpack('P', $__astroCompiler_M, $t210)[1]; if ($t211 < 0 || $t211 + 8 > $__astroCompiler_N) __oob($t211);
__st64($__astroCompiler_M, $t211, $t212);
$t213 = $l3 + 20; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
$t214 = $l0 + 4; $t215 = unpack('P', $__astroCompiler_M, $t213)[1]; if ($t214 < 0 || $t214 + 8 > $__astroCompiler_N) __oob($t214);
__st64($__astroCompiler_M, $t214, $t215);
$t216 = $l0; $t217 = $l4; if ($t216 < 0 || $t216 + 4 > $__astroCompiler_N) __oob($t216);
$__astroCompiler_M[$t216] = chr($t217 & 255); $__astroCompiler_M[$t216 + 1] = chr(($t217 >> 8) & 255); $__astroCompiler_M[$t216 + 2] = chr(($t217 >> 16) & 255); $__astroCompiler_M[$t216 + 3] = chr(($t217 >> 24) & 255);
break 3;
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 58, 0);
do {
$t218 = $l3 + 16; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$l4 = unpack('V', $__astroCompiler_M, $t218)[1];
$t219 = ($l4 === 4294967294);
if ($t219) { break 1; }
$t220 = $l3 + 44; if ($t220 < 0 || $t220 + 4 > $__astroCompiler_N) __oob($t220);
$t221 = $l0 + 28; $t222 = unpack('V', $__astroCompiler_M, $t220)[1]; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$__astroCompiler_M[$t221] = chr($t222 & 255); $__astroCompiler_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroCompiler_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroCompiler_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l3 + 36; if ($t223 < 0 || $t223 + 8 > $__astroCompiler_N) __oob($t223);
$t224 = $l0 + 20; $t225 = unpack('P', $__astroCompiler_M, $t223)[1]; if ($t224 < 0 || $t224 + 8 > $__astroCompiler_N) __oob($t224);
__st64($__astroCompiler_M, $t224, $t225);
$t226 = $l3 + 28; if ($t226 < 0 || $t226 + 8 > $__astroCompiler_N) __oob($t226);
$t227 = $l0 + 12; $t228 = unpack('P', $__astroCompiler_M, $t226)[1]; if ($t227 < 0 || $t227 + 8 > $__astroCompiler_N) __oob($t227);
__st64($__astroCompiler_M, $t227, $t228);
$t229 = $l3 + 20; if ($t229 < 0 || $t229 + 8 > $__astroCompiler_N) __oob($t229);
$t230 = $l0 + 4; $t231 = unpack('P', $__astroCompiler_M, $t229)[1]; if ($t230 < 0 || $t230 + 8 > $__astroCompiler_N) __oob($t230);
__st64($__astroCompiler_M, $t230, $t231);
$t232 = $l0; $t233 = $l4; if ($t232 < 0 || $t232 + 4 > $__astroCompiler_N) __oob($t232);
$__astroCompiler_M[$t232] = chr($t233 & 255); $__astroCompiler_M[$t232 + 1] = chr(($t233 >> 8) & 255); $__astroCompiler_M[$t232 + 2] = chr(($t233 >> 16) & 255); $__astroCompiler_M[$t232 + 3] = chr(($t233 >> 24) & 255);
break 3;
} while (false);
C708::f708($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 2;
} while (false);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1082336, 11);
do {
$t234 = $l3 + 16; if ($t234 < 0 || $t234 + 4 > $__astroCompiler_N) __oob($t234);
$l4 = unpack('V', $__astroCompiler_M, $t234)[1];
$t235 = ($l4 === 4294967294);
if ($t235) { break 1; }
$t236 = $l3 + 44; if ($t236 < 0 || $t236 + 4 > $__astroCompiler_N) __oob($t236);
$t237 = $l0 + 28; $t238 = unpack('V', $__astroCompiler_M, $t236)[1]; if ($t237 < 0 || $t237 + 4 > $__astroCompiler_N) __oob($t237);
$__astroCompiler_M[$t237] = chr($t238 & 255); $__astroCompiler_M[$t237 + 1] = chr(($t238 >> 8) & 255); $__astroCompiler_M[$t237 + 2] = chr(($t238 >> 16) & 255); $__astroCompiler_M[$t237 + 3] = chr(($t238 >> 24) & 255);
$t239 = $l3 + 36; if ($t239 < 0 || $t239 + 8 > $__astroCompiler_N) __oob($t239);
$t240 = $l0 + 20; $t241 = unpack('P', $__astroCompiler_M, $t239)[1]; if ($t240 < 0 || $t240 + 8 > $__astroCompiler_N) __oob($t240);
__st64($__astroCompiler_M, $t240, $t241);
$t242 = $l3 + 28; if ($t242 < 0 || $t242 + 8 > $__astroCompiler_N) __oob($t242);
$t243 = $l0 + 12; $t244 = unpack('P', $__astroCompiler_M, $t242)[1]; if ($t243 < 0 || $t243 + 8 > $__astroCompiler_N) __oob($t243);
__st64($__astroCompiler_M, $t243, $t244);
$t245 = $l3 + 20; if ($t245 < 0 || $t245 + 8 > $__astroCompiler_N) __oob($t245);
$t246 = $l0 + 4; $t247 = unpack('P', $__astroCompiler_M, $t245)[1]; if ($t246 < 0 || $t246 + 8 > $__astroCompiler_N) __oob($t246);
__st64($__astroCompiler_M, $t246, $t247);
$t248 = $l0; $t249 = $l4; if ($t248 < 0 || $t248 + 4 > $__astroCompiler_N) __oob($t248);
$__astroCompiler_M[$t248] = chr($t249 & 255); $__astroCompiler_M[$t248 + 1] = chr(($t249 >> 8) & 255); $__astroCompiler_M[$t248 + 2] = chr(($t249 >> 16) & 255); $__astroCompiler_M[$t248 + 3] = chr(($t249 >> 24) & 255);
break 2;
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 58, 0);
do {
$t250 = $l3 + 16; if ($t250 < 0 || $t250 + 4 > $__astroCompiler_N) __oob($t250);
$l4 = unpack('V', $__astroCompiler_M, $t250)[1];
$t251 = ($l4 === 4294967294);
if ($t251) { break 1; }
$t252 = $l3 + 44; if ($t252 < 0 || $t252 + 4 > $__astroCompiler_N) __oob($t252);
$t253 = $l0 + 28; $t254 = unpack('V', $__astroCompiler_M, $t252)[1]; if ($t253 < 0 || $t253 + 4 > $__astroCompiler_N) __oob($t253);
$__astroCompiler_M[$t253] = chr($t254 & 255); $__astroCompiler_M[$t253 + 1] = chr(($t254 >> 8) & 255); $__astroCompiler_M[$t253 + 2] = chr(($t254 >> 16) & 255); $__astroCompiler_M[$t253 + 3] = chr(($t254 >> 24) & 255);
$t255 = $l3 + 36; if ($t255 < 0 || $t255 + 8 > $__astroCompiler_N) __oob($t255);
$t256 = $l0 + 20; $t257 = unpack('P', $__astroCompiler_M, $t255)[1]; if ($t256 < 0 || $t256 + 8 > $__astroCompiler_N) __oob($t256);
__st64($__astroCompiler_M, $t256, $t257);
$t258 = $l3 + 28; if ($t258 < 0 || $t258 + 8 > $__astroCompiler_N) __oob($t258);
$t259 = $l0 + 12; $t260 = unpack('P', $__astroCompiler_M, $t258)[1]; if ($t259 < 0 || $t259 + 8 > $__astroCompiler_N) __oob($t259);
__st64($__astroCompiler_M, $t259, $t260);
$t261 = $l3 + 20; if ($t261 < 0 || $t261 + 8 > $__astroCompiler_N) __oob($t261);
$t262 = $l0 + 4; $t263 = unpack('P', $__astroCompiler_M, $t261)[1]; if ($t262 < 0 || $t262 + 8 > $__astroCompiler_N) __oob($t262);
__st64($__astroCompiler_M, $t262, $t263);
$t264 = $l0; $t265 = $l4; if ($t264 < 0 || $t264 + 4 > $__astroCompiler_N) __oob($t264);
$__astroCompiler_M[$t264] = chr($t265 & 255); $__astroCompiler_M[$t264 + 1] = chr(($t265 >> 8) & 255); $__astroCompiler_M[$t264 + 2] = chr(($t265 >> 16) & 255); $__astroCompiler_M[$t264 + 3] = chr(($t265 >> 24) & 255);
break 2;
} while (false);
C10155::f10155($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
} while (false);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
