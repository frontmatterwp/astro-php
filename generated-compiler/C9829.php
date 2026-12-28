<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9829 {
public static function f9829($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ($l2 !== (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
$l3 = 1;
do {
do {
do {
do {
do {
do {
$t3 = $l2;
if ($t3 === 0) { break 8; } elseif ($t3 === 1) { break 6; } elseif ($t3 === 2) { break 5; } elseif ($t3 === 3) { break 4; } elseif ($t3 === 4) { break 3; } elseif ($t3 === 5) { break 2; } elseif ($t3 === 6) { break 1; } else { break 8; }
} while (false);
$t4 = $l0 + 1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 1; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$s0 = (int)(((ord($__astroCompiler_M[$t4])) === (ord($__astroCompiler_M[$t5]))));
return $s0;
} while (false);
$l3 = 0;
$t6 = C10221::f10221(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t7 = ($t6 === 0);
if ($t7) { break 6; }
$t8 = C10221::f10221(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$s0 = $t8;
return $s0;
} while (false);
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l0 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l3 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l1 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ($l3 !== (unpack('V', $__astroCompiler_M, $t12)[1]));
if ($t13) { break 4; }
do {
do {
do {
do {
$t14 = $l3;
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { break 2; } elseif ($t14 === 2) { break 3; } else { break 1; }
} while (false);
$t15 = $l0 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ((unpack('g', $__astroCompiler_M, $t15)[1]) != (unpack('g', $__astroCompiler_M, $t16)[1]));
if ($t17) { break 7; }
$t18 = $l0 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l1 + 8; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = ((unpack('g', $__astroCompiler_M, $t18)[1]) != (unpack('g', $__astroCompiler_M, $t19)[1]));
if ($t20) { break 7; }
$l3 = 0;
$t21 = $l0 + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l1 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = ((unpack('g', $__astroCompiler_M, $t21)[1]) != (unpack('g', $__astroCompiler_M, $t22)[1]));
if ($t23) { break 8; }
break 3;
} while (false);
$t24 = $l0 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l1 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = ((unpack('g', $__astroCompiler_M, $t24)[1]) != (unpack('g', $__astroCompiler_M, $t25)[1]));
if ($t26) { break 6; }
$t27 = $l0 + 8; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l1 + 8; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = ((unpack('g', $__astroCompiler_M, $t27)[1]) != (unpack('g', $__astroCompiler_M, $t28)[1]));
if ($t29) { break 6; }
$l3 = 0;
$t30 = $l0 + 12; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l1 + 12; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = ((unpack('g', $__astroCompiler_M, $t30)[1]) != (unpack('g', $__astroCompiler_M, $t31)[1]));
if ($t32) { break 7; }
break 2;
} while (false);
$t33 = $l0 + 4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l1 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = ((unpack('g', $__astroCompiler_M, $t33)[1]) != (unpack('g', $__astroCompiler_M, $t34)[1]));
if ($t35) { break 5; }
$t36 = $l0 + 8; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l1 + 8; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = ((unpack('g', $__astroCompiler_M, $t36)[1]) != (unpack('g', $__astroCompiler_M, $t37)[1]));
if ($t38) { break 5; }
$l3 = 0;
$t39 = $l0 + 12; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l1 + 12; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = ((unpack('g', $__astroCompiler_M, $t39)[1]) != (unpack('g', $__astroCompiler_M, $t40)[1]));
if ($t41) { break 6; }
} while (false);
$t42 = $l0 + 16; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l1 + 16; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$s0 = (int)(((unpack('g', $__astroCompiler_M, $t42)[1]) == (unpack('g', $__astroCompiler_M, $t43)[1])));
return $s0;
} while (false);
$t44 = $l0 + 4; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l0 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l0; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l3 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l1 + 4; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l1 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l1; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = ($l3 !== (unpack('V', $__astroCompiler_M, $t47)[1]));
if ($t48) { break 3; }
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t49 = $l3;
if ($t49 === 0) { break 1; } elseif ($t49 === 1) { break 2; } elseif ($t49 === 2) { break 3; } elseif ($t49 === 3) { break 4; } elseif ($t49 === 4) { break 5; } elseif ($t49 === 5) { break 6; } elseif ($t49 === 6) { break 7; } elseif ($t49 === 7) { break 8; } else { break 1; }
} while (false);
$t50 = $l0 + 4; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = $l1 + 4; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = ((unpack('g', $__astroCompiler_M, $t50)[1]) != (unpack('g', $__astroCompiler_M, $t51)[1]));
if ($t52) { break 11; }
$t53 = $l0 + 8; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l1 + 8; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = ((unpack('g', $__astroCompiler_M, $t53)[1]) != (unpack('g', $__astroCompiler_M, $t54)[1]));
if ($t55) { break 11; }
$l3 = 0;
$t56 = $l0 + 12; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = $l1 + 12; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = ((unpack('g', $__astroCompiler_M, $t56)[1]) != (unpack('g', $__astroCompiler_M, $t57)[1]));
if ($t58) { break 12; }
break 8;
} while (false);
$t59 = $l0 + 4; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = $l1 + 4; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = ((unpack('g', $__astroCompiler_M, $t59)[1]) != (unpack('g', $__astroCompiler_M, $t60)[1]));
if ($t61) { break 10; }
$t62 = $l0 + 8; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = $l1 + 8; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = ((unpack('g', $__astroCompiler_M, $t62)[1]) != (unpack('g', $__astroCompiler_M, $t63)[1]));
if ($t64) { break 10; }
$l3 = 0;
$t65 = $l0 + 12; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l1 + 12; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = ((unpack('g', $__astroCompiler_M, $t65)[1]) != (unpack('g', $__astroCompiler_M, $t66)[1]));
if ($t67) { break 11; }
break 7;
} while (false);
$t68 = $l0 + 4; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = $l1 + 4; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = ((unpack('g', $__astroCompiler_M, $t68)[1]) != (unpack('g', $__astroCompiler_M, $t69)[1]));
if ($t70) { break 9; }
$t71 = $l0 + 8; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = $l1 + 8; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = ((unpack('g', $__astroCompiler_M, $t71)[1]) != (unpack('g', $__astroCompiler_M, $t72)[1]));
if ($t73) { break 9; }
$l3 = 0;
$t74 = $l0 + 12; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = $l1 + 12; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = ((unpack('g', $__astroCompiler_M, $t74)[1]) != (unpack('g', $__astroCompiler_M, $t75)[1]));
if ($t76) { break 10; }
break 6;
} while (false);
$t77 = $l0 + 4; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$t78 = $l1 + 4; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$t79 = ((unpack('g', $__astroCompiler_M, $t77)[1]) != (unpack('g', $__astroCompiler_M, $t78)[1]));
if ($t79) { break 8; }
$t80 = $l0 + 8; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = $l1 + 8; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$t82 = ((unpack('g', $__astroCompiler_M, $t80)[1]) != (unpack('g', $__astroCompiler_M, $t81)[1]));
if ($t82) { break 8; }
$l3 = 0;
$t83 = $l0 + 12; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$t84 = $l1 + 12; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$t85 = ((unpack('g', $__astroCompiler_M, $t83)[1]) != (unpack('g', $__astroCompiler_M, $t84)[1]));
if ($t85) { break 9; }
break 5;
} while (false);
$t86 = $l0 + 4; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$t87 = $l1 + 4; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = ((unpack('g', $__astroCompiler_M, $t86)[1]) != (unpack('g', $__astroCompiler_M, $t87)[1]));
if ($t88) { break 7; }
$t89 = $l0 + 8; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = $l1 + 8; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$t91 = ((unpack('g', $__astroCompiler_M, $t89)[1]) != (unpack('g', $__astroCompiler_M, $t90)[1]));
if ($t91) { break 7; }
$l3 = 0;
$t92 = $l0 + 12; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$t93 = $l1 + 12; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$t94 = ((unpack('g', $__astroCompiler_M, $t92)[1]) != (unpack('g', $__astroCompiler_M, $t93)[1]));
if ($t94) { break 8; }
break 4;
} while (false);
$t95 = $l0 + 4; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$t96 = $l1 + 4; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$t97 = ((unpack('g', $__astroCompiler_M, $t95)[1]) != (unpack('g', $__astroCompiler_M, $t96)[1]));
if ($t97) { break 6; }
$t98 = $l0 + 8; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$t99 = $l1 + 8; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$t100 = ((unpack('g', $__astroCompiler_M, $t98)[1]) != (unpack('g', $__astroCompiler_M, $t99)[1]));
if ($t100) { break 6; }
$l3 = 0;
$t101 = $l0 + 12; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = $l1 + 12; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$t103 = ((unpack('g', $__astroCompiler_M, $t101)[1]) != (unpack('g', $__astroCompiler_M, $t102)[1]));
if ($t103) { break 7; }
break 3;
} while (false);
$t104 = $l0 + 4; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$t105 = $l1 + 4; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$t106 = ((unpack('g', $__astroCompiler_M, $t104)[1]) != (unpack('g', $__astroCompiler_M, $t105)[1]));
if ($t106) { break 5; }
$t107 = $l0 + 8; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$t108 = $l1 + 8; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$t109 = ((unpack('g', $__astroCompiler_M, $t107)[1]) != (unpack('g', $__astroCompiler_M, $t108)[1]));
if ($t109) { break 5; }
$l3 = 0;
$t110 = $l0 + 12; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$t111 = $l1 + 12; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$t112 = ((unpack('g', $__astroCompiler_M, $t110)[1]) != (unpack('g', $__astroCompiler_M, $t111)[1]));
if ($t112) { break 6; }
break 2;
} while (false);
$t113 = $l0 + 4; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$t114 = $l1 + 4; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$t115 = ((unpack('g', $__astroCompiler_M, $t113)[1]) != (unpack('g', $__astroCompiler_M, $t114)[1]));
if ($t115) { break 4; }
$t116 = $l0 + 8; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$t117 = $l1 + 8; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$t118 = ((unpack('g', $__astroCompiler_M, $t116)[1]) != (unpack('g', $__astroCompiler_M, $t117)[1]));
if ($t118) { break 4; }
$l3 = 0;
$t119 = $l0 + 12; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$t120 = $l1 + 12; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$t121 = ((unpack('g', $__astroCompiler_M, $t119)[1]) != (unpack('g', $__astroCompiler_M, $t120)[1]));
if ($t121) { break 5; }
} while (false);
$t122 = $l0 + 16; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$t123 = $l1 + 16; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$s0 = (int)(((unpack('g', $__astroCompiler_M, $t122)[1]) == (unpack('g', $__astroCompiler_M, $t123)[1])));
return $s0;
} while (false);
$t124 = $l0 + 4; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l0 = unpack('V', $__astroCompiler_M, $t124)[1];
$t125 = $l0; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$l3 = unpack('V', $__astroCompiler_M, $t125)[1];
$t126 = $l1 + 4; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l1 = unpack('V', $__astroCompiler_M, $t126)[1];
$t127 = $l1; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$t128 = ($l3 !== (unpack('V', $__astroCompiler_M, $t127)[1]));
if ($t128) { break 2; }
do {
do {
do {
do {
do {
$t129 = $l3;
if ($t129 === 0) { break 1; } elseif ($t129 === 1) { break 2; } elseif ($t129 === 2) { break 3; } elseif ($t129 === 3) { break 4; } else { break 1; }
} while (false);
$t130 = $l0 + 4; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$t131 = $l1 + 4; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$t132 = ((unpack('g', $__astroCompiler_M, $t130)[1]) != (unpack('g', $__astroCompiler_M, $t131)[1]));
if ($t132) { break 6; }
$t133 = $l0 + 8; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$t134 = $l1 + 8; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$t135 = ((unpack('g', $__astroCompiler_M, $t133)[1]) != (unpack('g', $__astroCompiler_M, $t134)[1]));
if ($t135) { break 6; }
$l3 = 0;
$t136 = $l0 + 12; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$t137 = $l1 + 12; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$t138 = ((unpack('g', $__astroCompiler_M, $t136)[1]) != (unpack('g', $__astroCompiler_M, $t137)[1]));
if ($t138) { break 7; }
break 4;
} while (false);
$t139 = $l0 + 4; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$t140 = $l1 + 4; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$t141 = ((unpack('g', $__astroCompiler_M, $t139)[1]) != (unpack('g', $__astroCompiler_M, $t140)[1]));
if ($t141) { break 5; }
$t142 = $l0 + 8; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$t143 = $l1 + 8; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$t144 = ((unpack('g', $__astroCompiler_M, $t142)[1]) != (unpack('g', $__astroCompiler_M, $t143)[1]));
if ($t144) { break 5; }
$l3 = 0;
$t145 = $l0 + 12; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$t146 = $l1 + 12; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$t147 = ((unpack('g', $__astroCompiler_M, $t145)[1]) != (unpack('g', $__astroCompiler_M, $t146)[1]));
if ($t147) { break 6; }
break 3;
} while (false);
$t148 = $l0 + 4; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$t149 = $l1 + 4; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$t150 = ((unpack('g', $__astroCompiler_M, $t148)[1]) != (unpack('g', $__astroCompiler_M, $t149)[1]));
if ($t150) { break 4; }
$t151 = $l0 + 8; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$t152 = $l1 + 8; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$t153 = ((unpack('g', $__astroCompiler_M, $t151)[1]) != (unpack('g', $__astroCompiler_M, $t152)[1]));
if ($t153) { break 4; }
$l3 = 0;
$t154 = $l0 + 12; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$t155 = $l1 + 12; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$t156 = ((unpack('g', $__astroCompiler_M, $t154)[1]) != (unpack('g', $__astroCompiler_M, $t155)[1]));
if ($t156) { break 5; }
break 2;
} while (false);
$t157 = $l0 + 4; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$t158 = $l1 + 4; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$t159 = ((unpack('g', $__astroCompiler_M, $t157)[1]) != (unpack('g', $__astroCompiler_M, $t158)[1]));
if ($t159) { break 3; }
$t160 = $l0 + 8; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$t161 = $l1 + 8; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$t162 = ((unpack('g', $__astroCompiler_M, $t160)[1]) != (unpack('g', $__astroCompiler_M, $t161)[1]));
if ($t162) { break 3; }
$l3 = 0;
$t163 = $l0 + 12; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$t164 = $l1 + 12; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$t165 = ((unpack('g', $__astroCompiler_M, $t163)[1]) != (unpack('g', $__astroCompiler_M, $t164)[1]));
if ($t165) { break 4; }
} while (false);
$t166 = $l0 + 16; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$t167 = $l1 + 16; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$s0 = (int)(((unpack('g', $__astroCompiler_M, $t166)[1]) == (unpack('g', $__astroCompiler_M, $t167)[1])));
return $s0;
} while (false);
$t168 = $l0 + 1; if ($t168 < 0 || $t168 + 1 > $__astroCompiler_N) __oob($t168);
$t169 = $l1 + 1; if ($t169 < 0 || $t169 + 1 > $__astroCompiler_N) __oob($t169);
$t170 = ((ord($__astroCompiler_M[$t168])) !== (ord($__astroCompiler_M[$t169])));
if ($t170) { break 1; }
$t171 = $l0 + 2; if ($t171 < 0 || $t171 + 1 > $__astroCompiler_N) __oob($t171);
$t172 = $l1 + 2; if ($t172 < 0 || $t172 + 1 > $__astroCompiler_N) __oob($t172);
$t173 = ((ord($__astroCompiler_M[$t171])) !== (ord($__astroCompiler_M[$t172])));
if ($t173) { break 1; }
$l3 = 0;
$t174 = $l0 + 3; if ($t174 < 0 || $t174 + 1 > $__astroCompiler_N) __oob($t174);
$t175 = $l1 + 3; if ($t175 < 0 || $t175 + 1 > $__astroCompiler_N) __oob($t175);
$t176 = ((ord($__astroCompiler_M[$t174])) !== (ord($__astroCompiler_M[$t175])));
if ($t176) { break 2; }
$t177 = $l0 + 4; if ($t177 < 0 || $t177 + 1 > $__astroCompiler_N) __oob($t177);
$t178 = $l1 + 4; if ($t178 < 0 || $t178 + 1 > $__astroCompiler_N) __oob($t178);
$s0 = (int)(((ord($__astroCompiler_M[$t177])) === (ord($__astroCompiler_M[$t178]))));
return $s0;
} while (false);
$l3 = 0;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
