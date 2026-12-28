<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4719 {
public static function f4719($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 2);
if ($t1) { break 1; }
C4720::f4720(($l0 + 8) & 0xFFFFFFFF);
$l1 = ($l0 + 32) & 0xFFFFFFFF;
do {
$t2 = $l0 + 124; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 0);
if ($t3) { break 1; }
C4721::f4721(($l0 + 124) & 0xFFFFFFFF);
} while (false);
C5116::f5116(($l0 + 92) & 0xFFFFFFFF);
C287::f287($l1);
C287::f287(($l0 + 44) & 0xFFFFFFFF);
C5116::f5116(($l0 + 108) & 0xFFFFFFFF);
$l1 = ($l0 + 56) & 0xFFFFFFFF;
C5134::f5134($l1);
C5135::f5135($l1);
$l1 = ($l0 + 68) & 0xFFFFFFFF;
C4679::f4679($l1);
C5141::f5141($l1);
$t4 = $l0 + 80; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) === 4294967295);
if ($t5) { break 1; }
$l0 = ($l0 + 80) & 0xFFFFFFFF;
C4679::f4679($l0);
C5117::f5117($l0);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
