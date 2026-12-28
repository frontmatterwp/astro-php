<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4917 {
public static function f4917($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = ($l3 + 4294967232) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } else { break 1; }
} while (false);
$t2 = ($l3 === 5);
if ($t2) { break 3; }
$t3 = C4888::f4888($l0);
C4759::f4759($t3, $l1, 1, 0);
return;
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C4808::f4808(unpack('V', $__astroCompiler_M, $t4)[1], $l1, $l0);
return;
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C4777::f4777(unpack('V', $__astroCompiler_M, $t5)[1], $l1, $l0);
return;
} while (false);
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C4887::f4887($l1, unpack('V', $__astroCompiler_M, $t6)[1], 0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
