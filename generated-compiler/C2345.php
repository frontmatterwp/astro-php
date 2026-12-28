<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2345 {
public static function f2345($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 44; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$l3 = (int)(($l2 === 2));
$t1 = C1013::f1013(($l3) ? 0 : (($l1 + 44) & 0xFFFFFFFF));
C2044::f2044($l0, $l1, ($l1 + 56) & 0xFFFFFFFF);
do {
$t2 = $l3;
if ($t2) { break 1; }
$t3 = $l1 + 48; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
$t4 = (($l2 & 1) === 0);
if ($t4) { break 1; }
C2048::f2048($l0, ($l1 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
C2345::f2345($l0, $l1);
} while (false);
C2049::f2049($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
