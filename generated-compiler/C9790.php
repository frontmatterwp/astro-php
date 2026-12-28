<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9790 {
public static function f9790($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__astroCompiler_G0 - 384) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C9943::f9943(($l3 + 192) & 0xFFFFFFFF, $l1);
$t0 = $l3 + 196; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$t1 = $l3 + 24; $t2 = unpack('P', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
$t3 = $l3 + 204; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l3 + 32; $t5 = unpack('V', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
do {
do {
$t6 = $l3 + 192; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l4 === 4294967294);
if ($t7) { break 1; }
$t8 = $l3 + 224; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 36; $t10 = unpack('V', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l3 + 216; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 28; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l3 + 208; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 20; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l3 + 32; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 16; $t19 = unpack('V', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l3 + 24; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 8; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l0 + 4; $t24 = $l4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0; $t26 = 65535; if ($t25 < 0 || $t25 + 2 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255);
break 2;
} while (false);
$t27 = $l3 + 24; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l3 + 8; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l3 + 32; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l3 + 16; $t32 = unpack('V', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1 + 5; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$l5 = ord($__astroCompiler_M[$t33]);
$t34 = $l1; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l4 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l4 + 28; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l6 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l4 + 24; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l7 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l4 + 20; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l8 = unpack('V', $__astroCompiler_M, $t37)[1];
C9916::f9916(($l3 + 320) & 0xFFFFFFFF, $l1);
do {
$t38 = $l3 + 320; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = ((unpack('V', $__astroCompiler_M, $t38)[1]) === 4294967295);
if ($t39) { break 1; }
$t40 = $l1 + 5; $t41 = $l5; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255);
$t42 = $l1; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l4 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l4 + 28; $t44 = $l6; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l4 + 24; $t46 = $l7; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l4 + 20; $t48 = $l8; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
} while (false);
$t49 = $l3 + 320; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l4 = unpack('V', $__astroCompiler_M, $t49)[1];
C7422::f7422(($l3 + 320) & 0xFFFFFFFF);
do {
$t50 = ($l4 === 4294967295);
if ($t50) { break 1; }
$t51 = $l0; $t52 = 352; if ($t51 < 0 || $t51 + 2 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255);
$t53 = $l3 + 8; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l3 + 194; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = $l3 + 192; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l0 + 2; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l3 + 16; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = $l3 + 202; $t61 = unpack('V', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l3 + 198; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l0 + 8; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
break 2;
} while (false);
C9028::f9028($l1);
C9915::f9915(($l3 + 192) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
do {
$t65 = $l3 + 192; if ($t65 < 0 || $t65 + 2 > $__astroCompiler_N) __oob($t65);
$l2 = (ord($__astroCompiler_M[$t65]) | (ord($__astroCompiler_M[$t65 + 1]) << 8));
$t66 = ($l2 !== 65535);
if ($t66) { break 1; }
$l1 = ($l3 + 156) & 0xFFFFFFFF;
__copy($__astroCompiler_M, $l1, ((($l3 + 192) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, $l1, 36);
$t67 = $l0; $t68 = 65535; if ($t67 < 0 || $t67 + 2 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255);
break 2;
} while (false);
__copy($__astroCompiler_M, ($l3 + 154) & 0xFFFFFFFF, (($l3 + 192) & 0xFFFFFFFF) | 2, 38);
__copy($__astroCompiler_M, ($l3 + 24) & 0xFFFFFFFF, ((($l3 + 192) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 88);
__copy($__astroCompiler_M, ($l3 + 116) & 0xFFFFFFFF, ($l3 + 154) & 0xFFFFFFFF, 38);
$t69 = $l1 + 5; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$l5 = ord($__astroCompiler_M[$t69]);
$t70 = $l1; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l4 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = $l4 + 28; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l6 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l4 + 24; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l7 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = $l4 + 20; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l4 = unpack('V', $__astroCompiler_M, $t73)[1];
C11469::f11469(($l3 + 352) & 0xFFFFFFFF, $l1);
do {
$t74 = $l3 + 352; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = ((unpack('V', $__astroCompiler_M, $t74)[1]) === 4294967295);
if ($t75) { break 1; }
$t76 = $l1 + 5; $t77 = $l5; if ($t76 < 0 || $t76 + 1 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255);
$t78 = $l1; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l1 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = $l1 + 28; $t80 = $l6; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l1 + 24; $t82 = $l7; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l1 + 20; $t84 = $l4; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
} while (false);
C7422::f7422(($l3 + 352) & 0xFFFFFFFF);
$t85 = $l0; $t86 = $l2; if ($t85 < 0 || $t85 + 2 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255);
__copy($__astroCompiler_M, ($l0 + 2) & 0xFFFFFFFF, ($l3 + 116) & 0xFFFFFFFF, 38);
__copy($__astroCompiler_M, ($l0 + 40) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF, 88);
} while (false);
$__astroCompiler_G0 = ($l3 + 384) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
