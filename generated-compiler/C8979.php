<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8979 {
public static function f8979($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ((((__s32($l1) > __s32(15))) ? $l1 : 15) + 4294967281) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } else { break 1; }
} while (false);
C282::f282(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
do {
do {
do {
do {
$t2 = ((__s32($l1) > __s32(12))) ? (($l1 + 4294967283) & 0xFFFFFFFF) : 3;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 4; } else { break 1; }
} while (false);
C9487::f9487(($l0 + 88) & 0xFFFFFFFF);
C9377::f9377($l0);
C9377::f9377(($l0 + 44) & 0xFFFFFFFF);
return;
} while (false);
C9487::f9487(($l0 + 48) & 0xFFFFFFFF);
C9377::f9377(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C9487::f9487(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C9487::f9487(($l0 + 48) & 0xFFFFFFFF);
C9377::f9377(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C8979::f8979(unpack('V', $__astroCompiler_M, $t3)[1]);
C9614::f9614(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C9175::f9175(($l0 + 4) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
