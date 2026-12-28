<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3652 {
public static function f3652($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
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
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l4 = ord($__astroCompiler_M[$t1]);
$t2 = ($l4 + 4294967233) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 12; } elseif ($t2 === 2) { break 12; } elseif ($t2 === 3) { break 12; } elseif ($t2 === 4) { break 3; } elseif ($t2 === 5) { break 4; } elseif ($t2 === 6) { break 12; } elseif ($t2 === 7) { break 5; } elseif ($t2 === 8) { break 6; } elseif ($t2 === 9) { break 12; } elseif ($t2 === 10) { break 7; } elseif ($t2 === 11) { break 12; } elseif ($t2 === 12) { break 12; } elseif ($t2 === 13) { break 8; } elseif ($t2 === 14) { break 12; } elseif ($t2 === 15) { break 9; } else { break 1; }
} while (false);
do {
do {
$t3 = ($l4 + 4294967243) & 0xFFFFFFFF;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } else { break 11; }
} while (false);
C3604::f3604($l1);
$t4 = $l1 + 548; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
do {
$t5 = $l1 + 544; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l6 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l7 + 16; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l4 < 12);
if ($t8) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t9 = $l7; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ($l4 < (unpack('V', $__astroCompiler_M, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l7 + 16; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
break 2;
} while (false);
$t13 = C7214::f7214($l6, 4, 12);
$l4 = $t13;
$t14 = ($l4 === 0);
if ($t14) { break 15; }
} while (false);
$l7 = 0;
break 11;
} while (false);
C3604::f3604($l1);
$t15 = $l1 + 548; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l5 = unpack('V', $__astroCompiler_M, $t15)[1];
do {
do {
$t16 = $l1 + 544; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l6 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l7 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l7 + 16; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = ($l4 < 12);
if ($t19) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t20 = $l7; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = ($l4 < (unpack('V', $__astroCompiler_M, $t20)[1]));
if ($t21) { break 1; }
$t22 = $l7 + 16; $t23 = $l4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
break 2;
} while (false);
$t24 = C7214::f7214($l6, 4, 12);
$l4 = $t24;
$t25 = ($l4 === 0);
if ($t25) { break 14; }
} while (false);
$l7 = 2;
break 10;
} while (false);
C3604::f3604($l1);
$t26 = $l1 + 548; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l5 = unpack('V', $__astroCompiler_M, $t26)[1];
do {
$t27 = $l1 + 544; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l6 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l6 + 8; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l7 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l7 + 16; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l4 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = ($l4 < 12);
if ($t30) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t31 = $l7; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = ($l4 < (unpack('V', $__astroCompiler_M, $t31)[1]));
if ($t32) { break 1; }
$t33 = $l7 + 16; $t34 = $l4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l7 = 4;
break 10;
} while (false);
$l7 = 4;
$t35 = C7214::f7214($l6, 4, 12);
$l4 = $t35;
$t36 = $l4;
if ($t36) { break 9; }
break 12;
} while (false);
C3604::f3604($l1);
$t37 = $l1 + 548; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l5 = unpack('V', $__astroCompiler_M, $t37)[1];
do {
do {
$t38 = $l1 + 544; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l6 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l6 + 8; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l7 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l7 + 16; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l4 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = ($l4 < 12);
if ($t41) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t42 = $l7; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = ($l4 < (unpack('V', $__astroCompiler_M, $t42)[1]));
if ($t43) { break 1; }
$t44 = $l7 + 16; $t45 = $l4; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
break 2;
} while (false);
$t46 = C7214::f7214($l6, 4, 12);
$l4 = $t46;
$t47 = ($l4 === 0);
if ($t47) { break 12; }
} while (false);
$l7 = 6;
break 8;
} while (false);
C3604::f3604($l1);
$t48 = $l1 + 548; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l5 = unpack('V', $__astroCompiler_M, $t48)[1];
do {
do {
$t49 = $l1 + 544; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l6 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l6 + 8; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l7 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l7 + 16; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l4 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = ($l4 < 12);
if ($t52) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t53 = $l7; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = ($l4 < (unpack('V', $__astroCompiler_M, $t53)[1]));
if ($t54) { break 1; }
$t55 = $l7 + 16; $t56 = $l4; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
break 2;
} while (false);
$t57 = C7214::f7214($l6, 4, 12);
$l4 = $t57;
$t58 = ($l4 === 0);
if ($t58) { break 11; }
} while (false);
$l7 = 7;
break 7;
} while (false);
C3604::f3604($l1);
$t59 = $l1 + 548; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l5 = unpack('V', $__astroCompiler_M, $t59)[1];
do {
do {
$t60 = $l1 + 544; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l6 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = $l6 + 8; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l7 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l7 + 16; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l4 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = ($l4 < 12);
if ($t63) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t64 = $l7; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$t65 = ($l4 < (unpack('V', $__astroCompiler_M, $t64)[1]));
if ($t65) { break 1; }
$t66 = $l7 + 16; $t67 = $l4; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
break 2;
} while (false);
$t68 = C7214::f7214($l6, 4, 12);
$l4 = $t68;
$t69 = ($l4 === 0);
if ($t69) { break 10; }
} while (false);
$l7 = 8;
break 6;
} while (false);
C3604::f3604($l1);
$t70 = $l1 + 548; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l5 = unpack('V', $__astroCompiler_M, $t70)[1];
do {
do {
$t71 = $l1 + 544; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l6 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l6 + 8; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l7 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = $l7 + 16; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l4 = unpack('V', $__astroCompiler_M, $t73)[1];
$t74 = ($l4 < 12);
if ($t74) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t75 = $l7; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = ($l4 < (unpack('V', $__astroCompiler_M, $t75)[1]));
if ($t76) { break 1; }
$t77 = $l7 + 16; $t78 = $l4; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
break 2;
} while (false);
$t79 = C7214::f7214($l6, 4, 12);
$l4 = $t79;
$t80 = ($l4 === 0);
if ($t80) { break 9; }
} while (false);
$l7 = 9;
break 5;
} while (false);
C3604::f3604($l1);
$t81 = $l1 + 548; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l5 = unpack('V', $__astroCompiler_M, $t81)[1];
do {
do {
$t82 = $l1 + 544; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l6 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = $l6 + 8; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l7 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = $l7 + 16; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l4 = unpack('V', $__astroCompiler_M, $t84)[1];
$t85 = ($l4 < 12);
if ($t85) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t86 = $l7; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$t87 = ($l4 < (unpack('V', $__astroCompiler_M, $t86)[1]));
if ($t87) { break 1; }
$t88 = $l7 + 16; $t89 = $l4; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
break 2;
} while (false);
$t90 = C7214::f7214($l6, 4, 12);
$l4 = $t90;
$t91 = ($l4 === 0);
if ($t91) { break 8; }
} while (false);
$l7 = 11;
break 4;
} while (false);
C3604::f3604($l1);
$l7 = 12;
$t92 = $l1 + 548; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l5 = unpack('V', $__astroCompiler_M, $t92)[1];
do {
$t93 = $l1 + 544; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l8 = unpack('V', $__astroCompiler_M, $t93)[1];
$t94 = $l8 + 8; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l6 = unpack('V', $__astroCompiler_M, $t94)[1];
$t95 = $l6 + 16; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l4 = unpack('V', $__astroCompiler_M, $t95)[1];
$t96 = ($l4 < 12);
if ($t96) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t97 = $l6; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$t98 = ($l4 < (unpack('V', $__astroCompiler_M, $t97)[1]));
if ($t98) { break 1; }
$t99 = $l6 + 16; $t100 = $l4; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$l7 = 12;
break 4;
} while (false);
$t101 = C7214::f7214($l8, 4, 12);
$l4 = $t101;
$t102 = ($l4 === 0);
if ($t102) { break 6; }
break 3;
} while (false);
C3604::f3604($l1);
$t103 = $l1 + 548; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$l5 = unpack('V', $__astroCompiler_M, $t103)[1];
do {
do {
$t104 = $l1 + 544; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l6 = unpack('V', $__astroCompiler_M, $t104)[1];
$t105 = $l6 + 8; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$l7 = unpack('V', $__astroCompiler_M, $t105)[1];
$t106 = $l7 + 16; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l4 = unpack('V', $__astroCompiler_M, $t106)[1];
$t107 = ($l4 < 12);
if ($t107) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t108 = $l7; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$t109 = ($l4 < (unpack('V', $__astroCompiler_M, $t108)[1]));
if ($t109) { break 1; }
$t110 = $l7 + 16; $t111 = $l4; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
break 2;
} while (false);
$t112 = C7214::f7214($l6, 4, 12);
$l4 = $t112;
$t113 = ($l4 === 0);
if ($t113) { break 6; }
} while (false);
$l7 = 1;
break 2;
} while (false);
$t114 = ($l4 !== 91);
if ($t114) { break 2; }
C3604::f3604($l1);
$t115 = $l1 + 548; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$l5 = unpack('V', $__astroCompiler_M, $t115)[1];
do {
do {
$t116 = $l1 + 544; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$l6 = unpack('V', $__astroCompiler_M, $t116)[1];
$t117 = $l6 + 8; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$l7 = unpack('V', $__astroCompiler_M, $t117)[1];
$t118 = $l7 + 16; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$l4 = unpack('V', $__astroCompiler_M, $t118)[1];
$t119 = ($l4 < 12);
if ($t119) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t120 = $l7; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$t121 = ($l4 < (unpack('V', $__astroCompiler_M, $t120)[1]));
if ($t121) { break 1; }
$t122 = $l7 + 16; $t123 = $l4; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255); $__astroCompiler_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroCompiler_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroCompiler_M[$t122 + 3] = chr(($t123 >> 24) & 255);
break 2;
} while (false);
$t124 = C7214::f7214($l6, 4, 12);
$l4 = $t124;
$t125 = ($l4 === 0);
if ($t125) { break 5; }
} while (false);
$l7 = 5;
} while (false);
$t126 = $l4 + 8; $t127 = 4294967295; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255); $__astroCompiler_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroCompiler_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroCompiler_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l4 + 4; $t129 = $l5; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255); $__astroCompiler_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroCompiler_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroCompiler_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l4; $t131 = $l3; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255); $__astroCompiler_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroCompiler_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroCompiler_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l1 + 296; if ($t132 < 0 || $t132 + 1 > $__astroCompiler_N) __oob($t132);
$t133 = ((ord($__astroCompiler_M[$t132])) !== 101);
if ($t133) { break 2; }
} while (false);
C3529::f3529(($l2 + 8) & 0xFFFFFFFF, $l1);
$t134 = $l2 + 12; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$l4 = unpack('V', $__astroCompiler_M, $t134)[1];
$t135 = $l2 + 8; if ($t135 < 0 || $t135 + 1 > $__astroCompiler_N) __oob($t135);
$l7 = ord($__astroCompiler_M[$t135]);
} while (false);
$t136 = $l0 + 4; $t137 = $l4; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l0; $t139 = $l7; if ($t138 < 0 || $t138 + 1 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
