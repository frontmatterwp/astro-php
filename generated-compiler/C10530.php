<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10530 {
public static function f10530($l0, $l1) {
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
$t2 = C10785::f10785();
$l4 = $t2;
$t3 = $l0 + 4; $t4 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l4 + 4; $t8 = unpack('g', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
__stb($__astroCompiler_M, $t7, pack('g', $t8));
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l4; $t11 = unpack('V', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
break 5;
} while (false);
$t12 = $l1 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 4; $t14 = unpack('g', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
__stb($__astroCompiler_M, $t13, pack('g', $t14));
break 4;
} while (false);
$t15 = C11283::f11283(($l1 + 4) & 0xFFFFFFFF);
$l4 = $t15;
$t16 = C11283::f11283(($l1 + 8) & 0xFFFFFFFF);
$t17 = $l0 + 8; $t18 = $t16; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 4; $t20 = $l4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
break 3;
} while (false);
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l8 = unpack('g', $__astroCompiler_M, $t21)[1];
$t22 = C11283::f11283(($l1 + 8) & 0xFFFFFFFF);
$t23 = $l0 + 8; $t24 = $t22; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 4; $t26 = $l8; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
__stb($__astroCompiler_M, $t25, pack('g', $t26));
break 2;
} while (false);
$l5 = ($l2 + 25) & 0xFFFFFFFF;
$t27 = C10787::f10787();
$l4 = $t27;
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
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l1 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l1; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l6 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = (($l6 > 4)) ? (($l6 + 4294967291) & 0xFFFFFFFF) : 3;
if ($t30 === 0) { break 1; } elseif ($t30 === 1) { break 2; } elseif ($t30 === 2) { break 3; } elseif ($t30 === 3) { break 4; } elseif ($t30 === 4) { break 5; } elseif ($t30 === 5) { break 6; } elseif ($t30 === 6) { break 7; } elseif ($t30 === 7) { break 8; } elseif ($t30 === 8) { break 9; } elseif ($t30 === 9) { break 10; } else { break 1; }
} while (false);
C10530::f10530(($l2 + 48) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t31 = $l2 + 56; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l2 + 8; $t33 = unpack('V', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 48; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$l9 = unpack('P', $__astroCompiler_M, $t34)[1];
$l1 = 5;
break 10;
} while (false);
C11276::f11276(($l2 + 48) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t35 = $l2 + 56; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l2 + 8; $t37 = unpack('V', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l2 + 48; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$l9 = unpack('P', $__astroCompiler_M, $t38)[1];
$l1 = 6;
break 9;
} while (false);
C11276::f11276(($l2 + 48) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t39 = $l2 + 56; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l2 + 8; $t41 = unpack('V', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l2 + 48; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$l9 = unpack('P', $__astroCompiler_M, $t42)[1];
$l1 = 7;
break 8;
} while (false);
C10530::f10530(($l2 + 48) & 0xFFFFFFFF, $l1);
C10530::f10530(($l2 + 8) & 0xFFFFFFFF, ($l1 + 12) & 0xFFFFFFFF);
C10530::f10530(($l2 + 20) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t43 = $l2 + 24; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$l6 = ord($__astroCompiler_M[$t43]);
$t44 = $l2 + 20; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l7 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l2 + 52; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$l9 = unpack('P', $__astroCompiler_M, $t45)[1];
$t46 = $l2 + 48; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l1 = unpack('V', $__astroCompiler_M, $t46)[1];
break 9;
} while (false);
$t47 = $l1 + 28; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$l6 = ord($__astroCompiler_M[$t47]);
C10530::f10530(($l2 + 32) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
C10530::f10530(($l2 + 48) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t48 = $l2 + 40; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l2 + 8; $t50 = unpack('V', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l2 + 48; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l2 + 12; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l2 + 32; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$l9 = unpack('P', $__astroCompiler_M, $t54)[1];
$t55 = $l2 + 56; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l7 = unpack('V', $__astroCompiler_M, $t55)[1];
$l1 = 9;
break 8;
} while (false);
C10530::f10530(($l2 + 32) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
C10530::f10530(($l2 + 48) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t56 = $l2 + 40; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = $l2 + 8; $t58 = unpack('V', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l2 + 48; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l2 + 12; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l2 + 32; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$l9 = unpack('P', $__astroCompiler_M, $t62)[1];
$t63 = $l2 + 56; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l7 = unpack('V', $__astroCompiler_M, $t63)[1];
$l1 = 10;
break 6;
} while (false);
C10530::f10530(($l2 + 32) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
C10530::f10530(($l2 + 48) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t64 = $l2 + 40; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$t65 = $l2 + 8; $t66 = unpack('V', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l2 + 48; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l2 + 12; $t69 = unpack('P', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l2 + 32; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$l9 = unpack('P', $__astroCompiler_M, $t70)[1];
$t71 = $l2 + 56; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l7 = unpack('V', $__astroCompiler_M, $t71)[1];
$l1 = 11;
break 5;
} while (false);
C10530::f10530(($l2 + 48) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t72 = $l2 + 56; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = $l2 + 8; $t74 = unpack('V', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l2 + 48; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$l9 = unpack('P', $__astroCompiler_M, $t75)[1];
$l1 = 12;
break 3;
} while (false);
C10530::f10530(($l2 + 48) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t76 = $l2 + 56; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = $l2 + 8; $t78 = unpack('V', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l2 + 48; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$l9 = unpack('P', $__astroCompiler_M, $t79)[1];
$l1 = 13;
break 2;
} while (false);
C11276::f11276(($l2 + 48) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t80 = $l2 + 56; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = $l2 + 8; $t82 = unpack('V', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l2 + 48; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$l9 = unpack('P', $__astroCompiler_M, $t83)[1];
$l1 = 14;
} while (false);
} while (false);
} while (false);
$t84 = $l4 + 4; $t85 = $l9; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
$t86 = $l4; $t87 = $l1; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l2 + 8; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l4 + 12; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l2 + 16; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$t92 = $l4 + 20; $t93 = unpack('V', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l4 + 28; $t95 = $l6; if ($t94 < 0 || $t94 + 1 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255);
$t96 = $l4 + 24; $t97 = $l7; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l5; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$t99 = $l4 + 29; $t100 = unpack('V', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l5 + 3; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = $l4 + 32; $t103 = unpack('V', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l0 + 4; $t105 = $l4; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
} while (false);
$t106 = $l0; $t107 = $l3; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
