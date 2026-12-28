<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C851 {
public static function f851($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0; $t2 = 4294967294; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
$t3 = ($l1 !== 4294967294);
if ($t3) { break 1; }
$t4 = C743::f743(($l0 + 4) & 0xFFFFFFFF);
$l1 = $t4;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
