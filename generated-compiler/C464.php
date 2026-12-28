<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C464 {
public static function f464($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0 + 99; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 28; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 99; $t3 = (ord($__astroCompiler_M[$t0])) | ((int)(((ord($__astroCompiler_M[$t1])) === 4))); if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t4)[1]), 36);
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = ((unpack('V', $__astroCompiler_M, $t5)[1]) + 20) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t6 = ($l3 === 0);
if ($t6) { break 1; }
C465::f465($l0, ($l1 + 4294967284) & 0xFFFFFFFF);
do {
$t7 = (($l1 + 4294967292) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l4 === 0);
if ($t8) { break 1; }
C348::f348($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t9 = $l1; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) === 255);
if ($t10) { break 2; }
C342::f342($l0, $l1);
break 2;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l3 = ($l3 + 4294967260) & 0xFFFFFFFF;
$l1 = ($l1 + 36) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
