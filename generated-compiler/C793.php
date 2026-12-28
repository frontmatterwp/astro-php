<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C793 {
public static function f793($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = ($l2 === 7);
if ($t1) { break 1; }
$t2 = ($l2 !== 64);
if ($t2) { break 2; }
C11382::f11382(($l0 + 144) & 0xFFFFFFFF, 1083935, 8);
return;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C11382::f11382(($l0 + 144) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
return;
} while (false);
C772::f772($l0, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
