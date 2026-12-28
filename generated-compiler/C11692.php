<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11692 {
public static function f11692($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
do {
do {
$l1 = unpack('V', pack('g', $l0))[1];
$t0 = ((($l1 + 2155872256) & 0xFFFFFFFF) > 2164260863);
if ($t0) { break 1; }
do {
$l2 = ($l1 << (1 & 31)) & 0xFFFFFFFF;
$t1 = $l2;
if ($t1) { break 1; }
$t2 = C11690::f11690(1);
$s0 = $t2;
return $s0;
} while (false);
$t3 = ($l1 === 2139095040);
if ($t3) { break 2; }
do {
do {
$t4 = (__s32($l1) < __s32(0));
if ($t4) { break 1; }
$t5 = ($l2 < 4278190080);
if ($t5) { break 2; }
} while (false);
$t6 = C11691::f11691($l0);
$s0 = $t6;
return $s0;
} while (false);
$l1 = ((unpack('V', pack('g', (__f32($l0 * (8388608.0)))))[1]) + 4102029312) & 0xFFFFFFFF;
} while (false);
$t7 = 0 + 1247232; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l2 = ($l1 + 3234660352) & 0xFFFFFFFF;
$t8 = (unpack('g', pack('V', (($l1 - ($l2 & 4286578688)) & 0xFFFFFFFF)))[1]);
$l1 = ($l2 >> (15 & 31)) & 240;
$t9 = $l1 + 1246968; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l3 = ($t8 * (unpack('e', $__astroCompiler_M, $t9)[1])) + (-1.0);
$l4 = $l3 * $l3;
$t10 = 0 + 1247240; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = 0 + 1247248; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = 0 + 1247224; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l1 + 1246976; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l0 = __f32((((((unpack('e', $__astroCompiler_M, $t7)[1]) * $l4) + (((unpack('e', $__astroCompiler_M, $t10)[1]) * $l3) + (unpack('e', $__astroCompiler_M, $t11)[1]))) * $l4) + (((((float)__s32(((__s32($l2) >> (23 & 31)) & 0xFFFFFFFF))) * (unpack('e', $__astroCompiler_M, $t12)[1])) + (unpack('e', $__astroCompiler_M, $t13)[1])) + $l3)));
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
