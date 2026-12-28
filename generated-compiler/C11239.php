<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11239 {
public static function f11239($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C9103::f9103(($l2 + 44) & 0xFFFFFFFF, $l1);
do {
do {
do {
$t0 = $l2 + 44; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967294);
if ($t1) { break 1; }
C7435::f7435(($l2 + 44) & 0xFFFFFFFF);
C8420::f8420(($l2 + 44) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 44; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) !== 4294967294);
if ($t3) { break 2; }
$t4 = $l1 + 5; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l3 = ord($__astroCompiler_M[$t4]);
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l4 + 28; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4 + 24; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l4 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l2 + 48; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l8 = unpack('P', $__astroCompiler_M, $t9)[1];
C9176::f9176(($l2 + 80) & 0xFFFFFFFF, $l1, 1207465, 6);
do {
$t10 = $l2 + 80; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = ((unpack('V', $__astroCompiler_M, $t10)[1]) === 4294967295);
if ($t11) { break 1; }
$t12 = $l1 + 5; $t13 = $l3; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
$t14 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l1 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l1 + 28; $t16 = $l5; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1 + 24; $t18 = $l6; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1 + 20; $t20 = $l4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
C7422::f7422(($l2 + 80) & 0xFFFFFFFF);
$t21 = $l0; $t22 = 4294967294; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0 + 4; $t24 = $l8; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
break 3;
} while (false);
$t25 = $l2 + 48; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l5 = ord($__astroCompiler_M[$t25]);
C9176::f9176(($l2 + 12) & 0xFFFFFFFF, $l1, 1207465, 6);
$l1 = ($l0 + 8) & 0xFFFFFFFF;
$l4 = 4294967295;
do {
do {
$t26 = $l2 + 12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l3 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = ($l3 === 4294967295);
if ($t27) { break 1; }
$t28 = $l2 + 32; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l1 + 16; $t30 = unpack('V', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 24; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l1 + 8; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l2 + 16; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l1; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l2 + 36; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 28; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
break 2;
} while (false);
$t40 = $l1; $t41 = $l5; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255);
$l3 = 4294967294;
$l4 = 4294967294;
} while (false);
$t42 = $l0; $t43 = $l4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0 + 4; $t45 = $l3; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
C7435::f7435(($l2 + 44) & 0xFFFFFFFF);
break 2;
} while (false);
C9477::f9477(($l2 + 44) & 0xFFFFFFFF);
$t46 = $l1 + 5; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$l3 = ord($__astroCompiler_M[$t46]);
$t47 = $l1; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l4 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l4 + 28; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l5 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l4 + 24; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l6 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l4 + 20; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l7 = unpack('V', $__astroCompiler_M, $t50)[1];
C9176::f9176(($l2 + 112) & 0xFFFFFFFF, $l1, 1207465, 6);
do {
$t51 = $l2 + 112; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = ((unpack('V', $__astroCompiler_M, $t51)[1]) === 4294967295);
if ($t52) { break 1; }
$t53 = $l1 + 5; $t54 = $l3; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255);
$t55 = $l1; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l4 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l4 + 28; $t57 = $l5; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l4 + 24; $t59 = $l6; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l4 + 20; $t61 = $l7; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
} while (false);
$t62 = $l2 + 112; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l4 = unpack('V', $__astroCompiler_M, $t62)[1];
C7422::f7422(($l2 + 112) & 0xFFFFFFFF);
do {
$t63 = ($l4 === 4294967295);
if ($t63) { break 1; }
C9032::f9032($l0, $l1);
break 2;
} while (false);
C9103::f9103(($l2 + 44) & 0xFFFFFFFF, $l1);
do {
$t64 = $l2 + 44; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$t65 = ((unpack('V', $__astroCompiler_M, $t64)[1]) === 4294967294);
if ($t65) { break 1; }
C7435::f7435(($l2 + 44) & 0xFFFFFFFF);
C8420::f8420(($l2 + 44) & 0xFFFFFFFF, $l1);
do {
$t66 = $l2 + 44; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = ((unpack('V', $__astroCompiler_M, $t66)[1]) !== 4294967294);
if ($t67) { break 1; }
$t68 = $l2 + 48; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l0 + 4; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l0; $t72 = 4294967294; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
break 3;
} while (false);
C9477::f9477(($l2 + 44) & 0xFFFFFFFF);
$t73 = $l0 + 8; $t74 = 3; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255);
$t75 = $l0; $t76 = -4294967298; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
break 2;
} while (false);
$t77 = $l2 + 48; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 8; $t79 = ord($__astroCompiler_M[$t77]); if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255);
$t80 = $l0; $t81 = -4294967298; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
C7435::f7435(($l2 + 44) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
