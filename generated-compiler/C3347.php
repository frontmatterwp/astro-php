<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3347 {
public static function f3347($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = ($l1 > 7);
if ($t0) { break 1; }
C11770::f11770(0, 8, $l1, 1111932);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('P', $__astroCompiler_M, $t1)[1];
return ((($l2 << (56 & 63)) | (($l2 & 65280) << (40 & 63))) | ((($l2 & 16711680) << (24 & 63)) | (($l2 & 4278190080) << (8 & 63)))) | ((((__shru64($l2, 8)) & 4278190080) | ((__shru64($l2, 24)) & 16711680)) | (((__shru64($l2, 40)) & 65280) | (__shru64($l2, 56))));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
