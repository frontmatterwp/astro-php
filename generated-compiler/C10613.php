<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10613 {
public static function f10613($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l4 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
C7549::f7549(($l2 + 64) & 0xFFFFFFFF, $l1);
do {
$t5 = $l2 + 64; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 4294967295);
if ($t6) { break 1; }
$t7 = $l1 + 5; $t8 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l4 + 28; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l4 + 24; $t13 = $l6; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 20; $t15 = $l7; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
do {
do {
do {
do {
$t16 = $l2 + 64; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ((unpack('V', $__astroCompiler_M, $t16)[1]) !== 4294967295);
if ($t17) { break 1; }
$t18 = $l2 + 72; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l2 + 32; $t20 = $l4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l2 + 68; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l8 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l2 + 28; $t23 = $l8; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
do {
$t24 = ($l4 !== 4294967295);
if ($t24) { break 1; }
$t25 = $l8 + 8; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l4 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l8 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l8 = unpack('V', $__astroCompiler_M, $t26)[1];
} while (false);
C7513::f7513(($l2 + 8) & 0xFFFFFFFF, ($l2 + 21) & 0xFFFFFFFF, 7, $l8, $l4);
do {
do {
$t27 = $l2 + 8; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l4 = unpack('V', $__astroCompiler_M, $t27)[1];
$l8 = ($l4) ? $l4 : 1198568;
$t28 = $l2 + 12; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l4 = ($l4) ? (unpack('V', $__astroCompiler_M, $t28)[1]) : 1;
$t29 = C716::f716($l8, $l4, 1204329, 6);
$t30 = ($t29 === 0);
if ($t30) { break 1; }
$l1 = 3;
break 2;
} while (false);
$t31 = C716::f716($l8, $l4, 1206377, 7);
$t32 = ($t31 === 0);
if ($t32) { break 3; }
$l1 = 4;
} while (false);
$t33 = $l0; $t34 = 4294967294; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 4; $t36 = $l1; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255);
C305::f305(($l2 + 28) & 0xFFFFFFFF);
break 4;
} while (false);
C7550::f7550(($l2 + 64) & 0xFFFFFFFF);
break 2;
} while (false);
$t37 = $l1 + 5; $t38 = $l3; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255);
$t39 = $l1; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l4 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l4 + 28; $t41 = $l5; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l4 + 24; $t43 = $l6; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l4 + 20; $t45 = $l7; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
C305::f305(($l2 + 28) & 0xFFFFFFFF);
} while (false);
C9064::f9064(($l2 + 28) & 0xFFFFFFFF, $l1);
do {
$t46 = $l2 + 28; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = ((unpack('V', $__astroCompiler_M, $t46)[1]) !== 4294967294);
if ($t47) { break 1; }
$t48 = $l2 + 32; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$t49 = $l0 + 5; $t50 = ord($__astroCompiler_M[$t48]); if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255);
$t51 = $l0 + 4; $t52 = 5; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255);
$t53 = $l0; $t54 = 4294967294; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
C7435::f7435(($l2 + 28) & 0xFFFFFFFF);
break 2;
} while (false);
C7435::f7435(($l2 + 28) & 0xFFFFFFFF);
C10926::f10926(($l2 + 28) & 0xFFFFFFFF, $l1);
$t55 = $l2 + 32; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$l4 = ord($__astroCompiler_M[$t55]);
do {
$t56 = $l2 + 28; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l3 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = ($l3 === 4294967294);
if ($t57) { break 1; }
$t58 = $l2 + 56; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
$t59 = $l0 + 28; $t60 = unpack('P', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
$t61 = $l2 + 49; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$t62 = $l0 + 21; $t63 = unpack('P', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__st64($__astroCompiler_M, $t62, $t63);
$t64 = $l2 + 41; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l0 + 13; $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l2 + 33; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l0 + 5; $t69 = unpack('P', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l0 + 4; $t71 = $l4; if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255);
$t72 = $l0; $t73 = $l3; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
break 2;
} while (false);
C9063::f9063(($l2 + 28) & 0xFFFFFFFF, $l1);
$t74 = $l2 + 32; if ($t74 < 0 || $t74 + 1 > $__astroCompiler_N) __oob($t74);
$l1 = ord($__astroCompiler_M[$t74]);
do {
$t75 = $l2 + 28; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l3 = unpack('V', $__astroCompiler_M, $t75)[1];
$t76 = ($l3 === 4294967294);
if ($t76) { break 1; }
$t77 = $l2 + 56; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 28; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l2 + 49; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l0 + 21; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l2 + 41; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$t84 = $l0 + 13; $t85 = unpack('P', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
$t86 = $l2 + 33; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
$t87 = $l0 + 5; $t88 = unpack('P', $__astroCompiler_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
$t89 = $l0 + 4; $t90 = $l1; if ($t89 < 0 || $t89 + 1 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255);
$t91 = $l0; $t92 = $l3; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
break 2;
} while (false);
$t93 = $l0 + 5; $t94 = $l1; if ($t93 < 0 || $t93 + 1 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255);
$t95 = $l0 + 4; $t96 = $l4; if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255);
$t97 = $l0; $t98 = 4294967294; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
