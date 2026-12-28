<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9082 {
public static function f9082($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C7511::f7511(($l2 + 24) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 28; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
C11460::f11460(($l2 + 32) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 36; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
$t3 = $l2 + 32; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l5 === 4294967295);
if ($t4) { break 1; }
$t5 = $l2 + 48; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 20; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l2 + 40; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 12; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l2 + 56; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 28; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l0 + 8; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 4; $t17 = $l5; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0; $t19 = 4294967295; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 2;
} while (false);
do {
do {
do {
$t20 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = ((unpack('V', $__astroCompiler_M, $t20)[1]) > 1);
if ($t21) { break 1; }
$t22 = $l1 + 16; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l7 = unpack('g', $__astroCompiler_M, $t22)[1];
$l6 = ($l1 + 8) & 0xFFFFFFFF;
C244::f244(($l2 + 16) & 0xFFFFFFFF, $l6);
$t23 = $l2 + 16; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l2 + 20; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C7513::f7513(($l2 + 8) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, 4, unpack('V', $__astroCompiler_M, $t23)[1], unpack('V', $__astroCompiler_M, $t24)[1]);
$t25 = $l2 + 8; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l1 = unpack('V', $__astroCompiler_M, $t25)[1];
$l5 = ($l1) ? $l1 : 1198568;
$t26 = $l2 + 12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l1 = ($l1) ? (unpack('V', $__astroCompiler_M, $t26)[1]) : 1;
$t27 = C716::f716($l5, $l1, 1205796, 3);
$t28 = $t27;
if ($t28) { break 2; }
$t29 = C716::f716($l5, $l1, 1205799, 4);
$t30 = $t29;
if ($t30) { break 3; }
do {
do {
$t31 = C716::f716($l5, $l1, 1205803, 4);
$t32 = $t31;
if ($t32) { break 1; }
$t33 = C716::f716($l5, $l1, 1205807, 1);
$t34 = ($t33 === 0);
if ($t34) { break 2; }
} while (false);
$t35 = $l0 + 8; $t36 = $l7; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
__stb($__astroCompiler_M, $t35, pack('g', $t36));
$t37 = $l0; $t38 = 12884901886; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
break 5;
} while (false);
C7514::f7514($l2, $l6);
$t39 = $l2; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$l8 = unpack('P', $__astroCompiler_M, $t39)[1];
$t40 = $l0 + 32; $t41 = $l3; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0 + 28; $t43 = $l4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0 + 8; $t45 = $l8; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l0; $t47 = 12884901887; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
break 4;
} while (false);
C7582::f7582(($l0 + 4) & 0xFFFFFFFF, $l1);
$t48 = $l0 + 32; $t49 = $l3; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0 + 28; $t51 = $l4; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0; $t53 = 4294967295; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
break 3;
} while (false);
$t54 = $l0 + 8; $t55 = $l7; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
__stb($__astroCompiler_M, $t54, pack('g', $t55));
$t56 = $l0; $t57 = 4294967294; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
break 2;
} while (false);
$t58 = $l0 + 8; $t59 = $l7; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
__stb($__astroCompiler_M, $t58, pack('g', $t59));
$t60 = $l0; $t61 = 8589934590; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
} while (false);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
