<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10701 {
public static function f10701($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 176) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C9083::f9083(($l2 + 32) & 0xFFFFFFFF, $l1);
do {
do {
do {
$t0 = $l2 + 32; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 4294967294);
if ($t1) { break 1; }
$t2 = $l1 + 5; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l3 = ord($__astroCompiler_M[$t2]);
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l4 + 28; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l4 + 24; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l4 + 20; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
C10924::f10924(($l2 + 140) & 0xFFFFFFFF, $l1);
do {
$t7 = $l2 + 140; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) === 4294967294);
if ($t8) { break 1; }
$t9 = $l1 + 5; $t10 = $l3; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l3 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l3 + 28; $t13 = $l5; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l3 + 24; $t15 = $l6; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3 + 20; $t17 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
$l4 = ($l2 + 36) & 0xFFFFFFFF;
do {
$t18 = $l2 + 140; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ((unpack('V', $__astroCompiler_M, $t18)[1]) !== 4294967294);
if ($t19) { break 1; }
$t20 = $l2 + 144; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 4; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l0; $t24 = 4294967294; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l2 + 152; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l2 + 112; $t27 = unpack('V', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l2 + 116; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l2 + 112; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l0 + 12; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l4 + 8; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l2 + 124; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l2 + 120; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 20; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l2 + 128; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 28; $t42 = unpack('V', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
break 4;
} while (false);
C9356::f9356(($l2 + 140) & 0xFFFFFFFF);
C7468::f7468($l4);
break 2;
} while (false);
C9466::f9466(($l2 + 32) & 0xFFFFFFFF);
} while (false);
C9090::f9090(($l2 + 68) & 0xFFFFFFFF, $l1);
do {
$t43 = $l2 + 68; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = ((unpack('V', $__astroCompiler_M, $t43)[1]) !== 4294967294);
if ($t44) { break 1; }
$t45 = $l0 + 4; $t46 = 7; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255);
$t47 = $l0; $t48 = 4294967294; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l2 + 72; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l2 + 107; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l2 + 104; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l0 + 5; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l2 + 80; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = $l2 + 115; $t57 = unpack('V', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l2 + 111; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
$t59 = $l0 + 12; $t60 = unpack('P', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
break 2;
} while (false);
C7439::f7439(($l2 + 68) & 0xFFFFFFFF);
C7511::f7511(($l2 + 24) & 0xFFFFFFFF, $l1);
$t61 = $l2 + 28; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l3 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l2 + 24; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l5 = unpack('V', $__astroCompiler_M, $t62)[1];
C10468::f10468(($l2 + 104) & 0xFFFFFFFF, $l1);
$t63 = $l2 + 108; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l1 = unpack('V', $__astroCompiler_M, $t63)[1];
do {
$t64 = $l2 + 104; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l4 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = ($l4 === 4294967295);
if ($t65) { break 1; }
$t66 = $l2 + 120; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l0 + 20; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l2 + 112; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$t70 = $l0 + 12; $t71 = unpack('P', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
$t72 = $l2 + 128; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$t73 = $l0 + 28; $t74 = unpack('P', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l0 + 8; $t76 = $l1; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l0 + 4; $t78 = $l4; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l0; $t80 = 4294967295; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
break 2;
} while (false);
C244::f244(($l2 + 16) & 0xFFFFFFFF, $l1);
$t81 = $l2 + 16; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$t82 = $l2 + 20; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
C7513::f7513(($l2 + 8) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF, 14, unpack('V', $__astroCompiler_M, $t81)[1], unpack('V', $__astroCompiler_M, $t82)[1]);
do {
do {
$t83 = $l2 + 8; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l4 = unpack('V', $__astroCompiler_M, $t83)[1];
$l6 = ($l4) ? $l4 : 1198568;
$t84 = $l2 + 12; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l4 = ($l4) ? (unpack('V', $__astroCompiler_M, $t84)[1]) : 1;
$t85 = C716::f716($l6, $l4, 1207985, 12);
$t86 = $t85;
if ($t86) { break 1; }
$t87 = C716::f716($l6, $l4, 1207997, 14);
$t88 = $t87;
if ($t88) { break 2; }
do {
$t89 = C716::f716($l6, $l4, 1204436, 4);
$t90 = $t89;
if ($t90) { break 1; }
C7514::f7514($l2, $l1);
$t91 = $l2; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$l7 = unpack('P', $__astroCompiler_M, $t91)[1];
$t92 = $l0 + 32; $t93 = $l3; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l0 + 28; $t95 = $l5; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l0 + 8; $t97 = $l7; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l0; $t99 = 12884901887; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
__st64($__astroCompiler_M, $t98, $t99);
break 4;
} while (false);
$t100 = $l0; $t101 = 4294967294; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l0 + 4; $t103 = 10; if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255);
break 3;
} while (false);
$t104 = $l0; $t105 = 4294967294; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l0 + 4; $t107 = 8; if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255);
break 2;
} while (false);
$t108 = $l0; $t109 = 4294967294; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l0 + 4; $t111 = 9; if ($t110 < 0 || $t110 + 1 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 176) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
