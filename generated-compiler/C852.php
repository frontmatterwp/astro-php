<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C852 {
public static function f852($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 !== 4294967294);
if ($t1) { break 1; }
$t2 = C743::f743(($l0 + 4) & 0xFFFFFFFF);
$l1 = $t2;
$t3 = $l0; $t4 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
} while (false);
return (($l1 === 4294967295)) ? 0 : $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
