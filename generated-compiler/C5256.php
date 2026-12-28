<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5256 {
public static function f5256($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C5257::f5257($l0, ($l2 << (32 & 63)) | (($l2 ^ (__rotl32((unpack('V', $__astroCompiler_M, $t3)[1]), 16)))), $l1);
$l1 = $t4;
return ($l1) ? (((($l1) ? (($l1 + 4294967248) & 0xFFFFFFFF) : 0) + 12) & 0xFFFFFFFF) : 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
