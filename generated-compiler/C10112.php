<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10112 {
public static function f10112($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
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
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = (($l4 > 4)) ? (($l4 + 4294967291) & 0xFFFFFFFF) : 3;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 6; } elseif ($t1 === 6) { break 7; } elseif ($t1 === 7) { break 8; } elseif ($t1 === 8) { break 9; } elseif ($t1 === 9) { break 10; } else { break 1; }
} while (false);
C8874::f8874($l3, $l2, 1205808, 5);
do {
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
$t16 = $l0; $t17 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 14;
} while (false);
C10113::f10113($l3, ($l1 + 4) & 0xFFFFFFFF, $l2);
do {
$t18 = $l3; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l1 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = ($l1 === 4294967294);
if ($t19) { break 1; }
$t20 = $l3 + 28; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 28; $t22 = unpack('V', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3 + 20; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 20; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l3 + 12; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 12; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = $l3 + 4; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 4; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l0; $t33 = $l1; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
break 14;
} while (false);
C7486::f7486($l0, $l2, 41);
break 13;
} while (false);
C8874::f8874($l3, $l2, 1205813, 4);
do {
$t34 = $l3; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l4 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = ($l4 === 4294967294);
if ($t35) { break 1; }
$t36 = $l3 + 28; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l0 + 28; $t38 = unpack('V', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l3 + 20; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l0 + 20; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
$t42 = $l3 + 12; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l0 + 12; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l3 + 4; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 4; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l0; $t49 = $l4; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
break 13;
} while (false);
$t50 = $l1 + 12; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l4 = __mul32((unpack('V', $__astroCompiler_M, $t50)[1]), 12);
$t51 = $l1 + 8; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l1 = unpack('V', $__astroCompiler_M, $t51)[1];
$l5 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t52 = ($l4 === 0);
if ($t52) { break 10; }
do {
$t53 = $l5 & 1;
if ($t53) { break 1; }
C7476::f7476($l3, $l2, 44, 0);
$t54 = $l3; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l5 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = ($l5 === 4294967294);
if ($t55) { break 1; }
$t56 = $l3 + 28; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = $l0 + 28; $t58 = unpack('V', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l3 + 20; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l0 + 20; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l3 + 12; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l0 + 12; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l3 + 4; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 4; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l0; $t69 = $l5; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
break 14;
} while (false);
C10113::f10113($l3, $l1, $l2);
do {
$t70 = $l3; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l5 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = ($l5 === 4294967294);
if ($t71) { break 1; }
$t72 = $l3 + 28; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = $l0 + 28; $t74 = unpack('V', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l3 + 20; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$t76 = $l0 + 20; $t77 = unpack('P', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
$t78 = $l3 + 12; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
$t79 = $l0 + 12; $t80 = unpack('P', $__astroCompiler_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
$t81 = $l3 + 4; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
$t82 = $l0 + 4; $t83 = unpack('P', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
__st64($__astroCompiler_M, $t82, $t83);
$t84 = $l0; $t85 = $l5; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
break 14;
} while (false);
$l1 = ($l1 + 12) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967284) & 0xFFFFFFFF;
$l5 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C8874::f8874($l3, $l2, 1205817, 4);
do {
$t86 = $l3; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$l4 = unpack('V', $__astroCompiler_M, $t86)[1];
$t87 = ($l4 === 4294967294);
if ($t87) { break 1; }
$t88 = $l3 + 28; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = $l0 + 28; $t90 = unpack('V', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l3 + 20; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 20; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l3 + 12; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$t95 = $l0 + 12; $t96 = unpack('P', $__astroCompiler_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l3 + 4; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
$t98 = $l0 + 4; $t99 = unpack('P', $__astroCompiler_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
__st64($__astroCompiler_M, $t98, $t99);
$t100 = $l0; $t101 = $l4; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
break 12;
} while (false);
$t102 = $l1 + 12; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$l4 = __mul32((unpack('V', $__astroCompiler_M, $t102)[1]), 12);
$t103 = $l1 + 8; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$l1 = unpack('V', $__astroCompiler_M, $t103)[1];
$l5 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t104 = ($l4 === 0);
if ($t104) { break 10; }
do {
$t105 = $l5 & 1;
if ($t105) { break 1; }
C7476::f7476($l3, $l2, 44, 0);
$t106 = $l3; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l5 = unpack('V', $__astroCompiler_M, $t106)[1];
$t107 = ($l5 === 4294967294);
if ($t107) { break 1; }
$t108 = $l3 + 28; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$t109 = $l0 + 28; $t110 = unpack('V', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l3 + 20; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l0 + 20; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = $l3 + 12; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
$t115 = $l0 + 12; $t116 = unpack('P', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
$t117 = $l3 + 4; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
$t118 = $l0 + 4; $t119 = unpack('P', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
$t120 = $l0; $t121 = $l5; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
break 13;
} while (false);
C10113::f10113($l3, $l1, $l2);
do {
$t122 = $l3; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l5 = unpack('V', $__astroCompiler_M, $t122)[1];
$t123 = ($l5 === 4294967294);
if ($t123) { break 1; }
$t124 = $l3 + 28; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$t125 = $l0 + 28; $t126 = unpack('V', $__astroCompiler_M, $t124)[1]; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l3 + 20; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
$t128 = $l0 + 20; $t129 = unpack('P', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
__st64($__astroCompiler_M, $t128, $t129);
$t130 = $l3 + 12; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
$t131 = $l0 + 12; $t132 = unpack('P', $__astroCompiler_M, $t130)[1]; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
__st64($__astroCompiler_M, $t131, $t132);
$t133 = $l3 + 4; if ($t133 < 0 || $t133 + 8 > $__astroCompiler_N) __oob($t133);
$t134 = $l0 + 4; $t135 = unpack('P', $__astroCompiler_M, $t133)[1]; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
__st64($__astroCompiler_M, $t134, $t135);
$t136 = $l0; $t137 = $l5; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
break 13;
} while (false);
$l1 = ($l1 + 12) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967284) & 0xFFFFFFFF;
$l5 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l1 + 24) & 0xFFFFFFFF;
$l4 = ($l1 + 12) & 0xFFFFFFFF;
do {
$t138 = C9150::f9150(($l2 + 44) & 0xFFFFFFFF, 28, 512);
$t139 = $t138;
if ($t139) { break 1; }
C8874::f8874($l3, $l2, 1205821, 6);
do {
$t140 = $l3; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l6 = unpack('V', $__astroCompiler_M, $t140)[1];
$t141 = ($l6 === 4294967294);
if ($t141) { break 1; }
$t142 = $l3 + 28; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$t143 = $l0 + 28; $t144 = unpack('V', $__astroCompiler_M, $t142)[1]; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l3 + 20; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
$t146 = $l0 + 20; $t147 = unpack('P', $__astroCompiler_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
__st64($__astroCompiler_M, $t146, $t147);
$t148 = $l3 + 12; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
$t149 = $l0 + 12; $t150 = unpack('P', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__st64($__astroCompiler_M, $t149, $t150);
$t151 = $l3 + 4; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
$t152 = $l0 + 4; $t153 = unpack('P', $__astroCompiler_M, $t151)[1]; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
__st64($__astroCompiler_M, $t152, $t153);
$t154 = $l0; $t155 = $l6; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255); $__astroCompiler_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroCompiler_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroCompiler_M[$t154 + 3] = chr(($t155 >> 24) & 255);
break 12;
} while (false);
C10113::f10113($l3, $l1, $l2);
do {
$t156 = $l3; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$l1 = unpack('V', $__astroCompiler_M, $t156)[1];
$t157 = ($l1 === 4294967294);
if ($t157) { break 1; }
$t158 = $l3 + 28; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$t159 = $l0 + 28; $t160 = unpack('V', $__astroCompiler_M, $t158)[1]; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$__astroCompiler_M[$t159] = chr($t160 & 255); $__astroCompiler_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroCompiler_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroCompiler_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l3 + 20; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
$t162 = $l0 + 20; $t163 = unpack('P', $__astroCompiler_M, $t161)[1]; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
__st64($__astroCompiler_M, $t162, $t163);
$t164 = $l3 + 12; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
$t165 = $l0 + 12; $t166 = unpack('P', $__astroCompiler_M, $t164)[1]; if ($t165 < 0 || $t165 + 8 > $__astroCompiler_N) __oob($t165);
__st64($__astroCompiler_M, $t165, $t166);
$t167 = $l3 + 4; if ($t167 < 0 || $t167 + 8 > $__astroCompiler_N) __oob($t167);
$t168 = $l0 + 4; $t169 = unpack('P', $__astroCompiler_M, $t167)[1]; if ($t168 < 0 || $t168 + 8 > $__astroCompiler_N) __oob($t168);
__st64($__astroCompiler_M, $t168, $t169);
$t170 = $l0; $t171 = $l1; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$__astroCompiler_M[$t170] = chr($t171 & 255); $__astroCompiler_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroCompiler_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroCompiler_M[$t170 + 3] = chr(($t171 >> 24) & 255);
break 12;
} while (false);
C7476::f7476($l3, $l2, 44, 0);
do {
$t172 = $l3; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$l1 = unpack('V', $__astroCompiler_M, $t172)[1];
$t173 = ($l1 === 4294967294);
if ($t173) { break 1; }
$t174 = $l3 + 28; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$t175 = $l0 + 28; $t176 = unpack('V', $__astroCompiler_M, $t174)[1]; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$__astroCompiler_M[$t175] = chr($t176 & 255); $__astroCompiler_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroCompiler_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroCompiler_M[$t175 + 3] = chr(($t176 >> 24) & 255);
$t177 = $l3 + 20; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
$t178 = $l0 + 20; $t179 = unpack('P', $__astroCompiler_M, $t177)[1]; if ($t178 < 0 || $t178 + 8 > $__astroCompiler_N) __oob($t178);
__st64($__astroCompiler_M, $t178, $t179);
$t180 = $l3 + 12; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
$t181 = $l0 + 12; $t182 = unpack('P', $__astroCompiler_M, $t180)[1]; if ($t181 < 0 || $t181 + 8 > $__astroCompiler_N) __oob($t181);
__st64($__astroCompiler_M, $t181, $t182);
$t183 = $l3 + 4; if ($t183 < 0 || $t183 + 8 > $__astroCompiler_N) __oob($t183);
$t184 = $l0 + 4; $t185 = unpack('P', $__astroCompiler_M, $t183)[1]; if ($t184 < 0 || $t184 + 8 > $__astroCompiler_N) __oob($t184);
__st64($__astroCompiler_M, $t184, $t185);
$t186 = $l0; $t187 = $l1; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$__astroCompiler_M[$t186] = chr($t187 & 255); $__astroCompiler_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroCompiler_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroCompiler_M[$t186 + 3] = chr(($t187 >> 24) & 255);
break 12;
} while (false);
C10113::f10113($l3, $l4, $l2);
do {
$t188 = $l3; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$l1 = unpack('V', $__astroCompiler_M, $t188)[1];
$t189 = ($l1 === 4294967294);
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
$t202 = $l0; $t203 = $l1; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$__astroCompiler_M[$t202] = chr($t203 & 255); $__astroCompiler_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroCompiler_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroCompiler_M[$t202 + 3] = chr(($t203 >> 24) & 255);
break 12;
} while (false);
C7476::f7476($l3, $l2, 44, 0);
do {
$t204 = $l3; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$l1 = unpack('V', $__astroCompiler_M, $t204)[1];
$t205 = ($l1 === 4294967294);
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
$t218 = $l0; $t219 = $l1; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$__astroCompiler_M[$t218] = chr($t219 & 255); $__astroCompiler_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroCompiler_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroCompiler_M[$t218 + 3] = chr(($t219 >> 24) & 255);
break 12;
} while (false);
C10113::f10113($l3, $l5, $l2);
do {
$t220 = $l3; if ($t220 < 0 || $t220 + 4 > $__astroCompiler_N) __oob($t220);
$l1 = unpack('V', $__astroCompiler_M, $t220)[1];
$t221 = ($l1 === 4294967294);
if ($t221) { break 1; }
$t222 = $l3 + 28; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$t223 = $l0 + 28; $t224 = unpack('V', $__astroCompiler_M, $t222)[1]; if ($t223 < 0 || $t223 + 4 > $__astroCompiler_N) __oob($t223);
$__astroCompiler_M[$t223] = chr($t224 & 255); $__astroCompiler_M[$t223 + 1] = chr(($t224 >> 8) & 255); $__astroCompiler_M[$t223 + 2] = chr(($t224 >> 16) & 255); $__astroCompiler_M[$t223 + 3] = chr(($t224 >> 24) & 255);
$t225 = $l3 + 20; if ($t225 < 0 || $t225 + 8 > $__astroCompiler_N) __oob($t225);
$t226 = $l0 + 20; $t227 = unpack('P', $__astroCompiler_M, $t225)[1]; if ($t226 < 0 || $t226 + 8 > $__astroCompiler_N) __oob($t226);
__st64($__astroCompiler_M, $t226, $t227);
$t228 = $l3 + 12; if ($t228 < 0 || $t228 + 8 > $__astroCompiler_N) __oob($t228);
$t229 = $l0 + 12; $t230 = unpack('P', $__astroCompiler_M, $t228)[1]; if ($t229 < 0 || $t229 + 8 > $__astroCompiler_N) __oob($t229);
__st64($__astroCompiler_M, $t229, $t230);
$t231 = $l3 + 4; if ($t231 < 0 || $t231 + 8 > $__astroCompiler_N) __oob($t231);
$t232 = $l0 + 4; $t233 = unpack('P', $__astroCompiler_M, $t231)[1]; if ($t232 < 0 || $t232 + 8 > $__astroCompiler_N) __oob($t232);
__st64($__astroCompiler_M, $t232, $t233);
$t234 = $l0; $t235 = $l1; if ($t234 < 0 || $t234 + 4 > $__astroCompiler_N) __oob($t234);
$__astroCompiler_M[$t234] = chr($t235 & 255); $__astroCompiler_M[$t234 + 1] = chr(($t235 >> 8) & 255); $__astroCompiler_M[$t234 + 2] = chr(($t235 >> 16) & 255); $__astroCompiler_M[$t234 + 3] = chr(($t235 >> 24) & 255);
break 12;
} while (false);
C7486::f7486($l0, $l2, 41);
break 11;
} while (false);
C8874::f8874($l3, $l2, 1205817, 4);
do {
$t236 = $l3; if ($t236 < 0 || $t236 + 4 > $__astroCompiler_N) __oob($t236);
$l6 = unpack('V', $__astroCompiler_M, $t236)[1];
$t237 = ($l6 === 4294967294);
if ($t237) { break 1; }
$t238 = $l3 + 28; if ($t238 < 0 || $t238 + 4 > $__astroCompiler_N) __oob($t238);
$t239 = $l0 + 28; $t240 = unpack('V', $__astroCompiler_M, $t238)[1]; if ($t239 < 0 || $t239 + 4 > $__astroCompiler_N) __oob($t239);
$__astroCompiler_M[$t239] = chr($t240 & 255); $__astroCompiler_M[$t239 + 1] = chr(($t240 >> 8) & 255); $__astroCompiler_M[$t239 + 2] = chr(($t240 >> 16) & 255); $__astroCompiler_M[$t239 + 3] = chr(($t240 >> 24) & 255);
$t241 = $l3 + 20; if ($t241 < 0 || $t241 + 8 > $__astroCompiler_N) __oob($t241);
$t242 = $l0 + 20; $t243 = unpack('P', $__astroCompiler_M, $t241)[1]; if ($t242 < 0 || $t242 + 8 > $__astroCompiler_N) __oob($t242);
__st64($__astroCompiler_M, $t242, $t243);
$t244 = $l3 + 12; if ($t244 < 0 || $t244 + 8 > $__astroCompiler_N) __oob($t244);
$t245 = $l0 + 12; $t246 = unpack('P', $__astroCompiler_M, $t244)[1]; if ($t245 < 0 || $t245 + 8 > $__astroCompiler_N) __oob($t245);
__st64($__astroCompiler_M, $t245, $t246);
$t247 = $l3 + 4; if ($t247 < 0 || $t247 + 8 > $__astroCompiler_N) __oob($t247);
$t248 = $l0 + 4; $t249 = unpack('P', $__astroCompiler_M, $t247)[1]; if ($t248 < 0 || $t248 + 8 > $__astroCompiler_N) __oob($t248);
__st64($__astroCompiler_M, $t248, $t249);
$t250 = $l0; $t251 = $l6; if ($t250 < 0 || $t250 + 4 > $__astroCompiler_N) __oob($t250);
$__astroCompiler_M[$t250] = chr($t251 & 255); $__astroCompiler_M[$t250 + 1] = chr(($t251 >> 8) & 255); $__astroCompiler_M[$t250 + 2] = chr(($t251 >> 16) & 255); $__astroCompiler_M[$t250 + 3] = chr(($t251 >> 24) & 255);
break 11;
} while (false);
C10113::f10113($l3, $l1, $l2);
do {
$t252 = $l3; if ($t252 < 0 || $t252 + 4 > $__astroCompiler_N) __oob($t252);
$l1 = unpack('V', $__astroCompiler_M, $t252)[1];
$t253 = ($l1 === 4294967294);
if ($t253) { break 1; }
$t254 = $l3 + 28; if ($t254 < 0 || $t254 + 4 > $__astroCompiler_N) __oob($t254);
$t255 = $l0 + 28; $t256 = unpack('V', $__astroCompiler_M, $t254)[1]; if ($t255 < 0 || $t255 + 4 > $__astroCompiler_N) __oob($t255);
$__astroCompiler_M[$t255] = chr($t256 & 255); $__astroCompiler_M[$t255 + 1] = chr(($t256 >> 8) & 255); $__astroCompiler_M[$t255 + 2] = chr(($t256 >> 16) & 255); $__astroCompiler_M[$t255 + 3] = chr(($t256 >> 24) & 255);
$t257 = $l3 + 20; if ($t257 < 0 || $t257 + 8 > $__astroCompiler_N) __oob($t257);
$t258 = $l0 + 20; $t259 = unpack('P', $__astroCompiler_M, $t257)[1]; if ($t258 < 0 || $t258 + 8 > $__astroCompiler_N) __oob($t258);
__st64($__astroCompiler_M, $t258, $t259);
$t260 = $l3 + 12; if ($t260 < 0 || $t260 + 8 > $__astroCompiler_N) __oob($t260);
$t261 = $l0 + 12; $t262 = unpack('P', $__astroCompiler_M, $t260)[1]; if ($t261 < 0 || $t261 + 8 > $__astroCompiler_N) __oob($t261);
__st64($__astroCompiler_M, $t261, $t262);
$t263 = $l3 + 4; if ($t263 < 0 || $t263 + 8 > $__astroCompiler_N) __oob($t263);
$t264 = $l0 + 4; $t265 = unpack('P', $__astroCompiler_M, $t263)[1]; if ($t264 < 0 || $t264 + 8 > $__astroCompiler_N) __oob($t264);
__st64($__astroCompiler_M, $t264, $t265);
$t266 = $l0; $t267 = $l1; if ($t266 < 0 || $t266 + 4 > $__astroCompiler_N) __oob($t266);
$__astroCompiler_M[$t266] = chr($t267 & 255); $__astroCompiler_M[$t266 + 1] = chr(($t267 >> 8) & 255); $__astroCompiler_M[$t266 + 2] = chr(($t267 >> 16) & 255); $__astroCompiler_M[$t266 + 3] = chr(($t267 >> 24) & 255);
break 11;
} while (false);
C7476::f7476($l3, $l2, 44, 0);
do {
$t268 = $l3; if ($t268 < 0 || $t268 + 4 > $__astroCompiler_N) __oob($t268);
$l1 = unpack('V', $__astroCompiler_M, $t268)[1];
$t269 = ($l1 === 4294967294);
if ($t269) { break 1; }
$t270 = $l3 + 28; if ($t270 < 0 || $t270 + 4 > $__astroCompiler_N) __oob($t270);
$t271 = $l0 + 28; $t272 = unpack('V', $__astroCompiler_M, $t270)[1]; if ($t271 < 0 || $t271 + 4 > $__astroCompiler_N) __oob($t271);
$__astroCompiler_M[$t271] = chr($t272 & 255); $__astroCompiler_M[$t271 + 1] = chr(($t272 >> 8) & 255); $__astroCompiler_M[$t271 + 2] = chr(($t272 >> 16) & 255); $__astroCompiler_M[$t271 + 3] = chr(($t272 >> 24) & 255);
$t273 = $l3 + 20; if ($t273 < 0 || $t273 + 8 > $__astroCompiler_N) __oob($t273);
$t274 = $l0 + 20; $t275 = unpack('P', $__astroCompiler_M, $t273)[1]; if ($t274 < 0 || $t274 + 8 > $__astroCompiler_N) __oob($t274);
__st64($__astroCompiler_M, $t274, $t275);
$t276 = $l3 + 12; if ($t276 < 0 || $t276 + 8 > $__astroCompiler_N) __oob($t276);
$t277 = $l0 + 12; $t278 = unpack('P', $__astroCompiler_M, $t276)[1]; if ($t277 < 0 || $t277 + 8 > $__astroCompiler_N) __oob($t277);
__st64($__astroCompiler_M, $t277, $t278);
$t279 = $l3 + 4; if ($t279 < 0 || $t279 + 8 > $__astroCompiler_N) __oob($t279);
$t280 = $l0 + 4; $t281 = unpack('P', $__astroCompiler_M, $t279)[1]; if ($t280 < 0 || $t280 + 8 > $__astroCompiler_N) __oob($t280);
__st64($__astroCompiler_M, $t280, $t281);
$t282 = $l0; $t283 = $l1; if ($t282 < 0 || $t282 + 4 > $__astroCompiler_N) __oob($t282);
$__astroCompiler_M[$t282] = chr($t283 & 255); $__astroCompiler_M[$t282 + 1] = chr(($t283 >> 8) & 255); $__astroCompiler_M[$t282 + 2] = chr(($t283 >> 16) & 255); $__astroCompiler_M[$t282 + 3] = chr(($t283 >> 24) & 255);
break 11;
} while (false);
C8874::f8874($l3, $l2, 1205813, 4);
do {
$t284 = $l3; if ($t284 < 0 || $t284 + 4 > $__astroCompiler_N) __oob($t284);
$l1 = unpack('V', $__astroCompiler_M, $t284)[1];
$t285 = ($l1 === 4294967294);
if ($t285) { break 1; }
$t286 = $l3 + 28; if ($t286 < 0 || $t286 + 4 > $__astroCompiler_N) __oob($t286);
$t287 = $l0 + 28; $t288 = unpack('V', $__astroCompiler_M, $t286)[1]; if ($t287 < 0 || $t287 + 4 > $__astroCompiler_N) __oob($t287);
$__astroCompiler_M[$t287] = chr($t288 & 255); $__astroCompiler_M[$t287 + 1] = chr(($t288 >> 8) & 255); $__astroCompiler_M[$t287 + 2] = chr(($t288 >> 16) & 255); $__astroCompiler_M[$t287 + 3] = chr(($t288 >> 24) & 255);
$t289 = $l3 + 20; if ($t289 < 0 || $t289 + 8 > $__astroCompiler_N) __oob($t289);
$t290 = $l0 + 20; $t291 = unpack('P', $__astroCompiler_M, $t289)[1]; if ($t290 < 0 || $t290 + 8 > $__astroCompiler_N) __oob($t290);
__st64($__astroCompiler_M, $t290, $t291);
$t292 = $l3 + 12; if ($t292 < 0 || $t292 + 8 > $__astroCompiler_N) __oob($t292);
$t293 = $l0 + 12; $t294 = unpack('P', $__astroCompiler_M, $t292)[1]; if ($t293 < 0 || $t293 + 8 > $__astroCompiler_N) __oob($t293);
__st64($__astroCompiler_M, $t293, $t294);
$t295 = $l3 + 4; if ($t295 < 0 || $t295 + 8 > $__astroCompiler_N) __oob($t295);
$t296 = $l0 + 4; $t297 = unpack('P', $__astroCompiler_M, $t295)[1]; if ($t296 < 0 || $t296 + 8 > $__astroCompiler_N) __oob($t296);
__st64($__astroCompiler_M, $t296, $t297);
$t298 = $l0; $t299 = $l1; if ($t298 < 0 || $t298 + 4 > $__astroCompiler_N) __oob($t298);
$__astroCompiler_M[$t298] = chr($t299 & 255); $__astroCompiler_M[$t298 + 1] = chr(($t299 >> 8) & 255); $__astroCompiler_M[$t298 + 2] = chr(($t299 >> 16) & 255); $__astroCompiler_M[$t298 + 3] = chr(($t299 >> 24) & 255);
break 11;
} while (false);
C10113::f10113($l3, $l4, $l2);
do {
$t300 = $l3; if ($t300 < 0 || $t300 + 4 > $__astroCompiler_N) __oob($t300);
$l1 = unpack('V', $__astroCompiler_M, $t300)[1];
$t301 = ($l1 === 4294967294);
if ($t301) { break 1; }
$t302 = $l3 + 28; if ($t302 < 0 || $t302 + 4 > $__astroCompiler_N) __oob($t302);
$t303 = $l0 + 28; $t304 = unpack('V', $__astroCompiler_M, $t302)[1]; if ($t303 < 0 || $t303 + 4 > $__astroCompiler_N) __oob($t303);
$__astroCompiler_M[$t303] = chr($t304 & 255); $__astroCompiler_M[$t303 + 1] = chr(($t304 >> 8) & 255); $__astroCompiler_M[$t303 + 2] = chr(($t304 >> 16) & 255); $__astroCompiler_M[$t303 + 3] = chr(($t304 >> 24) & 255);
$t305 = $l3 + 20; if ($t305 < 0 || $t305 + 8 > $__astroCompiler_N) __oob($t305);
$t306 = $l0 + 20; $t307 = unpack('P', $__astroCompiler_M, $t305)[1]; if ($t306 < 0 || $t306 + 8 > $__astroCompiler_N) __oob($t306);
__st64($__astroCompiler_M, $t306, $t307);
$t308 = $l3 + 12; if ($t308 < 0 || $t308 + 8 > $__astroCompiler_N) __oob($t308);
$t309 = $l0 + 12; $t310 = unpack('P', $__astroCompiler_M, $t308)[1]; if ($t309 < 0 || $t309 + 8 > $__astroCompiler_N) __oob($t309);
__st64($__astroCompiler_M, $t309, $t310);
$t311 = $l3 + 4; if ($t311 < 0 || $t311 + 8 > $__astroCompiler_N) __oob($t311);
$t312 = $l0 + 4; $t313 = unpack('P', $__astroCompiler_M, $t311)[1]; if ($t312 < 0 || $t312 + 8 > $__astroCompiler_N) __oob($t312);
__st64($__astroCompiler_M, $t312, $t313);
$t314 = $l0; $t315 = $l1; if ($t314 < 0 || $t314 + 4 > $__astroCompiler_N) __oob($t314);
$__astroCompiler_M[$t314] = chr($t315 & 255); $__astroCompiler_M[$t314 + 1] = chr(($t315 >> 8) & 255); $__astroCompiler_M[$t314 + 2] = chr(($t315 >> 16) & 255); $__astroCompiler_M[$t314 + 3] = chr(($t315 >> 24) & 255);
break 11;
} while (false);
C7476::f7476($l3, $l2, 44, 0);
do {
$t316 = $l3; if ($t316 < 0 || $t316 + 4 > $__astroCompiler_N) __oob($t316);
$l1 = unpack('V', $__astroCompiler_M, $t316)[1];
$t317 = ($l1 === 4294967294);
if ($t317) { break 1; }
$t318 = $l3 + 28; if ($t318 < 0 || $t318 + 4 > $__astroCompiler_N) __oob($t318);
$t319 = $l0 + 28; $t320 = unpack('V', $__astroCompiler_M, $t318)[1]; if ($t319 < 0 || $t319 + 4 > $__astroCompiler_N) __oob($t319);
$__astroCompiler_M[$t319] = chr($t320 & 255); $__astroCompiler_M[$t319 + 1] = chr(($t320 >> 8) & 255); $__astroCompiler_M[$t319 + 2] = chr(($t320 >> 16) & 255); $__astroCompiler_M[$t319 + 3] = chr(($t320 >> 24) & 255);
$t321 = $l3 + 20; if ($t321 < 0 || $t321 + 8 > $__astroCompiler_N) __oob($t321);
$t322 = $l0 + 20; $t323 = unpack('P', $__astroCompiler_M, $t321)[1]; if ($t322 < 0 || $t322 + 8 > $__astroCompiler_N) __oob($t322);
__st64($__astroCompiler_M, $t322, $t323);
$t324 = $l3 + 12; if ($t324 < 0 || $t324 + 8 > $__astroCompiler_N) __oob($t324);
$t325 = $l0 + 12; $t326 = unpack('P', $__astroCompiler_M, $t324)[1]; if ($t325 < 0 || $t325 + 8 > $__astroCompiler_N) __oob($t325);
__st64($__astroCompiler_M, $t325, $t326);
$t327 = $l3 + 4; if ($t327 < 0 || $t327 + 8 > $__astroCompiler_N) __oob($t327);
$t328 = $l0 + 4; $t329 = unpack('P', $__astroCompiler_M, $t327)[1]; if ($t328 < 0 || $t328 + 8 > $__astroCompiler_N) __oob($t328);
__st64($__astroCompiler_M, $t328, $t329);
$t330 = $l0; $t331 = $l1; if ($t330 < 0 || $t330 + 4 > $__astroCompiler_N) __oob($t330);
$__astroCompiler_M[$t330] = chr($t331 & 255); $__astroCompiler_M[$t330 + 1] = chr(($t331 >> 8) & 255); $__astroCompiler_M[$t330 + 2] = chr(($t331 >> 16) & 255); $__astroCompiler_M[$t330 + 3] = chr(($t331 >> 24) & 255);
break 11;
} while (false);
C10113::f10113($l3, $l5, $l2);
do {
$t332 = $l3; if ($t332 < 0 || $t332 + 4 > $__astroCompiler_N) __oob($t332);
$l1 = unpack('V', $__astroCompiler_M, $t332)[1];
$t333 = ($l1 === 4294967294);
if ($t333) { break 1; }
$t334 = $l3 + 28; if ($t334 < 0 || $t334 + 4 > $__astroCompiler_N) __oob($t334);
$t335 = $l0 + 28; $t336 = unpack('V', $__astroCompiler_M, $t334)[1]; if ($t335 < 0 || $t335 + 4 > $__astroCompiler_N) __oob($t335);
$__astroCompiler_M[$t335] = chr($t336 & 255); $__astroCompiler_M[$t335 + 1] = chr(($t336 >> 8) & 255); $__astroCompiler_M[$t335 + 2] = chr(($t336 >> 16) & 255); $__astroCompiler_M[$t335 + 3] = chr(($t336 >> 24) & 255);
$t337 = $l3 + 20; if ($t337 < 0 || $t337 + 8 > $__astroCompiler_N) __oob($t337);
$t338 = $l0 + 20; $t339 = unpack('P', $__astroCompiler_M, $t337)[1]; if ($t338 < 0 || $t338 + 8 > $__astroCompiler_N) __oob($t338);
__st64($__astroCompiler_M, $t338, $t339);
$t340 = $l3 + 12; if ($t340 < 0 || $t340 + 8 > $__astroCompiler_N) __oob($t340);
$t341 = $l0 + 12; $t342 = unpack('P', $__astroCompiler_M, $t340)[1]; if ($t341 < 0 || $t341 + 8 > $__astroCompiler_N) __oob($t341);
__st64($__astroCompiler_M, $t341, $t342);
$t343 = $l3 + 4; if ($t343 < 0 || $t343 + 8 > $__astroCompiler_N) __oob($t343);
$t344 = $l0 + 4; $t345 = unpack('P', $__astroCompiler_M, $t343)[1]; if ($t344 < 0 || $t344 + 8 > $__astroCompiler_N) __oob($t344);
__st64($__astroCompiler_M, $t344, $t345);
$t346 = $l0; $t347 = $l1; if ($t346 < 0 || $t346 + 4 > $__astroCompiler_N) __oob($t346);
$__astroCompiler_M[$t346] = chr($t347 & 255); $__astroCompiler_M[$t346 + 1] = chr(($t347 >> 8) & 255); $__astroCompiler_M[$t346 + 2] = chr(($t347 >> 16) & 255); $__astroCompiler_M[$t346 + 3] = chr(($t347 >> 24) & 255);
break 11;
} while (false);
C8874::f8874($l3, $l2, 1205827, 2);
do {
$t348 = $l3; if ($t348 < 0 || $t348 + 4 > $__astroCompiler_N) __oob($t348);
$l2 = unpack('V', $__astroCompiler_M, $t348)[1];
$t349 = ($l2 === 4294967294);
if ($t349) { break 1; }
$t350 = $l3 + 28; if ($t350 < 0 || $t350 + 4 > $__astroCompiler_N) __oob($t350);
$t351 = $l0 + 28; $t352 = unpack('V', $__astroCompiler_M, $t350)[1]; if ($t351 < 0 || $t351 + 4 > $__astroCompiler_N) __oob($t351);
$__astroCompiler_M[$t351] = chr($t352 & 255); $__astroCompiler_M[$t351 + 1] = chr(($t352 >> 8) & 255); $__astroCompiler_M[$t351 + 2] = chr(($t352 >> 16) & 255); $__astroCompiler_M[$t351 + 3] = chr(($t352 >> 24) & 255);
$t353 = $l3 + 20; if ($t353 < 0 || $t353 + 8 > $__astroCompiler_N) __oob($t353);
$t354 = $l0 + 20; $t355 = unpack('P', $__astroCompiler_M, $t353)[1]; if ($t354 < 0 || $t354 + 8 > $__astroCompiler_N) __oob($t354);
__st64($__astroCompiler_M, $t354, $t355);
$t356 = $l3 + 12; if ($t356 < 0 || $t356 + 8 > $__astroCompiler_N) __oob($t356);
$t357 = $l0 + 12; $t358 = unpack('P', $__astroCompiler_M, $t356)[1]; if ($t357 < 0 || $t357 + 8 > $__astroCompiler_N) __oob($t357);
__st64($__astroCompiler_M, $t357, $t358);
$t359 = $l3 + 4; if ($t359 < 0 || $t359 + 8 > $__astroCompiler_N) __oob($t359);
$t360 = $l0 + 4; $t361 = unpack('P', $__astroCompiler_M, $t359)[1]; if ($t360 < 0 || $t360 + 8 > $__astroCompiler_N) __oob($t360);
__st64($__astroCompiler_M, $t360, $t361);
$t362 = $l0; $t363 = $l2; if ($t362 < 0 || $t362 + 4 > $__astroCompiler_N) __oob($t362);
$__astroCompiler_M[$t362] = chr($t363 & 255); $__astroCompiler_M[$t362 + 1] = chr(($t363 >> 8) & 255); $__astroCompiler_M[$t362 + 2] = chr(($t363 >> 16) & 255); $__astroCompiler_M[$t362 + 3] = chr(($t363 >> 24) & 255);
break 11;
} while (false);
$t364 = $l0; $t365 = 4294967294; if ($t364 < 0 || $t364 + 4 > $__astroCompiler_N) __oob($t364);
$__astroCompiler_M[$t364] = chr($t365 & 255); $__astroCompiler_M[$t364 + 1] = chr(($t365 >> 8) & 255); $__astroCompiler_M[$t364 + 2] = chr(($t365 >> 16) & 255); $__astroCompiler_M[$t364 + 3] = chr(($t365 >> 24) & 255);
break 10;
} while (false);
C8874::f8874($l3, $l2, 1205829, 6);
do {
$t366 = $l3; if ($t366 < 0 || $t366 + 4 > $__astroCompiler_N) __oob($t366);
$l4 = unpack('V', $__astroCompiler_M, $t366)[1];
$t367 = ($l4 === 4294967294);
if ($t367) { break 1; }
$t368 = $l3 + 28; if ($t368 < 0 || $t368 + 4 > $__astroCompiler_N) __oob($t368);
$t369 = $l0 + 28; $t370 = unpack('V', $__astroCompiler_M, $t368)[1]; if ($t369 < 0 || $t369 + 4 > $__astroCompiler_N) __oob($t369);
$__astroCompiler_M[$t369] = chr($t370 & 255); $__astroCompiler_M[$t369 + 1] = chr(($t370 >> 8) & 255); $__astroCompiler_M[$t369 + 2] = chr(($t370 >> 16) & 255); $__astroCompiler_M[$t369 + 3] = chr(($t370 >> 24) & 255);
$t371 = $l3 + 20; if ($t371 < 0 || $t371 + 8 > $__astroCompiler_N) __oob($t371);
$t372 = $l0 + 20; $t373 = unpack('P', $__astroCompiler_M, $t371)[1]; if ($t372 < 0 || $t372 + 8 > $__astroCompiler_N) __oob($t372);
__st64($__astroCompiler_M, $t372, $t373);
$t374 = $l3 + 12; if ($t374 < 0 || $t374 + 8 > $__astroCompiler_N) __oob($t374);
$t375 = $l0 + 12; $t376 = unpack('P', $__astroCompiler_M, $t374)[1]; if ($t375 < 0 || $t375 + 8 > $__astroCompiler_N) __oob($t375);
__st64($__astroCompiler_M, $t375, $t376);
$t377 = $l3 + 4; if ($t377 < 0 || $t377 + 8 > $__astroCompiler_N) __oob($t377);
$t378 = $l0 + 4; $t379 = unpack('P', $__astroCompiler_M, $t377)[1]; if ($t378 < 0 || $t378 + 8 > $__astroCompiler_N) __oob($t378);
__st64($__astroCompiler_M, $t378, $t379);
$t380 = $l0; $t381 = $l4; if ($t380 < 0 || $t380 + 4 > $__astroCompiler_N) __oob($t380);
$__astroCompiler_M[$t380] = chr($t381 & 255); $__astroCompiler_M[$t380 + 1] = chr(($t381 >> 8) & 255); $__astroCompiler_M[$t380 + 2] = chr(($t381 >> 16) & 255); $__astroCompiler_M[$t380 + 3] = chr(($t381 >> 24) & 255);
break 10;
} while (false);
do {
$l4 = ($l1 + 28) & 0xFFFFFFFF;
$t382 = $l4; if ($t382 < 0 || $t382 + 1 > $__astroCompiler_N) __oob($t382);
$t383 = ((ord($__astroCompiler_M[$t382])) === 0);
if ($t383) { break 1; }
C10109::f10109($l3, $l4, $l2);
do {
$t384 = $l3; if ($t384 < 0 || $t384 + 4 > $__astroCompiler_N) __oob($t384);
$l4 = unpack('V', $__astroCompiler_M, $t384)[1];
$t385 = ($l4 === 4294967294);
if ($t385) { break 1; }
$t386 = $l3 + 28; if ($t386 < 0 || $t386 + 4 > $__astroCompiler_N) __oob($t386);
$t387 = $l0 + 28; $t388 = unpack('V', $__astroCompiler_M, $t386)[1]; if ($t387 < 0 || $t387 + 4 > $__astroCompiler_N) __oob($t387);
$__astroCompiler_M[$t387] = chr($t388 & 255); $__astroCompiler_M[$t387 + 1] = chr(($t388 >> 8) & 255); $__astroCompiler_M[$t387 + 2] = chr(($t388 >> 16) & 255); $__astroCompiler_M[$t387 + 3] = chr(($t388 >> 24) & 255);
$t389 = $l3 + 20; if ($t389 < 0 || $t389 + 8 > $__astroCompiler_N) __oob($t389);
$t390 = $l0 + 20; $t391 = unpack('P', $__astroCompiler_M, $t389)[1]; if ($t390 < 0 || $t390 + 8 > $__astroCompiler_N) __oob($t390);
__st64($__astroCompiler_M, $t390, $t391);
$t392 = $l3 + 12; if ($t392 < 0 || $t392 + 8 > $__astroCompiler_N) __oob($t392);
$t393 = $l0 + 12; $t394 = unpack('P', $__astroCompiler_M, $t392)[1]; if ($t393 < 0 || $t393 + 8 > $__astroCompiler_N) __oob($t393);
__st64($__astroCompiler_M, $t393, $t394);
$t395 = $l3 + 4; if ($t395 < 0 || $t395 + 8 > $__astroCompiler_N) __oob($t395);
$t396 = $l0 + 4; $t397 = unpack('P', $__astroCompiler_M, $t395)[1]; if ($t396 < 0 || $t396 + 8 > $__astroCompiler_N) __oob($t396);
__st64($__astroCompiler_M, $t396, $t397);
$t398 = $l0; $t399 = $l4; if ($t398 < 0 || $t398 + 4 > $__astroCompiler_N) __oob($t398);
$__astroCompiler_M[$t398] = chr($t399 & 255); $__astroCompiler_M[$t398 + 1] = chr(($t399 >> 8) & 255); $__astroCompiler_M[$t398 + 2] = chr(($t399 >> 16) & 255); $__astroCompiler_M[$t398 + 3] = chr(($t399 >> 24) & 255);
break 11;
} while (false);
C7476::f7476($l3, $l2, 44, 0);
$t400 = $l3; if ($t400 < 0 || $t400 + 4 > $__astroCompiler_N) __oob($t400);
$l4 = unpack('V', $__astroCompiler_M, $t400)[1];
$t401 = ($l4 === 4294967294);
if ($t401) { break 1; }
$t402 = $l3 + 28; if ($t402 < 0 || $t402 + 4 > $__astroCompiler_N) __oob($t402);
$t403 = $l0 + 28; $t404 = unpack('V', $__astroCompiler_M, $t402)[1]; if ($t403 < 0 || $t403 + 4 > $__astroCompiler_N) __oob($t403);
$__astroCompiler_M[$t403] = chr($t404 & 255); $__astroCompiler_M[$t403 + 1] = chr(($t404 >> 8) & 255); $__astroCompiler_M[$t403 + 2] = chr(($t404 >> 16) & 255); $__astroCompiler_M[$t403 + 3] = chr(($t404 >> 24) & 255);
$t405 = $l3 + 20; if ($t405 < 0 || $t405 + 8 > $__astroCompiler_N) __oob($t405);
$t406 = $l0 + 20; $t407 = unpack('P', $__astroCompiler_M, $t405)[1]; if ($t406 < 0 || $t406 + 8 > $__astroCompiler_N) __oob($t406);
__st64($__astroCompiler_M, $t406, $t407);
$t408 = $l3 + 12; if ($t408 < 0 || $t408 + 8 > $__astroCompiler_N) __oob($t408);
$t409 = $l0 + 12; $t410 = unpack('P', $__astroCompiler_M, $t408)[1]; if ($t409 < 0 || $t409 + 8 > $__astroCompiler_N) __oob($t409);
__st64($__astroCompiler_M, $t409, $t410);
$t411 = $l3 + 4; if ($t411 < 0 || $t411 + 8 > $__astroCompiler_N) __oob($t411);
$t412 = $l0 + 4; $t413 = unpack('P', $__astroCompiler_M, $t411)[1]; if ($t412 < 0 || $t412 + 8 > $__astroCompiler_N) __oob($t412);
__st64($__astroCompiler_M, $t412, $t413);
$t414 = $l0; $t415 = $l4; if ($t414 < 0 || $t414 + 4 > $__astroCompiler_N) __oob($t414);
$__astroCompiler_M[$t414] = chr($t415 & 255); $__astroCompiler_M[$t414 + 1] = chr(($t415 >> 8) & 255); $__astroCompiler_M[$t414 + 2] = chr(($t415 >> 16) & 255); $__astroCompiler_M[$t414 + 3] = chr(($t415 >> 24) & 255);
break 10;
} while (false);
C10113::f10113($l3, ($l1 + 4) & 0xFFFFFFFF, $l2);
do {
$t416 = $l3; if ($t416 < 0 || $t416 + 4 > $__astroCompiler_N) __oob($t416);
$l4 = unpack('V', $__astroCompiler_M, $t416)[1];
$t417 = ($l4 === 4294967294);
if ($t417) { break 1; }
$t418 = $l3 + 28; if ($t418 < 0 || $t418 + 4 > $__astroCompiler_N) __oob($t418);
$t419 = $l0 + 28; $t420 = unpack('V', $__astroCompiler_M, $t418)[1]; if ($t419 < 0 || $t419 + 4 > $__astroCompiler_N) __oob($t419);
$__astroCompiler_M[$t419] = chr($t420 & 255); $__astroCompiler_M[$t419 + 1] = chr(($t420 >> 8) & 255); $__astroCompiler_M[$t419 + 2] = chr(($t420 >> 16) & 255); $__astroCompiler_M[$t419 + 3] = chr(($t420 >> 24) & 255);
$t421 = $l3 + 20; if ($t421 < 0 || $t421 + 8 > $__astroCompiler_N) __oob($t421);
$t422 = $l0 + 20; $t423 = unpack('P', $__astroCompiler_M, $t421)[1]; if ($t422 < 0 || $t422 + 8 > $__astroCompiler_N) __oob($t422);
__st64($__astroCompiler_M, $t422, $t423);
$t424 = $l3 + 12; if ($t424 < 0 || $t424 + 8 > $__astroCompiler_N) __oob($t424);
$t425 = $l0 + 12; $t426 = unpack('P', $__astroCompiler_M, $t424)[1]; if ($t425 < 0 || $t425 + 8 > $__astroCompiler_N) __oob($t425);
__st64($__astroCompiler_M, $t425, $t426);
$t427 = $l3 + 4; if ($t427 < 0 || $t427 + 8 > $__astroCompiler_N) __oob($t427);
$t428 = $l0 + 4; $t429 = unpack('P', $__astroCompiler_M, $t427)[1]; if ($t428 < 0 || $t428 + 8 > $__astroCompiler_N) __oob($t428);
__st64($__astroCompiler_M, $t428, $t429);
$t430 = $l0; $t431 = $l4; if ($t430 < 0 || $t430 + 4 > $__astroCompiler_N) __oob($t430);
$__astroCompiler_M[$t430] = chr($t431 & 255); $__astroCompiler_M[$t430 + 1] = chr(($t431 >> 8) & 255); $__astroCompiler_M[$t430 + 2] = chr(($t431 >> 16) & 255); $__astroCompiler_M[$t430 + 3] = chr(($t431 >> 24) & 255);
break 10;
} while (false);
C7476::f7476($l3, $l2, 44, 0);
do {
$t432 = $l3; if ($t432 < 0 || $t432 + 4 > $__astroCompiler_N) __oob($t432);
$l4 = unpack('V', $__astroCompiler_M, $t432)[1];
$t433 = ($l4 === 4294967294);
if ($t433) { break 1; }
$t434 = $l3 + 28; if ($t434 < 0 || $t434 + 4 > $__astroCompiler_N) __oob($t434);
$t435 = $l0 + 28; $t436 = unpack('V', $__astroCompiler_M, $t434)[1]; if ($t435 < 0 || $t435 + 4 > $__astroCompiler_N) __oob($t435);
$__astroCompiler_M[$t435] = chr($t436 & 255); $__astroCompiler_M[$t435 + 1] = chr(($t436 >> 8) & 255); $__astroCompiler_M[$t435 + 2] = chr(($t436 >> 16) & 255); $__astroCompiler_M[$t435 + 3] = chr(($t436 >> 24) & 255);
$t437 = $l3 + 20; if ($t437 < 0 || $t437 + 8 > $__astroCompiler_N) __oob($t437);
$t438 = $l0 + 20; $t439 = unpack('P', $__astroCompiler_M, $t437)[1]; if ($t438 < 0 || $t438 + 8 > $__astroCompiler_N) __oob($t438);
__st64($__astroCompiler_M, $t438, $t439);
$t440 = $l3 + 12; if ($t440 < 0 || $t440 + 8 > $__astroCompiler_N) __oob($t440);
$t441 = $l0 + 12; $t442 = unpack('P', $__astroCompiler_M, $t440)[1]; if ($t441 < 0 || $t441 + 8 > $__astroCompiler_N) __oob($t441);
__st64($__astroCompiler_M, $t441, $t442);
$t443 = $l3 + 4; if ($t443 < 0 || $t443 + 8 > $__astroCompiler_N) __oob($t443);
$t444 = $l0 + 4; $t445 = unpack('P', $__astroCompiler_M, $t443)[1]; if ($t444 < 0 || $t444 + 8 > $__astroCompiler_N) __oob($t444);
__st64($__astroCompiler_M, $t444, $t445);
$t446 = $l0; $t447 = $l4; if ($t446 < 0 || $t446 + 4 > $__astroCompiler_N) __oob($t446);
$__astroCompiler_M[$t446] = chr($t447 & 255); $__astroCompiler_M[$t446 + 1] = chr(($t447 >> 8) & 255); $__astroCompiler_M[$t446 + 2] = chr(($t447 >> 16) & 255); $__astroCompiler_M[$t446 + 3] = chr(($t447 >> 24) & 255);
break 10;
} while (false);
C10113::f10113($l3, ($l1 + 16) & 0xFFFFFFFF, $l2);
do {
$t448 = $l3; if ($t448 < 0 || $t448 + 4 > $__astroCompiler_N) __oob($t448);
$l1 = unpack('V', $__astroCompiler_M, $t448)[1];
$t449 = ($l1 === 4294967294);
if ($t449) { break 1; }
$t450 = $l3 + 28; if ($t450 < 0 || $t450 + 4 > $__astroCompiler_N) __oob($t450);
$t451 = $l0 + 28; $t452 = unpack('V', $__astroCompiler_M, $t450)[1]; if ($t451 < 0 || $t451 + 4 > $__astroCompiler_N) __oob($t451);
$__astroCompiler_M[$t451] = chr($t452 & 255); $__astroCompiler_M[$t451 + 1] = chr(($t452 >> 8) & 255); $__astroCompiler_M[$t451 + 2] = chr(($t452 >> 16) & 255); $__astroCompiler_M[$t451 + 3] = chr(($t452 >> 24) & 255);
$t453 = $l3 + 20; if ($t453 < 0 || $t453 + 8 > $__astroCompiler_N) __oob($t453);
$t454 = $l0 + 20; $t455 = unpack('P', $__astroCompiler_M, $t453)[1]; if ($t454 < 0 || $t454 + 8 > $__astroCompiler_N) __oob($t454);
__st64($__astroCompiler_M, $t454, $t455);
$t456 = $l3 + 12; if ($t456 < 0 || $t456 + 8 > $__astroCompiler_N) __oob($t456);
$t457 = $l0 + 12; $t458 = unpack('P', $__astroCompiler_M, $t456)[1]; if ($t457 < 0 || $t457 + 8 > $__astroCompiler_N) __oob($t457);
__st64($__astroCompiler_M, $t457, $t458);
$t459 = $l3 + 4; if ($t459 < 0 || $t459 + 8 > $__astroCompiler_N) __oob($t459);
$t460 = $l0 + 4; $t461 = unpack('P', $__astroCompiler_M, $t459)[1]; if ($t460 < 0 || $t460 + 8 > $__astroCompiler_N) __oob($t460);
__st64($__astroCompiler_M, $t460, $t461);
$t462 = $l0; $t463 = $l1; if ($t462 < 0 || $t462 + 4 > $__astroCompiler_N) __oob($t462);
$__astroCompiler_M[$t462] = chr($t463 & 255); $__astroCompiler_M[$t462 + 1] = chr(($t463 >> 8) & 255); $__astroCompiler_M[$t462 + 2] = chr(($t463 >> 16) & 255); $__astroCompiler_M[$t462 + 3] = chr(($t463 >> 24) & 255);
break 10;
} while (false);
C7486::f7486($l0, $l2, 41);
break 9;
} while (false);
C8874::f8874($l3, $l2, 1205835, 4);
do {
$t464 = $l3; if ($t464 < 0 || $t464 + 4 > $__astroCompiler_N) __oob($t464);
$l4 = unpack('V', $__astroCompiler_M, $t464)[1];
$t465 = ($l4 === 4294967294);
if ($t465) { break 1; }
$t466 = $l3 + 28; if ($t466 < 0 || $t466 + 4 > $__astroCompiler_N) __oob($t466);
$t467 = $l0 + 28; $t468 = unpack('V', $__astroCompiler_M, $t466)[1]; if ($t467 < 0 || $t467 + 4 > $__astroCompiler_N) __oob($t467);
$__astroCompiler_M[$t467] = chr($t468 & 255); $__astroCompiler_M[$t467 + 1] = chr(($t468 >> 8) & 255); $__astroCompiler_M[$t467 + 2] = chr(($t468 >> 16) & 255); $__astroCompiler_M[$t467 + 3] = chr(($t468 >> 24) & 255);
$t469 = $l3 + 20; if ($t469 < 0 || $t469 + 8 > $__astroCompiler_N) __oob($t469);
$t470 = $l0 + 20; $t471 = unpack('P', $__astroCompiler_M, $t469)[1]; if ($t470 < 0 || $t470 + 8 > $__astroCompiler_N) __oob($t470);
__st64($__astroCompiler_M, $t470, $t471);
$t472 = $l3 + 12; if ($t472 < 0 || $t472 + 8 > $__astroCompiler_N) __oob($t472);
$t473 = $l0 + 12; $t474 = unpack('P', $__astroCompiler_M, $t472)[1]; if ($t473 < 0 || $t473 + 8 > $__astroCompiler_N) __oob($t473);
__st64($__astroCompiler_M, $t473, $t474);
$t475 = $l3 + 4; if ($t475 < 0 || $t475 + 8 > $__astroCompiler_N) __oob($t475);
$t476 = $l0 + 4; $t477 = unpack('P', $__astroCompiler_M, $t475)[1]; if ($t476 < 0 || $t476 + 8 > $__astroCompiler_N) __oob($t476);
__st64($__astroCompiler_M, $t476, $t477);
$t478 = $l0; $t479 = $l4; if ($t478 < 0 || $t478 + 4 > $__astroCompiler_N) __oob($t478);
$__astroCompiler_M[$t478] = chr($t479 & 255); $__astroCompiler_M[$t478 + 1] = chr(($t479 >> 8) & 255); $__astroCompiler_M[$t478 + 2] = chr(($t479 >> 16) & 255); $__astroCompiler_M[$t478 + 3] = chr(($t479 >> 24) & 255);
break 9;
} while (false);
C10113::f10113($l3, ($l1 + 4) & 0xFFFFFFFF, $l2);
do {
$t480 = $l3; if ($t480 < 0 || $t480 + 4 > $__astroCompiler_N) __oob($t480);
$l4 = unpack('V', $__astroCompiler_M, $t480)[1];
$t481 = ($l4 === 4294967294);
if ($t481) { break 1; }
$t482 = $l3 + 28; if ($t482 < 0 || $t482 + 4 > $__astroCompiler_N) __oob($t482);
$t483 = $l0 + 28; $t484 = unpack('V', $__astroCompiler_M, $t482)[1]; if ($t483 < 0 || $t483 + 4 > $__astroCompiler_N) __oob($t483);
$__astroCompiler_M[$t483] = chr($t484 & 255); $__astroCompiler_M[$t483 + 1] = chr(($t484 >> 8) & 255); $__astroCompiler_M[$t483 + 2] = chr(($t484 >> 16) & 255); $__astroCompiler_M[$t483 + 3] = chr(($t484 >> 24) & 255);
$t485 = $l3 + 20; if ($t485 < 0 || $t485 + 8 > $__astroCompiler_N) __oob($t485);
$t486 = $l0 + 20; $t487 = unpack('P', $__astroCompiler_M, $t485)[1]; if ($t486 < 0 || $t486 + 8 > $__astroCompiler_N) __oob($t486);
__st64($__astroCompiler_M, $t486, $t487);
$t488 = $l3 + 12; if ($t488 < 0 || $t488 + 8 > $__astroCompiler_N) __oob($t488);
$t489 = $l0 + 12; $t490 = unpack('P', $__astroCompiler_M, $t488)[1]; if ($t489 < 0 || $t489 + 8 > $__astroCompiler_N) __oob($t489);
__st64($__astroCompiler_M, $t489, $t490);
$t491 = $l3 + 4; if ($t491 < 0 || $t491 + 8 > $__astroCompiler_N) __oob($t491);
$t492 = $l0 + 4; $t493 = unpack('P', $__astroCompiler_M, $t491)[1]; if ($t492 < 0 || $t492 + 8 > $__astroCompiler_N) __oob($t492);
__st64($__astroCompiler_M, $t492, $t493);
$t494 = $l0; $t495 = $l4; if ($t494 < 0 || $t494 + 4 > $__astroCompiler_N) __oob($t494);
$__astroCompiler_M[$t494] = chr($t495 & 255); $__astroCompiler_M[$t494 + 1] = chr(($t495 >> 8) & 255); $__astroCompiler_M[$t494 + 2] = chr(($t495 >> 16) & 255); $__astroCompiler_M[$t494 + 3] = chr(($t495 >> 24) & 255);
break 9;
} while (false);
C7476::f7476($l3, $l2, 44, 0);
do {
$t496 = $l3; if ($t496 < 0 || $t496 + 4 > $__astroCompiler_N) __oob($t496);
$l4 = unpack('V', $__astroCompiler_M, $t496)[1];
$t497 = ($l4 === 4294967294);
if ($t497) { break 1; }
$t498 = $l3 + 28; if ($t498 < 0 || $t498 + 4 > $__astroCompiler_N) __oob($t498);
$t499 = $l0 + 28; $t500 = unpack('V', $__astroCompiler_M, $t498)[1]; if ($t499 < 0 || $t499 + 4 > $__astroCompiler_N) __oob($t499);
$__astroCompiler_M[$t499] = chr($t500 & 255); $__astroCompiler_M[$t499 + 1] = chr(($t500 >> 8) & 255); $__astroCompiler_M[$t499 + 2] = chr(($t500 >> 16) & 255); $__astroCompiler_M[$t499 + 3] = chr(($t500 >> 24) & 255);
$t501 = $l3 + 20; if ($t501 < 0 || $t501 + 8 > $__astroCompiler_N) __oob($t501);
$t502 = $l0 + 20; $t503 = unpack('P', $__astroCompiler_M, $t501)[1]; if ($t502 < 0 || $t502 + 8 > $__astroCompiler_N) __oob($t502);
__st64($__astroCompiler_M, $t502, $t503);
$t504 = $l3 + 12; if ($t504 < 0 || $t504 + 8 > $__astroCompiler_N) __oob($t504);
$t505 = $l0 + 12; $t506 = unpack('P', $__astroCompiler_M, $t504)[1]; if ($t505 < 0 || $t505 + 8 > $__astroCompiler_N) __oob($t505);
__st64($__astroCompiler_M, $t505, $t506);
$t507 = $l3 + 4; if ($t507 < 0 || $t507 + 8 > $__astroCompiler_N) __oob($t507);
$t508 = $l0 + 4; $t509 = unpack('P', $__astroCompiler_M, $t507)[1]; if ($t508 < 0 || $t508 + 8 > $__astroCompiler_N) __oob($t508);
__st64($__astroCompiler_M, $t508, $t509);
$t510 = $l0; $t511 = $l4; if ($t510 < 0 || $t510 + 4 > $__astroCompiler_N) __oob($t510);
$__astroCompiler_M[$t510] = chr($t511 & 255); $__astroCompiler_M[$t510 + 1] = chr(($t511 >> 8) & 255); $__astroCompiler_M[$t510 + 2] = chr(($t511 >> 16) & 255); $__astroCompiler_M[$t510 + 3] = chr(($t511 >> 24) & 255);
break 9;
} while (false);
C10113::f10113($l3, ($l1 + 16) & 0xFFFFFFFF, $l2);
do {
$t512 = $l3; if ($t512 < 0 || $t512 + 4 > $__astroCompiler_N) __oob($t512);
$l1 = unpack('V', $__astroCompiler_M, $t512)[1];
$t513 = ($l1 === 4294967294);
if ($t513) { break 1; }
$t514 = $l3 + 28; if ($t514 < 0 || $t514 + 4 > $__astroCompiler_N) __oob($t514);
$t515 = $l0 + 28; $t516 = unpack('V', $__astroCompiler_M, $t514)[1]; if ($t515 < 0 || $t515 + 4 > $__astroCompiler_N) __oob($t515);
$__astroCompiler_M[$t515] = chr($t516 & 255); $__astroCompiler_M[$t515 + 1] = chr(($t516 >> 8) & 255); $__astroCompiler_M[$t515 + 2] = chr(($t516 >> 16) & 255); $__astroCompiler_M[$t515 + 3] = chr(($t516 >> 24) & 255);
$t517 = $l3 + 20; if ($t517 < 0 || $t517 + 8 > $__astroCompiler_N) __oob($t517);
$t518 = $l0 + 20; $t519 = unpack('P', $__astroCompiler_M, $t517)[1]; if ($t518 < 0 || $t518 + 8 > $__astroCompiler_N) __oob($t518);
__st64($__astroCompiler_M, $t518, $t519);
$t520 = $l3 + 12; if ($t520 < 0 || $t520 + 8 > $__astroCompiler_N) __oob($t520);
$t521 = $l0 + 12; $t522 = unpack('P', $__astroCompiler_M, $t520)[1]; if ($t521 < 0 || $t521 + 8 > $__astroCompiler_N) __oob($t521);
__st64($__astroCompiler_M, $t521, $t522);
$t523 = $l3 + 4; if ($t523 < 0 || $t523 + 8 > $__astroCompiler_N) __oob($t523);
$t524 = $l0 + 4; $t525 = unpack('P', $__astroCompiler_M, $t523)[1]; if ($t524 < 0 || $t524 + 8 > $__astroCompiler_N) __oob($t524);
__st64($__astroCompiler_M, $t524, $t525);
$t526 = $l0; $t527 = $l1; if ($t526 < 0 || $t526 + 4 > $__astroCompiler_N) __oob($t526);
$__astroCompiler_M[$t526] = chr($t527 & 255); $__astroCompiler_M[$t526 + 1] = chr(($t527 >> 8) & 255); $__astroCompiler_M[$t526 + 2] = chr(($t527 >> 16) & 255); $__astroCompiler_M[$t526 + 3] = chr(($t527 >> 24) & 255);
break 9;
} while (false);
C7486::f7486($l0, $l2, 41);
break 8;
} while (false);
C8874::f8874($l3, $l2, 1205839, 4);
do {
$t528 = $l3; if ($t528 < 0 || $t528 + 4 > $__astroCompiler_N) __oob($t528);
$l4 = unpack('V', $__astroCompiler_M, $t528)[1];
$t529 = ($l4 === 4294967294);
if ($t529) { break 1; }
$t530 = $l3 + 28; if ($t530 < 0 || $t530 + 4 > $__astroCompiler_N) __oob($t530);
$t531 = $l0 + 28; $t532 = unpack('V', $__astroCompiler_M, $t530)[1]; if ($t531 < 0 || $t531 + 4 > $__astroCompiler_N) __oob($t531);
$__astroCompiler_M[$t531] = chr($t532 & 255); $__astroCompiler_M[$t531 + 1] = chr(($t532 >> 8) & 255); $__astroCompiler_M[$t531 + 2] = chr(($t532 >> 16) & 255); $__astroCompiler_M[$t531 + 3] = chr(($t532 >> 24) & 255);
$t533 = $l3 + 20; if ($t533 < 0 || $t533 + 8 > $__astroCompiler_N) __oob($t533);
$t534 = $l0 + 20; $t535 = unpack('P', $__astroCompiler_M, $t533)[1]; if ($t534 < 0 || $t534 + 8 > $__astroCompiler_N) __oob($t534);
__st64($__astroCompiler_M, $t534, $t535);
$t536 = $l3 + 12; if ($t536 < 0 || $t536 + 8 > $__astroCompiler_N) __oob($t536);
$t537 = $l0 + 12; $t538 = unpack('P', $__astroCompiler_M, $t536)[1]; if ($t537 < 0 || $t537 + 8 > $__astroCompiler_N) __oob($t537);
__st64($__astroCompiler_M, $t537, $t538);
$t539 = $l3 + 4; if ($t539 < 0 || $t539 + 8 > $__astroCompiler_N) __oob($t539);
$t540 = $l0 + 4; $t541 = unpack('P', $__astroCompiler_M, $t539)[1]; if ($t540 < 0 || $t540 + 8 > $__astroCompiler_N) __oob($t540);
__st64($__astroCompiler_M, $t540, $t541);
$t542 = $l0; $t543 = $l4; if ($t542 < 0 || $t542 + 4 > $__astroCompiler_N) __oob($t542);
$__astroCompiler_M[$t542] = chr($t543 & 255); $__astroCompiler_M[$t542 + 1] = chr(($t543 >> 8) & 255); $__astroCompiler_M[$t542 + 2] = chr(($t543 >> 16) & 255); $__astroCompiler_M[$t542 + 3] = chr(($t543 >> 24) & 255);
break 8;
} while (false);
C10113::f10113($l3, ($l1 + 4) & 0xFFFFFFFF, $l2);
do {
$t544 = $l3; if ($t544 < 0 || $t544 + 4 > $__astroCompiler_N) __oob($t544);
$l4 = unpack('V', $__astroCompiler_M, $t544)[1];
$t545 = ($l4 === 4294967294);
if ($t545) { break 1; }
$t546 = $l3 + 28; if ($t546 < 0 || $t546 + 4 > $__astroCompiler_N) __oob($t546);
$t547 = $l0 + 28; $t548 = unpack('V', $__astroCompiler_M, $t546)[1]; if ($t547 < 0 || $t547 + 4 > $__astroCompiler_N) __oob($t547);
$__astroCompiler_M[$t547] = chr($t548 & 255); $__astroCompiler_M[$t547 + 1] = chr(($t548 >> 8) & 255); $__astroCompiler_M[$t547 + 2] = chr(($t548 >> 16) & 255); $__astroCompiler_M[$t547 + 3] = chr(($t548 >> 24) & 255);
$t549 = $l3 + 20; if ($t549 < 0 || $t549 + 8 > $__astroCompiler_N) __oob($t549);
$t550 = $l0 + 20; $t551 = unpack('P', $__astroCompiler_M, $t549)[1]; if ($t550 < 0 || $t550 + 8 > $__astroCompiler_N) __oob($t550);
__st64($__astroCompiler_M, $t550, $t551);
$t552 = $l3 + 12; if ($t552 < 0 || $t552 + 8 > $__astroCompiler_N) __oob($t552);
$t553 = $l0 + 12; $t554 = unpack('P', $__astroCompiler_M, $t552)[1]; if ($t553 < 0 || $t553 + 8 > $__astroCompiler_N) __oob($t553);
__st64($__astroCompiler_M, $t553, $t554);
$t555 = $l3 + 4; if ($t555 < 0 || $t555 + 8 > $__astroCompiler_N) __oob($t555);
$t556 = $l0 + 4; $t557 = unpack('P', $__astroCompiler_M, $t555)[1]; if ($t556 < 0 || $t556 + 8 > $__astroCompiler_N) __oob($t556);
__st64($__astroCompiler_M, $t556, $t557);
$t558 = $l0; $t559 = $l4; if ($t558 < 0 || $t558 + 4 > $__astroCompiler_N) __oob($t558);
$__astroCompiler_M[$t558] = chr($t559 & 255); $__astroCompiler_M[$t558 + 1] = chr(($t559 >> 8) & 255); $__astroCompiler_M[$t558 + 2] = chr(($t559 >> 16) & 255); $__astroCompiler_M[$t558 + 3] = chr(($t559 >> 24) & 255);
break 8;
} while (false);
C7476::f7476($l3, $l2, 44, 0);
do {
$t560 = $l3; if ($t560 < 0 || $t560 + 4 > $__astroCompiler_N) __oob($t560);
$l4 = unpack('V', $__astroCompiler_M, $t560)[1];
$t561 = ($l4 === 4294967294);
if ($t561) { break 1; }
$t562 = $l3 + 28; if ($t562 < 0 || $t562 + 4 > $__astroCompiler_N) __oob($t562);
$t563 = $l0 + 28; $t564 = unpack('V', $__astroCompiler_M, $t562)[1]; if ($t563 < 0 || $t563 + 4 > $__astroCompiler_N) __oob($t563);
$__astroCompiler_M[$t563] = chr($t564 & 255); $__astroCompiler_M[$t563 + 1] = chr(($t564 >> 8) & 255); $__astroCompiler_M[$t563 + 2] = chr(($t564 >> 16) & 255); $__astroCompiler_M[$t563 + 3] = chr(($t564 >> 24) & 255);
$t565 = $l3 + 20; if ($t565 < 0 || $t565 + 8 > $__astroCompiler_N) __oob($t565);
$t566 = $l0 + 20; $t567 = unpack('P', $__astroCompiler_M, $t565)[1]; if ($t566 < 0 || $t566 + 8 > $__astroCompiler_N) __oob($t566);
__st64($__astroCompiler_M, $t566, $t567);
$t568 = $l3 + 12; if ($t568 < 0 || $t568 + 8 > $__astroCompiler_N) __oob($t568);
$t569 = $l0 + 12; $t570 = unpack('P', $__astroCompiler_M, $t568)[1]; if ($t569 < 0 || $t569 + 8 > $__astroCompiler_N) __oob($t569);
__st64($__astroCompiler_M, $t569, $t570);
$t571 = $l3 + 4; if ($t571 < 0 || $t571 + 8 > $__astroCompiler_N) __oob($t571);
$t572 = $l0 + 4; $t573 = unpack('P', $__astroCompiler_M, $t571)[1]; if ($t572 < 0 || $t572 + 8 > $__astroCompiler_N) __oob($t572);
__st64($__astroCompiler_M, $t572, $t573);
$t574 = $l0; $t575 = $l4; if ($t574 < 0 || $t574 + 4 > $__astroCompiler_N) __oob($t574);
$__astroCompiler_M[$t574] = chr($t575 & 255); $__astroCompiler_M[$t574 + 1] = chr(($t575 >> 8) & 255); $__astroCompiler_M[$t574 + 2] = chr(($t575 >> 16) & 255); $__astroCompiler_M[$t574 + 3] = chr(($t575 >> 24) & 255);
break 8;
} while (false);
C10113::f10113($l3, ($l1 + 16) & 0xFFFFFFFF, $l2);
do {
$t576 = $l3; if ($t576 < 0 || $t576 + 4 > $__astroCompiler_N) __oob($t576);
$l1 = unpack('V', $__astroCompiler_M, $t576)[1];
$t577 = ($l1 === 4294967294);
if ($t577) { break 1; }
$t578 = $l3 + 28; if ($t578 < 0 || $t578 + 4 > $__astroCompiler_N) __oob($t578);
$t579 = $l0 + 28; $t580 = unpack('V', $__astroCompiler_M, $t578)[1]; if ($t579 < 0 || $t579 + 4 > $__astroCompiler_N) __oob($t579);
$__astroCompiler_M[$t579] = chr($t580 & 255); $__astroCompiler_M[$t579 + 1] = chr(($t580 >> 8) & 255); $__astroCompiler_M[$t579 + 2] = chr(($t580 >> 16) & 255); $__astroCompiler_M[$t579 + 3] = chr(($t580 >> 24) & 255);
$t581 = $l3 + 20; if ($t581 < 0 || $t581 + 8 > $__astroCompiler_N) __oob($t581);
$t582 = $l0 + 20; $t583 = unpack('P', $__astroCompiler_M, $t581)[1]; if ($t582 < 0 || $t582 + 8 > $__astroCompiler_N) __oob($t582);
__st64($__astroCompiler_M, $t582, $t583);
$t584 = $l3 + 12; if ($t584 < 0 || $t584 + 8 > $__astroCompiler_N) __oob($t584);
$t585 = $l0 + 12; $t586 = unpack('P', $__astroCompiler_M, $t584)[1]; if ($t585 < 0 || $t585 + 8 > $__astroCompiler_N) __oob($t585);
__st64($__astroCompiler_M, $t585, $t586);
$t587 = $l3 + 4; if ($t587 < 0 || $t587 + 8 > $__astroCompiler_N) __oob($t587);
$t588 = $l0 + 4; $t589 = unpack('P', $__astroCompiler_M, $t587)[1]; if ($t588 < 0 || $t588 + 8 > $__astroCompiler_N) __oob($t588);
__st64($__astroCompiler_M, $t588, $t589);
$t590 = $l0; $t591 = $l1; if ($t590 < 0 || $t590 + 4 > $__astroCompiler_N) __oob($t590);
$__astroCompiler_M[$t590] = chr($t591 & 255); $__astroCompiler_M[$t590 + 1] = chr(($t591 >> 8) & 255); $__astroCompiler_M[$t590 + 2] = chr(($t591 >> 16) & 255); $__astroCompiler_M[$t590 + 3] = chr(($t591 >> 24) & 255);
break 8;
} while (false);
C7486::f7486($l0, $l2, 41);
break 7;
} while (false);
C8874::f8874($l3, $l2, 1205843, 4);
do {
$t592 = $l3; if ($t592 < 0 || $t592 + 4 > $__astroCompiler_N) __oob($t592);
$l4 = unpack('V', $__astroCompiler_M, $t592)[1];
$t593 = ($l4 === 4294967294);
if ($t593) { break 1; }
$t594 = $l3 + 28; if ($t594 < 0 || $t594 + 4 > $__astroCompiler_N) __oob($t594);
$t595 = $l0 + 28; $t596 = unpack('V', $__astroCompiler_M, $t594)[1]; if ($t595 < 0 || $t595 + 4 > $__astroCompiler_N) __oob($t595);
$__astroCompiler_M[$t595] = chr($t596 & 255); $__astroCompiler_M[$t595 + 1] = chr(($t596 >> 8) & 255); $__astroCompiler_M[$t595 + 2] = chr(($t596 >> 16) & 255); $__astroCompiler_M[$t595 + 3] = chr(($t596 >> 24) & 255);
$t597 = $l3 + 20; if ($t597 < 0 || $t597 + 8 > $__astroCompiler_N) __oob($t597);
$t598 = $l0 + 20; $t599 = unpack('P', $__astroCompiler_M, $t597)[1]; if ($t598 < 0 || $t598 + 8 > $__astroCompiler_N) __oob($t598);
__st64($__astroCompiler_M, $t598, $t599);
$t600 = $l3 + 12; if ($t600 < 0 || $t600 + 8 > $__astroCompiler_N) __oob($t600);
$t601 = $l0 + 12; $t602 = unpack('P', $__astroCompiler_M, $t600)[1]; if ($t601 < 0 || $t601 + 8 > $__astroCompiler_N) __oob($t601);
__st64($__astroCompiler_M, $t601, $t602);
$t603 = $l3 + 4; if ($t603 < 0 || $t603 + 8 > $__astroCompiler_N) __oob($t603);
$t604 = $l0 + 4; $t605 = unpack('P', $__astroCompiler_M, $t603)[1]; if ($t604 < 0 || $t604 + 8 > $__astroCompiler_N) __oob($t604);
__st64($__astroCompiler_M, $t604, $t605);
$t606 = $l0; $t607 = $l4; if ($t606 < 0 || $t606 + 4 > $__astroCompiler_N) __oob($t606);
$__astroCompiler_M[$t606] = chr($t607 & 255); $__astroCompiler_M[$t606 + 1] = chr(($t607 >> 8) & 255); $__astroCompiler_M[$t606 + 2] = chr(($t607 >> 16) & 255); $__astroCompiler_M[$t606 + 3] = chr(($t607 >> 24) & 255);
break 7;
} while (false);
C10113::f10113($l3, ($l1 + 4) & 0xFFFFFFFF, $l2);
do {
$t608 = $l3; if ($t608 < 0 || $t608 + 4 > $__astroCompiler_N) __oob($t608);
$l1 = unpack('V', $__astroCompiler_M, $t608)[1];
$t609 = ($l1 === 4294967294);
if ($t609) { break 1; }
$t610 = $l3 + 28; if ($t610 < 0 || $t610 + 4 > $__astroCompiler_N) __oob($t610);
$t611 = $l0 + 28; $t612 = unpack('V', $__astroCompiler_M, $t610)[1]; if ($t611 < 0 || $t611 + 4 > $__astroCompiler_N) __oob($t611);
$__astroCompiler_M[$t611] = chr($t612 & 255); $__astroCompiler_M[$t611 + 1] = chr(($t612 >> 8) & 255); $__astroCompiler_M[$t611 + 2] = chr(($t612 >> 16) & 255); $__astroCompiler_M[$t611 + 3] = chr(($t612 >> 24) & 255);
$t613 = $l3 + 20; if ($t613 < 0 || $t613 + 8 > $__astroCompiler_N) __oob($t613);
$t614 = $l0 + 20; $t615 = unpack('P', $__astroCompiler_M, $t613)[1]; if ($t614 < 0 || $t614 + 8 > $__astroCompiler_N) __oob($t614);
__st64($__astroCompiler_M, $t614, $t615);
$t616 = $l3 + 12; if ($t616 < 0 || $t616 + 8 > $__astroCompiler_N) __oob($t616);
$t617 = $l0 + 12; $t618 = unpack('P', $__astroCompiler_M, $t616)[1]; if ($t617 < 0 || $t617 + 8 > $__astroCompiler_N) __oob($t617);
__st64($__astroCompiler_M, $t617, $t618);
$t619 = $l3 + 4; if ($t619 < 0 || $t619 + 8 > $__astroCompiler_N) __oob($t619);
$t620 = $l0 + 4; $t621 = unpack('P', $__astroCompiler_M, $t619)[1]; if ($t620 < 0 || $t620 + 8 > $__astroCompiler_N) __oob($t620);
__st64($__astroCompiler_M, $t620, $t621);
$t622 = $l0; $t623 = $l1; if ($t622 < 0 || $t622 + 4 > $__astroCompiler_N) __oob($t622);
$__astroCompiler_M[$t622] = chr($t623 & 255); $__astroCompiler_M[$t622 + 1] = chr(($t623 >> 8) & 255); $__astroCompiler_M[$t622 + 2] = chr(($t623 >> 16) & 255); $__astroCompiler_M[$t622 + 3] = chr(($t623 >> 24) & 255);
break 7;
} while (false);
C7486::f7486($l0, $l2, 41);
break 6;
} while (false);
C8874::f8874($l3, $l2, 1205847, 5);
do {
$t624 = $l3; if ($t624 < 0 || $t624 + 4 > $__astroCompiler_N) __oob($t624);
$l4 = unpack('V', $__astroCompiler_M, $t624)[1];
$t625 = ($l4 === 4294967294);
if ($t625) { break 1; }
$t626 = $l3 + 28; if ($t626 < 0 || $t626 + 4 > $__astroCompiler_N) __oob($t626);
$t627 = $l0 + 28; $t628 = unpack('V', $__astroCompiler_M, $t626)[1]; if ($t627 < 0 || $t627 + 4 > $__astroCompiler_N) __oob($t627);
$__astroCompiler_M[$t627] = chr($t628 & 255); $__astroCompiler_M[$t627 + 1] = chr(($t628 >> 8) & 255); $__astroCompiler_M[$t627 + 2] = chr(($t628 >> 16) & 255); $__astroCompiler_M[$t627 + 3] = chr(($t628 >> 24) & 255);
$t629 = $l3 + 20; if ($t629 < 0 || $t629 + 8 > $__astroCompiler_N) __oob($t629);
$t630 = $l0 + 20; $t631 = unpack('P', $__astroCompiler_M, $t629)[1]; if ($t630 < 0 || $t630 + 8 > $__astroCompiler_N) __oob($t630);
__st64($__astroCompiler_M, $t630, $t631);
$t632 = $l3 + 12; if ($t632 < 0 || $t632 + 8 > $__astroCompiler_N) __oob($t632);
$t633 = $l0 + 12; $t634 = unpack('P', $__astroCompiler_M, $t632)[1]; if ($t633 < 0 || $t633 + 8 > $__astroCompiler_N) __oob($t633);
__st64($__astroCompiler_M, $t633, $t634);
$t635 = $l3 + 4; if ($t635 < 0 || $t635 + 8 > $__astroCompiler_N) __oob($t635);
$t636 = $l0 + 4; $t637 = unpack('P', $__astroCompiler_M, $t635)[1]; if ($t636 < 0 || $t636 + 8 > $__astroCompiler_N) __oob($t636);
__st64($__astroCompiler_M, $t636, $t637);
$t638 = $l0; $t639 = $l4; if ($t638 < 0 || $t638 + 4 > $__astroCompiler_N) __oob($t638);
$__astroCompiler_M[$t638] = chr($t639 & 255); $__astroCompiler_M[$t638 + 1] = chr(($t639 >> 8) & 255); $__astroCompiler_M[$t638 + 2] = chr(($t639 >> 16) & 255); $__astroCompiler_M[$t638 + 3] = chr(($t639 >> 24) & 255);
break 6;
} while (false);
C10113::f10113($l3, ($l1 + 4) & 0xFFFFFFFF, $l2);
do {
$t640 = $l3; if ($t640 < 0 || $t640 + 4 > $__astroCompiler_N) __oob($t640);
$l1 = unpack('V', $__astroCompiler_M, $t640)[1];
$t641 = ($l1 === 4294967294);
if ($t641) { break 1; }
$t642 = $l3 + 28; if ($t642 < 0 || $t642 + 4 > $__astroCompiler_N) __oob($t642);
$t643 = $l0 + 28; $t644 = unpack('V', $__astroCompiler_M, $t642)[1]; if ($t643 < 0 || $t643 + 4 > $__astroCompiler_N) __oob($t643);
$__astroCompiler_M[$t643] = chr($t644 & 255); $__astroCompiler_M[$t643 + 1] = chr(($t644 >> 8) & 255); $__astroCompiler_M[$t643 + 2] = chr(($t644 >> 16) & 255); $__astroCompiler_M[$t643 + 3] = chr(($t644 >> 24) & 255);
$t645 = $l3 + 20; if ($t645 < 0 || $t645 + 8 > $__astroCompiler_N) __oob($t645);
$t646 = $l0 + 20; $t647 = unpack('P', $__astroCompiler_M, $t645)[1]; if ($t646 < 0 || $t646 + 8 > $__astroCompiler_N) __oob($t646);
__st64($__astroCompiler_M, $t646, $t647);
$t648 = $l3 + 12; if ($t648 < 0 || $t648 + 8 > $__astroCompiler_N) __oob($t648);
$t649 = $l0 + 12; $t650 = unpack('P', $__astroCompiler_M, $t648)[1]; if ($t649 < 0 || $t649 + 8 > $__astroCompiler_N) __oob($t649);
__st64($__astroCompiler_M, $t649, $t650);
$t651 = $l3 + 4; if ($t651 < 0 || $t651 + 8 > $__astroCompiler_N) __oob($t651);
$t652 = $l0 + 4; $t653 = unpack('P', $__astroCompiler_M, $t651)[1]; if ($t652 < 0 || $t652 + 8 > $__astroCompiler_N) __oob($t652);
__st64($__astroCompiler_M, $t652, $t653);
$t654 = $l0; $t655 = $l1; if ($t654 < 0 || $t654 + 4 > $__astroCompiler_N) __oob($t654);
$__astroCompiler_M[$t654] = chr($t655 & 255); $__astroCompiler_M[$t654 + 1] = chr(($t655 >> 8) & 255); $__astroCompiler_M[$t654 + 2] = chr(($t655 >> 16) & 255); $__astroCompiler_M[$t654 + 3] = chr(($t655 >> 24) & 255);
break 6;
} while (false);
C7486::f7486($l0, $l2, 41);
break 5;
} while (false);
C8874::f8874($l3, $l2, 1205852, 6);
do {
$t656 = $l3; if ($t656 < 0 || $t656 + 4 > $__astroCompiler_N) __oob($t656);
$l4 = unpack('V', $__astroCompiler_M, $t656)[1];
$t657 = ($l4 === 4294967294);
if ($t657) { break 1; }
$t658 = $l3 + 28; if ($t658 < 0 || $t658 + 4 > $__astroCompiler_N) __oob($t658);
$t659 = $l0 + 28; $t660 = unpack('V', $__astroCompiler_M, $t658)[1]; if ($t659 < 0 || $t659 + 4 > $__astroCompiler_N) __oob($t659);
$__astroCompiler_M[$t659] = chr($t660 & 255); $__astroCompiler_M[$t659 + 1] = chr(($t660 >> 8) & 255); $__astroCompiler_M[$t659 + 2] = chr(($t660 >> 16) & 255); $__astroCompiler_M[$t659 + 3] = chr(($t660 >> 24) & 255);
$t661 = $l3 + 20; if ($t661 < 0 || $t661 + 8 > $__astroCompiler_N) __oob($t661);
$t662 = $l0 + 20; $t663 = unpack('P', $__astroCompiler_M, $t661)[1]; if ($t662 < 0 || $t662 + 8 > $__astroCompiler_N) __oob($t662);
__st64($__astroCompiler_M, $t662, $t663);
$t664 = $l3 + 12; if ($t664 < 0 || $t664 + 8 > $__astroCompiler_N) __oob($t664);
$t665 = $l0 + 12; $t666 = unpack('P', $__astroCompiler_M, $t664)[1]; if ($t665 < 0 || $t665 + 8 > $__astroCompiler_N) __oob($t665);
__st64($__astroCompiler_M, $t665, $t666);
$t667 = $l3 + 4; if ($t667 < 0 || $t667 + 8 > $__astroCompiler_N) __oob($t667);
$t668 = $l0 + 4; $t669 = unpack('P', $__astroCompiler_M, $t667)[1]; if ($t668 < 0 || $t668 + 8 > $__astroCompiler_N) __oob($t668);
__st64($__astroCompiler_M, $t668, $t669);
$t670 = $l0; $t671 = $l4; if ($t670 < 0 || $t670 + 4 > $__astroCompiler_N) __oob($t670);
$__astroCompiler_M[$t670] = chr($t671 & 255); $__astroCompiler_M[$t670 + 1] = chr(($t671 >> 8) & 255); $__astroCompiler_M[$t670 + 2] = chr(($t671 >> 16) & 255); $__astroCompiler_M[$t670 + 3] = chr(($t671 >> 24) & 255);
break 5;
} while (false);
$t672 = $l1 + 12; if ($t672 < 0 || $t672 + 4 > $__astroCompiler_N) __oob($t672);
$l4 = __mul32((unpack('V', $__astroCompiler_M, $t672)[1]), 12);
$t673 = $l1 + 8; if ($t673 < 0 || $t673 + 4 > $__astroCompiler_N) __oob($t673);
$l1 = unpack('V', $__astroCompiler_M, $t673)[1];
$l5 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t674 = ($l4 === 0);
if ($t674) { break 4; }
do {
$t675 = $l5 & 1;
if ($t675) { break 1; }
C7476::f7476($l3, $l2, 44, 0);
$t676 = $l3; if ($t676 < 0 || $t676 + 4 > $__astroCompiler_N) __oob($t676);
$l5 = unpack('V', $__astroCompiler_M, $t676)[1];
$t677 = ($l5 === 4294967294);
if ($t677) { break 1; }
$t678 = $l3 + 28; if ($t678 < 0 || $t678 + 4 > $__astroCompiler_N) __oob($t678);
$t679 = $l0 + 28; $t680 = unpack('V', $__astroCompiler_M, $t678)[1]; if ($t679 < 0 || $t679 + 4 > $__astroCompiler_N) __oob($t679);
$__astroCompiler_M[$t679] = chr($t680 & 255); $__astroCompiler_M[$t679 + 1] = chr(($t680 >> 8) & 255); $__astroCompiler_M[$t679 + 2] = chr(($t680 >> 16) & 255); $__astroCompiler_M[$t679 + 3] = chr(($t680 >> 24) & 255);
$t681 = $l3 + 20; if ($t681 < 0 || $t681 + 8 > $__astroCompiler_N) __oob($t681);
$t682 = $l0 + 20; $t683 = unpack('P', $__astroCompiler_M, $t681)[1]; if ($t682 < 0 || $t682 + 8 > $__astroCompiler_N) __oob($t682);
__st64($__astroCompiler_M, $t682, $t683);
$t684 = $l3 + 12; if ($t684 < 0 || $t684 + 8 > $__astroCompiler_N) __oob($t684);
$t685 = $l0 + 12; $t686 = unpack('P', $__astroCompiler_M, $t684)[1]; if ($t685 < 0 || $t685 + 8 > $__astroCompiler_N) __oob($t685);
__st64($__astroCompiler_M, $t685, $t686);
$t687 = $l3 + 4; if ($t687 < 0 || $t687 + 8 > $__astroCompiler_N) __oob($t687);
$t688 = $l0 + 4; $t689 = unpack('P', $__astroCompiler_M, $t687)[1]; if ($t688 < 0 || $t688 + 8 > $__astroCompiler_N) __oob($t688);
__st64($__astroCompiler_M, $t688, $t689);
$t690 = $l0; $t691 = $l5; if ($t690 < 0 || $t690 + 4 > $__astroCompiler_N) __oob($t690);
$__astroCompiler_M[$t690] = chr($t691 & 255); $__astroCompiler_M[$t690 + 1] = chr(($t691 >> 8) & 255); $__astroCompiler_M[$t690 + 2] = chr(($t691 >> 16) & 255); $__astroCompiler_M[$t690 + 3] = chr(($t691 >> 24) & 255);
break 6;
} while (false);
C10113::f10113($l3, $l1, $l2);
do {
$t692 = $l3; if ($t692 < 0 || $t692 + 4 > $__astroCompiler_N) __oob($t692);
$l5 = unpack('V', $__astroCompiler_M, $t692)[1];
$t693 = ($l5 === 4294967294);
if ($t693) { break 1; }
$t694 = $l3 + 28; if ($t694 < 0 || $t694 + 4 > $__astroCompiler_N) __oob($t694);
$t695 = $l0 + 28; $t696 = unpack('V', $__astroCompiler_M, $t694)[1]; if ($t695 < 0 || $t695 + 4 > $__astroCompiler_N) __oob($t695);
$__astroCompiler_M[$t695] = chr($t696 & 255); $__astroCompiler_M[$t695 + 1] = chr(($t696 >> 8) & 255); $__astroCompiler_M[$t695 + 2] = chr(($t696 >> 16) & 255); $__astroCompiler_M[$t695 + 3] = chr(($t696 >> 24) & 255);
$t697 = $l3 + 20; if ($t697 < 0 || $t697 + 8 > $__astroCompiler_N) __oob($t697);
$t698 = $l0 + 20; $t699 = unpack('P', $__astroCompiler_M, $t697)[1]; if ($t698 < 0 || $t698 + 8 > $__astroCompiler_N) __oob($t698);
__st64($__astroCompiler_M, $t698, $t699);
$t700 = $l3 + 12; if ($t700 < 0 || $t700 + 8 > $__astroCompiler_N) __oob($t700);
$t701 = $l0 + 12; $t702 = unpack('P', $__astroCompiler_M, $t700)[1]; if ($t701 < 0 || $t701 + 8 > $__astroCompiler_N) __oob($t701);
__st64($__astroCompiler_M, $t701, $t702);
$t703 = $l3 + 4; if ($t703 < 0 || $t703 + 8 > $__astroCompiler_N) __oob($t703);
$t704 = $l0 + 4; $t705 = unpack('P', $__astroCompiler_M, $t703)[1]; if ($t704 < 0 || $t704 + 8 > $__astroCompiler_N) __oob($t704);
__st64($__astroCompiler_M, $t704, $t705);
$t706 = $l0; $t707 = $l5; if ($t706 < 0 || $t706 + 4 > $__astroCompiler_N) __oob($t706);
$__astroCompiler_M[$t706] = chr($t707 & 255); $__astroCompiler_M[$t706 + 1] = chr(($t707 >> 8) & 255); $__astroCompiler_M[$t706 + 2] = chr(($t707 >> 16) & 255); $__astroCompiler_M[$t706 + 3] = chr(($t707 >> 24) & 255);
break 6;
} while (false);
$l1 = ($l1 + 12) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967284) & 0xFFFFFFFF;
$l5 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7486::f7486($l0, $l2, 41);
break 3;
} while (false);
C7486::f7486($l0, $l2, 41);
break 2;
} while (false);
C7486::f7486($l0, $l2, 41);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
