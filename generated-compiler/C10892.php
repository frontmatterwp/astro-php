<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10892 {
public static function f10892($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l7 = ($__astroCompiler_G0 - 352) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
C9217::f9217($l7, $l1, $l2);
$t0 = $l7; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l7 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C10893::f10893(($l7 + 12) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
$t2 = $l7 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l7 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l7 + 32; $t5 = unpack('V', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l7 + 12; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l7 + 24; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l7 + 36; $t10 = $l6; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
C9914::f9914(($l7 + 192) & 0xFFFFFFFF, $l3, ($l2) ? 10 : 8, 0, ($l7 + 24) & 0xFFFFFFFF);
do {
do {
$t11 = $l7 + 192; if ($t11 < 0 || $t11 + 2 > $__astroCompiler_N) __oob($t11);
$l2 = (ord($__astroCompiler_M[$t11]) | (ord($__astroCompiler_M[$t11 + 1]) << 8));
$t12 = ($l2 !== 65535);
if ($t12) { break 1; }
$l3 = ($l7 + 156) & 0xFFFFFFFF;
__copy($__astroCompiler_M, $l3, ($l7 + 196) & 0xFFFFFFFF, 36);
__copy($__astroCompiler_M, $l0, $l3, 36);
break 2;
} while (false);
__copy($__astroCompiler_M, ($l7 + 154) & 0xFFFFFFFF, (($l7 + 192) & 0xFFFFFFFF) | 2, 38);
__copy($__astroCompiler_M, ((($l7 + 24) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, ((($l7 + 192) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 88);
__copy($__astroCompiler_M, (($l7 + 24) & 0xFFFFFFFF) | 2, ($l7 + 154) & 0xFFFFFFFF, 38);
$t13 = $l7 + 24; $t14 = $l2; if ($t13 < 0 || $t13 + 2 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255);
$t15 = $l3 + 5; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l1 = ord($__astroCompiler_M[$t15]);
$t16 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l2 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l2 + 28; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l6 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l2 + 24; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l8 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l2 + 20; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l9 = unpack('V', $__astroCompiler_M, $t19)[1];
C9203::f9203(($l7 + 192) & 0xFFFFFFFF, $l3, 33);
do {
do {
do {
$t20 = $l7 + 192; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l2 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l2 === 4294967295);
if ($t21) { break 1; }
$t22 = $l7 + 220; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l7 + 348; $t24 = unpack('V', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l7 + 212; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l7 + 340; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l7 + 204; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l7 + 332; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l7 + 196; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l7 + 324; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l7 + 320; $t35 = $l2; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
break 2;
} while (false);
C9176::f9176(($l7 + 320) & 0xFFFFFFFF, $l3, 1211454, 9);
$t36 = $l7 + 320; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = ((unpack('V', $__astroCompiler_M, $t36)[1]) === 4294967295);
if ($t37) { break 2; }
} while (false);
$t38 = $l3 + 5; $t39 = $l1; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
$t40 = $l3; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l2 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l2 + 28; $t42 = $l6; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 24; $t44 = $l8; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l2 + 20; $t46 = $l9; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
} while (false);
$t47 = $l7 + 320; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l2 = unpack('V', $__astroCompiler_M, $t47)[1];
C7422::f7422(($l7 + 320) & 0xFFFFFFFF);
C9721::f9721(($l7 + 192) & 0xFFFFFFFF, $l3);
do {
$t48 = $l7 + 192; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l3 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = ($l3 === 4294967295);
if ($t49) { break 1; }
$t50 = $l7 + 212; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = $l0 + 24; $t52 = unpack('V', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l7 + 204; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l0 + 16; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = $l7 + 196; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l0 + 8; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l7 + 216; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l0 + 28; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l0 + 4; $t63 = $l3; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l0; $t65 = 4294967295; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
C8978::f8978(($l7 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
C9180::f9180((($l2 === 4294967295)) ? $l5 : $l4, ($l7 + 24) & 0xFFFFFFFF);
$t66 = $l0; $t67 = 4294967294; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l7 + 352) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
