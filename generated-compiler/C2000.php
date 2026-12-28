<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2000 {
public static function f2000($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } else { break 6; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C1993::f1993($l0, unpack('V', $__astroCompiler_M, $t2)[1]);
return;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C2001::f2001($l0, unpack('V', $__astroCompiler_M, $t3)[1]);
return;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C2001::f2001($l0, unpack('V', $__astroCompiler_M, $t4)[1]);
return;
} while (false);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C1847::f1847($l0, ((unpack('V', $__astroCompiler_M, $t5)[1]) + 8) & 0xFFFFFFFF);
return;
} while (false);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C2002::f2002($l0, unpack('V', $__astroCompiler_M, $t6)[1]);
return;
} while (false);
$t7 = C2040::f2040($l1);
C1996::f1996($l0, $t7);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
