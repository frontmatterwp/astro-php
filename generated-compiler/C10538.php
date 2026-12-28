<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10538 {
public static function f10538($l0, $l1) {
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
$l9 = 0;
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } else { break 1; }
} while (false);
$t2 = C10793::f10793();
$l4 = $t2;
$t3 = $l0 + 4; $t4 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (unpack('V', $__astroCompiler_M, $t5)[1]); if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l4; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
break 5;
} while (false);
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 4; $t11 = unpack('g', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
__stb($__astroCompiler_M, $t10, pack('g', $t11));
break 4;
} while (false);
$t12 = C11285::f11285(($l1 + 4) & 0xFFFFFFFF);
$l4 = $t12;
$t13 = C11285::f11285(($l1 + 8) & 0xFFFFFFFF);
$t14 = $l0 + 8; $t15 = $t13; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 4; $t17 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 3;
} while (false);
$t18 = $l1 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l8 = unpack('g', $__astroCompiler_M, $t18)[1];
$t19 = C11285::f11285(($l1 + 8) & 0xFFFFFFFF);
$t20 = $l0 + 8; $t21 = $t19; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 4; $t23 = $l8; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
__stb($__astroCompiler_M, $t22, pack('g', $t23));
break 2;
} while (false);
$l5 = ($l2 + 25) & 0xFFFFFFFF;
$t24 = C10787::f10787();
$l4 = $t24;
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
$t25 = $l1 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l1 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l6 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = (($l6 > 4)) ? (($l6 + 4294967291) & 0xFFFFFFFF) : 3;
if ($t27 === 0) { break 1; } elseif ($t27 === 1) { break 2; } elseif ($t27 === 2) { break 3; } elseif ($t27 === 3) { break 4; } elseif ($t27 === 4) { break 5; } elseif ($t27 === 5) { break 6; } elseif ($t27 === 6) { break 7; } elseif ($t27 === 7) { break 8; } elseif ($t27 === 8) { break 9; } elseif ($t27 === 9) { break 10; } else { break 1; }
} while (false);
C10538::f10538(($l2 + 48) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t28 = $l2 + 56; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l2 + 8; $t30 = unpack('V', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 48; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$l9 = unpack('P', $__astroCompiler_M, $t31)[1];
$l1 = 5;
break 10;
} while (false);
C11279::f11279(($l2 + 48) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t32 = $l2 + 56; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l2 + 8; $t34 = unpack('V', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l2 + 48; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$l9 = unpack('P', $__astroCompiler_M, $t35)[1];
$l1 = 6;
break 9;
} while (false);
C11279::f11279(($l2 + 48) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t36 = $l2 + 56; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l2 + 8; $t38 = unpack('V', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2 + 48; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$l9 = unpack('P', $__astroCompiler_M, $t39)[1];
$l1 = 7;
break 8;
} while (false);
C10538::f10538(($l2 + 48) & 0xFFFFFFFF, $l1);
C10538::f10538(($l2 + 8) & 0xFFFFFFFF, ($l1 + 12) & 0xFFFFFFFF);
C10538::f10538(($l2 + 20) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t40 = $l2 + 24; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$l6 = ord($__astroCompiler_M[$t40]);
$t41 = $l2 + 20; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l7 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l2 + 52; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$l9 = unpack('P', $__astroCompiler_M, $t42)[1];
$t43 = $l2 + 48; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l1 = unpack('V', $__astroCompiler_M, $t43)[1];
break 9;
} while (false);
$t44 = $l1 + 28; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$l6 = ord($__astroCompiler_M[$t44]);
C10538::f10538(($l2 + 32) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
C10538::f10538(($l2 + 48) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t45 = $l2 + 40; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l2 + 8; $t47 = unpack('V', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 48; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l2 + 12; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l2 + 32; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$l9 = unpack('P', $__astroCompiler_M, $t51)[1];
$t52 = $l2 + 56; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l7 = unpack('V', $__astroCompiler_M, $t52)[1];
$l1 = 9;
break 8;
} while (false);
C10538::f10538(($l2 + 32) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
C10538::f10538(($l2 + 48) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t53 = $l2 + 40; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l2 + 8; $t55 = unpack('V', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l2 + 48; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l2 + 12; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l2 + 32; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$l9 = unpack('P', $__astroCompiler_M, $t59)[1];
$t60 = $l2 + 56; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l7 = unpack('V', $__astroCompiler_M, $t60)[1];
$l1 = 10;
break 6;
} while (false);
C10538::f10538(($l2 + 32) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
C10538::f10538(($l2 + 48) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t61 = $l2 + 40; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = $l2 + 8; $t63 = unpack('V', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l2 + 48; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l2 + 12; $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l2 + 32; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$l9 = unpack('P', $__astroCompiler_M, $t67)[1];
$t68 = $l2 + 56; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l7 = unpack('V', $__astroCompiler_M, $t68)[1];
$l1 = 11;
break 5;
} while (false);
C10538::f10538(($l2 + 48) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t69 = $l2 + 56; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l2 + 8; $t71 = unpack('V', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l2 + 48; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$l9 = unpack('P', $__astroCompiler_M, $t72)[1];
$l1 = 12;
break 3;
} while (false);
C10538::f10538(($l2 + 48) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t73 = $l2 + 56; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = $l2 + 8; $t75 = unpack('V', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l2 + 48; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$l9 = unpack('P', $__astroCompiler_M, $t76)[1];
$l1 = 13;
break 2;
} while (false);
C11279::f11279(($l2 + 48) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t77 = $l2 + 56; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$t78 = $l2 + 8; $t79 = unpack('V', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l2 + 48; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$l9 = unpack('P', $__astroCompiler_M, $t80)[1];
$l1 = 14;
} while (false);
} while (false);
} while (false);
$t81 = $l4 + 4; $t82 = $l9; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l4; $t84 = $l1; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l2 + 8; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
$t86 = $l4 + 12; $t87 = unpack('P', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
$t88 = $l2 + 16; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = $l4 + 20; $t90 = unpack('V', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l4 + 28; $t92 = $l6; if ($t91 < 0 || $t91 + 1 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255);
$t93 = $l4 + 24; $t94 = $l7; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l5; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$t96 = $l4 + 29; $t97 = unpack('V', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l5 + 3; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$t99 = $l4 + 32; $t100 = unpack('V', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l0 + 4; $t102 = $l4; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
} while (false);
$t103 = $l0; $t104 = $l3; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
