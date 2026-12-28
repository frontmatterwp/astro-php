<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3866 {
public static function f3866($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ((((unpack('V', $__astroCompiler_M, $t0)[1]) - $l0) & 0xFFFFFFFF) >= 2);
if ($t2) { break 1; }
$l0 = 0;
break 2;
} while (false);
$t3 = $l0; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$l1 = (ord($__astroCompiler_M[$t3]) | (ord($__astroCompiler_M[$t3 + 1]) << 8));
$l0 = 1;
} while (false);
return (($l1 << (8 & 31)) & 0xFFFFFFFF) | $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
