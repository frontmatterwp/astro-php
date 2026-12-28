<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11869 {
public static function f11869($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 0;
$l4 = 0;
do {
$l5 = unpack('q', pack('e', $l1))[1];
$t0 = __ltu64($l5, 4607182418800017408);
if ($t0) { break 1; }
do {
$t1 = __ltu64($l5, 5183643171103440896);
if ($t1) { break 1; }
$l3 = (__ltu64($l5, 9218868437227405313)) ? -1 : 0;
$l4 = $l3;
break 2;
} while (false);
C11868::f11868($l2, 0, ($l5 << (11 & 63)) | (PHP_INT_MIN), ((126 - (((__shru64($l5, 52)) & 0xFFFFFFFF))) & 0xFFFFFFFF) & 127);
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('P', $__astroCompiler_M, $t2)[1];
$t3 = $l2; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('P', $__astroCompiler_M, $t3)[1];
} while (false);
$t4 = $l0; $t5 = $l3; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l0 + 8; $t7 = $l4; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
