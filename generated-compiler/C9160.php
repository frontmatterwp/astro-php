<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9160 {
public static function f9160($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l3 = 1;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ((((__s32($l4) > __s32(15))) ? $l4 : 15) + 4294967281) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 4; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } else { break 1; }
} while (false);
$l3 = 0;
do {
do {
$t2 = ((((__s32($l4) > __s32(12))) ? (($l4 + 4294967283) & 0xFFFFFFFF) : 3) + 4294967294) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 1; } else { break 5; }
} while (false);
$t3 = C9150::f9150($l2, 133, 64);
$s0 = ((int)((($l1 & 255) !== 0))) & $t3;
return $s0;
} while (false);
$t4 = C9150::f9150($l2, 134, 128);
$t5 = ($t4 === 0);
if ($t5) { break 3; }
$t6 = $l0 + 60; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$s0 = (int)((((((ord($__astroCompiler_M[$t6])) + 4294967295) & 0xFFFFFFFF) & 253) === 0));
return $s0;
} while (false);
$t7 = $l0 + 16; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$s0 = (int)((($l1 & 255) !== (ord($__astroCompiler_M[$t7]))));
return $s0;
} while (false);
$l3 = 0;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
