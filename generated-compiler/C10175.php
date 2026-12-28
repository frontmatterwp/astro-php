<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10175 {
public static function f10175($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ((__s32($l2) > __s32(50))) ? (($l2 + 4294967245) & 0xFFFFFFFF) : 2;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } else { break 3; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 49);
if ($t3) { break 3; }
} while (false);
$l1 = 0;
} while (false);
$s0 = $l1;
return $s0;
} while (false);
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
return (int)(((unpack('g', $__astroCompiler_M, $t4)[1]) == (0.5)));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
