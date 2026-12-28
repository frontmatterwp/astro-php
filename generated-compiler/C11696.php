<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11696 {
public static function f11696($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l2 = unpack('V', pack('g', $l1))[1];
$l3 = ($l2 << (1 & 31)) & 0xFFFFFFFF;
do {
do {
do {
do {
$l4 = unpack('V', pack('g', $l0))[1];
$t0 = ((($l4 + 2155872256) & 0xFFFFFFFF) < 2164260864);
if ($t0) { break 1; }
$l5 = 0;
$t1 = ((($l3 + 16777216) & 0xFFFFFFFF) > 16777216);
if ($t1) { break 2; }
} while (false);
do {
$t2 = ((($l3 + 4294967295) & 0xFFFFFFFF) < 4278190079);
if ($t2) { break 1; }
$l6 = 1.0;
$t3 = ($l4 === 1065353216);
if ($t3) { break 3; }
$t4 = ($l3 === 0);
if ($t4) { break 3; }
do {
do {
$l4 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$t5 = ($l4 > 4278190080);
if ($t5) { break 1; }
$t6 = ($l3 < 4278190081);
if ($t6) { break 2; }
} while (false);
$s0 = __f32($l0 + $l1);
return $s0;
} while (false);
$t7 = ($l4 === 2130706432);
if ($t7) { break 3; }
$s0 = (((int)(($l4 < 2130706432))) ^ ((int)((__s32($l2) < __s32(0))))) ? (0.0) : (__f32($l1 * $l1));
return $s0;
} while (false);
do {
$t8 = ((((($l4 << (1 & 31)) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF) < 4278190079);
if ($t8) { break 1; }
$l6 = __f32($l0 * $l0);
do {
$t9 = (__s32($l4) > __s32(4294967295));
if ($t9) { break 1; }
$l4 = ($l2 >> (23 & 31)) & 255;
$t10 = ((($l4 + 4294967145) & 0xFFFFFFFF) < 4294967272);
if ($t10) { break 1; }
$l4 = (1 << (((150 - $l4) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
$l6 = ($l4 & $l2) ? (((($l4 + 4294967295) & 0xFFFFFFFF) & $l2) ? $l6 : (-$l6)) : $l6;
} while (false);
$t11 = (__s32($l2) > __s32(4294967295));
if ($t11) { break 3; }
$s0 = __f32(__fdiv((1.0), $l6));
return $s0;
} while (false);
$l5 = 0;
do {
$t12 = (__s32($l4) > __s32(4294967295));
if ($t12) { break 1; }
$l4 = ($l2 >> (23 & 31)) & 255;
$t13 = ($l4 < 127);
if ($t13) { break 4; }
do {
do {
$t14 = ($l4 > 150);
if ($t14) { break 1; }
$l4 = (1 << (((150 - $l4) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
$t15 = (($l4 + 4294967295) & 0xFFFFFFFF) & $l2;
if ($t15) { break 6; }
$l5 = 65536;
$t16 = $l4 & $l2;
if ($t16) { break 2; }
} while (false);
$l5 = 0;
} while (false);
$l4 = (unpack('V', pack('g', $l0))[1]) & 2147483647;
} while (false);
$t17 = ($l4 > 8388607);
if ($t17) { break 1; }
$l4 = (((unpack('V', pack('g', (__f32($l0 * (8388608.0)))))[1]) & 2147483647) + 4102029312) & 0xFFFFFFFF;
} while (false);
do {
$t18 = 0 + 1251680; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$l3 = ($l4 + 3234660352) & 0xFFFFFFFF;
$t19 = (unpack('g', pack('V', (($l4 - ($l3 & 4286578688)) & 0xFFFFFFFF)))[1]);
$l4 = ($l3 >> (15 & 31)) & 240;
$t20 = $l4 + 1251424; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$l7 = ($t19 * (unpack('e', $__astroCompiler_M, $t20)[1])) + (-1.0);
$t21 = 0 + 1251688; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$l8 = $l7 * $l7;
$t22 = 0 + 1251696; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = 0 + 1251704; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = 0 + 1251712; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l4 + 1251432; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$l7 = (((((unpack('e', $__astroCompiler_M, $t18)[1]) * $l7) + (unpack('e', $__astroCompiler_M, $t21)[1])) * ($l8 * $l8)) + (((((unpack('e', $__astroCompiler_M, $t22)[1]) * $l7) + (unpack('e', $__astroCompiler_M, $t23)[1])) * $l8) + (((unpack('e', $__astroCompiler_M, $t24)[1]) * $l7) + ((unpack('e', $__astroCompiler_M, $t25)[1]) + ((float)__s32(((__s32($l3) >> (23 & 31)) & 0xFFFFFFFF))))))) * $l1;
$t26 = __ltu64(((unpack('q', pack('e', $l7))[1]) & 9223231299366420480), 4638426141214900225);
if ($t26) { break 1; }
do {
$t27 = (((int)(($l7 > (127.99999995700433)))) === 0);
if ($t27) { break 1; }
$t28 = C11680::f11680($l5);
$s0 = $t28;
return $s0;
} while (false);
$t29 = (((int)(($l7 <= (-150.0)))) === 0);
if ($t29) { break 1; }
$t30 = C11681::f11681($l5);
$s0 = $t30;
return $s0;
} while (false);
$t31 = 0 + 1244712; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = 0 + 1244704; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$l8 = unpack('e', $__astroCompiler_M, $t32)[1];
$l9 = $l7 + $l8;
$l7 = $l7 - ($l9 - $l8);
$t33 = 0 + 1244720; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = 0 + 1244728; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$l10 = unpack('q', pack('e', $l9))[1];
$t35 = ((((($l10 & 0xFFFFFFFF)) & 31) << (3 & 31)) & 0xFFFFFFFF) + 1244448; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$l6 = __f32(((((((unpack('e', $__astroCompiler_M, $t31)[1]) * $l7) + (unpack('e', $__astroCompiler_M, $t33)[1])) * ($l7 * $l7)) + (((unpack('e', $__astroCompiler_M, $t34)[1]) * $l7) + (1.0))) * (unpack('e', pack('q', (__add64(((__add64($l10, $l5)) << (47 & 63)), (unpack('P', $__astroCompiler_M, $t35)[1])))))[1])));
} while (false);
$s0 = $l6;
return $s0;
} while (false);
$t36 = C11691::f11691($l0);
return $t36;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
