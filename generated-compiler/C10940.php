<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10940 {
public static function f10940($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C11460::f11460(($l2 + 56) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 60; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
$t1 = $l2 + 56; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l4 === 4294967295);
if ($t2) { break 1; }
$t3 = $l2 + 72; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 20; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l2 + 64; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 12; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l2 + 80; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 28; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l0 + 8; $t13 = $l3; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 4; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = 4294967295; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 2;
} while (false);
C7582::f7582(($l2 + 88) & 0xFFFFFFFF, $l3);
do {
do {
do {
do {
do {
$t18 = $l2 + 88; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l3 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = (($l3 > 1)) ? (($l3 + 4294967294) & 0xFFFFFFFF) : 9;
if ($t19 === 0) { break 2; } elseif ($t19 === 1) { break 1; } elseif ($t19 === 2) { break 1; } elseif ($t19 === 3) { break 1; } elseif ($t19 === 4) { break 3; } else { break 1; }
} while (false);
C7582::f7582(($l0 + 4) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
C7511::f7511(($l2 + 8) & 0xFFFFFFFF, $l1);
$t20 = $l2 + 8; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 28; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l0; $t24 = 4294967295; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
C9006::f9006(($l2 + 88) & 0xFFFFFFFF);
break 5;
} while (false);
$t25 = $l2 + 92; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l3 = unpack('V', $__astroCompiler_M, $t25)[1];
do {
$t26 = $l2 + 96; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l4 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = ($l4 !== 4294967295);
if ($t27) { break 1; }
$t28 = $l3 + 8; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l4 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l3 + 4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l3 = unpack('V', $__astroCompiler_M, $t29)[1];
} while (false);
$l5 = ((($l2 + 88) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
C7513::f7513(($l2 + 40) & 0xFFFFFFFF, ($l2 + 56) & 0xFFFFFFFF, 12, $l3, $l4);
$t30 = $l2 + 40; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l3 = unpack('V', $__astroCompiler_M, $t30)[1];
$l4 = ($l3) ? $l3 : 1198568;
$t31 = $l2 + 44; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l3 = ($l3) ? (unpack('V', $__astroCompiler_M, $t31)[1]) : 1;
$t32 = C716::f716($l4, $l3, 1204436, 4);
$t33 = $t32;
if ($t33) { break 2; }
$t34 = C716::f716($l4, $l3, 1205697, 7);
$t35 = $t34;
if ($t35) { break 2; }
$t36 = C716::f716($l4, $l3, 1205704, 7);
$t37 = $t36;
if ($t37) { break 2; }
$t38 = C716::f716($l4, $l3, 1205711, 5);
$t39 = $t38;
if ($t39) { break 2; }
$t40 = C716::f716($l4, $l3, 1205716, 7);
$t41 = $t40;
if ($t41) { break 2; }
$t42 = C716::f716($l4, $l3, 1205723, 6);
$t43 = $t42;
if ($t43) { break 2; }
$t44 = C716::f716($l4, $l3, 1205729, 12);
$t45 = $t44;
if ($t45) { break 2; }
C9199::f9199(($l2 + 32) & 0xFFFFFFFF, $l5);
$t46 = $l2 + 32; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 8; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l0; $t50 = 4294967294; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
break 3;
} while (false);
C9199::f9199(($l2 + 48) & 0xFFFFFFFF, ($l2 + 92) & 0xFFFFFFFF);
$t51 = $l2 + 48; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l0 + 8; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l0; $t55 = 8589934590; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
break 2;
} while (false);
C7514::f7514(($l2 + 24) & 0xFFFFFFFF, $l5);
$t56 = $l2 + 24; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$l6 = unpack('P', $__astroCompiler_M, $t56)[1];
C7511::f7511(($l2 + 16) & 0xFFFFFFFF, $l1);
$t57 = $l2 + 16; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l0 + 28; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l0 + 8; $t61 = $l6; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l0; $t63 = 12884901887; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__st64($__astroCompiler_M, $t62, $t63);
} while (false);
C9006::f9006(($l2 + 88) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
