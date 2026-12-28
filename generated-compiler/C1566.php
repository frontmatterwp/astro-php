<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1566 {
public static function f1566($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C3231::f3231($l0, $l1, $l2);
do {
$t0 = $l0 + 476; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C3232::f3232(($l0 + 476) & 0xFFFFFFFF, $l1, $l2);
} while (false);
C3233::f3233(($l0 + 408) & 0xFFFFFFFF, $l1, $l2);
C3234::f3234(($l0 + 456) & 0xFFFFFFFF, $l1, $l2);
C3235::f3235(($l0 + 852) & 0xFFFFFFFF, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
