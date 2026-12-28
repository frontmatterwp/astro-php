<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10982 {
public static function f10982($l0, $l1, $l2) {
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
$t0 = $l0; if ($t0 < 0 || $t0 + 2 > $__astroCompiler_N) __oob($t0);
$l4 = (ord($__astroCompiler_M[$t0]) | (ord($__astroCompiler_M[$t0 + 1]) << 8));
$t1 = ((($l4 > 354)) ? (($l4 + 4294966941) & 0xFFFFFFFF) : 3) & 65535;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 4; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 3; } elseif ($t1 === 5) { break 3; } else { break 1; }
} while (false);
$l3 = 0;
do {
do {
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ((((__s32($l4) > __s32(12))) ? (($l4 + 4294967283) & 0xFFFFFFFF) : 3) + 4294967294) & 0xFFFFFFFF;
if ($t3 === 0) { break 2; } elseif ($t3 === 1) { break 1; } else { break 5; }
} while (false);
$t4 = C9150::f9150($l2, 133, 64);
$s0 = ((int)((($l1 & 255) !== 0))) & $t4;
return $s0;
} while (false);
$t5 = C9150::f9150($l2, 134, 128);
$t6 = ($t5 === 0);
if ($t6) { break 3; }
$t7 = $l0 + 64; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$s0 = (int)((((((ord($__astroCompiler_M[$t7])) + 4294967295) & 0xFFFFFFFF) & 253) === 0));
return $s0;
} while (false);
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$s0 = (int)((($l1 & 255) !== (ord($__astroCompiler_M[$t8]))));
return $s0;
} while (false);
$l3 = 0;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
