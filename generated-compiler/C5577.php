<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5577 {
public static function f5577($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C5426::f5426($l0, 70, $l1);
C5914::f5914($l1, $l0);
C5493::f5493($l0, ($l1 + 8) & 0xFFFFFFFF);
C5563::f5563($l0, ($l1 + 24) & 0xFFFFFFFF);
do {
$t0 = $l1 + 32; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
C5431::f5431($l0, $l2);
} while (false);
do {
$t2 = $l1 + 36; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l1 === 0);
if ($t3) { break 1; }
C5452::f5452($l0, $l1);
} while (false);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
