<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4648 {
public static function f4648($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l7 = 0;
$t0 = $l5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l7 = ord($__astroCompiler_M[$t0]);
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t1 = ((($l7 << (7 & 31)) & 0xFFFFFFFF) | (($l7 & 254) >> (1 & 31))) & 255;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 6; } elseif ($t1 === 2) { break 6; } elseif ($t1 === 3) { break 2; } elseif ($t1 === 4) { break 6; } elseif ($t1 === 5) { break 3; } elseif ($t1 === 6) { break 5; } else { break 6; }
} while (false);
$t2 = $l5 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4649::f4649($l0, $l1, $l2, $l3, $l4, ((unpack('V', $__astroCompiler_M, $t2)[1]) + 8) & 0xFFFFFFFF, $l6);
return;
} while (false);
$t3 = $l5 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C4646::f4646($l0, $l1, $l2, $l3, $l4, ((unpack('V', $__astroCompiler_M, $t3)[1]) + 8) & 0xFFFFFFFF, $l6);
return;
} while (false);
$t4 = $l5 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
C4648::f4648($l0, $l1, $l2, $l3, $l4, ($l7 + 16) & 0xFFFFFFFF, $l6);
$l5 = ($l7 + 24) & 0xFFFFFFFF;
$t5 = $l7 + 24; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l7 = ord($__astroCompiler_M[$t5]);
$t6 = ($l7 !== 255);
if ($t6) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t7 = $l5 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l7 + 8; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) === 255);
if ($t9) { break 1; }
C4646::f4646($l0, $l1, $l2, $l3, $l4, ($l7 + 8) & 0xFFFFFFFF, $l6);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
