<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10339 {
public static function f10339($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$l3 = (($l2 > 50)) ? (($l2 + 4294967245) & 0xFFFFFFFF) : 2;
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l3 === ((($l2 > 50)) ? (($l2 + 4294967245) & 0xFFFFFFFF) : 2));
if ($t2) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$t3 = ($l3 === 2);
if ($t3) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t4 = C10103::f10103($l0, $l1);
return $t4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
