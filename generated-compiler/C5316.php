<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5316 {
public static function f5316($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + (__mul32(((0 - $l2) & 0xFFFFFFFF), 48))) & 0xFFFFFFFF;
$t1 = (($l2 + 4294967256) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = (($l2 + 4294967252) & 0xFFFFFFFF); if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
return ($l1 << (32 & 63)) | (($l1 ^ (__rotl32((unpack('V', $__astroCompiler_M, $t2)[1]), 16))));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
