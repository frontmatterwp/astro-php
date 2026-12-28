<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2838 {
public static function f2838($l0, $l1, $l2, $l3) {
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
$l10 = 0;
$l11 = 0;
$l4 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l5 = ord($__astroCompiler_M[$t0]);
$t1 = ($l5 + 4294967248) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } else { break 1; }
} while (false);
do {
$t2 = ($l5 === 15);
if ($t2) { break 1; }
$l2 = 255;
$l1 = 0;
break 8;
} while (false);
do {
$t3 = $l2 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l5 + 40; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5) { break 1; }
C2838::f2838(($l4 + 96) & 0xFFFFFFFF, $l1, ($l5 + 8) & 0xFFFFFFFF, $l3);
$t6 = $l4 + 100; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4 + 96; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l2 = ord($__astroCompiler_M[$t7]);
break 8;
} while (false);
$t8 = $l5 + 40; $t9 = 0; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
$l2 = ($l5 + 8) & 0xFFFFFFFF;
$t10 = $l5 + 8; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) < 48);
if ($t11) { break 4; }
$t12 = C1974::f1974($l2);
$l6 = $t12;
$t13 = C6161::f6161($l6);
$l7 = $t13;
$t14 = C6157::f6157($l6);
$t15 = C6182::f6182($t14);
$l2 = $t15;
C2825::f2825(($l4 + 80) & 0xFFFFFFFF, $l1, $l2, $l3);
$t16 = $l4 + 80; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l8 = ord($__astroCompiler_M[$t16]);
$t17 = ($l8 === 255);
if ($t17) { break 5; }
$t18 = $l4 + 84; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l9 = unpack('V', $__astroCompiler_M, $t18)[1];
do {
$t19 = $l7;
if ($t19) { break 1; }
$t20 = $l3 + 352; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C2616::f2616(($l4 + 72) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t20)[1]);
$t21 = $l4 + 72; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = $l4 + 76; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C2819::f2819(($l4 + 128) & 0xFFFFFFFF, ord($__astroCompiler_M[$t21]), unpack('V', $__astroCompiler_M, $t22)[1], 0, $l3);
$t23 = $l4 + 140; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l7 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l4 + 136; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l10 = ord($__astroCompiler_M[$t24]);
$t25 = $l4 + 128; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l11 = ord($__astroCompiler_M[$t25]);
$t26 = $l4 + 132; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l2 + 4; $t28 = unpack('V', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2; $t30 = $l11; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
$t31 = $l3 + 352; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C2616::f2616(($l4 + 64) & 0xFFFFFFFF, $l6, unpack('V', $__astroCompiler_M, $t31)[1]);
$t32 = $l4 + 64; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = $l4 + 68; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
C2809::f2809(($l4 + 56) & 0xFFFFFFFF, $l8, $l9, ord($__astroCompiler_M[$t32]), unpack('V', $__astroCompiler_M, $t33)[1], $l3);
$t34 = $l4 + 60; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l5 + 12; $t36 = unpack('V', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l6; $t38 = 18; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255);
break 7;
} while (false);
$t39 = $l3 + 352; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
C2616::f2616(($l4 + 48) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t39)[1]);
$t40 = $l4 + 48; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$t41 = $l4 + 52; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
C2809::f2809(($l4 + 40) & 0xFFFFFFFF, $l8, $l9, ord($__astroCompiler_M[$t40]), unpack('V', $__astroCompiler_M, $t41)[1], $l3);
$t42 = $l4 + 44; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l2 + 4; $t44 = unpack('V', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l2; $t46 = 18; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255);
$t47 = $l3 + 352; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
C2616::f2616(($l4 + 32) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t47)[1]);
$t48 = $l4 + 32; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$t49 = $l4 + 36; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
C2819::f2819(($l4 + 128) & 0xFFFFFFFF, ord($__astroCompiler_M[$t48]), unpack('V', $__astroCompiler_M, $t49)[1], 0, $l3);
$t50 = $l4 + 140; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l7 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l4 + 136; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$l10 = ord($__astroCompiler_M[$t51]);
$t52 = $l4 + 128; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$l8 = ord($__astroCompiler_M[$t52]);
$t53 = $l4 + 132; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l2 + 4; $t55 = unpack('V', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l2; $t57 = $l8; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
break 6;
} while (false);
do {
$t58 = $l2 + 4; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l2 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l2 + 28; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$t60 = ord($__astroCompiler_M[$t59]);
if ($t60) { break 1; }
C2838::f2838(($l4 + 104) & 0xFFFFFFFF, $l1, ($l2 + 8) & 0xFFFFFFFF, $l3);
$t61 = $l4 + 108; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l1 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l4 + 104; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$l2 = ord($__astroCompiler_M[$t62]);
break 7;
} while (false);
$t63 = $l2 + 28; $t64 = 0; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t65 = $l2 + 4; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l2 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = $l2 + 44; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$t67 = ord($__astroCompiler_M[$t66]);
if ($t67) { break 1; }
C2838::f2838(($l4 + 112) & 0xFFFFFFFF, $l1, ($l2 + 8) & 0xFFFFFFFF, $l3);
$t68 = $l4 + 116; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l1 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = $l4 + 112; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$l2 = ord($__astroCompiler_M[$t69]);
break 6;
} while (false);
$t70 = $l2 + 44; $t71 = 0; if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t72 = $l2 + 4; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l2 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = $l2 + 44; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$t74 = ord($__astroCompiler_M[$t73]);
if ($t74) { break 1; }
C2838::f2838(($l4 + 120) & 0xFFFFFFFF, $l1, ($l2 + 8) & 0xFFFFFFFF, $l3);
$t75 = $l4 + 124; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l1 = unpack('V', $__astroCompiler_M, $t75)[1];
$t76 = $l4 + 120; if ($t76 < 0 || $t76 + 1 > $__astroCompiler_N) __oob($t76);
$l2 = ord($__astroCompiler_M[$t76]);
break 5;
} while (false);
$t77 = $l2 + 44; $t78 = 0; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
} while (false);
C2839::f2839(($l4 + 88) & 0xFFFFFFFF, $l1, $l2, $l3);
$t79 = $l4 + 92; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l1 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l4 + 88; if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$l2 = ord($__astroCompiler_M[$t80]);
break 3;
} while (false);
$t81 = $l3 + 352; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
C2616::f2616(($l4 + 24) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t81)[1]);
$t82 = $l4 + 24; if ($t82 < 0 || $t82 + 1 > $__astroCompiler_N) __oob($t82);
$t83 = $l4 + 28; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
C2819::f2819(($l4 + 128) & 0xFFFFFFFF, ord($__astroCompiler_M[$t82]), unpack('V', $__astroCompiler_M, $t83)[1], 0, $l3);
$t84 = $l4 + 140; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l7 = unpack('V', $__astroCompiler_M, $t84)[1];
$t85 = $l4 + 136; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$l10 = ord($__astroCompiler_M[$t85]);
$t86 = $l4 + 128; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$l8 = ord($__astroCompiler_M[$t86]);
$t87 = $l4 + 132; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = $l2 + 4; $t89 = unpack('V', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l2; $t91 = $l8; if ($t90 < 0 || $t90 + 1 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255);
} while (false);
C2839::f2839(($l4 + 16) & 0xFFFFFFFF, $l1, $l6, $l3);
$t92 = $l4 + 20; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l1 = unpack('V', $__astroCompiler_M, $t92)[1];
$t93 = $l4 + 16; if ($t93 < 0 || $t93 + 1 > $__astroCompiler_N) __oob($t93);
$l2 = ord($__astroCompiler_M[$t93]);
$t94 = $l3 + 352; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
C2616::f2616(($l4 + 8) & 0xFFFFFFFF, $l6, unpack('V', $__astroCompiler_M, $t94)[1]);
$t95 = $l4 + 8; if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
$t96 = $l4 + 12; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
C2816::f2816($l5, ord($__astroCompiler_M[$t95]), unpack('V', $__astroCompiler_M, $t96)[1], $l10, $l7, $l3);
} while (false);
$t97 = $l0 + 4; $t98 = $l1; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l0; $t100 = $l2; if ($t99 < 0 || $t99 + 1 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255);
$__astroCompiler_G0 = ($l4 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
