<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9190 {
public static function f9190($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 2 > $__astroCompiler_N) __oob($t0);
$l1 = (ord($__astroCompiler_M[$t0]) | (ord($__astroCompiler_M[$t0 + 1]) << 8));
$t1 = ((($l1 > 354)) ? (($l1 + 4294966941) & 0xFFFFFFFF) : 3) & 65535;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 5; } elseif ($t1 === 4) { break 6; } else { break 1; }
} while (false);
C282::f282(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
do {
do {
do {
do {
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ((__s32($l1) > __s32(12))) ? (($l1 + 4294967283) & 0xFFFFFFFF) : 3;
if ($t3 === 0) { break 2; } elseif ($t3 === 1) { break 3; } elseif ($t3 === 2) { break 4; } else { break 1; }
} while (false);
C9487::f9487(($l0 + 92) & 0xFFFFFFFF);
C9377::f9377(($l0 + 4) & 0xFFFFFFFF);
C9377::f9377(($l0 + 48) & 0xFFFFFFFF);
return;
} while (false);
C9487::f9487(($l0 + 52) & 0xFFFFFFFF);
C9377::f9377(($l0 + 8) & 0xFFFFFFFF);
return;
} while (false);
C9487::f9487(($l0 + 8) & 0xFFFFFFFF);
return;
} while (false);
C9487::f9487(($l0 + 52) & 0xFFFFFFFF);
C9377::f9377(($l0 + 8) & 0xFFFFFFFF);
return;
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C9190::f9190(unpack('V', $__astroCompiler_M, $t4)[1]);
C9638::f9638(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C9191::f9191(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C9179::f9179($l0);
return;
} while (false);
C9184::f9184(($l0 + 4) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
