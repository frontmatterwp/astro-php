<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5941 {
public static function f5941($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C5426::f5426($l0, 107, $l1);
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } else { break 1; }
} while (false);
C5511::f5511($l0, $l2);
break 3;
} while (false);
C5941::f5941($l0, $l2);
break 2;
} while (false);
C5527::f5527($l0, $l2);
} while (false);
C5550::f5550($l0, ($l1 + 16) & 0xFFFFFFFF);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
