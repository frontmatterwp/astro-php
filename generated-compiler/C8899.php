<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8899 {
public static function f8899($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l4 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]); if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C10023::f10023(($l4 + 12) & 0xFFFFFFFF, $l2, $l3, unpack('g', $__astroCompiler_M, $t1)[1]);
$t2 = $l4 + 16; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('g', $__astroCompiler_M, $t2)[1];
do {
do {
$t3 = $l4 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l5 === 4294967294);
if ($t4) { break 1; }
$t5 = $l4 + 44; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 32; $t7 = unpack('V', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4 + 36; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 24; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l4 + 28; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 16; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l4 + 20; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 8; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l0 + 4; $t18 = $l6; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
__stb($__astroCompiler_M, $t17, pack('g', $t18));
$t19 = $l0; $t20 = $l5; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
break 2;
} while (false);
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l1 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C10023::f10023(($l4 + 12) & 0xFFFFFFFF, $l2, $l3, unpack('g', $__astroCompiler_M, $t22)[1]);
$t23 = $l4 + 16; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l7 = unpack('g', $__astroCompiler_M, $t23)[1];
do {
$t24 = $l4 + 12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l5 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = ($l5 === 4294967294);
if ($t25) { break 1; }
$t26 = $l4 + 44; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 32; $t28 = unpack('V', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l4 + 36; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 24; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l4 + 28; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 16; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l4 + 20; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 8; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l0 + 4; $t39 = $l7; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
__stb($__astroCompiler_M, $t38, pack('g', $t39));
$t40 = $l0; $t41 = $l5; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
break 2;
} while (false);
$t42 = $l1; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
C10023::f10023(($l4 + 12) & 0xFFFFFFFF, $l2, $l3, unpack('g', $__astroCompiler_M, $t42)[1]);
$t43 = $l4 + 16; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l8 = unpack('g', $__astroCompiler_M, $t43)[1];
do {
$t44 = $l4 + 12; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l1 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = ($l1 === 4294967294);
if ($t45) { break 1; }
$t46 = $l4 + 44; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 32; $t48 = unpack('V', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l4 + 36; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l0 + 24; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l4 + 28; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l0 + 16; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l4 + 20; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$t56 = $l0 + 8; $t57 = unpack('P', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$t58 = $l0 + 4; $t59 = $l8; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
__stb($__astroCompiler_M, $t58, pack('g', $t59));
$t60 = $l0; $t61 = $l1; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
break 2;
} while (false);
C10405::f10405(($l4 + 12) & 0xFFFFFFFF, $l2, $l3);
$t62 = $l4 + 16; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l9 = unpack('g', $__astroCompiler_M, $t62)[1];
do {
$t63 = $l4 + 12; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l3 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = ($l3 === 4294967294);
if ($t64) { break 1; }
$t65 = $l4 + 44; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 32; $t67 = unpack('V', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l4 + 36; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l0 + 24; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l4 + 28; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 16; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l4 + 20; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 8; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l0 + 4; $t78 = $l9; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
__stb($__astroCompiler_M, $t77, pack('g', $t78));
$t79 = $l0; $t80 = $l3; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
break 2;
} while (false);
$t81 = C7522::f7522(20);
$l3 = $t81;
$t82 = $l3 + 16; $t83 = $l9; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
__stb($__astroCompiler_M, $t82, pack('g', $t83));
$t84 = $l3 + 12; $t85 = $l8; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
__stb($__astroCompiler_M, $t84, pack('g', $t85));
$t86 = $l3 + 8; $t87 = $l7; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
__stb($__astroCompiler_M, $t86, pack('g', $t87));
$l6 = (($l6 < (0.0))) ? (0.0) : $l6;
$t88 = $l3 + 4; $t89 = (($l6 > (3.4028234663852886E+38))) ? (3.4028234663852886E+38) : $l6; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
__stb($__astroCompiler_M, $t88, pack('g', $t89));
$t90 = $l3; $t91 = 0; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l0 + 8; $t93 = $l3; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l0 + 4; $t95 = 2; if ($t94 < 0 || $t94 + 1 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255);
$t96 = $l0; $t97 = 4294967294; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
