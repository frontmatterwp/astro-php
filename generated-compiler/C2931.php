<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2931 {
public static function f2931($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
do {
do {
do {
$t0 = C6182::f6182($l2);
$l2 = $t0;
$t1 = $l2; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l5 = ord($__astroCompiler_M[$t1]);
$t2 = ($l5 + 4294967248) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 4; } else { break 1; }
} while (false);
$l6 = 255;
$l7 = 0;
do {
do {
$t3 = ($l5 + 4294967281) & 0xFFFFFFFF;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } else { break 8; }
} while (false);
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C2931::f2931(($l4 + 32) & 0xFFFFFFFF, $l1, ((unpack('V', $__astroCompiler_M, $t4)[1]) + 8) & 0xFFFFFFFF, $l3);
$t5 = $l4 + 36; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l4 + 32; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l6 = ord($__astroCompiler_M[$t6]);
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l5 + 40; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) === 0);
if ($t9) { break 7; }
$t10 = $l5 + 40; $t11 = 0; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
$t12 = $l2 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = C6182::f6182(((unpack('V', $__astroCompiler_M, $t12)[1]) + 8) & 0xFFFFFFFF);
$l5 = $t13;
C2929::f2929(($l4 + 24) & 0xFFFFFFFF, $l1, 1, $l6, $l7, $l5, $l3);
$t14 = $l4 + 28; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l7 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l4 + 24; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l6 = ord($__astroCompiler_M[$t15]);
$t16 = $l3 + 212; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ord($__astroCompiler_M[$t16]);
if ($t17) { break 7; }
$t18 = $l5; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = ((ord($__astroCompiler_M[$t18])) !== 7);
if ($t19) { break 7; }
$t20 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = unpack('V', $__astroCompiler_M, $t20)[1];
if ($t21 === 0) { break 7; } elseif ($t21 === 1) { break 6; } elseif ($t21 === 2) { break 5; } else { break 7; }
} while (false);
C2930::f2930(($l4 + 48) & 0xFFFFFFFF, $l2, $l3);
$t22 = $l4 + 48; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$l6 = ord($__astroCompiler_M[$t22]);
$t23 = $l4 + 52; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l2 + 4; $t25 = unpack('V', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2; $t27 = $l6; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
C2931::f2931(($l4 + 40) & 0xFFFFFFFF, $l1, $l2, $l3);
$t28 = $l4 + 44; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l7 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l4 + 40; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$l6 = ord($__astroCompiler_M[$t29]);
break 6;
} while (false);
$t30 = $l2 + 4; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
C2931::f2931(($l4 + 64) & 0xFFFFFFFF, $l1, ((unpack('V', $__astroCompiler_M, $t30)[1]) + 8) & 0xFFFFFFFF, $l3);
$t31 = $l4 + 68; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l7 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l4 + 64; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$l6 = ord($__astroCompiler_M[$t32]);
$t33 = $l2 + 4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l5 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l5 + 28; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = ((ord($__astroCompiler_M[$t34])) === 0);
if ($t35) { break 5; }
$t36 = $l5 + 28; $t37 = 0; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255);
$t38 = $l2 + 4; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
C2929::f2929(($l4 + 56) & 0xFFFFFFFF, $l1, 0, $l6, $l7, ((unpack('V', $__astroCompiler_M, $t38)[1]) + 8) & 0xFFFFFFFF, $l3);
$t39 = $l4 + 60; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l7 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l4 + 56; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$l6 = ord($__astroCompiler_M[$t40]);
break 5;
} while (false);
$t41 = $l2 + 4; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
C2931::f2931(($l4 + 80) & 0xFFFFFFFF, $l1, ((unpack('V', $__astroCompiler_M, $t41)[1]) + 8) & 0xFFFFFFFF, $l3);
$t42 = $l4 + 84; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l7 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l4 + 80; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$l6 = ord($__astroCompiler_M[$t43]);
$t44 = $l2 + 4; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l5 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l5 + 44; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$t46 = ((ord($__astroCompiler_M[$t45])) === 0);
if ($t46) { break 4; }
$t47 = $l5 + 44; $t48 = 0; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255);
$t49 = $l2 + 4; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
C2929::f2929(($l4 + 72) & 0xFFFFFFFF, $l1, 0, $l6, $l7, ((unpack('V', $__astroCompiler_M, $t49)[1]) + 8) & 0xFFFFFFFF, $l3);
$t50 = $l4 + 76; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l7 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l4 + 72; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$l6 = ord($__astroCompiler_M[$t51]);
break 4;
} while (false);
$t52 = $l2 + 4; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
C2931::f2931(($l4 + 96) & 0xFFFFFFFF, $l1, ((unpack('V', $__astroCompiler_M, $t52)[1]) + 8) & 0xFFFFFFFF, $l3);
$t53 = $l4 + 100; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l7 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l4 + 96; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$l6 = ord($__astroCompiler_M[$t54]);
$t55 = $l2 + 4; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l5 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l5 + 44; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$t57 = ((ord($__astroCompiler_M[$t56])) === 0);
if ($t57) { break 3; }
$t58 = $l5 + 44; $t59 = 0; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255);
$t60 = $l2 + 4; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
C2929::f2929(($l4 + 88) & 0xFFFFFFFF, $l1, 0, $l6, $l7, ((unpack('V', $__astroCompiler_M, $t60)[1]) + 8) & 0xFFFFFFFF, $l3);
$t61 = $l4 + 92; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l7 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l4 + 88; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$l6 = ord($__astroCompiler_M[$t62]);
break 3;
} while (false);
$t63 = $l5 + 4; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l8 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = C1205::f1205(($l1 + 4) & 0xFFFFFFFF, ($l8 + 8) & 0xFFFFFFFF);
$t65 = ($t64 === 0);
if ($t65) { break 1; }
$t66 = $l1 + 16; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l9 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = ($l9 === 0);
if ($t67) { break 2; }
$t68 = C1091::f1091($l8);
$t69 = C1092::f1092(($l3 + 224) & 0xFFFFFFFF, $t68);
$t70 = $t69 + 8; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l8 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = ($l8 === 0);
if ($t71) { break 2; }
$t72 = ($l8 === $l9);
if ($t72) { break 2; }
} while (false);
$t73 = $l3 + 352; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
C2616::f2616(($l4 + 16) & 0xFFFFFFFF, $l5, unpack('V', $__astroCompiler_M, $t73)[1]);
$t74 = $l4 + 20; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l5 = unpack('V', $__astroCompiler_M, $t74)[1];
$t75 = $l4 + 16; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$l8 = ord($__astroCompiler_M[$t75]);
$t76 = C1098::f1098(1098253, 4);
$l9 = $t76;
$t77 = $l4 + 124; $t78 = 4294967295; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l4 + 120; $t80 = $l9; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l4 + 116; $t82 = 4; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l4 + 112; $t84 = 1098253; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l4 + 104; $t86 = 0; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l3 + 352; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
C2472::f2472(($l4 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t87)[1], 0, 0, $l8, $l5, ($l4 + 104) & 0xFFFFFFFF, 0);
$t88 = $l2 + 4; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l5 = unpack('V', $__astroCompiler_M, $t88)[1];
$t89 = $l4 + 12; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = $l5 + 12; $t91 = unpack('V', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l5 + 8; $t93 = 49; if ($t92 < 0 || $t92 + 1 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255);
$t94 = $l2 + 4; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l2 = unpack('V', $__astroCompiler_M, $t94)[1];
C2918::f2918($l4, $l1, $l3);
$t95 = $l4; if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
$t96 = $l4 + 4; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
C2730::f2730(($l2 + 20) & 0xFFFFFFFF, 0, ord($__astroCompiler_M[$t95]), unpack('V', $__astroCompiler_M, $t96)[1]);
} while (false);
$t97 = $l0 + 4; $t98 = $l7; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l0; $t100 = $l6; if ($t99 < 0 || $t99 + 1 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255);
$__astroCompiler_G0 = ($l4 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
