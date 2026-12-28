<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3791 {
public static function f3791($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l1 !== (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$s0 = 4294967295;
return $s0;
} while (false);
do {
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l1 = __s8_32(ord($__astroCompiler_M[$t3]));
$t4 = (__s32($l1) > __s32(4294967295));
if ($t4) { break 1; }
$t5 = C4493::f4493($l0);
$l1 = $t5;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
