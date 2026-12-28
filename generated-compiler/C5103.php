<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5103 {
public static function f5103($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = ($l0 === $l1);
if ($t0) { break 1; }
$l1 = (($l1 - $l0) & 0xFFFFFFFF) >> (5 & 31);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t1 = (($l0 + 8) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = (($l0 + 4) & 0xFFFFFFFF); if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = ((((unpack('V', $__astroCompiler_M, $t1)[1]) + $l2) & 0xFFFFFFFF) + (__mul32((((unpack('V', $__astroCompiler_M, $t2)[1]) - (unpack('V', $__astroCompiler_M, $t3)[1])) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$l0 = ($l0 + 32) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t4 = $l1;
if ($t4) { continue 1; }
break;
}
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
