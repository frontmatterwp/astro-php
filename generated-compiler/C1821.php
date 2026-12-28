<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1821 {
public static function f1821($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = C6200::f6200($l1);
do {
$t1 = $l1 + 36; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
C1816::f1816($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$t3 = $l1 + 44; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C1856::f1856($l0, unpack('V', $__astroCompiler_M, $t3)[1]);
do {
$t4 = $l1 + 52; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l1 === 0);
if ($t5) { break 1; }
C1895::f1895($l0, $l1);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
