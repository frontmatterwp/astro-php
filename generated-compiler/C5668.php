<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5668 {
public static function f5668($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 80; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = C5268::f5268(unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1], $l1);
$l0 = $t3;
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = unpack('V', $__astroCompiler_M, $t4)[1];
if ($t5) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C5263::f5263($l0, ($l1 << (32 & 63)) | (($l1 ^ (__rotl32((unpack('V', $__astroCompiler_M, $t7)[1]), 16)))), $l2);
return (int)(($t8 !== 0));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
