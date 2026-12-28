<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7084 {
public static function f7084($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
$t0 = ($l0 > 99999999);
if ($t0) { break 1; }
do {
do {
do {
do {
$t1 = ($l0 > 999999);
if ($t1) { break 1; }
$t2 = ($l0 > 9999);
if ($t2) { break 2; }
$t3 = ($l0 > 99);
if ($t3) { break 3; }
$l2 = (($l0 > 9)) ? 2 : 1;
$t4 = ($l2 === 0);
if ($t4) { break 4; }
__copy($__astroCompiler_M, $l1, ((($l0 << (1 & 31)) & 0xFFFFFFFF) + 1173770) & 0xFFFFFFFF, $l2);
$s0 = $l2;
return $s0;
} while (false);
$l3 = __mul64($l0, 281474978);
do {
$l0 = (($l0 > 9999999)) ? 2 : 1;
$t5 = ($l0 === 0);
if ($t5) { break 1; }
__copy($__astroCompiler_M, $l1, (((((__shru64($l3, 47)) & 0xFFFFFFFF)) & 510) + 1173770) & 0xFFFFFFFF, $l0);
} while (false);
$l1 = ($l1 + $l0) & 0xFFFFFFFF;
$l3 = __mul64(((__shru64($l3, 16)) & 4294967295), 100);
$t6 = ((((__shru64($l3, 31)) & 0xFFFFFFFF)) & 254) + 1173570; if ($t6 < 0 || $t6 + 2 > $__astroCompiler_N) __oob($t6);
$t7 = $l1; $t8 = (ord($__astroCompiler_M[$t6]) | (ord($__astroCompiler_M[$t6 + 1]) << 8)); if ($t7 < 0 || $t7 + 2 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255);
$l3 = __mul64(($l3 & 4294967292), 100);
$t9 = ((((__shru64($l3, 31)) & 0xFFFFFFFF)) & 254) + 1173570; if ($t9 < 0 || $t9 + 2 > $__astroCompiler_N) __oob($t9);
$t10 = $l1 + 2; $t11 = (ord($__astroCompiler_M[$t9]) | (ord($__astroCompiler_M[$t9 + 1]) << 8)); if ($t10 < 0 || $t10 + 2 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255);
$t12 = ((((__shru64((__mul64(($l3 & 4294967280), 100)), 31)) & 0xFFFFFFFF)) & 254) + 1173570; if ($t12 < 0 || $t12 + 2 > $__astroCompiler_N) __oob($t12);
$t13 = $l1 + 4; $t14 = (ord($__astroCompiler_M[$t12]) | (ord($__astroCompiler_M[$t12 + 1]) << 8)); if ($t13 < 0 || $t13 + 2 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255);
$s0 = ($l0 + 6) & 0xFFFFFFFF;
return $s0;
} while (false);
$l3 = __mul64($l0, 429497);
do {
$l0 = (($l0 > 99999)) ? 2 : 1;
$t15 = ($l0 === 0);
if ($t15) { break 1; }
__copy($__astroCompiler_M, $l1, (((((__shru64($l3, 31)) & 0xFFFFFFFF)) & 254) + 1173770) & 0xFFFFFFFF, $l0);
} while (false);
$l1 = ($l1 + $l0) & 0xFFFFFFFF;
$l3 = __mul64(($l3 & 4294967295), 100);
$t16 = ((((__shru64($l3, 31)) & 0xFFFFFFFF)) & 254) + 1173570; if ($t16 < 0 || $t16 + 2 > $__astroCompiler_N) __oob($t16);
$t17 = $l1; $t18 = (ord($__astroCompiler_M[$t16]) | (ord($__astroCompiler_M[$t16 + 1]) << 8)); if ($t17 < 0 || $t17 + 2 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255);
$t19 = ((((__shru64((__mul64(($l3 & 4294967292), 100)), 31)) & 0xFFFFFFFF)) & 254) + 1173570; if ($t19 < 0 || $t19 + 2 > $__astroCompiler_N) __oob($t19);
$t20 = $l1 + 2; $t21 = (ord($__astroCompiler_M[$t19]) | (ord($__astroCompiler_M[$t19 + 1]) << 8)); if ($t20 < 0 || $t20 + 2 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255);
$s0 = $l0 | 4;
return $s0;
} while (false);
$l3 = __mul64($l0, 42949673);
do {
$l0 = (($l0 > 999)) ? 2 : 1;
$t22 = ($l0 === 0);
if ($t22) { break 1; }
__copy($__astroCompiler_M, $l1, (((((__shru64($l3, 31)) & 0xFFFFFFFF)) & 510) + 1173770) & 0xFFFFFFFF, $l0);
} while (false);
$t23 = ((((__shru64((__mul64(($l3 & 4294967295), 100)), 31)) & 0xFFFFFFFF)) & 254) + 1173570; if ($t23 < 0 || $t23 + 2 > $__astroCompiler_N) __oob($t23);
$t24 = (($l1 + $l0) & 0xFFFFFFFF); $t25 = (ord($__astroCompiler_M[$t23]) | (ord($__astroCompiler_M[$t23 + 1]) << 8)); if ($t24 < 0 || $t24 + 2 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255);
$l2 = ($l0 + 2) & 0xFFFFFFFF;
} while (false);
$s0 = $l2;
return $s0;
} while (false);
$l3 = __mul64($l0, 1441151882);
$t26 = $l1; $t27 = ((((__shru64($l3, 57)) & 0xFFFFFFFF)) + 48) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
$l3 = __mul64(((__shru64($l3, 25)) & 4294967295), 100);
$t28 = ((((__shru64($l3, 31)) & 0xFFFFFFFF)) & 254) + 1173570; if ($t28 < 0 || $t28 + 2 > $__astroCompiler_N) __oob($t28);
$t29 = $l1 + 1; $t30 = (ord($__astroCompiler_M[$t28]) | (ord($__astroCompiler_M[$t28 + 1]) << 8)); if ($t29 < 0 || $t29 + 2 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255);
$l3 = __mul64(($l3 & 4294967292), 100);
$t31 = ((((__shru64($l3, 31)) & 0xFFFFFFFF)) & 254) + 1173570; if ($t31 < 0 || $t31 + 2 > $__astroCompiler_N) __oob($t31);
$t32 = $l1 + 3; $t33 = (ord($__astroCompiler_M[$t31]) | (ord($__astroCompiler_M[$t31 + 1]) << 8)); if ($t32 < 0 || $t32 + 2 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255);
$l3 = __mul64(($l3 & 4294967280), 100);
$t34 = ((((__shru64($l3, 31)) & 0xFFFFFFFF)) & 254) + 1173570; if ($t34 < 0 || $t34 + 2 > $__astroCompiler_N) __oob($t34);
$t35 = $l1 + 5; $t36 = (ord($__astroCompiler_M[$t34]) | (ord($__astroCompiler_M[$t34 + 1]) << 8)); if ($t35 < 0 || $t35 + 2 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255);
$t37 = ((((__shru64((__mul64(($l3 & 4294967232), 100)), 31)) & 0xFFFFFFFF)) & 254) + 1173570; if ($t37 < 0 || $t37 + 2 > $__astroCompiler_N) __oob($t37);
$t38 = $l1 + 7; $t39 = (ord($__astroCompiler_M[$t37]) | (ord($__astroCompiler_M[$t37 + 1]) << 8)); if ($t38 < 0 || $t38 + 2 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255);
return 9;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
