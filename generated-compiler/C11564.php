<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11564 {
public static function f11564($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 255;
do {
do {
$t0 = $l1 + 28; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = ($l4 === 3);
if ($t1) { break 1; }
$t2 = $l1 + 29; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l5 = ord($__astroCompiler_M[$t2]);
$t3 = ($l5 === 3);
if ($t3) { break 1; }
$t4 = ($l4 > $l5);
if ($t4) { break 1; }
$t5 = $l1 + 30; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l6 = ord($__astroCompiler_M[$t5]);
$l7 = ((int)(($l4 < 2))) & $l6;
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l8 = unpack('V', $__astroCompiler_M, $t6)[1];
$l9 = ($l2 + 4) & 0xFFFFFFFF;
$t7 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l10 = unpack('V', $__astroCompiler_M, $t7)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t8 = ($l4 > 1);
if ($t8) { break 1; }
do {
do {
$t9 = $l6 & 1;
if ($t9) { break 1; }
break 2;
} while (false);
do {
$t10 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ($t10 === 0) { break 9; } elseif ($t10 === 1) { break 1; } else { break 8; }
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = ($l8 <= $l7);
if ($t11) { break 9; }
C11580::f11580($l2, $l1);
$t12 = $l9; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l0; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l9 + 8; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 8; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l9 + 16; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$t19 = $l0 + 16; $t20 = unpack('P', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l9 + 24; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 24; $t23 = unpack('V', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l5 = unpack('V', $__astroCompiler_M, $t24)[1];
$l4 = ($l8 - $l5) & 0xFFFFFFFF;
$t25 = ($l8 < $l5);
if ($t25) { break 10; }
$t26 = $l1 + 4; $t27 = $l4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l8 = $l4;
$t28 = $l0; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = ((ord($__astroCompiler_M[$t28])) === 255);
if ($t29) { continue 1; }
break 13;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t30 = (($l5 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t30 === 0) { break 3; } elseif ($t30 === 1) { break 1; } else { break 9; }
} while (false);
$l4 = $l8;
do {
do {
do {
do {
$t31 = $l8;
if ($t31 === 0) { break 4; } elseif ($t31 === 1) { break 1; } else { break 2; }
} while (false);
$l4 = 0;
$t32 = $l10; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = ((ord($__astroCompiler_M[$t32])) === 46);
if ($t33) { break 2; }
break 3;
} while (false);
$l4 = 0;
$t34 = $l10; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = ((ord($__astroCompiler_M[$t34])) !== 46);
if ($t35) { break 2; }
$t36 = $l10 + 1; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$t37 = ((ord($__astroCompiler_M[$t36])) !== 47);
if ($t37) { break 2; }
} while (false);
$l4 = 1;
} while (false);
do {
$t38 = ($l8 <= $l4);
if ($t38) { break 1; }
C11580::f11580($l2, $l1);
$t39 = $l9; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l0; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
$t42 = $l9 + 8; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l0 + 8; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l9 + 16; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 16; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l9 + 24; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l0 + 24; $t50 = unpack('V', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l2; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l5 = unpack('V', $__astroCompiler_M, $t51)[1];
$l4 = ($l8 - $l5) & 0xFFFFFFFF;
$t52 = ($l8 < $l5);
if ($t52) { break 11; }
$t53 = $l1 + 4; $t54 = $l4; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$l5 = 2;
$l8 = $l4;
$t55 = $l0; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$t56 = ((ord($__astroCompiler_M[$t55])) !== 255);
if ($t56) { break 14; }
continue 2;
} while (false);
break;
}
$t57 = $l1 + 29; $t58 = 1; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255);
} while (false);
$t59 = $l1 + 29; $t60 = 3; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255);
$l3 = 255;
do {
$t61 = $l8;
if ($t61 === 0) { break 11; } elseif ($t61 === 1) { break 3; } else { break 1; }
} while (false);
$t62 = $l10; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$t63 = ((ord($__astroCompiler_M[$t62])) !== 46);
if ($t63) { break 10; }
$t64 = $l10 + 1; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$t65 = ((ord($__astroCompiler_M[$t64])) === 47);
if ($t65) { break 4; }
break 10;
} while (false);
$t66 = $l6 & 1;
if ($t66) { break 4; }
do {
$t67 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ($t67 === 0) { break 3; } elseif ($t67 === 1) { break 1; } else { break 6; }
} while (false);
$t68 = ($l8 <= $l7);
if ($t68) { break 8; }
C11580::f11580($l2, $l1);
$t69 = $l9; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$t70 = $l0; $t71 = unpack('P', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
$t72 = $l9 + 8; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$t73 = $l0 + 8; $t74 = unpack('P', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l9 + 16; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$t76 = $l0 + 16; $t77 = unpack('P', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
$t78 = $l9 + 24; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$t79 = $l0 + 24; $t80 = unpack('V', $__astroCompiler_M, $t78)[1]; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l2; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l4 = unpack('V', $__astroCompiler_M, $t81)[1];
$l5 = ($l8 - $l4) & 0xFFFFFFFF;
do {
$t82 = ($l8 >= $l4);
if ($t82) { break 1; }
$l4 = $l5;
break 8;
} while (false);
$t83 = $l1 + 4; $t84 = $l5; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l0; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$t86 = ((ord($__astroCompiler_M[$t85])) !== 255);
if ($t86) { break 10; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t87 = ($l5 <= $l7);
if ($t87) { break 9; }
C11580::f11580($l2, $l1);
$t88 = $l9; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l0; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l9 + 8; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 8; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l9 + 16; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$t95 = $l0 + 16; $t96 = unpack('P', $__astroCompiler_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l9 + 24; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$t98 = $l0 + 24; $t99 = unpack('V', $__astroCompiler_M, $t97)[1]; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l2; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l8 = unpack('V', $__astroCompiler_M, $t100)[1];
$l4 = ($l5 - $l8) & 0xFFFFFFFF;
do {
$t101 = ($l5 >= $l8);
if ($t101) { break 1; }
$l8 = $l5;
break 9;
} while (false);
$t102 = $l1 + 4; $t103 = $l4; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$l5 = $l4;
$t104 = $l0; if ($t104 < 0 || $t104 + 1 > $__astroCompiler_N) __oob($t104);
$t105 = ((ord($__astroCompiler_M[$t104])) === 255);
if ($t105) { continue 1; }
break 11;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t106 = $l10; if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$t107 = ((ord($__astroCompiler_M[$t106])) === 46);
if ($t107) { break 2; }
break 8;
} while (false);
$t108 = $l1 + 29; $t109 = 3; if ($t108 < 0 || $t108 + 1 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255);
do {
do {
$t110 = $l8;
if ($t110 === 0) { break 9; } elseif ($t110 === 1) { break 2; } else { break 1; }
} while (false);
$t111 = $l10; if ($t111 < 0 || $t111 + 1 > $__astroCompiler_N) __oob($t111);
$t112 = ((ord($__astroCompiler_M[$t111])) !== 46);
if ($t112) { break 8; }
$t113 = $l10 + 1; if ($t113 < 0 || $t113 + 1 > $__astroCompiler_N) __oob($t113);
$t114 = ((ord($__astroCompiler_M[$t113])) === 47);
if ($t114) { break 2; }
break 8;
} while (false);
$t115 = $l10; if ($t115 < 0 || $t115 + 1 > $__astroCompiler_N) __oob($t115);
$t116 = ((ord($__astroCompiler_M[$t115])) !== 46);
if ($t116) { break 7; }
} while (false);
$l9 = ($l8 + 4294967295) & 0xFFFFFFFF;
do {
$t117 = ($l8 === 0);
if ($t117) { break 1; }
$t118 = $l1 + 4; $t119 = $l9; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$l3 = 7;
break 7;
} while (false);
C11770::f11770(0, $l9, 0, 1236076);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t120 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ($t120 === 0) { break 3; } elseif ($t120 === 1) { break 1; } else { break 2; }
} while (false);
$t121 = ($l8 <= $l7);
if ($t121) { break 4; }
C11580::f11580($l2, $l1);
$t122 = $l9; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
$t123 = $l0; $t124 = unpack('P', $__astroCompiler_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
__st64($__astroCompiler_M, $t123, $t124);
$t125 = $l9 + 8; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
$t126 = $l0 + 8; $t127 = unpack('P', $__astroCompiler_M, $t125)[1]; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
__st64($__astroCompiler_M, $t126, $t127);
$t128 = $l9 + 16; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
$t129 = $l0 + 16; $t130 = unpack('P', $__astroCompiler_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
__st64($__astroCompiler_M, $t129, $t130);
$t131 = $l9 + 24; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$t132 = $l0 + 24; $t133 = unpack('V', $__astroCompiler_M, $t131)[1]; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l2; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$l4 = unpack('V', $__astroCompiler_M, $t134)[1];
$l5 = ($l8 - $l4) & 0xFFFFFFFF;
do {
$t135 = ($l8 >= $l4);
if ($t135) { break 1; }
$l4 = $l5;
break 4;
} while (false);
$t136 = $l1 + 4; $t137 = $l5; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l0; if ($t138 < 0 || $t138 + 1 > $__astroCompiler_N) __oob($t138);
$t139 = ((ord($__astroCompiler_M[$t138])) !== 255);
if ($t139) { break 6; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t140 = ($l5 <= $l7);
if ($t140) { break 5; }
C11580::f11580($l2, $l1);
$t141 = $l9; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
$t142 = $l0; $t143 = unpack('P', $__astroCompiler_M, $t141)[1]; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
__st64($__astroCompiler_M, $t142, $t143);
$t144 = $l9 + 8; if ($t144 < 0 || $t144 + 8 > $__astroCompiler_N) __oob($t144);
$t145 = $l0 + 8; $t146 = unpack('P', $__astroCompiler_M, $t144)[1]; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
__st64($__astroCompiler_M, $t145, $t146);
$t147 = $l9 + 16; if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
$t148 = $l0 + 16; $t149 = unpack('P', $__astroCompiler_M, $t147)[1]; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
__st64($__astroCompiler_M, $t148, $t149);
$t150 = $l9 + 24; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$t151 = $l0 + 24; $t152 = unpack('V', $__astroCompiler_M, $t150)[1]; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l2; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$l8 = unpack('V', $__astroCompiler_M, $t153)[1];
$l4 = ($l5 - $l8) & 0xFFFFFFFF;
do {
$t154 = ($l5 >= $l8);
if ($t154) { break 1; }
$l8 = $l5;
break 5;
} while (false);
$t155 = $l1 + 4; $t156 = $l4; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255); $__astroCompiler_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroCompiler_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroCompiler_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$l5 = $l4;
$t157 = $l0; if ($t157 < 0 || $t157 + 1 > $__astroCompiler_N) __oob($t157);
$t158 = ((ord($__astroCompiler_M[$t157])) === 255);
if ($t158) { continue 1; }
break 7;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1234948, 40, 1236124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t159 = $l1 + 29; $t160 = 3; if ($t159 < 0 || $t159 + 1 > $__astroCompiler_N) __oob($t159);
$__astroCompiler_M[$t159] = chr($t160 & 255);
$l9 = ($l8 + 4294967295) & 0xFFFFFFFF;
do {
$t161 = ($l8 === 0);
if ($t161) { break 1; }
$t162 = $l1 + 4; $t163 = $l9; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$__astroCompiler_M[$t162] = chr($t163 & 255); $__astroCompiler_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroCompiler_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroCompiler_M[$t162 + 3] = chr(($t163 >> 24) & 255);
$l3 = 6;
break 4;
} while (false);
C11770::f11770(0, $l9, 0, 1236092);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l4, $l8, 1236108);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t164 = $l1 + 29; $t165 = 1; if ($t164 < 0 || $t164 + 1 > $__astroCompiler_N) __oob($t164);
$__astroCompiler_M[$t164] = chr($t165 & 255);
} while (false);
$t166 = $l0; $t167 = $l3; if ($t166 < 0 || $t166 + 1 > $__astroCompiler_N) __oob($t166);
$__astroCompiler_M[$t166] = chr($t167 & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
