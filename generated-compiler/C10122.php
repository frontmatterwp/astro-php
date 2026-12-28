<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10122 {
public static function f10122($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('g', $__astroCompiler_M, $t0)[1]) == (0.0));
if ($t1) { break 1; }
C8874::f8874($l3, $l2, 1209756, 5);
do {
$t2 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l4 === 4294967294);
if ($t3) { break 1; }
$t4 = $l3 + 28; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 28; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l3 + 20; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 20; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l3 + 12; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 12; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l3 + 4; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 4; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l0; $t17 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 3;
} while (false);
C7488::f7488($l3, $l1, $l2);
do {
$t18 = $l3; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = ($l4 === 4294967294);
if ($t19) { break 1; }
$t20 = $l3 + 28; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 28; $t22 = unpack('V', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3 + 20; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 20; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l3 + 12; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 12; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = $l3 + 4; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 4; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l0; $t33 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
break 3;
} while (false);
do {
$t34 = C10245::f10245(($l1 + 8) & 0xFFFFFFFF);
$t35 = $t34;
if ($t35) { break 1; }
C7486::f7486($l3, $l2, 32);
$t36 = $l3; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l4 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = ($l4 === 4294967294);
if ($t37) { break 2; }
$t38 = $l3 + 28; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 28; $t40 = unpack('V', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l3 + 20; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l0 + 20; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l3 + 12; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l0 + 12; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l3 + 4; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l0 + 4; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l0; $t51 = $l4; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
break 3;
} while (false);
C7476::f7476($l3, $l2, 44, 0);
$t52 = $l3; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l4 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = ($l4 === 4294967294);
if ($t53) { break 1; }
$t54 = $l3 + 28; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = $l0 + 28; $t56 = unpack('V', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l3 + 20; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l0 + 20; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l3 + 12; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l0 + 12; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l3 + 4; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l0 + 4; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l0; $t67 = $l4; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
break 2;
} while (false);
do {
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$t68 = C10245::f10245($l4);
$t69 = $t68;
if ($t69) { break 1; }
C8874::f8874($l3, $l2, 1207815, 3);
do {
$t70 = $l3; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l5 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = ($l5 === 4294967294);
if ($t71) { break 1; }
$t72 = $l3 + 28; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = $l0 + 28; $t74 = unpack('V', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l3 + 20; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$t76 = $l0 + 20; $t77 = unpack('P', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
$t78 = $l3 + 12; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
$t79 = $l0 + 12; $t80 = unpack('P', $__astroCompiler_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
$t81 = $l3 + 4; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
$t82 = $l0 + 4; $t83 = unpack('P', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
__st64($__astroCompiler_M, $t82, $t83);
$t84 = $l0; $t85 = $l5; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
break 3;
} while (false);
C8790::f8790($l3, $l4, $l2);
do {
$t86 = $l3; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$l4 = unpack('V', $__astroCompiler_M, $t86)[1];
$t87 = ($l4 === 4294967294);
if ($t87) { break 1; }
$t88 = $l3 + 28; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = $l0 + 28; $t90 = unpack('V', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l3 + 20; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 20; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l3 + 12; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$t95 = $l0 + 12; $t96 = unpack('P', $__astroCompiler_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l3 + 4; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
$t98 = $l0 + 4; $t99 = unpack('P', $__astroCompiler_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
__st64($__astroCompiler_M, $t98, $t99);
$t100 = $l0; $t101 = $l4; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
break 3;
} while (false);
C7476::f7476($l3, $l2, 44, 0);
$t102 = $l3; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$l4 = unpack('V', $__astroCompiler_M, $t102)[1];
$t103 = ($l4 === 4294967294);
if ($t103) { break 1; }
$t104 = $l3 + 28; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$t105 = $l0 + 28; $t106 = unpack('V', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l3 + 20; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
$t108 = $l0 + 20; $t109 = unpack('P', $__astroCompiler_M, $t107)[1]; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
__st64($__astroCompiler_M, $t108, $t109);
$t110 = $l3 + 12; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
$t111 = $l0 + 12; $t112 = unpack('P', $__astroCompiler_M, $t110)[1]; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
__st64($__astroCompiler_M, $t111, $t112);
$t113 = $l3 + 4; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
$t114 = $l0 + 4; $t115 = unpack('P', $__astroCompiler_M, $t113)[1]; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
__st64($__astroCompiler_M, $t114, $t115);
$t116 = $l0; $t117 = $l4; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
break 2;
} while (false);
C10062::f10062($l0, ($l1 + 32) & 0xFFFFFFFF, $l2);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
