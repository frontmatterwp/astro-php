<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10369 {
public static function f10369($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = (($l4 > 1)) ? (($l4 + 4294967294) & 0xFFFFFFFF) : 1;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 4; } else { break 2; }
} while (false);
do {
$t2 = ($l4 !== 1);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('g', $__astroCompiler_M, $t3)[1]) == (0.0));
if ($t4) { break 3; }
} while (false);
C10215::f10215($l0, $l1, $l2);
break 4;
} while (false);
do {
$t5 = $l2 + 228; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ord($__astroCompiler_M[$t5]);
if ($t6) { break 1; }
C8874::f8874($l0, $l2, 1206336, 6);
break 4;
} while (false);
C8874::f8874($l0, $l2, 1207870, 3);
break 3;
} while (false);
C7486::f7486($l0, $l2, 48);
break 2;
} while (false);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
do {
$t7 = $l2 + 228; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ord($__astroCompiler_M[$t7]);
if ($t8) { break 1; }
C8880::f8880(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
$t9 = $l3 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l1 === 4294967294);
if ($t10) { break 2; }
$t11 = $l3 + 44; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 28; $t13 = unpack('V', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l3 + 36; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 20; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l3 + 28; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 12; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l3 + 20; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 4; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l0; $t24 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
break 3;
} while (false);
$t25 = $l1; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l1 = ord($__astroCompiler_M[$t25]);
$t26 = $l3 + 12; $t27 = ($l1) ? (1.0) : (0.0); if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
__stb($__astroCompiler_M, $t26, pack('g', $t27));
$t28 = $l3 + 8; $t29 = ($l1) ? 49 : 0; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
C7413::f7413(($l3 + 16) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l2);
do {
$t30 = $l3 + 16; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l1 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l1 === 4294967294);
if ($t31) { break 1; }
$t32 = $l3 + 44; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 28; $t34 = unpack('V', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l3 + 36; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 20; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l3 + 28; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 12; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l3 + 20; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l0 + 4; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l0; $t45 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
C9022::f9022(($l3 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
C9022::f9022(($l3 + 8) & 0xFFFFFFFF);
} while (false);
$t46 = $l0; $t47 = 4294967294; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
