<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10232 {
public static function f10232($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = (($l0 > 351)) ? (($l0 + 4294966944) & 0xFFFFFFFF) : 3;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 4; }
} while (false);
$s0 = 1;
return $s0;
} while (false);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$s0 = (int)(((unpack('V', $__astroCompiler_M, $t2)[1]) !== 353));
return $s0;
} while (false);
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = (int)(((unpack('V', $__astroCompiler_M, $t3)[1]) !== 354));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
