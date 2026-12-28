<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9100 {
public static function f9100($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C8418::f8418(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 4294967294);
if ($t1) { break 1; }
do {
do {
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 0);
if ($t3) { break 1; }
$t4 = C7522::f7522(12);
$l1 = $t4;
$t5 = $l0 + 8; $t6 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 4; $t8 = 4294967295; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l3 = ($l2 + 12) & 0xFFFFFFFF;
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l1 + 8; $t11 = unpack('V', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l1; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
break 2;
} while (false);
$t15 = $l2 + 16; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l1 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l1; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 4; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l2 + 44; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C8035::f8035(($l2 + 44) & 0xFFFFFFFF);
} while (false);
$t21 = $l0; $t22 = 4294967294; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
break 2;
} while (false);
C8419::f8419(($l2 + 8) & 0xFFFFFFFF);
C11157::f11157(($l2 + 44) & 0xFFFFFFFF, $l1);
$t23 = $l2 + 52; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l4 = unpack('g', $__astroCompiler_M, $t23)[1];
$t24 = $l2 + 48; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l1 = unpack('V', $__astroCompiler_M, $t24)[1];
do {
$t25 = $l2 + 44; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l3 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = ($l3 === 4294967294);
if ($t26) { break 1; }
$t27 = $l2 + 72; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l0 + 28; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l2 + 64; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l0 + 20; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$t33 = $l2 + 56; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l0 + 12; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
$t36 = $l0 + 8; $t37 = $l4; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
__stb($__astroCompiler_M, $t36, pack('g', $t37));
$t38 = $l0 + 4; $t39 = $l1; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0; $t41 = $l3; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
break 2;
} while (false);
$t42 = $l0 + 8; $t43 = $l4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
__stb($__astroCompiler_M, $t42, pack('g', $t43));
$t44 = $l0 + 4; $t45 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0; $t47 = 4294967294; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
