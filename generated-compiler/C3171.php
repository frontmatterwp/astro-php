<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3171 {
public static function f3171($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
do {
$t0 = $l0 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 0);
if ($t1) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = C153::f153($l0);
$l1 = $t2;
$t3 = $l0 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = ((unpack('V', $__astroCompiler_M, $t3)[1]) + 4294967295) & 0xFFFFFFFF;
$t4 = $l0 + 24; $t5 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C899::f899(($l1 + 4294967284) & 0xFFFFFFFF);
$t6 = $l2;
if ($t6) { continue 1; }
break;
}
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
