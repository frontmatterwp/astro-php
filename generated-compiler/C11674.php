<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11674 {
public static function f11674($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$l3 = unpack('V', pack('g', $l0))[1];
$l4 = $l3 & 2147483647;
$t0 = ($l4 > 1305022426);
if ($t0) { break 1; }
$l6 = $l0;
$t1 = $l6;
$l6 = (($l6 * (0.6366197723675814)) + (6755399441055744.0)) + (-6755399441055744.0);
$t2 = $l1; $t3 = ($t1 + ($l6 * (-1.5707963109016418))) + ($l6 * (-1.5893254773528196E-8)); if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__stb($__astroCompiler_M, $t2, pack('e', $t3));
$l4 = __sat_s32($l6);
break 2;
} while (false);
do {
$t4 = ($l4 < 2139095040);
if ($t4) { break 1; }
$t5 = $l1; $t6 = (__f32($l0 - $l0)); if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__stb($__astroCompiler_M, $t5, pack('e', $t6));
$l4 = 0;
break 2;
} while (false);
$l5 = (($l4 >> (23 & 31)) + 4294967146) & 0xFFFFFFFF;
$t7 = $l2 + 8; $t8 = (unpack('g', pack('V', (($l4 - (($l5 << (23 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)))[1]); if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__stb($__astroCompiler_M, $t7, pack('e', $t8));
$t9 = C11673::f11673(($l2 + 8) & 0xFFFFFFFF, $l2, $l5, 1, 0);
$l4 = $t9;
$t10 = $l2; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l6 = unpack('e', $__astroCompiler_M, $t10)[1];
do {
$t11 = (__s32($l3) > __s32(4294967295));
if ($t11) { break 1; }
$t12 = $l1; $t13 = -$l6; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__stb($__astroCompiler_M, $t12, pack('e', $t13));
$l4 = (0 - $l4) & 0xFFFFFFFF;
break 2;
} while (false);
$t14 = $l1; $t15 = $l6; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__stb($__astroCompiler_M, $t14, pack('e', $t15));
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
