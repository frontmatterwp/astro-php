<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9868 {
public static function f9868($l0, $l1) {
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
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = C9754::f9754($l3);
$l3 = $t3;
$t4 = $l2 + 5; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l2; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l3 = $l3 & 255;
$t9 = $l2 + 4; $t10 = 2113664 >> ((($l3 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
C9869::f9869(($l2 + 44) & 0xFFFFFFFF, $l2, 0);
$t11 = $l2 + 48; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$l8 = unpack('P', $__astroCompiler_M, $t11)[1];
do {
do {
do {
do {
$t12 = $l2 + 44; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l1 === 4294967294);
if ($t13) { break 1; }
$l9 = __shru64($l8, 32);
$t14 = $l2 + 76; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l5 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l2 + 72; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l6 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l2 + 64; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$l10 = unpack('P', $__astroCompiler_M, $t16)[1];
$t17 = $l2 + 56; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$l11 = unpack('P', $__astroCompiler_M, $t17)[1];
$l7 = ($l8 & 0xFFFFFFFF);
break 2;
} while (false);
$t18 = $l2 + 24; $t19 = $l8; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
C7555::f7555(($l2 + 44) & 0xFFFFFFFF, $l2);
$l1 = 4294967295;
do {
$t20 = $l2 + 44; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l7 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l7 === 4294967295);
if ($t21) { break 1; }
$t22 = $l2 + 72; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l5 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l2 + 68; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l6 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l2 + 60; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$l10 = unpack('P', $__astroCompiler_M, $t24)[1];
$t25 = $l2 + 52; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$l11 = unpack('P', $__astroCompiler_M, $t25)[1];
$t26 = $l2 + 48; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l9 = unpack('V', $__astroCompiler_M, $t26)[1];
C9296::f9296(($l2 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
$t27 = $l2 + 32; $t28 = $l8; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
C9870::f9870(($l2 + 44) & 0xFFFFFFFF, $l2);
$t29 = $l2 + 48; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$l12 = unpack('P', $__astroCompiler_M, $t29)[1];
$t30 = $l2 + 44; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l1 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l1 === 4294967294);
if ($t31) { break 2; }
$l9 = __shru64($l12, 32);
$t32 = $l2 + 76; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l5 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l2 + 72; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l6 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l2 + 64; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$l10 = unpack('P', $__astroCompiler_M, $t34)[1];
$t35 = $l2 + 56; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$l11 = unpack('P', $__astroCompiler_M, $t35)[1];
C9296::f9296(($l2 + 32) & 0xFFFFFFFF);
$l7 = ($l12 & 0xFFFFFFFF);
} while (false);
$t36 = $l0 + 32; $t37 = $l5; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 28; $t39 = $l6; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 20; $t41 = $l10; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
$t42 = $l0 + 12; $t43 = $l11; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l0; $t45 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0 + 4; $t47 = ($l9 << (32 & 63)) | $l7; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
break 2;
} while (false);
$t48 = $l2 + 16; $t49 = $l12; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l2 + 8; $t51 = $l8; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
C9721::f9721(($l2 + 44) & 0xFFFFFFFF, $l2);
do {
$t52 = $l2 + 44; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l1 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = ($l1 === 4294967295);
if ($t53) { break 1; }
$t54 = $l2 + 64; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = $l0 + 24; $t56 = unpack('V', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l2 + 56; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l0 + 16; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l2 + 48; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l0 + 8; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l2 + 68; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l0 + 28; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l0 + 4; $t67 = $l1; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0; $t69 = 4294967295; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
C9427::f9427(($l2 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t70 = $l2 + 16; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$t71 = $l0 + 12; $t72 = unpack('P', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$t73 = $l2 + 8; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l0 + 4; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l0; $t77 = 4294967294; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
} while (false);
do {
$t78 = $l2 + 5; if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$l0 = ord($__astroCompiler_M[$t78]);
$t79 = ($l0 === 255);
if ($t79) { break 1; }
$t80 = $l2; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t80)[1]);
} while (false);
C11463::f11463($l3, $l4);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
