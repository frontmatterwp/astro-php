<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7148 {
public static function f7148($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 === 3640655871);
if ($t1) { break 1; }
$s0 = $l1 & 16777215;
return $s0;
} while (false);
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (((unpack('V', $__astroCompiler_M, $t2)[1]) + 4294967292) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
return unpack('V', $__astroCompiler_M, $t3)[1];
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
