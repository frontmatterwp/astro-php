<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4642 {
public static function f4642($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l0 = (ord($__astroCompiler_M[$t0])) ^ 128;
$t1 = (($l0 << (2 & 31)) & 0xFFFFFFFF) + 1138544; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 1138288; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = C11800::f11800($l1, unpack('V', $__astroCompiler_M, $t1)[1], ord($__astroCompiler_M[$t2]));
return $t3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
