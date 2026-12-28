<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C916 {
public static function f916($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l3, 1083709, 1);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = ((unpack('V', $__astroCompiler_M, $t0)[1]) << (4 & 31)) & 0xFFFFFFFF;
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$l5 = 1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l4 === 0);
if ($t2) { break 2; }
do {
$t3 = $l5 & 1;
if ($t3) { break 1; }
C11382::f11382($l3, 1081542, 2);
} while (false);
do {
do {
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) + 4294967232) & 0xFFFFFFFF;
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 4; } else { break 1; }
} while (false);
$t6 = C786::f786($l1);
$l5 = $t6;
$t7 = $l5;
if ($t7) { break 2; }
break 3;
} while (false);
C11382::f11382($l3, 1083711, 3);
$t8 = (($l1 + 4) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = ((unpack('V', $__astroCompiler_M, $t8)[1]) + 8) & 0xFFFFFFFF;
} while (false);
C917::f917($l0, $l5);
} while (false);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967280) & 0xFFFFFFFF;
$l5 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11382::f11382($l3, 1083710, 1);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
