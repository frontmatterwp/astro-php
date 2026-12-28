<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C724 {
public static function f724($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = $l1;
$t2 = ($l3 === $l2);
if ($t2) { break 2; }
$l1 = ($l3 + 1) & 0xFFFFFFFF;
$t3 = $l0; $t4 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l3; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l4 = ord($__astroCompiler_M[$t5]);
$t6 = (((($l4 > 96)) ? ((int)(($l4 > 102))) : ((($l4 > 64)) ? ((int)(($l4 > 70))) : ((int)((((($l4 + 4294967238) & 0xFFFFFFFF) & 255) < 246))))) !== 1);
if ($t6) { continue 1; }
break;
}
} while (false);
return (int)(($l3 !== $l2));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
