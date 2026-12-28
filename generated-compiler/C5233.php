<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5233 {
public static function f5233($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = (__s32((unpack('V', $__astroCompiler_M, $t0)[1])) > __s32($l1));
if ($t2) { break 1; }
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l2 = ord($__astroCompiler_M[$t3]);
$t4 = (($l0 + (($l2) ? 0 : 4)) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l0 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
$t5 = $l2;
if ($t5) { break 1; }
$s0 = (int)((__s32($l1) <= __s32($l0)));
return $s0;
} while (false);
$l2 = (int)((__s32($l1) < __s32($l0)));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
