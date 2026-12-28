<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9755 {
public static function f9755($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0.0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('g', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = unpack('V', $__astroCompiler_M, $t1)[1];
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 4; } elseif ($t2 === 2) { break 2; } elseif ($t2 === 3) { break 3; } else { break 1; }
} while (false);
$s0 = __f32($l1 * (0.01745329238474369));
return $s0;
} while (false);
$s0 = __f32((__f32(__fdiv((__f32($l1 * (180.0))), (200.0)))) * (0.01745329238474369));
return $s0;
} while (false);
$l1 = __f32((__f32($l1 * (360.0))) * (0.01745329238474369));
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
