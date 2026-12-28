<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6025 {
public static function f6025($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l0 = unpack('V', $__astroCompiler_M, $t3)[1];
$s0 = ($l0) ? (((((unpack('V', $__astroCompiler_M, $t2)[1]) + (($l0 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF) : 0;
return $s0;
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
return (unpack('V', $__astroCompiler_M, $t4)[1]) ? (($l0 + 8) & 0xFFFFFFFF) : 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
