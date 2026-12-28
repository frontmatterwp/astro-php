<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10633 {
public static function f10633($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C10632::f10632(($l2 + 44) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 48; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$t1 = $l2 + 24; $t2 = unpack('P', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
$t3 = $l2 + 56; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l2 + 32; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
do {
do {
$t6 = $l2 + 44; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l3 === 4294967294);
if ($t7) { break 1; }
$t8 = $l2 + 72; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 28; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l2 + 64; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 20; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l2 + 32; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 12; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l2 + 24; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 4; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l0; $t21 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
break 2;
} while (false);
$t22 = $l2 + 24; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l2 + 8; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l2 + 32; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l2 + 16; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l1 + 5; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$l4 = ord($__astroCompiler_M[$t28]);
$t29 = $l1; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l3 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l3 + 28; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l5 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l3 + 24; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l6 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l3 + 20; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l7 = unpack('V', $__astroCompiler_M, $t32)[1];
C9203::f9203(($l2 + 128) & 0xFFFFFFFF, $l1, 47);
do {
$t33 = $l2 + 128; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = ((unpack('V', $__astroCompiler_M, $t33)[1]) === 4294967295);
if ($t34) { break 1; }
$t35 = $l1 + 5; $t36 = $l4; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255);
$t37 = $l1; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l3 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l3 + 28; $t39 = $l5; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l3 + 24; $t41 = $l6; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l3 + 20; $t43 = $l7; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
} while (false);
$t44 = $l2 + 128; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l3 = unpack('V', $__astroCompiler_M, $t44)[1];
C7422::f7422(($l2 + 128) & 0xFFFFFFFF);
do {
do {
$t45 = ($l3 === 4294967295);
if ($t45) { break 1; }
C10889::f10889(($l2 + 80) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
C10632::f10632(($l2 + 44) & 0xFFFFFFFF, $l1);
$t46 = $l2 + 48; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l2 + 24; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l2 + 56; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l2 + 32; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
do {
$t52 = $l2 + 44; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l1 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = ($l1 === 4294967294);
if ($t53) { break 1; }
$t54 = $l2 + 72; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l0 + 28; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l2 + 64; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l0 + 20; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l2 + 32; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l0 + 12; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l2 + 24; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l0 + 4; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l0; $t67 = $l1; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
C9300::f9300(($l2 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
$t68 = $l2 + 24; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l2 + 80; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l2 + 32; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l2 + 88; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
} while (false);
$t74 = $l2 + 8; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 4; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l2 + 16; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 12; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l2 + 80; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l0 + 20; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l2 + 88; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$t84 = $l0 + 28; $t85 = unpack('P', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
$t86 = $l0; $t87 = 4294967294; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
