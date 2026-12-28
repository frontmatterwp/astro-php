<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11693 {
public static function f11693($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l2 = unpack('q', pack('e', $l1))[1];
$l5 = (((__shru64($l2, 52)) & 0xFFFFFFFF)) & 2047;
$l6 = ($l5 + 4294966210) & 0xFFFFFFFF;
do {
do {
do {
$l3 = unpack('q', pack('e', $l0))[1];
$l7 = ((__shru64($l3, 52)) & 0xFFFFFFFF);
$t0 = ((($l7 + 4294965249) & 0xFFFFFFFF) < 4294965250);
if ($t0) { break 1; }
$l8 = 0;
$t1 = ($l6 > 4294967167);
if ($t1) { break 2; }
} while (false);
do {
$l4 = $l2 << (1 & 63);
$t2 = __ltu64((__add64($l4, -1)), -9007199254740993);
if ($t2) { break 1; }
$l9 = 1.0;
$t3 = ($l3 === 4607182418800017408);
if ($t3) { break 3; }
$t4 = ($l4 === 0);
if ($t4) { break 3; }
do {
do {
$l3 = $l3 << (1 & 63);
$t5 = __ltu64(-9007199254740992, $l3);
if ($t5) { break 1; }
$t6 = __ltu64($l4, -9007199254740991);
if ($t6) { break 2; }
} while (false);
$s0 = $l0 + $l1;
return $s0;
} while (false);
$t7 = ($l3 === 9214364837600034816);
if ($t7) { break 3; }
$s0 = (((int)(__ltu64($l3, 9214364837600034816))) ^ ((int)(($l2 < 0)))) ? (0.0) : ($l1 * $l1);
return $s0;
} while (false);
do {
$t8 = __ltu64((__add64(($l3 << (1 & 63)), -1)), -9007199254740993);
if ($t8) { break 1; }
$l9 = $l0 * $l0;
do {
$t9 = ($l3 > -1);
if ($t9) { break 1; }
$t10 = C11694::f11694($l2);
$l9 = (($t10 === 1)) ? (-$l9) : $l9;
} while (false);
$t11 = ($l2 > -1);
if ($t11) { break 3; }
$s0 = __fdiv((1.0), $l9);
return $s0;
} while (false);
$l8 = 0;
do {
$t12 = ($l3 > -1);
if ($t12) { break 1; }
do {
$t13 = C11694::f11694($l2);
$l8 = $t13;
$t14 = $l8;
if ($t14) { break 1; }
$t15 = C11688::f11688($l0);
$s0 = $t15;
return $s0;
} while (false);
$l8 = (($l8 === 1)) ? 262144 : 0;
$l7 = $l7 & 2047;
$l3 = (unpack('q', pack('e', $l0))[1]) & 9223372036854775807;
} while (false);
do {
$t16 = ($l6 > 4294967167);
if ($t16) { break 1; }
$l9 = 1.0;
$t17 = ($l3 === 4607182418800017408);
if ($t17) { break 3; }
$t18 = ($l5 < 958);
if ($t18) { break 3; }
do {
$t19 = (((int)(($l2 < 0))) === ((int)(__ltu64(4607182418800017408, $l3))));
if ($t19) { break 1; }
$t20 = C11678::f11678(0);
$s0 = $t20;
return $s0;
} while (false);
$t21 = C11677::f11677(0);
$s0 = $t21;
return $s0;
} while (false);
$t22 = $l7;
if ($t22) { break 1; }
$l3 = __add64(((unpack('q', pack('e', ($l0 * (4503599627370496.0))))[1]) & 9223372036854775807), -234187180623265792);
} while (false);
do {
$l10 = unpack('e', pack('q', ($l2 & -134217728)))[1];
$l2 = __add64($l3, -4604531861337669632);
$l3 = __sub64($l3, ($l2 & -4503599627370496));
$l9 = unpack('e', pack('q', ((__add64($l3, 2147483648)) & -4294967296)))[1];
$l6 = (((((__shru64($l2, 45)) & 0xFFFFFFFF)) & 127) << (5 & 31)) & 0xFFFFFFFF;
$t23 = $l6 + 1247328; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$l11 = unpack('e', $__astroCompiler_M, $t23)[1];
$l0 = ($l9 * $l11) + (-1.0);
$t24 = 0 + 1247272; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$l12 = unpack('e', $__astroCompiler_M, $t24)[1];
$l13 = $l0 * $l12;
$l14 = $l0 * $l13;
$l15 = (float)($l2 >> (52 & 63));
$t25 = 0 + 1247256; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l6 + 1247344; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$l16 = ($l15 * (unpack('e', $__astroCompiler_M, $t25)[1])) + (unpack('e', $__astroCompiler_M, $t26)[1]);
$l17 = $l11 * ((unpack('e', pack('q', $l3))[1]) - $l9);
$l0 = $l0 + $l17;
$l9 = $l16 + $l0;
$l11 = $l14 + $l9;
$l12 = $l12 * $l0;
$t27 = 0 + 1247264; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l6 + 1247352; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = ($l14 + ($l9 - $l11)) + (($l17 * ($l13 + $l12)) + ((($l15 * (unpack('e', $__astroCompiler_M, $t27)[1])) + (unpack('e', $__astroCompiler_M, $t28)[1])) + ($l0 + ($l16 - $l9))));
$l9 = $l0 * $l12;
$t30 = 0 + 1247320; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = 0 + 1247312; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = 0 + 1247304; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = 0 + 1247296; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = 0 + 1247288; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = 0 + 1247280; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$l13 = $t29 + (($l0 * $l9) * (($l9 * (($l9 * (($l0 * (unpack('e', $__astroCompiler_M, $t30)[1])) + (unpack('e', $__astroCompiler_M, $t31)[1]))) + (($l0 * (unpack('e', $__astroCompiler_M, $t32)[1])) + (unpack('e', $__astroCompiler_M, $t33)[1])))) + (($l0 * (unpack('e', $__astroCompiler_M, $t34)[1])) + (unpack('e', $__astroCompiler_M, $t35)[1]))));
$l0 = $l11 + $l13;
$l9 = unpack('e', pack('q', ((unpack('q', pack('e', $l0))[1]) & -134217728)))[1];
$l12 = $l10 * $l9;
$l3 = unpack('q', pack('e', $l12))[1];
$l6 = (((__shru64($l3, 52)) & 0xFFFFFFFF)) & 2047;
$t36 = ((($l6 + 4294966327) & 0xFFFFFFFF) < 63);
if ($t36) { break 1; }
do {
$t37 = ($l6 > 968);
if ($t37) { break 1; }
$s0 = ($l8) ? (-1.0) : (1.0);
return $s0;
} while (false);
$l7 = (int)(($l6 < 1033));
$l6 = 0;
$t38 = $l7;
if ($t38) { break 1; }
do {
$t39 = ($l3 > -1);
if ($t39) { break 1; }
$t40 = C11677::f11677($l8);
$s0 = $t40;
return $s0;
} while (false);
$t41 = C11678::f11678($l8);
$s0 = $t41;
return $s0;
} while (false);
$t42 = 0 + 1242288; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = 0 + 1242296; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = (($l1 - $l10) * $l9) + ($l1 * (($l13 + ($l11 - $l0)) + ($l0 - $l9)));
$l0 = unpack('e', $__astroCompiler_M, $t43)[1];
$l9 = ($l12 * (unpack('e', $__astroCompiler_M, $t42)[1])) + $l0;
$l0 = $l9 - $l0;
$t45 = 0 + 1242312; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = 0 + 1242304; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$l0 = $t44 + (($l0 * (unpack('e', $__astroCompiler_M, $t45)[1])) + (($l0 * (unpack('e', $__astroCompiler_M, $t46)[1])) + $l12));
$l1 = $l0 * $l0;
$t47 = 0 + 1242344; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = 0 + 1242336; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = 0 + 1242328; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = 0 + 1242320; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$l3 = unpack('q', pack('e', $l9))[1];
$l7 = (((($l3 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF) & 2032;
$t51 = $l7 + 1242400; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$l0 = (($l1 * $l1) * (($l0 * (unpack('e', $__astroCompiler_M, $t47)[1])) + (unpack('e', $__astroCompiler_M, $t48)[1]))) + (($l1 * (($l0 * (unpack('e', $__astroCompiler_M, $t49)[1])) + (unpack('e', $__astroCompiler_M, $t50)[1]))) + ((unpack('e', $__astroCompiler_M, $t51)[1]) + $l0));
$t52 = $l7 + 1242408; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$l2 = __add64((unpack('P', $__astroCompiler_M, $t52)[1]), ((__add64($l3, $l8)) << (45 & 63)));
do {
$t53 = $l6;
if ($t53) { break 1; }
$t54 = C11695::f11695($l0, $l2, $l3);
$s0 = $t54;
return $s0;
} while (false);
$l1 = unpack('e', pack('q', $l2))[1];
$l9 = ($l1 * $l0) + $l1;
} while (false);
return $l9;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
