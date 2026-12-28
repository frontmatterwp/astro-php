<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4645 {
public static function f4645($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l7 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
C5931::f5931(($l7 + 8) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
$t0 = $l7 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l8 = ((unpack('V', $__astroCompiler_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l7 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
do {
$t2 = ($l8 === 0);
if ($t2) { break 1; }
$t3 = $l5; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l9 = ord($__astroCompiler_M[$t3]);
$t4 = ((($l9 << (7 & 31)) & 0xFFFFFFFF) | ($l9 >> (1 & 31))) & 191;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 7; } elseif ($t4 === 2) { break 7; } elseif ($t4 === 3) { break 3; } elseif ($t4 === 4) { break 7; } elseif ($t4 === 5) { break 5; } elseif ($t4 === 6) { break 4; } else { break 7; }
} while (false);
$__astroCompiler_G0 = ($l7 + 16) & 0xFFFFFFFF;
return;
} while (false);
$t5 = (($l5 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C4649::f4649($l0, $l1, $l2, $l3, $l4, ((unpack('V', $__astroCompiler_M, $t5)[1]) + 8) & 0xFFFFFFFF, $l6);
break 5;
} while (false);
$t6 = (($l5 + 4) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C4646::f4646($l0, $l1, $l2, $l3, $l4, ((unpack('V', $__astroCompiler_M, $t6)[1]) + 8) & 0xFFFFFFFF, $l6);
break 4;
} while (false);
$t7 = (($l5 + 4) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l9 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l9 + 8; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) !== 255);
if ($t9) { break 2; }
break 3;
} while (false);
$l9 = ($l5 + 4) & 0xFFFFFFFF;
$t10 = $l9; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C4648::f4648($l0, $l1, $l2, $l3, $l4, ((unpack('V', $__astroCompiler_M, $t10)[1]) + 16) & 0xFFFFFFFF, $l6);
$t11 = $l9; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l9 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l9 + 24; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) === 255);
if ($t13) { break 2; }
C4648::f4648($l0, $l1, $l2, $l3, $l4, ($l9 + 24) & 0xFFFFFFFF, $l6);
break 2;
} while (false);
C4646::f4646($l0, $l1, $l2, $l3, $l4, ($l9 + 8) & 0xFFFFFFFF, $l6);
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l8 = ($l8 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
