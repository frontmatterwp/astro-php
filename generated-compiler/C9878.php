<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9878 {
public static function f9878($l0, $l1, $l2, $l3) {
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
$l10 = 0.0;
$l11 = 0;
$l4 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l5 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = C9754::f9754($l5);
$l5 = $t3;
$t4 = $l4 + 41; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4 + 36; $t8 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = $l5 & 255;
$t9 = $l4 + 40; $t10 = 2113664 >> ((($l5 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
C244::f244(($l4 + 24) & 0xFFFFFFFF, $l2);
$t11 = $l4 + 24; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l4 + 28; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C7513::f7513(($l4 + 16) & 0xFFFFFFFF, ($l4 + 44) & 0xFFFFFFFF, 10, unpack('V', $__astroCompiler_M, $t11)[1], unpack('V', $__astroCompiler_M, $t12)[1]);
do {
do {
do {
do {
do {
do {
$t13 = $l4 + 16; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
$l7 = ($l1) ? $l1 : 1198568;
$t14 = $l4 + 20; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l8 = ($l1) ? (unpack('V', $__astroCompiler_M, $t14)[1]) : 1;
$t15 = C716::f716($l7, $l8, 1212225, 10);
$t16 = $t15;
if ($t16) { break 1; }
do {
$t17 = C716::f716($l7, $l8, 1211184, 4);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
$l10 = 0.0;
break 4;
} while (false);
$l1 = 2;
$t19 = C716::f716($l7, $l8, 1211754, 2);
$t20 = ($t19 === 0);
if ($t20) { break 2; }
$l10 = 1.0;
break 3;
} while (false);
C7434::f7434(($l4 + 60) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
do {
$t21 = $l4 + 60; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l2 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = ($l2 === 4294967294);
if ($t22) { break 1; }
$t23 = $l4 + 92; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l9 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l4 + 88; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l3 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l4 + 80; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$l11 = unpack('P', $__astroCompiler_M, $t25)[1];
$t26 = $l4 + 76; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l10 = unpack('g', $__astroCompiler_M, $t26)[1];
$t27 = $l4 + 72; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l7 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l4 + 68; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l8 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l4 + 64; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l1 = unpack('V', $__astroCompiler_M, $t29)[1];
break 4;
} while (false);
$t30 = $l4 + 68; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l10 = unpack('g', $__astroCompiler_M, $t30)[1];
C7555::f7555(($l4 + 60) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
$l2 = 4294967295;
$t31 = $l4 + 60; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l1 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = ($l1 === 4294967295);
if ($t32) { break 2; }
$t33 = $l4 + 88; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l9 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l4 + 84; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l3 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l4 + 76; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$l11 = unpack('P', $__astroCompiler_M, $t35)[1];
$t36 = $l4 + 72; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l10 = unpack('g', $__astroCompiler_M, $t36)[1];
$t37 = $l4 + 68; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l7 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l4 + 64; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l8 = unpack('V', $__astroCompiler_M, $t38)[1];
break 3;
} while (false);
$t39 = $l3 + 4; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l9 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l3; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l3 = unpack('V', $__astroCompiler_M, $t40)[1];
C7514::f7514(($l4 + 8) & 0xFFFFFFFF, $l2);
$l2 = 4294967295;
$t41 = $l4 + 8; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l8 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l4 + 12; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l7 = unpack('V', $__astroCompiler_M, $t42)[1];
break 2;
} while (false);
C7437::f7437(($l4 + 60) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
$t43 = $l4 + 72; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l7 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l4 + 68; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l8 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l4 + 64; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l1 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l4 + 60; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l2 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = ($l2 === 4294967294);
if ($t47) { break 2; }
$t48 = $l4 + 92; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l9 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l4 + 88; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l3 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l4 + 80; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$l11 = unpack('P', $__astroCompiler_M, $t50)[1];
$t51 = $l4 + 76; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l10 = unpack('g', $__astroCompiler_M, $t51)[1];
} while (false);
$t52 = $l0 + 32; $t53 = $l9; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l0 + 28; $t55 = $l3; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l0 + 20; $t57 = $l11; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$t58 = $l0 + 16; $t59 = $l10; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
__stb($__astroCompiler_M, $t58, pack('g', $t59));
$t60 = $l0 + 12; $t61 = $l7; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l0 + 8; $t63 = $l8; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l0 + 4; $t65 = $l1; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l0; $t67 = $l2; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
break 2;
} while (false);
$t68 = $l4 + 56; $t69 = $l10; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
__stb($__astroCompiler_M, $t68, pack('g', $t69));
$t70 = $l4 + 52; $t71 = $l7; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l4 + 48; $t73 = $l8; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l4 + 44; $t75 = $l1; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
C9721::f9721(($l4 + 60) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
do {
$t76 = $l4 + 60; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l1 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = ($l1 === 4294967295);
if ($t77) { break 1; }
$t78 = $l4 + 80; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$t79 = $l0 + 24; $t80 = unpack('V', $__astroCompiler_M, $t78)[1]; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l4 + 72; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
$t82 = $l0 + 16; $t83 = unpack('P', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
__st64($__astroCompiler_M, $t82, $t83);
$t84 = $l4 + 64; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$t85 = $l0 + 8; $t86 = unpack('P', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l4 + 84; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l0 + 28; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l0 + 4; $t91 = $l1; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l0; $t93 = 4294967295; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
C8883::f8883(($l4 + 44) & 0xFFFFFFFF);
break 2;
} while (false);
$t94 = $l4 + 52; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$t95 = $l0 + 12; $t96 = unpack('P', $__astroCompiler_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l4 + 44; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
$t98 = $l0 + 4; $t99 = unpack('P', $__astroCompiler_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
__st64($__astroCompiler_M, $t98, $t99);
$t100 = $l0; $t101 = 4294967294; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
} while (false);
do {
$t102 = $l4 + 41; if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$l0 = ord($__astroCompiler_M[$t102]);
$t103 = ($l0 === 255);
if ($t103) { break 1; }
$t104 = $l4 + 36; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t104)[1]);
} while (false);
C11463::f11463($l5, $l6);
$__astroCompiler_G0 = ($l4 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
